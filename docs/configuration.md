# Guide de configuration

Les réglages se trouvent dans **Réglages > French Typo** (ou via le lien **Réglages** de la liste des extensions). Les règles elles-mêmes, avec leurs exemples, sont décrites dans [Règles appliquées](regles.md) : cette page ne traite que des réglages.

## Espaces insécables

Trois choix : **désactivées**, **classiques** (U+00A0, celle que HTML note `&nbsp;`) ou **fines** (U+202F, plus fidèle à la typographie mais absente de certaines polices). Les classiques conviennent à la plupart des sites ; testez l’affichage avant de choisir les fines.

L’extension écrit les caractères eux-mêmes et non des entités HTML (depuis la 1.3.0), pour que les titres restent valides dans le JSON-LD et dans les liens passés par `rawurlencode()`.

Rien n’est inséré dans le balisage brut : `<script>`, `<style>`, `<pre>` et `<code>` imbriqués, `<textarea>`. Cela vaut aussi pour les caractères spéciaux et les ordinaux. Le bloc Vers de Gutenberg (`wp-block-verse` sur un `<pre>`) reste typographié, sauf si `wp-block-code` figure sur le même `<pre>`.

## Caractères spéciaux

Une case : remplace `(c)`, `(r)` et `(tm)` par ©, ® et ™.

## Abréviations ordinales

Deux cases, **toutes deux cochées par défaut** : « Normaliser les abréviations ordinales françaises » (`1ère` devient `1re`) et, depuis la 1.3.0, « Écrire la terminaison en lettres en exposant » (`1ère` devient `1ʳᵉ`). Le détail des formes traitées, de celles qui sont laissées intactes et des limites de l’exposant (lecteurs d’écran, polices, recherche) est dans [Règles appliquées](regles.md#ordinaux).

- Pour des lettres ordinaires : décochez l’exposant et enregistrez.
- Pour conserver telles quelles les graphies comme `3ème` : décochez aussi la normalisation.

## Zones de contenu

Chaque zone s’active séparément. Sous **Articles et pages**, seuls les titres et le contenu principal sont commandés ; tout le reste (extraits, taxonomies, archives, commentaires, widgets, menus, flux RSS, API REST, profils, fils d’Ariane, champs personnalisés) est dans les **options avancées**. Tous les types de contenu personnalisés suivent les cases « Titres » et « Contenu ».

- **RSS et API REST** : il faut à la fois la case de la zone et celle du contenu concerné. Les titres d’un flux demandent par exemple « Flux RSS » et « Titres ».
- **Extensions prises en charge** : ACF et Meta Box (champs personnalisés), Yoast SEO, Rank Math et SEOPress (méta-descriptions, titres, Open Graph, Twitter Cards, fils d’Ariane). Elles sont détectées automatiquement.
- **Titres et balises sociales SEO** : ils passent toujours par `french_typo_replace()` quand l’extension SEO est active, sans dépendre des cases « Titres » ou « Contenu ». Seuls les fils d’Ariane suivent leur case.

## Balises et blocs exclus

Sous **Afficher les options avancées**, deux champs texte laissent certains éléments intacts, en plus des zones brutes intégrées :

- **Balises exclues** : noms séparés par des virgules, par exemple `h2, kbd`. Même liste que le filtre `french_typo_excluded_tags`.
- **Blocs exclus** : noms de blocs séparés par des virgules, par exemple `core/code`. Toute la sortie de ces blocs est laissée intacte. Même liste que le filtre `french_typo_excluded_blocks`.

Les noms invalides sont supprimés à l’enregistrement. Rien n’est exclu par défaut. Les filtres sont décrits dans [API](api.md#filtre-french_typo_excluded_tags).

### Exemple avec la table des matières de Kadence Blocks

Certains blocs ancrent un titre en comparant son texte brut, lu dans le contenu enregistré, au texte du `<h2>` rendu. Les espaces insécables rendent les deux textes différents : le titre n’obtient aucun `id` et le lien de la table des matières ne mène nulle part. C’est le cas de Kadence Blocks, dont le script compare `encodeURIComponent()` des deux textes et normalise déjà les apostrophes courbes et les tirets, mais pas les espaces insécables.

Il faut exclure les **titres** (`h1` à `h6`, ou le bloc `core/heading`), et non le bloc de table des matières. Pour ne les laisser intacts que sur les contenus qui l’utilisent :

```php
add_filter( 'french_typo_excluded_tags', function ( $tags ) {
	if ( has_block( 'kadence/tableofcontents' ) ) {
		$tags = array_merge( $tags, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) );
	}
	return $tags;
} );
```

Ces contenus perdent leurs espaces insécables dans les titres, les autres les gardent. La vraie correction revient à l’autre extension, qui devrait ignorer les espaces insécables dans sa comparaison.

## Restriction par langue

Pour un site en plusieurs langues (depuis la 1.2.2) :

- **Désactivée** (défaut hors des sites en français) : les règles s’appliquent à tous les contenus.
- **Auto** (défaut d’un site en français) : les règles ne s’appliquent que si la locale du contenu commence par `fr_` (ou vaut `fr`). Ordre de détection : Polylang par contenu, WPML par contenu, langue courante de Polylang, langue courante de WPML, `get_locale()`.
- **Personnalisée** : vous choisissez les locales. La liste combine les locales WordPress installées, celles de Polylang ou WPML s’ils sont présents, et `fr_FR`, `fr_BE`, `fr_CA`, `fr_CH`, `fr_LU`.

Le contrôle s’exécute au début de `french_typo_replace()` : il couvre aussi les métadonnées SEO. Quand une extension multilingue est détectée et que le mode reste « Désactivée », un message de la page de réglages le suggère ; il peut être masqué définitivement.

## Valeurs par défaut et mise à jour

Tant qu’aucune option n’est enregistrée, `french_typo_get_options()` fusionne le tableau stocké avec les valeurs par défaut :

- caractères spéciaux, ordinaux, exposant et toutes les zones de contenu : **activés** ;
- espaces insécables : **classiques** (U+00A0) ;
- restriction par langue : **Auto** quand la langue du site est le français, **Désactivée** sinon.

Après le premier enregistrement, les valeurs stockées l’emportent pour chaque clé présente. Un site dont les réglages datent d’avant la 1.3.0 n’a pas la clé de l’exposant ni, selon son ancienneté, celles des espaces insécables ou de la restriction par langue : ces réglages prennent leur valeur par défaut jusqu’au prochain enregistrement. Une case décochée puis enregistrée reste décochée.

Il n’y a pas de bouton de réinitialisation : pour revenir aux valeurs par défaut, cochez de nouveau les options à la main.

## Effets sur le site

- Les réglages s’appliquent immédiatement à tout le contenu existant, sans rechargement : l’extension n’écrit rien en base, les règles sont appliquées à l’affichage. Videz le cache de votre site pour voir le changement.
- Les options sont lues une seule fois par requête (cache statique) : la configuration n’a pas d’impact notable sur les performances. Désactiver les zones inutilisées l’allège un peu.

## Dépannage

Les questions courantes (espaces qui ne s’affichent pas, caractères non remplacés, zone non traitée, lenteur) sont traitées dans la [FAQ](faq.md#problèmes-courants).

Une clé `sanitized` parasite peut subsister dans l’option `french_typo_options` d’une très ancienne version : enregistrez une fois les réglages pour que WordPress stocke un tableau propre.

Pour le reste, ouvrez un [ticket sur GitHub](https://github.com/jaz-on/french-typo/issues).
