# CLAUDE.md

Conventions du projet pour tout agent ou contributeur. Source unique, exclue du ZIP WordPress.org (`.distignore` exclut `.claude/`).

## What this is

**French Typo** : plugin WordPress qui applique des règles de typographie française à l’affichage du contenu (jamais en réécrivant le contenu stocké). Distribué sur WordPress.org.

- Périmètre : espaces insécables avant `; : ! ? % « »`, abréviations ordinales optionnelles (`1ère` → `1re`), `(c)` / `(r)` / `(tm)` → ©/®/™.
- Laissés inchangés par design : ordinaux anglais (`1st`, `2nd`), `1ème` non standard.
- Zones brutes (`<pre>`, `<code>`, `<script>`, `<style>`, `<textarea>`, via une pile imbriquée) : typographie désactivée, ne pas « corriger » les littéraux. Verse Gutenberg reste typographique sauf si `wp-block-code` est sur le même `<pre>`.

## Stack

- WordPress 6.0+, PHP 7.4+ (plancher justifié par la CI PHPUnit sur PHP 7.4 à 8.5 : ne pas le relever sans décision explicite).
- Pas de build JS (ni `package.json` ni bundler).
- Deux fichiers : moteur dans `french-typo.php`, administration dans `includes/admin.php` (chargé par `french_typo_hooks()` seulement en admin). Pas d’autoload ; ne pas éclater davantage sans raison forte.

## Commands

```bash
composer install   # dépendances de dev
composer lint      # PHPCS WordPress-Extra + PHPCompatibilityWP (phpcs.xml.dist), hors vendor/ et tests/
composer stan      # PHPStan niveau 5 (phpstan.neon.dist)
composer test      # PHPUnit 9.6 (phpunit.xml.dist)
composer ci        # les trois, comme la CI
```

- Lancer `composer test` avant de déclarer terminé un changement sur `french_typo_replace()` ou les filtres associés : étendre le test concerné. Un nouveau hook ajouté à `french_typo_hooks()` doit apparaître dans `tests/HooksTest.php`.
- Tout fichier `tests/*Test.php` est découvert automatiquement (rien à ajouter dans `ci.yml`). `tests/bootstrap.php` charge les stubs WordPress ; options, locale et Polylang se pilotent par les globales `french_typo_test_*` (remises à zéro par `FrenchTypoTestCase`). Les stubs Polylang ne se chargent que dans `PolylangTest`.
- La baseline `phpstan-baseline.neon` ne doit que diminuer : corriger une erreur nouvelle plutôt que l’y ajouter. Ne pas élargir les `phpcs:ignore` sans raison.

## Architecture

- Carte du repo et contraintes de design : `.claude/ARCHITECTURE.md`. Détails : `docs/dev/architecture.md`, `docs/configuration.md`, `docs/faq.md` (aligner code et tests dessus).
- Préfixe `french_typo_` pour fonctions, hooks et clés d’options. Text domain `french-typo` (doit matcher le header `Text Domain:`) sur toute chaîne affichée.
- Performance : préserver les patterns existants (caches statiques, early returns, enregistrement des hooks), voir `docs/dev/architecture.md` avant un refactor.
- Chaque fichier PHP du plugin commence par `defined( 'ABSPATH' ) || die( ... );`. Sécurité : détail dans `.claude/rules/security.md`.

## i18n

- `languages/french-typo.pot` n’est jamais édité à la main. À chaque commit qui touche des chaînes traduisibles, le régénérer avec la commande suivante (la CI échoue sinon, job `i18n POT up to date`) :

```bash
wp i18n make-pot . languages/french-typo.pot --slug=french-typo --domain=french-typo --exclude=vendor,.git
```

- WP-CLI local : même version que la CI (2.12.0). Via Lerd : `wp(){ lerd php -d memory_limit=-1 wp-cli.phar --allow-root "$@" </dev/null; }`, ou le conteneur `docker.io/library/wordpress:cli`.
- `languages/french-typo-fr_FR.po` est la traduction de référence, rédigée selon le skill [wp-fr-typo](https://github.com/thierrypigot/wp-fr-typo). Le `.mo` est ignoré par Git (`msgfmt languages/french-typo-fr_FR.po -o languages/french-typo-fr_FR.mo` en local). `.po` et `.mo` sont exclus du ZIP via `.distignore`.

## Files never to modify

- `languages/*.pot` à la main, `vendor/**` (composer), sections déjà publiées de `CHANGELOG.md`.
- `readme.txt` : pas de changelog parallèle, `CHANGELOG.md` fait foi.

## Versions, changelog, release

- Cohérence à maintenir : `Version:` (header de `french-typo.php`), `FRENCH_TYPO_VERSION`, `Stable tag:` (`readme.txt`). Ne les changer qu’avec l’accord explicite de Jason.
- `CHANGELOG.md` (Keep a Changelog) est la source unique. Une section `## [X.Y.Z]` publiée est immuable (sauf correction factuelle indiscutable) ; tout ajout va dans `## [Unreleased]` ou une nouvelle section.
- `readme.txt` garde ses headers requis et les sections Description, Installation, Frequently Asked Questions, Changelog (job `validate-readme` de `ci.yml`). Son changelog reprend au plus les deux versions les plus récentes ; en cas de divergence, `CHANGELOG.md` gagne.

## Git workflow

Branche par défaut : `main`. Repo public : PR-as-you-go en draft, pas d’issue-first (règle complète dans le CLAUDE.md global).

## Pointers

- Toujours chargées, bloquantes en review : `.claude/rules/security.md`, `.claude/rules/a11y.md`.
- Architecture : `.claude/ARCHITECTURE.md`. Design : `.claude/DESIGN-SYSTEM.md`.
- Skills : aucune pour l’instant.
