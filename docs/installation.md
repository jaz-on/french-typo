# Guide d’installation

Ce guide explique comment installer l’extension French Typo sur votre site WordPress.

## Prérequis

Avant d’installer l’extension, assurez-vous que votre environnement respecte les exigences suivantes :

- **WordPress** : version 6.0 ou supérieure (conforme à l’en-tête de l’extension)
- **PHP** : version 7.4 ou supérieure (conforme à l’en-tête de l’extension)
- **MySQL/MariaDB** : version 5.6 ou supérieure (ou équivalent)

Pour le développement local ou l’intégration continue, le dépôt utilise souvent PHP 8.3 (voir `.github/workflows/ci.yml`) : c’est un choix d’outillage, pas le minimum requis pour faire tourner l’extension sur un site.

## Méthodes d’installation

### Méthode 1 : installation depuis l’interface WordPress (recommandée)

Si l’extension est disponible dans le répertoire WordPress.org :

1. Connectez-vous à l’administration de WordPress
2. Allez dans **Extensions > Ajouter**
3. Recherchez « French Typo » ou « Typographie française »
4. Cliquez sur **Installer maintenant**
5. Cliquez sur **Activer**

### Méthode 2 : installation manuelle par fichier ZIP

1. **Téléchargez** la dernière version de l’extension depuis GitHub ou WordPress.org
2. **Décompressez** le fichier ZIP
3. **Envoyez** le dossier `french-typo` dans `/wp-content/plugins/` sur votre site WordPress
4. **Activez** l’extension depuis **Extensions > Extensions installées**

### Méthode 3 : installation via Git (pour les développeurs)

Si vous utilisez Git Updater ou souhaitez installer depuis GitHub :

1. **Clonez** le dépôt dans `/wp-content/plugins/` :
   ```bash
   cd /wp-content/plugins/
   git clone https://github.com/jaz-on/french-typo.git
   ```

2. **Activez** l’extension depuis **Extensions > Extensions installées**

### Méthode 4 : installation comme MU-plugin

Pour rendre l’extension obligatoire sur votre site (extension Must-Use) :

1. **Copiez** le fichier `french-typo.php` et le dossier `includes` dans `/wp-content/mu-plugins/`
2. L’extension est activée automatiquement (pas besoin de l’activer à la main)
3. **Remarque** : les MU-plugins ne peuvent pas être désactivés depuis l’interface WordPress

> **Remarque** : un MU-plugin est chargé depuis le dossier `mu-plugins` lui-même, pas depuis ses sous-dossiers. Créez donc dans ce dossier un fichier de chargement d’une ligne qui fait un `require` de `french-typo/french-typo.php`, et gardez le dossier complet de l’extension (`french-typo.php`, `includes/`, `admin.css`) à côté.

## Compatibilité avec Git Updater

L’extension est compatible avec [Git Updater](https://github.com/afragen/git-updater), qui permet les mises à jour automatiques depuis GitHub.

### Configuration de Git Updater

1. Installez l’extension Git Updater
2. L’extension French Typo sera détectée automatiquement
3. Les mises à jour seront proposées dans **Extensions > Mises à jour**

Les informations nécessaires figurent déjà dans l’en-tête de l’extension :
- `GitHub Plugin URI: jaz-on/french-typo`
- `GitHub Branch: main`
- `Primary Branch: main`

## Activation de l’extension

Après l’installation :

1. Allez dans **Extensions > Extensions installées**
2. Repérez « French Typo » dans la liste
3. Cliquez sur **Activer**

Une fois activée, l’extension commence immédiatement à appliquer les règles typographiques françaises à votre contenu.

## Configuration initiale

Après l’activation, il est recommandé de configurer l’extension :

1. Allez dans **Réglages > French Typo**
2. Configurez vos préférences :
   - Type d’espace insécable (classique ou fine)
   - Activation des caractères spéciaux
   - Activation des abréviations ordinales et de leur écriture en lettres en exposant
   - Zones de contenu à traiter
3. Cliquez sur **Enregistrer les modifications**

Tant que vous n’avez pas enregistré les réglages une première fois, l’extension fusionne les **options par défaut** : le remplacement des caractères spéciaux, les abréviations ordinales (avec leurs lettres en exposant) et la plupart des zones de contenu sont activés, mais **les espaces insécables restent désactivés** jusqu’à ce que vous choisissiez « classique » ou « fine » sous Espaces insécables. Après le premier enregistrement, ce sont les valeurs enregistrées qui s’appliquent.

## Vérification de l’installation

Pour vérifier que l’extension fonctionne correctement :

1. Dans **Réglages > French Typo**, activez les espaces insécables (classiques ou fines) et enregistrez si vous voulez l’espacement de la ponctuation ; sinon, ignorez l’étape 4 pour l’espacement.
2. **Créez ou modifiez** un article ou une page contenant du texte avec des signes de ponctuation français (`:`, `;`, `!`, `?`, etc.)
3. **Affichez** l’article ou la page sur le site public
4. **Vérifiez** la présence des espaces insécables avant la ponctuation si cette option est activée
5. **Testez** les caractères spéciaux : `(c)` doit devenir `©` et `(r)` doit devenir `®`

## Désinstallation

Pour désinstaller l’extension :

1. Allez dans **Extensions > Extensions installées**
2. Repérez « French Typo »
3. Cliquez sur **Désactiver** (facultatif, pour tester)
4. Cliquez sur **Supprimer** pour retirer complètement l’extension

> **Remarque** : désinstaller l’extension ne modifie pas votre contenu existant. L’extension applique les règles typographiques à la volée à l’affichage du contenu, sans modifier le contenu dans la base de données.

## Assistance

Si vous rencontrez des problèmes pendant l’installation :

1. Vérifiez que votre environnement respecte les prérequis
2. Consultez la [FAQ](faq.md) pour les problèmes courants
3. Créez une [issue sur GitHub](https://github.com/jaz-on/french-typo/issues) si le problème persiste

## Étapes suivantes

Une fois l’extension installée et activée :

- Consultez le [guide de configuration](configuration.md) pour personnaliser les réglages
- Lisez la [FAQ](faq.md) pour les questions fréquentes
- Explorez la [documentation pour les développeurs](../README.md) si vous souhaitez contribuer
