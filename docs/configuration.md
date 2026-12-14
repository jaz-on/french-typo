# Guide de configuration

Ce guide explique comment régler l’extension French Typo selon vos besoins.

## Accéder à la page de réglages

Pour ouvrir la page de réglages de l’extension :

1. Connectez-vous à l’administration de WordPress
2. Allez dans **Réglages > French Typo**
3. Vous pouvez aussi cliquer sur **Réglages** dans la liste des extensions

## Options de configuration

### Espaces insécables

Les espaces insécables empêchent un retour à la ligne avant les signes de ponctuation français.

#### Options disponibles

- **Désactivées** : aucune espace insécable n’est ajoutée
- **Espaces insécables classiques** : utilise le caractère U+00A0 (celui que HTML note `&nbsp;`)
- **Espaces fines insécables** : utilise le caractère U+202F (une espace plus étroite)

Depuis la version 1.3.0, l’extension écrit les caractères eux-mêmes (U+00A0, U+202F, ©, ®, ™) et non des entités HTML, afin que les titres continuent de fonctionner dans le JSON-LD, les liens passés par `rawurlencode()` et les autres usages en texte brut.

#### Signes de ponctuation concernés

Une espace insécable est ajoutée avant :
- `;` (point-virgule)
- `:` (deux-points)
- `!` (point d’exclamation)
- `?` (point d’interrogation)
- `%` (pourcentage)
- `»` (guillemet français fermant)

Et après :
- `«` (guillemet français ouvrant)

#### Zones HTML brutes et code

Les **espaces insécables** ne sont **pas** insérées dans le balisage brut : `<script>`, `<style>`, `<pre>` / `<code>` imbriqués et `<textarea>` (l’imbrication est gérée correctement). Il en va de même pour les remplacements de **caractères spéciaux** (`(c)`, `(r)`, `(tm)`). Le bloc **Vers** de Gutenberg (`<pre class="… wp-block-verse …">`) reste typographié, **sauf** si `wp-block-code` figure aussi sur le même `<pre>`.

#### Recommandation

- **Espaces insécables classiques** : recommandées pour la plupart des sites, meilleure compatibilité
- **Espaces fines insécables** : plus esthétiques, mais l’affichage peut varier selon la police, le navigateur et le système d’exploitation

### Caractères spéciaux

L’extension peut remplacer automatiquement certains caractères :

- `(c)` → `©` (copyright)
- `(r)` → `®` (marque déposée)
- `(tm)` / `(TM)` → `™` (marque)

#### Options disponibles

- **Activés** : les caractères spéciaux sont remplacés automatiquement
- **Désactivés** : aucun remplacement n’est effectué

### Abréviations ordinales

Deux cases se trouvent dans le panneau **Caractères et ordinaux**, et **toutes deux sont cochées par défaut** : **Normaliser les abréviations ordinales françaises** et, depuis la version 1.3.0, **Écrire la terminaison en lettres en exposant**.

Avec **Normaliser les abréviations ordinales françaises**, l’extension corrige les formes ordinales courantes dans le texte courant : `1ère` → `1re`, `3ème` → `3e`, et les formes à trait d’union `n-ième` / `x-ième` (trait d’union ASCII, trait d’union insécable ou demi-cadratin) → `nième` / `xième`.

Avec **Écrire la terminaison en lettres en exposant**, la terminaison est écrite avec des lettres modificatrices Unicode : `1ère` → `1ʳᵉ`, `3ème` → `3ᵉ`, `n-ième` → `nⁱᵉᵐᵉ`. Ce sont des caractères de texte brut, qui passent donc sans risque dans les titres, les attributs HTML, les flux et l’API REST, ce qu’une balise `<sup>` ne permettrait pas. Les formes saisies directement reçoivent la même terminaison : `1er` → `1ᵉʳ`, `1re` → `1ʳᵉ`, ainsi que `1res`, `2e` à `999e`, `3es` et `nième`.

Pour garder des lettres ordinaires, **décochez** « Écrire la terminaison en lettres en exposant » et enregistrez. Les abréviations restent alors normalisées (`1re`, `3e`), mais sans exposant. Décochez aussi **Normaliser les abréviations ordinales françaises** pour que l’affichage conserve des graphies comme `3ème`.

Cette option reste décochable, car elle a des limites :

- Certains lecteurs d’écran lisent ces lettres comme « lettre modificatrice minuscule r » plutôt que comme « première ».
- Une police qui ne contient pas ces caractères les remplace par ceux d’une autre police, d’où un rendu parfois irrégulier.
- Une recherche de texte sur `1re` ne trouve plus `1ʳᵉ`.

Ce qui est laissé tel quel :

- `1e` seul (comme dans `1e5`) et tout nombre suivi d’un autre chiffre, d’une lettre ou d’un signe puis d’un chiffre (`5e-3`, `3e4`) ;
- les identifiants comme `#2e2e2e` ou `0x4e` ;
- tout ce qui dépasse `999e` ;
- les ordinaux anglais (`1st`, `2nd`) ;
- le `1ème` non standard : il n’est pas converti en `1re`.

Les mêmes règles de balisage brut que pour les espaces insécables et les caractères spéciaux s’appliquent : rien n’est modifié dans `<script>`, `<style>`, `<pre>` / `<code>` imbriqués ni `<textarea>`. Le bloc Vers de Gutenberg se comporte comme le texte courant, sauf s’il est aussi un bloc Code.

### Zones de contenu

L’extension peut traiter différentes zones de votre site WordPress. Vous pouvez activer ou désactiver chaque zone séparément.

Dans **Réglages > French Typo**, **Articles et pages** ne commande que les **titres** et le **contenu principal** des articles et des pages. Les **extraits** et toutes les autres zones se trouvent sous **Options avancées**.

#### Zones disponibles

**Articles et pages (écran de réglages) :**
- **Titres** : titres des articles et des pages
- **Contenu** : contenu des articles et des pages

**Options avancées, liées au contenu principal :**
- **Extraits** : extraits des articles

**Types de contenu personnalisés :**
- Tous les types de contenu personnalisés sont traités automatiquement si les options « Titres » et « Contenu » sont activées

**Taxonomies :**
- **Titres des taxonomies** : catégories, étiquettes, taxonomies personnalisées
- **Descriptions des taxonomies** : descriptions des termes

**Archives :**
- **Titres des archives** : titres de toutes les pages d’archives
- **Descriptions des archives** : descriptions des archives

**Commentaires :**
- **Texte des commentaires** : contenu des commentaires
- **Noms des auteurs** : noms des auteurs de commentaires

**Widgets et menus :**
- **Contenu des widgets** : contenu des widgets de texte
- **Titres des widgets** : titres des widgets
- **Éléments de menu** : éléments de navigation

**RSS :**
- **Titres RSS** : titres dans les flux RSS
- **Contenu RSS** : contenu dans les flux RSS
- **Extraits RSS** : extraits dans les flux RSS
- **Commentaires RSS** : commentaires dans les flux RSS

**API REST :**
- **Réponses de l’API REST** : réponses de l’API REST pour les articles, les pages et les fichiers attachés

**Profils des utilisateurs :**
- **Descriptions des utilisateurs** : descriptions des profils

**Fil d’Ariane (SEO) :**
- Prise en charge automatique de Yoast SEO, Rank Math et SEOPress

**SEO :**
- **Méta-descriptions** : descriptions SEO (Yoast SEO, Rank Math, SEOPress)
- **Titres SEO** : titres SEO (Yoast SEO, Rank Math, SEOPress)

**Réseaux sociaux :**
- **Open Graph** : balises Open Graph (Yoast SEO, Rank Math, SEOPress)
- **Twitter Cards** : balises Twitter Card (Yoast SEO, Rank Math, SEOPress)

**Champs personnalisés :**
- Prise en charge automatique d’ACF (Advanced Custom Fields) et de Meta Box

### Balises et blocs exclus

Sous **Afficher les options avancées**, deux champs texte laissent certains éléments intacts, en plus des zones brutes intégrées (`script`, `style`, `pre`, `code`, `textarea`) :

- **Balises exclues** : noms de balises séparés par des virgules, par exemple `h2, kbd`. C’est la même liste que celle du filtre `french_typo_excluded_tags`.
- **Blocs exclus** : noms de blocs séparés par des virgules, par exemple `core/code`. Toute la sortie de ces blocs est laissée intacte. C’est la même liste que celle du filtre `french_typo_excluded_blocks`.

Les noms invalides sont supprimés à l’enregistrement. Rien n’est exclu par défaut.

#### Exemple : table des matières de Kadence Blocks

Certains blocs ancrent un titre en comparant son texte brut, lu dans le contenu enregistré, au texte du `<h2>` rendu. Les espaces insécables rendent les deux textes différents : le titre n’obtient alors aucun `id` et le lien de la table des matières ne mène nulle part. La table des matières de Kadence Blocks fonctionne ainsi (son script côté public compare `encodeURIComponent()` des deux textes, et normalise déjà les apostrophes courbes et les tirets, mais pas les espaces insécables).

Il faut donc exclure les **titres** (`h1` à `h6`, ou le bloc `core/heading`), et non le bloc de table des matières lui-même. Pour ne laisser les titres intacts que sur les contenus qui utilisent ce bloc, ajoutez ce code :

```php
add_filter( 'french_typo_excluded_tags', function ( $tags ) {
	if ( has_block( 'kadence/tableofcontents' ) ) {
		$tags = array_merge( $tags, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) );
	}
	return $tags;
} );
```

Les titres de ces contenus perdent leurs espaces insécables, les autres les gardent. La vraie correction revient à l’autre extension, qui devrait ignorer les espaces insécables dans sa comparaison.

Pour le détail des filtres, voir [api.md](api.md#filtre-french_typo_excluded_tags).

## Comportement par défaut

Quand **aucune option n’est encore enregistrée**, `french_typo_get_options()` fusionne le tableau stocké (vide ou partiel) avec les valeurs par défaut intégrées :

- **Caractères spéciaux** (`(c)` / `(r)` / `(tm)`) : **activés**
- **Abréviations ordinales** : **activées**
- **Terminaison en exposant** (`1ʳᵉ`, `3ᵉ`) : **activée** depuis la version 1.3.0 ; pour garder des lettres ordinaires, décochez « Écrire la terminaison en lettres en exposant » et enregistrez
- **Zones de contenu** (`apply_to_*`) : **activées** pour les titres, le contenu, les extraits, les widgets, les menus, les champs personnalisés, les taxonomies, les archives, les commentaires, les flux RSS, l’API REST, les profils des utilisateurs et les fils d’Ariane
- **Espaces insécables** : **désactivées** (`narrow_space` n’est pas appliqué) tant que vous n’avez pas choisi « classiques » ou « fines » dans les réglages et enregistré (ou tant qu’un jeu d’options enregistré ne contient pas ce choix)

Après le premier clic sur **Enregistrer les modifications**, les valeurs stockées en base de données remplacent cette fusion pour toutes les clés que WordPress conserve.

**Mise à jour d’un site existant.** Un site qui n’a jamais enregistré ses réglages reçoit les valeurs par défaut à la mise à jour, terminaison en exposant comprise. C’est aussi le cas d’un site dont les réglages ont été enregistrés avant la version 1.3.0 : l’option d’exposant n’y est pas stockée, elle prend donc sa valeur par défaut (activée) jusqu’au prochain enregistrement. Une case décochée puis enregistrée reste décochée : la valeur stockée l’emporte sur la valeur par défaut.

Les options **RSS** et **API REST** exigent à la fois leur propre réglage et les réglages de contenu concernés (par exemple, les titres des flux RSS demandent **Flux RSS** et **Titres** ; le corps d’un élément RSS demande **Flux RSS** et **Contenu des articles** ; les champs REST suivent le même schéma, champ par champ).

Les titres, descriptions et chaînes sociales des extensions SEO suivent un chemin de code distinct (voir [api.md](api.md)) : ils **ne sont pas** commandés par les mêmes cases `apply_to_*` que les titres et contenus affichés sur le site.

## Exemples de configuration

### Configuration par défaut (recommandée)

- **Espaces insécables** : classiques (à choisir explicitement après l’activation ; elles ne sont pas appliquées tant que ce choix n’est pas enregistré)
- **Caractères spéciaux** : activés
- **Abréviations ordinales** : activées, avec la terminaison en exposant (décochable)
- **Toutes les zones** : activées (valeurs par défaut avant le premier enregistrement)

C’est la configuration cible habituelle une fois les réglages enregistrés ; juste après l’activation, les espaces insécables ne sont pas appliquées tant qu’elles ne sont pas configurées.

### Configuration minimale

- **Espaces insécables** : classiques
- **Caractères spéciaux** : désactivés
- **Zones** : titres et contenu seulement

Cette configuration n’applique les espaces insécables qu’aux titres et au contenu principal.

### Configuration d’un site multilingue

Si votre site contient du contenu en plusieurs langues, utilisez la section **Restriction par langue** (depuis la version 1.2.2) :

- **Désactivée** : les règles typographiques s’appliquent à tous les contenus, quelle que soit la langue (valeur par défaut, identique au comportement historique).
- **Auto** : les règles ne s’appliquent que si la locale du contenu courant commence par `fr_*` (ou vaut exactement `fr`). Ordre de détection : Polylang par contenu, WPML par contenu, langue courante de Polylang, langue courante de WPML, locale du site (`get_locale()`).
- **Personnalisée** : choisissez dans la liste les locales auxquelles limiter les règles. La liste combine les locales WordPress installées (`get_available_languages()`), les langues configurées dans Polylang ou WPML lorsqu’ils sont présents, et les locales françaises courantes (`fr_FR`, `fr_BE`, `fr_CA`, `fr_CH`, `fr_LU`).

Quand une extension multilingue est détectée et que le mode de restriction est encore **Désactivée**, un message apparaît dans l’administration, sur la page de réglages, pour suggérer ces nouvelles options. Il peut être masqué définitivement pour le site.

Le garde-fou s’exécute en tout début de `french_typo_replace()` : il couvre donc aussi les hooks de métadonnées SEO (Yoast, Rank Math, SEOPress) qui appellent la fonction directement.

### Configuration d’un site à fort volume de contenu

Pour optimiser les performances d’un site qui contient beaucoup de contenu :

- **Espaces insécables** : classiques
- **Caractères spéciaux** : activés
- **Zones** : désactivez celles que vous n’utilisez pas (par exemple les flux RSS si vous n’en avez pas)

## Enregistrer les réglages

Après avoir modifié les réglages :

1. Cliquez sur **Enregistrer les modifications**
2. Les réglages s’appliquent immédiatement à tout le contenu de votre site
3. Aucun rechargement de page n’est nécessaire

## Réinitialiser les réglages

Pour revenir aux réglages par défaut :

1. Désactivez toutes les options
2. Réactivez les options souhaitées
3. Cliquez sur **Enregistrer les modifications**

> **Remarque** : il n’existe pas de bouton « Réinitialiser » automatique. Vous devez modifier les options à la main.

## Impact des réglages

### Performances

- L’extension utilise un cache statique pour les options : modifier la configuration n’a donc pas d’impact notable sur les performances
- Désactiver des zones de contenu peut légèrement améliorer les performances si vous avez beaucoup de contenu

### Compatibilité

- Les espaces insécables classiques (U+00A0) sont compatibles avec tous les navigateurs et systèmes d’exploitation
- Les espaces fines insécables (U+202F) peuvent s’afficher de façon incorrecte selon la police utilisée
- La terminaison en exposant dépend des polices et des lecteurs d’écran (voir [Abréviations ordinales](#abréviations-ordinales))

### Contenu existant

- Les réglages s’appliquent immédiatement à tout le contenu existant
- L’extension ne modifie pas le contenu en base de données : les règles sont appliquées à la volée, à l’affichage

## Dépannage

### Les espaces insécables ne s’affichent pas

1. Vérifiez que l’option « Espaces insécables » n’est pas désactivée
2. Vérifiez que la zone de contenu concernée est activée
3. Si vous utilisez des espaces fines insécables, essayez les espaces classiques
4. Videz le cache de votre site (si vous utilisez une extension de cache)

### Les caractères spéciaux ne sont pas remplacés

1. Vérifiez que l’option « Caractères spéciaux » est activée
2. Vérifiez que la zone de contenu concernée est activée
3. Assurez-vous d’utiliser exactement `(c)` et `(r)` (avec les parenthèses)

### Certaines zones ne sont pas traitées

1. Vérifiez que la zone est activée dans les réglages
2. Pour les champs personnalisés (ACF, Meta Box), vérifiez que les extensions sont installées et activées
3. Pour les extensions SEO, vérifiez que Yoast SEO, Rank Math ou SEOPress est installé et activé

### Rare : une clé `sanitized` parasite dans les options enregistrées

D’anciennes versions de l’extension pouvaient enregistrer une entrée `sanitized` inutile dans le tableau `french_typo_options`. Cliquez une fois sur **Enregistrer les modifications** dans **Réglages > French Typo** après être passé à une version corrigée, afin que WordPress stocke un tableau d’options propre. Vous pouvez aussi supprimer la clé `sanitized` à la main dans l’option sérialisée (pour utilisateurs avancés ; faites d’abord une sauvegarde).

## Assistance

Pour obtenir plus d’aide :

- Consultez la [FAQ](faq.md) pour les questions fréquentes
- Consultez la [documentation de l’API](api.md) pour les usages avancés
- Ouvrez un [ticket sur GitHub](https://github.com/jaz-on/french-typo/issues) si vous rencontrez un problème
