# Guide de développement

Ce guide explique comment installer un environnement de développement local pour contribuer à l’extension French Typo.

## Prérequis

- **PHP 7.4 ou supérieur**, pour correspondre à la version minimale prise en charge par l’extension (voir l’en-tête de `french-typo.php`). La CI exécute PHPUnit sur PHP 7.4 à 8.5, et le lint PHP, PHPStan et PHPCS sur **PHP 8.3** : utiliser 8.3 en local correspond à ces trois jobs.
- Composer (pour les dépendances de développement)
- Git
- Un environnement WordPress local (Local by Flywheel, MAMP, XAMPP, Docker, etc.)

## Mise en place de l’environnement local

### 1. Cloner le dépôt

```bash
git clone https://github.com/jaz-on/french-typo.git
cd french-typo
```

### 2. Installer les dépendances

L’extension utilise Composer pour gérer ses dépendances de développement (PHP CodeSniffer, WordPress Coding Standards, PHPUnit, PHPStan) :

```bash
composer install
```

Cela installe :
- `wp-coding-standards/wpcs` : les standards de code WordPress
- `phpcompatibility/phpcompatibility-wp` : la vérification de compatibilité PHP
- `phpunit/phpunit` (9.6) : les tests unitaires
- `phpstan/phpstan` et `szepeviktor/phpstan-wordpress` : l’analyse statique
- `dealerdirect/phpcodesniffer-composer-installer` : l’installation automatique des standards (dépendance de WPCS)

### 3. Configurer WordPress

1. Créer un site WordPress local
2. Copier le dossier `french-typo` dans `/wp-content/plugins/`
3. Activer l’extension depuis l’administration de WordPress

### 4. Vérifier l’installation

1. Aller dans `Réglages > French Typo` dans l’administration de WordPress
2. Vérifier que la page de réglages s’affiche correctement
3. Tester le fonctionnement de l’extension

## Standards de code

L’extension suit les **WordPress Coding Standards** avec le standard **WordPress-Extra**.

### Notes sur l’architecture du code

- **Deux fichiers** : le moteur dans `french-typo.php`, la partie administration dans `includes/admin.php` (chargé seulement en administration)
- **Mémoire en cours de requête** : tout ce qui est mis en cache vit dans `french_typo_cache_store()`. Les options traitées ne sont réutilisées que tant que l’option enregistrée est identique à celle dont elles proviennent : il n’y a donc rien à invalider et aucun interrupteur de test dans le code de production. Les longues chaînes peuvent être mises en cache dans `french_typo_replace()` avec des clés qui reflètent les réglages typographiques
- **Enveloppe** : `french_typo_replace_wrapper()` associe le filtre courant à une option `apply_to_*` avant d’appeler `french_typo_replace()`
- **Comportement par défaut** : les installations sans réglages enregistrés utilisent les valeurs par défaut fusionnées dans `french_typo_get_options()` (la plupart des `apply_to_*` et les caractères spéciaux activés ; espaces insécables désactivées tant que l’utilisateur n’a pas choisi un mode ou que les options enregistrées ne l’incluent pas)

### Vérification du code

Pour vérifier que votre code respecte les standards, la commande est la même que celle de la CI (elle lit `phpcs.xml.dist` : WordPress-Extra, compatibilité PHP 7.4 et plus, hors `vendor/` et `tests/`) :

```bash
composer lint
```

### Correction automatique

Pour corriger automatiquement les problèmes détectés :

```bash
# Lancer PHPCBF (PHP Code Beautifier and Fixer)
php -d memory_limit=512M vendor/bin/phpcbf
```

### Validation PHP

Pour vérifier la syntaxe PHP :

```bash
# Vérifier tous les fichiers PHP
find . -type f -name "*.php" -not -path "./vendor/*" -print0 | xargs -0 -n1 -P4 php -l
```

## Workflow Git

### Branches

- **`main`** : branche principale, code stable et testé
- **Branches de fonctionnalité** : créées pour chaque nouvelle fonctionnalité ou correction

### Processus de contribution

1. **Créer une branche** depuis `main` :
   ```bash
   git checkout -b my-feature
   ```

2. **Faire vos modifications** et les valider :
   ```bash
   git add .
   git commit -m "Description of the change"
   ```

3. **Pousser la branche** :
   ```bash
   git push origin my-feature
   ```

4. **Créer une Pull Request** sur GitHub

### Messages de commit

Suivre les conventions de messages de commit :
- Utiliser l’indicatif présent : « Add » plutôt que « Added »
- Être descriptif mais concis
- Référencer les tickets si besoin : « Fix #123 »

Exemples :
```
Add support for ACF custom fields
Fix non-breaking space processing in shortcodes
Improve options cache performance
```

## Tests et validation

### Tests en local

Le lanceur de tests est PHPUnit 9.6 (configuration `phpunit.xml.dist`, tests dans `tests/`). Les trois commandes Composer suivantes existent :

```bash
composer test   # PHPUnit
composer stan   # PHPStan, niveau 5
composer ci     # PHPCS, PHPStan puis PHPUnit, comme la CI
```

Tout fichier `tests/*Test.php` est découvert automatiquement. Lancer `composer ci` avant de pousser.

### Tests automatisés via GitHub Actions

Le projet utilise GitHub Actions pour valider automatiquement le code à chaque push et à chaque Pull Request :

1. **PHP Lint** : vérifie la syntaxe PHP de tous les fichiers (PHP 8.3)
2. **PHPUnit** : lance les tests sur PHP 7.4, 8.0, 8.1, 8.2, 8.3, 8.4 et 8.5
3. **PHPStan** : analyse statique, niveau 5 (PHP 8.3)
4. **WordPress Coding Standards** : lance PHPCS (WordPress-Extra et compatibilité PHP) (PHP 8.3)
5. **Validation de readme.txt** : valide le format du fichier readme.txt
6. **POT à jour** : régénère `languages/french-typo.pot` et échoue s’il diffère de celui du dépôt

Voir `.github/workflows/ci.yml` pour les détails.

### Tests manuels

Avant de soumettre une Pull Request, tester manuellement :

1. **Activation/désactivation** de l’extension
2. **Configuration** des options dans la page de réglages
3. **Traitement du contenu** sur différents types d’articles et de pages
4. **Compatibilité** avec les extensions tierces (ACF, Meta Box, Yoast SEO, etc.)
5. **Performance** : vérifier que l’extension ne ralentit pas le site

## Structure des fichiers

```
french-typo/
├── .github/
│   └── workflows/          # Workflows GitHub Actions
│       ├── ci.yml                    # Tests et validation
│       ├── create-release-zip.yml    # Création de la release
│       ├── deploy-wordpress-org.yml  # Déploiement sur WordPress.org
│       ├── release-drafter.yml       # Brouillon de notes de version
│       └── sync-docs-to-wiki.yml     # Publication de docs/ dans le wiki
├── docs/                    # Documentation publiée dans le wiki
│   └── dev/                 # Documentation interne (architecture, développement, notes de conception)
├── includes/
│   └── admin.php            # Page de réglages, notices, liens de la liste des extensions (administration seulement)
├── languages/
│   ├── french-typo.pot      # À régénérer avec `wp i18n make-pot`
│   └── french-typo-fr_FR.po # Traduction française de référence
├── tests/                   # Tests PHPUnit (*Test.php), stubs WordPress et texte de test
├── vendor/                  # Dépendances Composer (ignoré par Git)
├── admin.css                # Styles de l’interface d’administration
├── composer.json            # Dépendances et scripts Composer
├── composer.lock            # Verrou des versions
├── french-typo.php          # Fichier principal (moteur typographique)
├── phpcs.xml.dist           # Règles PHPCS
├── phpstan.neon.dist        # Configuration PHPStan
├── phpunit.xml.dist         # Configuration PHPUnit
├── uninstall.php            # Nettoyage à la désinstallation
├── readme.txt               # Page WordPress.org
├── README.md                # Présentation du projet
└── CHANGELOG.md             # Historique des versions
```

### Régénérer le modèle de traduction (`POT`)

Depuis la racine du dépôt (nécessite [WP-CLI](https://wp-cli.org/) et `wp-cli/i18n-command`). La CI utilise WP-CLI 2.12.0 et la même commande :

```bash
wp i18n make-pot . languages/french-typo.pot --slug=french-typo --domain=french-typo --exclude=vendor,.git
```

Le dépôt versionne `languages/french-typo.pot` et `languages/french-typo-fr_FR.po` (traduction de référence ; le `.mo` compilé est ignoré par Git). Les traductions officielles sont servies par [translate.wordpress.org](https://translate.wordpress.org/).

## Processus de release

### Créer une release

Les releases sont créées via GitHub Actions (`.github/workflows/create-release-zip.yml`) :

1. **Créer un tag** sur GitHub (par exemple `1.0.0`)
2. **Créer une release** associée au tag
3. Le workflow automatisé :
   - Vérifie la cohérence des versions
   - Met à jour le Stable tag dans `readme.txt`
   - Crée un ZIP de distribution
   - Génère les notes de version à partir de `CHANGELOG.md`

### Préparer une release

Avant de créer une release :

1. **Mettre à jour la version** dans `french-typo.php` (en-tête de l’extension)
2. **Mettre à jour le Stable tag** dans `readme.txt`
3. **Mettre à jour CHANGELOG.md** avec les changements
4. **Tester** toutes les fonctionnalités
5. **Créer le tag** et la release sur GitHub

### Format du CHANGELOG

Le projet suit le standard [Keep a Changelog](https://keepachangelog.com/) :

```markdown
## [1.0.0] - 2024-01-01

### Added
- New feature

### Changed
- Existing modification

### Fixed
- Bug fix
```

## Règles de contribution

### Avant de contribuer

1. **Consulter les tickets existants** sur GitHub
2. **Créer un ticket** si vous voulez discuter d’une fonctionnalité
3. **S’assurer** que votre code respecte les standards

### Revue de code

Toute contribution passe par une Pull Request qui sera relue :

- Respect des standards de code
- Tests manuels effectués
- Documentation mise à jour si nécessaire
- Aucune régression introduite

### Documentation

Si vous ajoutez une fonctionnalité :

1. **Documenter** dans `docs/` ce qui concerne les utilisateurs (réglages, règles, questions fréquentes) : ces pages sont publiées telles quelles dans le wiki. Les filtres publics vont dans `docs/api.md`, le fonctionnement interne dans `docs/dev/`.
2. **Mettre à jour** `readme.txt` pour la page WordPress.org.
3. **Renvoyer** vers l’existant avec un lien plutôt que de répéter un texte déjà écrit ailleurs, et vers des fonctions et des fichiers plutôt que des numéros de ligne.
4. **Respecter** la typographie française, espaces insécables comprises (le skill `wp-fr-typo` s’en charge).

Le workflow `sync-docs-to-wiki.yml` publie dans le wiki `docs/README.md` (page d’accueil), `installation`, `configuration`, `regles`, `faq` et `api`, à chaque changement de `docs/` sur `main`. Le dossier `docs/dev/` reste dans le dépôt.

## Ressources

- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [PHP CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)
- [Documentation de GitHub Actions](https://docs.github.com/en/actions)
- [Keep a Changelog](https://keepachangelog.com/)
