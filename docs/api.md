# API publique

Ce document décrit l’API publique de l’extension French Typo, les hooks disponibles pour les développeurs et des exemples d’utilisation.

## Hook personnalisé : `french_typo_process_text`

L’extension expose un filtre WordPress qui permet d’appliquer les règles de typographie française à un contenu personnalisé.

### Description

```php
apply_filters( 'french_typo_process_text', $text );
```

Ce hook traite n’importe quel texte avec les règles de typographie française configurées dans l’extension.

### Paramètres

- **`$text`** (string) : le texte à traiter

### Valeur de retour

- **`string`** : le texte traité, avec les règles de typographie française appliquées

### Exemples d’utilisation

#### Exemple 1 : traiter un texte personnalisé

```php
// Text to process
$my_text = "Hello: how are you? It's great!";

// Apply French typography rules
$processed_text = apply_filters( 'french_typo_process_text', $my_text );

// Result: non-breaking spaces before : ? !
// (literal U+00A0 or U+202F characters, not HTML entities)
```

Depuis la 1.3.0, les espaces insécables sont insérées comme caractères littéraux (U+00A0 ou U+202F selon le réglage), et non plus comme entités HTML (`&#160;`). L’espace insécable avant la ponctuation est désactivée par défaut : elle s’active dans les réglages (espace insécable ou fine insécable). Sans elle, seuls les caractères spéciaux et les ordinaux sont traités.

#### Exemple 2 : traiter un champ personnalisé

```php
// Get a custom field
$custom_value = get_post_meta( $post_id, 'my_custom_field', true );

// Apply typography rules
$processed_value = apply_filters( 'french_typo_process_text', $custom_value );

// Display the result
echo $processed_value;
```

#### Exemple 3 : traiter un contenu dans un gabarit personnalisé

```php
// In a theme template
$custom_content = "My content: it's important!";

// Apply typography rules
$processed_content = apply_filters( 'french_typo_process_text', $custom_content );

echo '<div class="my-content">' . wp_kses_post( $processed_content ) . '</div>';
```

#### Exemple 4 : traiter plusieurs textes dans une boucle

```php
$texts = array(
    "First text: important!",
    "Second text; also important?",
    "Third text (c) with copyright"
);

foreach ( $texts as $text ) {
    $processed_text = apply_filters( 'french_typo_process_text', $text );
    echo '<p>' . esc_html( $processed_text ) . '</p>';
}
```

### Intégration avec d’autres extensions

Le hook `french_typo_process_text` peut être utilisé par d’autres extensions pour traiter leur propre contenu :

```php
// In another plugin
add_filter( 'my_plugin_content', function( $content ) {
    // Apply French typography rules
    return apply_filters( 'french_typo_process_text', $content );
}, 10, 1 );
```

## Filtre `french_typo_excluded_tags`

Balises dont French Typo laisse le contenu intact, en plus de celles à texte brut (`script`, `style`, `pre`, `code`, `textarea`). Même principe que [`no_texturize_tags`](https://developer.wordpress.org/reference/hooks/no_texturize_tags/) de WordPress. Rien n’est exclu par défaut. Le champ « Balises exclues » des options avancées alimente la même liste : le filtre reçoit les balises saisies à cet endroit et peut en ajouter.

```php
$tags = apply_filters( 'french_typo_excluded_tags', array() );
```

- **`$tags`** (string[]) : noms de balises en minuscules, par exemple `array( 'h2', 'figcaption' )`, en commençant par les balises saisies dans les réglages. Les noms sont mis en minuscules et tout ce qui n’est pas un simple nom de balise est écarté.

Le filtre s’exécute pendant le traitement du contenu (`the_content`, widgets, etc.) : une fonction de rappel peut donc utiliser des balises conditionnelles comme `has_block()` ou `is_singular()` pour limiter l’exclusion à certains contenus.

### Pourquoi il existe : les blocs de table des matières

Certains blocs ancrent un titre en comparant son texte brut, lu dans le contenu enregistré, avec le texte du `<h2>` rendu. Les espaces insécables rendent les deux différents : le titre n’a pas d’`id` et le lien de la table des matières ne mène nulle part. La table des matières de Kadence Blocks fonctionne ainsi (son script côté public compare `encodeURIComponent()` des deux textes, et normalise déjà les guillemets courbes et les tirets, mais pas les espaces insécables). Laissez les titres tranquilles sur les contenus qui utilisent ce bloc :

```php
add_filter( 'french_typo_excluded_tags', function ( $tags ) {
	if ( has_block( 'kadence/tableofcontents' ) ) {
		$tags = array_merge( $tags, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) );
	}
	return $tags;
} );
```

Les titres de ces contenus perdent leurs espaces insécables ; les autres les gardent. Le correctif le plus propre revient à l’autre extension, qui devrait ignorer les espaces insécables dans sa comparaison.

## Filtre `french_typo_excluded_blocks`

Blocs dont French Typo laisse toute la sortie intacte. Rien n’est exclu par défaut. Le champ « Blocs exclus » des options avancées alimente la même liste.

```php
$blocks = apply_filters( 'french_typo_excluded_blocks', array() );
```

- **`$blocks`** (string[]) : noms de blocs comme `core/code` ou `kadence/tableofcontents`, en commençant par les blocs saisis dans les réglages. Tout ce qui n’est pas un nom de bloc de la forme `namespace/name` est écarté.

La liste est calculée une seule fois par requête, puis lue pour chaque bloc rendu : elle ne doit donc pas dépendre de l’article courant. French Typo entoure la sortie d’un bloc exclu de deux marqueurs de commentaire HTML (`<!--french-typo-skip-->` et `<!--/french-typo-skip-->`) pendant le rendu du contenu, et les retire lorsqu’il traite le texte (`french_typo_replace()`, ou `french_typo_strip_skip_markers()` en fin de `the_content` et de `widget_block_content` quand la typographie est désactivée ou limitée par la langue pour ce contenu).

Une table des matières qui compare le texte des titres (voir plus haut) a besoin que les titres soient exclus : utilisez `core/heading` ici, ou les balises `h1` à `h6` dans le filtre ci-dessus. Exclure le bloc de table des matières lui-même ne corrige rien.

## Filtres WordPress utilisés par l’extension

L’extension s’intègre à WordPress grâce à de nombreux filtres natifs. Voici la liste complète des filtres utilisés :

### Contenu principal

- `the_title` : titres des articles et des pages
- `the_content` : contenu des articles et des pages
- `the_excerpt` : extraits

### Widgets et menus

- `widget_text` : contenu des widgets texte (ancien)
- `widget_text_content` : contenu des widgets texte (chemin moderne)
- `widget_block_content` : contenu des widgets en blocs
- `widget_title` : titres des widgets (ancien)
- `widget_text_title` : titres des widgets texte
- `widget_block_title` : titres des widgets en blocs
- `wp_nav_menu_items` : éléments des menus de navigation

Tous les hooks de widgets ci-dessus partagent le même réglage `apply_to_widgets` dans `french_typo_replace_wrapper()`.

### Taxonomies

- `term_description` : descriptions des termes
- `single_term_title` : titre d’un terme
- `single_cat_title` : titre d’une catégorie
- `single_tag_title` : titre d’une étiquette
- `single_post_type_archive_title` : titre d’une archive de type de contenu

### Archives

- `get_the_archive_title` : titre d’archive
- `get_the_archive_description` : description d’archive

### Commentaires

- `comment_text` : texte du commentaire
- `get_comment_author` : nom de l’auteur du commentaire

### RSS

- `the_title_rss` : titre dans les flux RSS (vérifie `apply_to_rss` et `apply_to_titles`)
- `the_content_feed` : contenu dans les flux RSS (vérifie `apply_to_rss` et `apply_to_content`)
- `the_excerpt_rss` : extrait dans les flux RSS (vérifie `apply_to_rss` et `apply_to_excerpts`)
- `comment_text_rss` : texte des commentaires dans les flux RSS (vérifie `apply_to_rss` et `apply_to_comments`)

**Remarque** : les fonctions RSS exigent que l’option RSS et l’option du type de contenu concerné soient toutes deux activées.

### API REST

`title.rendered`, `content.rendered` et `excerpt.rendered` sont construits par WordPress avec `the_title`, `the_content` et `the_excerpt` : les filtres ci-dessus les traitent donc déjà. Depuis la 1.3.0, il n’y a plus de second passage sur `rest_prepare_*`, et le réglage **Réponses de l’API REST** désactive ces trois filtres pour les requêtes REST (`REST_REQUEST`, via `french_typo_rest_output_is_off()`). Les champs suivent les interrupteurs de contenu habituels (`apply_to_titles`, `apply_to_content`, `apply_to_excerpts`).

### Profils utilisateurs

- `get_user_metadata` : métadonnées utilisateur (ne traite que la clé `description`, jamais dans l’administration, et c’est l’unique chemin de la biographie ; une garde par retrait puis rajout du filtre évite la récursion)

### Advanced Custom Fields (ACF)

Si ACF est installé, l’extension utilise :

- `acf/format_value/type=text` : champs texte ACF
- `acf/format_value/type=textarea` : champs zone de texte ACF
- `acf/format_value/type=wysiwyg` : champs WYSIWYG ACF

### Meta Box

Si Meta Box est installé, l’extension utilise :

- `rwmb_the_value` : valeurs Meta Box

### Yoast SEO

Si Yoast SEO est installé, l’extension utilise :

- `wpseo_breadcrumb_links` : liens du fil d’Ariane
- `wpseo_metadesc` : méta-description
- `wpseo_title` : titre SEO
- `wpseo_opengraph_title` : titre Open Graph
- `wpseo_opengraph_desc` : description Open Graph
- `wpseo_twitter_title` : titre Twitter Card
- `wpseo_twitter_description` : description Twitter Card

### Rank Math

Si Rank Math est installé, l’extension utilise :

- `rank_math/frontend/breadcrumb/items` : éléments du fil d’Ariane
- `rank_math/frontend/title` : titre SEO
- `rank_math/frontend/description` : description SEO
- `rank_math/opengraph/title` : titre Open Graph
- `rank_math/opengraph/description` : description Open Graph
- `rank_math/twitter/title` : titre Twitter Card
- `rank_math/twitter/description` : description Twitter Card

### SEOPress

Si SEOPress est installé, l’extension utilise :

- `seopress_breadcrumbs_items` : éléments du fil d’Ariane
- `seopress_titles_title` : titre SEO
- `seopress_titles_desc` : description SEO
- `seopress_social_og_title` : titre Open Graph
- `seopress_social_og_desc` : description Open Graph
- `seopress_social_twitter_title` : titre Twitter Card
- `seopress_social_twitter_desc` : description Twitter Card

**Extensions SEO (fil d’Ariane et métadonnées) :** les filtres du fil d’Ariane passent par `french_typo_breadcrumbs()`, qui respecte **`apply_to_breadcrumbs`**. Les filtres de titre, de méta-description, d’Open Graph et de Twitter listés plus haut appellent **`french_typo_replace()` directement** : ils respectent toujours vos réglages d’espace fine et de caractères spéciaux, mais ils **n’utilisent pas** `french_typo_replace_wrapper()` et ne sont donc **pas** liés à `apply_to_titles` / `apply_to_content` comme le sont `the_title` et `the_content`.

### Hooks internes des blocs exclus

- `render_block` (priorité 10) : `french_typo_render_block()` entoure la sortie des blocs exclus de marqueurs.
- `the_content` et `widget_block_content` (priorité 9999) : `french_typo_strip_skip_markers()` retire les marqueurs restants.

## Cas d’usage avancés

### Désactiver le traitement pour un contenu précis

Pour désactiver le traitement typographique sur un contenu précis, vous pouvez utiliser un filtre personnalisé :

```php
// Disable processing for a specific post
add_filter( 'french_typo_process_text', function( $text ) {
    if ( is_single( 123 ) ) { // Post ID
        return $text; // Return untreated text
    }
    return $text; // Otherwise, let the plugin process
}, 5 ); // Priority 5 to execute before the plugin (priority 10)
```

### Ajouter des règles typographiques personnalisées

Vous pouvez ajouter vos propres règles en filtrant le texte après le traitement de l’extension :

```php
// Add a custom rule
add_filter( 'french_typo_process_text', function( $text ) {
    // Replace "etc." with "etc."
    $text = str_replace( 'etc.', 'etc.', $text );
    return $text;
}, 20 ); // Priority 20 to execute after the plugin
```

### Traiter du contenu AJAX

```php
// In an AJAX request
add_action( 'wp_ajax_my_action', function() {
    $content = $_POST['content'];
    
    // Apply typography rules
    $processed_content = apply_filters( 'french_typo_process_text', $content );
    
    wp_send_json_success( array(
        'content' => $processed_content
    ) );
} );
```

## Où regarder dans le code

L’enregistrement des hooks se trouve dans `french_typo_hooks()`, la logique typographique dans `french_typo_replace()`, et le filtre public `french_typo_process_text` dans [`french-typo.php`](../french-typo.php). Préférez les noms de fonctions aux numéros de ligne, pour que la documentation reste exacte.
