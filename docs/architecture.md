# Architecture technique

Ce document décrit l’architecture technique de l’extension French Typo : sa structure, son fonctionnement interne et ses choix de conception.

## Structure de l’extension

L’extension French Typo compte deux fichiers PHP et aucun autoloader. Le moteur typographique vit dans [`french-typo.php`](../french-typo.php). L’administration (page de réglages, notices, liens de la liste des extensions) vit dans [`includes/admin.php`](../includes/admin.php), chargé par `french_typo_hooks()` avec `require_once` uniquement dans l’administration : une requête côté public ne le lit jamais. Les styles de l’administration sont chargés depuis [`admin.css`](../admin.css) sur l’écran de réglages (`settings_page_french-typo`).

### Responsabilités des fichiers

- **`french-typo.php`**
  - En-tête de l’extension et constantes (`FRENCH_TYPO_VERSION`, `FRENCH_TYPO_FILE`)
  - `french_typo_hooks()` : enregistre les filtres WordPress et, dans l’administration, charge `includes/admin.php` et enregistre ses hooks
  - Options et mémoire par requête : `french_typo_get_options()`, `french_typo_cache_store()`
  - Traitement : `french_typo_replace()`, `french_typo_replace_wrapper()`, fonctions auxiliaires RSS, REST, fil d’Ariane et métadonnées utilisateur
  - Fonctions auxiliaires de balisage (v1.2.0) : `french_typo_markup_*`, des bornes sensibles à la pile pour le texte brut dans le HTML
  - Exclusions (v1.3.0) : `french_typo_get_excluded_tags()`, `french_typo_get_excluded_blocks()`, `french_typo_render_block()`, `french_typo_strip_skip_markers()`
- **`includes/admin.php`** (administration seulement)
  - Page de réglages et ses panneaux, `french_typo_options_validate()`, onglets d’aide contextuelle
  - Notice sur les extensions multilingues, entrée de menu, ressources, liens d’action de l’extension

### Organisation du code (par fonction)

1. **Amorçage** : `french_typo_hooks` (attachée à `init`). Pas de `load_plugin_textdomain()` : WordPress.org charge les traductions depuis WP 4.6.
2. **Options** : `french_typo_get_options()` fusionne les valeurs enregistrées avec les valeurs par défaut via `wp_parse_args()` et convertit le réglage d’espace insécable en caractère littéral (U+00A0 ou U+202F) ou en `false`. Les options booléennes incluent les caractères spéciaux, les abréviations ordinales facultatives (`ordinal_abbreviations`, activée par défaut), leur écriture en lettres supérieures (`ordinal_superscript`, activée par défaut depuis la 1.3.0) et les différents interrupteurs `apply_to_*`. Deux champs texte, `excluded_tags` et `excluded_blocks`, portent les exclusions. Les options traitées sont gardées dans la mémoire par requête (voir « Mise en cache »).
3. **Filtrage** : `french_typo_replace_wrapper()` associe `current_filter()` à une option `apply_to_*` et n’appelle `french_typo_replace()` que si elle est activée. Le RSS, le REST, le fil d’Ariane, les métadonnées utilisateur et les champs personnalisés passent par de petites fonctions dédiées avec des vérifications explicites.
4. **Typographie centrale** : `french_typo_replace()` applique le remplacement des caractères spéciaux, les abréviations ordinales françaises facultatives (`french_typo_apply_ordinal_abbreviations()`, dans les segments de prose seulement) et/ou les règles d’espace fine (ces trois étapes sont partagées par les branches HTML et texte brut via `french_typo_apply_rules()`), avec une mise en cache en mémoire facultative pour les textes assez longs ; les clés de cache incluent le mode d’espace fine actif, l’interrupteur des caractères spéciaux, le réglage des ordinaux, le mode de restriction par langue et les balises exclues, de sorte que le résultat ne devienne jamais périmé après un changement de réglage.
5. **Administration** : enregistrement via l’API des réglages, validation et affichage par `french_typo_admin_options()`.

## Flux de traitement du texte

### `french_typo_replace()`

C’est la fonction centrale. Dans l’ordre :

1. **Gardes** : ignorer les valeurs qui ne sont pas des chaînes et les chaînes très courtes.
2. **Langue** : si la restriction par langue exclut la locale résolue, rendre le texte inchangé (voir plus bas).
3. **Options** : lire les options traitées (voir la mise en cache plus bas). Si l’espace fine, le remplacement des caractères spéciaux et les abréviations ordinales sont tous désactivés, rendre le texte inchangé.
4. **Mise en cache** : pour les textes plus longs, un petit cache statique au niveau de la requête, rangé dans `french_typo_cache_store()`, peut court-circuiter un travail répété ; les clés tiennent compte des réglages typographiques.
5. **Normalisation des espaces insécables** : seulement à l’intérieur des segments de texte (jamais dans les zones brutes ni les attributs de balises) et seulement à côté de la ponctuation visée : une suite d’espaces collée à `? ! : ; % »` (ou suivant `«`), qu’il s’agisse d’espaces ASCII ou horizontales, de U+00A0 / U+202F littéraux ou d’entités d’espace insécable (`&nbsp;`, `&#160;`, `&#8239;` avec zéros de remplissage facultatifs, hexadécimal en minuscules ou en majuscules), est remplacée par un unique marqueur dédié. Les entités d’espace insécable sont protégées sous leur propre forme de substitut (`FT_NBS_n`) pour que les expressions régulières de ponctuation puissent les traiter comme des espaces ; toute autre espace insécable (prix, séparateurs de milliers, espaceurs `&nbsp;`) est laissée telle qu’écrite. À la fin du traitement, le marqueur (ou une suite de marqueurs) est restauré en l’unique `$nbs` configuré, c’est-à-dire le caractère littéral U+00A0 ou U+202F (et non une entité HTML depuis la 1.3.0), ce qui rend les appels répétés idempotents (par exemple le `widget_text` puis le `the_content` d’Elementor). Les sauts de ligne ne sont jamais absorbés, et les émoticônes (`:)`), `::` et `:\` sont laissés tels quels.
6. **Texte brut ou balisage** : si la chaîne contient `<` ou `[`, les segments viennent de `wp_html_split()`. La typographie ne s’exécute que sur les segments de texte, pas sur les jetons de balises. Les segments de type shortcode commençant par `[` sont ignorés.
7. **Balisage brut** : dans le HTML, les zones `script`, `style`, `pre`, `code` et `textarea`, ainsi que toute balise du réglage « Balises exclues » ou du filtre `french_typo_excluded_tags` (vide par défaut), et la sortie des blocs du réglage « Blocs exclus » ou du filtre `french_typo_excluded_blocks` (entourée de deux marqueurs de commentaire par `french_typo_render_block()`), sont suivies avec une pile, de sorte que les littéraux et le CSS/JS intégrés ne soient pas altérés. Le bloc Vers de Gutenberg (`wp-block-verse` sur un `pre` sans `wp-block-code`) est traité comme de la prose normale. Les commentaires HTML sont ignorés par la pile, une balise fermante ferme aussi les balises brutes restées ouvertes à l’intérieur, et une balise brute jamais fermée est ignorée (second passage) afin qu’elle ne réduise pas au silence le reste du texte. Les shortcodes (y compris à crochets imbriqués) sont protégés par des substituts sans caractère de mot, de sorte qu’un texte commençant par `[` est traité. Détails : [CHANGELOG.md](../CHANGELOG.md) (v1.2.0).

Quand il n’y a aucun signal de HTML ou de shortcode, le traitement emprunte un chemin plus simple avec les mêmes règles de ponctuation.

### Hooks WordPress

`french_typo_hooks()` enregistre tous les filtres de contenu.

**Enveloppe (`french_typo_replace_wrapper`)** : associe chaque nom de hook à un unique réglage `apply_to_*` au moyen d’un tableau statique, charge les options une fois par chemin d’appel et délègue à `french_typo_replace()` lorsque le réglage est activé. Pour les filtres de niveau article (`the_title`, `the_content`, `the_excerpt`), elle rend aussi le texte inchangé lors d’une requête REST quand le réglage « Réponses de l’API REST » est désactivé.

**Contenu principal :** `the_title`, `the_content`, `the_excerpt`

**Widgets et menus :** `widget_text`, `widget_text_content`, `widget_block_content`, `widget_title`, `widget_text_title`, `widget_block_title`, `wp_nav_menu_items`

**Taxonomies :** `term_description`, `single_term_title`, `single_cat_title`, `single_tag_title`, `single_post_type_archive_title`

**Archives :** `get_the_archive_title`, `get_the_archive_description`

**Commentaires :** `comment_text`, `get_comment_author`

**RSS :** `the_title_rss`, `the_content_feed`, `the_excerpt_rss`, `comment_text_rss` (chacun vérifie `apply_to_rss` plus l’interrupteur de contenu concerné)

**API REST :** pas de hook dédié depuis la 1.3.0 ; `title.rendered`, `content.rendered` et `excerpt.rendered` viennent de `the_title`, `the_content` et `the_excerpt`, qui restent silencieux pendant les requêtes REST quand le réglage est désactivé (`french_typo_rest_output_is_off()`)

**Profils utilisateurs :** `get_user_metadata` (description seulement, jamais dans l’administration ; voir `french_typo_user_meta()`)

**Fils d’Ariane (si une extension SEO est présente) :** `wpseo_breadcrumb_links`, `rank_math/frontend/breadcrumb/items`, `seopress_breadcrumbs_items`, conditionnés par `apply_to_breadcrumbs`.

**Titre SEO, description, Open Graph, Twitter (si l’extension est présente) :** les filtres de Yoast, Rank Math et SEOPress appellent `french_typo_replace` **directement** (pas l’enveloppe), de sorte qu’ils ne sont **pas** liés aux interrupteurs « Titres / Contenu ». Voir [api.md](api.md).

**Blocs exclus (1.3.0) :** `render_block` (`french_typo_render_block()`) entoure la sortie des blocs exclus de marqueurs, et `french_typo_strip_skip_markers()` (priorité 9999 sur `the_content` et `widget_block_content`) retire ceux qui restent.

**Intégration personnalisée :** `french_typo_process_text` → `french_typo_replace`.

### Intégrations tierces

- **ACF** : `function_exists( 'get_field' )`, `acf/format_value` pour `text`, `textarea`, `wysiwyg` via `french_typo_replace_custom_field`.
- **Meta Box** : `function_exists( 'rwmb_get_value' )`, `rwmb_the_value`.
- **Yoast / Rank Math / SEOPress** : constantes `WPSEO_VERSION`, `RANK_MATH_VERSION`, `SEOPRESS_VERSION`, fils d’Ariane plus filtres de métadonnées et de réseaux sociaux comme ci-dessus.

## Mise en cache

- **`french_typo_cache_store()`** : la mémoire par requête de l’extension, un tableau statique renvoyé par référence. Clés utilisées : `options` et `options_raw` (réglages traités et valeur enregistrée dont ils viennent), `blocks` (blocs exclus), `replace` (résultats de `french_typo_replace()`) et `hash_algo`. Elle peut être vidée avec `french_typo_cache_store( true )`.
- **`french_typo_get_options()`** : une seule copie statique des options fusionnées et normalisées par requête HTTP. La valeur enregistrée est relue à chaque appel (`get_option()` est déjà mis en cache par WordPress) et la copie traitée n’est réutilisée que tant que l’option enregistrée est identique à celle dont elle provient ; l’enregistrement des réglages, un changement de site en multisite ou tout autre changement prend donc effet immédiatement.
- **`french_typo_replace()`** : petit cache statique facultatif pour les textes longs (de 100 octets à 64 Kio, 50 entrées au plus) ; les clés incluent les réglages qui influent sur la sortie, de sorte que les résultats restent cohérents après un changement d’option.

Aucune « version des options » séparée ni aucun hook d’invalidation n’est utilisé.

## Garde de restriction par langue (depuis la 1.2.2)

`french_typo_replace()` accepte un second paramètre facultatif `$post_id` et s’interrompt dès le début de la fonction lorsque le mode **Restriction par langue** actif (`off` / `auto_fr` / `custom`) exclut la locale résolue. La détection repose sur trois fonctions auxiliaires pures :

- `french_typo_get_known_locales()` : locales proposées à l’administrateur dans l’interface du mode « Personnalisé » (union de `get_available_languages()`, de `pll_languages_list()` de Polylang, de `wpml_active_languages` de WPML et des locales françaises courantes).
- `french_typo_get_current_locale( $post_id )` : chaîne de priorité : Polylang par article → WPML par article → langue courante de Polylang → langue courante de WPML → `get_locale()`. Le repli sur la locale du site n’est pas mémorisé par l’extension (WordPress mémorise déjà `get_locale()` et il suit `switch_to_locale()`), et les résultats par article ne le sont pas non plus, car des articles différents d’une même requête peuvent avoir des locales différentes (points d’accès REST de liste, RSS).
- `french_typo_locale_is_allowed( $locale, $options )` : fonction de décision pure.

L’enveloppe (`french_typo_replace_wrapper()`) ne résout `get_the_ID()` que pour les filtres de niveau article (`the_title`, `the_content`, `the_excerpt`) et le passe en second argument. Les autres filtres (widgets, menus, taxonomies, RSS, REST) appellent `french_typo_replace()` avec `$post_id = null`, laissant la fonction auxiliaire se rabattre sur les signaux au niveau de la requête.

## Choix de conception

### Deux fichiers, coupés à la frontière de l’administration

Le moteur et l’interface d’administration sont deux responsabilités distinctes : modifier une expression régulière de ponctuation ne doit pas obliger à faire défiler plus de 800 lignes de balisage de réglages. Le découpage s’arrête là volontairement (pas d’autoloader, pas d’autres sous-fichiers), et le fichier d’administration n’est chargé que lorsque `is_admin()` est vrai. Une requête côté public n’en paie rien.

### Caches statiques en requête

Évite de fusionner à répétition les options et de refaire des transformations coûteuses sur des chaînes longues en double, sans dépendance à un cache externe.

### Gestion du HTML : découpage + pile, pas un DOM complet

`wp_html_split()` garde stables les bornes des balises ; une pile suit les conteneurs bruts (`script`, `style`, `pre`, `code`, `textarea`, plus les balises exclues) afin que la typographie n’abîme pas le code ni les extraits SVG/CSS. Les expressions régulières seules ne suffisent pas pour des zones imbriquées ; la pile y répond sans introduire d’analyseur DOM.

## Zones de contenu traitées (vue d’ensemble)

Articles, pages et types de contenu personnalisés, taxonomies, archives, commentaires, widgets (classiques et en blocs), menus, RSS, REST, biographies d’utilisateurs, fils d’Ariane (facultatif), ACF et Meta Box, et sorties des extensions SEO là où des hooks sont enregistrés. La plupart des zones respectent leurs cases `apply_to_*` ; les chaînes de titre, de description et de réseaux sociaux de Yoast, Rank Math et SEOPress font exception (voir [api.md](api.md)).

## Où regarder dans le code

Utilisez `french_typo_hooks()`, `french_typo_replace()` et `french_typo_get_options()` dans [`french-typo.php`](../french-typo.php) comme points d’entrée principaux ; évitez de citer des numéros de ligne dans la documentation, car ils dérivent.
