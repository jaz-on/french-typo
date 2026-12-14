# Foire aux questions (FAQ)

Cette page répond aux questions les plus fréquentes sur l’extension French Typo.

## Fonctionnalités générales

### Que fait cette extension ?

L’extension French Typo applique automatiquement les règles typographiques françaises à votre contenu WordPress. Elle ajoute des espaces insécables avant les signes de ponctuation (`;`, `:`, `!`, `?`, `%`, `»`) et après les guillemets ouvrants (`«`), remplace `(c)` par `©`, `(r)` par `®` et `(tm)` par `™`, et peut normaliser les abréviations ordinales (`1ère` devient `1ʳᵉ`).

### Quels signes de ponctuation sont gérés ?

L’extension gère les signes suivants :

- `;` (point-virgule)
- `:` (deux-points)
- `!` (point d’exclamation)
- `?` (point d’interrogation)
- `%` (pourcentage)
- `«` (guillemet français ouvrant)
- `»` (guillemet français fermant)

### Quelle différence entre espace insécable classique et espace fine insécable ?

**Espace insécable classique** (U+00A0) :
- Espace standard qui empêche le retour à la ligne
- Compatible avec tous les navigateurs et systèmes d’exploitation
- Recommandée pour la plupart des sites

**Espace fine insécable** (U+202F) :
- Espace plus étroite, esthétiquement plus proche des règles typographiques françaises
- Peut s’afficher de travers selon la police, le navigateur et le système d’exploitation
- À utiliser seulement si vous avez testé son affichage sur votre site

Depuis la version 1.3.0, l’extension écrit directement ces caractères (U+00A0, U+202F, ainsi que ©, ® et ™) et non des entités HTML. Les espaces insécables déjà présentes dans votre texte, qu’elles soient saisies comme caractères ou sous forme d’entités (`&nbsp;`, `&#160;`, `&#8239;`), sont reconnues et fusionnées en une seule, selon le type choisi.

### L’extension modifie-t-elle le contenu existant dans la base de données ?

**Non**, l’extension n’applique pas les règles typographiques directement dans la base de données. Les règles sont appliquées **à la volée** à l’affichage du contenu. Cela signifie que :

- Votre contenu d’origine reste intact dans la base de données
- Les modifications ne sont visibles que sur le site public
- Vous pouvez désactiver l’extension à tout moment sans perdre de données
- Les modifications sont réversibles

### Puis-je désactiver certaines fonctionnalités ?

Oui, vous pouvez désactiver indépendamment :

- Les espaces insécables (totalement, ou en choisissant entre classique et fine)
- Les remplacements de caractères spéciaux
- Les abréviations ordinales, et leur écriture en lettres en exposant
- Chaque zone de contenu séparément (titres, contenu, widgets, menus, taxonomies, archives, commentaires, RSS, API REST, etc.)

Toutes ces options sont disponibles dans **Réglages > French Typo**.

## Ordinaux et exposants

### Que fait l’option sur les abréviations ordinales ?

Avec l’option « Normaliser les abréviations ordinales françaises », activée par défaut, `1ère` devient `1re` et `3ème` devient `3e`. Avec l’option « Écrire la terminaison en lettres en exposant », également activée par défaut depuis la version 1.3.0, la terminaison passe en lettres en exposant : `1ère` donne `1ʳᵉ`, `1er` donne `1ᵉʳ`, `3ème` donne `3ᵉ`. Les formes saisies directement sont traitées de la même façon (`1re`, `2e`, `nième`), ainsi que les pluriels (`1ers`, `3es`).

Ne sont pas touchés : `1e` (comme dans `1e5`), un nombre suivi d’un autre chiffre, d’une lettre ou d’un signe puis d’un chiffre (`5e-3`), les identifiants comme `#2e2e2e` ou `0x4e`, les ordinaux anglais (`1st`, `2nd`) et tout ce qui dépasse `999e`.

### Comment désactiver l’écriture en exposant ?

Dans **Réglages > French Typo**, section « Caractères et ordinaux », décochez « Écrire la terminaison en lettres en exposant » puis enregistrez. Les ordinaux restent normalisés (`1ère` devient `1re`), mais avec des lettres ordinaires. Pour conserver telles quelles les graphies comme `3ème`, décochez aussi « Normaliser les abréviations ordinales françaises ». Pensez à vider le cache de votre site.

### Les lettres en exposant posent-elles un problème d’accessibilité ?

Elles peuvent en poser un. Ce sont des caractères Unicode ordinaires (et non une balise `<sup>`), ce qui les rend utilisables dans les titres, les attributs HTML, les flux RSS et l’API REST. En contrepartie, certains lecteurs d’écran les lisent mal (par exemple « lettre modificative minuscule r »), certaines polices n’ont pas ces lettres et affichent un glyphe de remplacement, et une recherche de texte sur `1re` ne trouve plus `1ʳᵉ`. Si l’accessibilité de votre public est une priorité, décochez l’option d’exposant : les ordinaux restent normalisés en lettres ordinaires.

## Zones de contenu

### Quelles zones de contenu sont couvertes ?

L’extension traite automatiquement :

- **Contenu principal** : titres et contenu des articles et pages (y compris les types de contenu personnalisés), extraits
- **Taxonomies** : catégories, étiquettes et taxonomies personnalisées (titres et descriptions)
- **Archives** : titres et descriptions de toutes les pages d’archives
- **Commentaires** : texte des commentaires et noms des auteurs
- **Widgets** : contenu et titres des widgets de texte
- **Menus** : éléments de navigation
- **RSS** : flux RSS (titres, contenu, extraits, commentaires)
- **API REST** : réponses de l’API REST pour les articles, pages et médias
- **Profils d’utilisateurs** : descriptions des utilisateurs
- **Fils d’Ariane** : prise en charge de Yoast SEO, Rank Math et SEOPress
- **SEO** : méta-descriptions et titres (Yoast SEO, Rank Math, SEOPress)
- **Réseaux sociaux** : balises Open Graph et Twitter Cards (Yoast SEO, Rank Math, SEOPress)
- **Champs personnalisés** : prise en charge d’ACF (Advanced Custom Fields) et de Meta Box

La plupart de ces zones suivent les cases à cocher de **Réglages > French Typo**. **Exception :** quand Yoast SEO, Rank Math ou SEOPress est actif, leurs **titres SEO, méta-descriptions et balises sociales** passent toujours par `french_typo_replace` à l’affichage : ils ne dépendent **pas** des options « Titres » ou « Contenu » de la même façon que `the_title` / `the_content`. Les fils d’Ariane de ces extensions respectent l’option des fils d’Ariane.

### L’extension fonctionne-t-elle avec les types de contenu personnalisés ?

Oui, l’extension traite automatiquement tous les types de contenu personnalisés. Si vous activez le traitement des « Titres » et du « Contenu » dans les réglages, tous vos types de contenu personnalisés seront traités.

### L’extension fonctionne-t-elle avec les champs personnalisés ?

Oui, l’extension prend automatiquement en charge :

- **ACF (Advanced Custom Fields)** : détecté automatiquement s’il est installé
- **Meta Box** : détecté automatiquement s’il est installé

Les champs personnalisés de type texte, zone de texte et éditeur WYSIWYG sont traités automatiquement.

### L’extension fonctionne-t-elle avec les extensions SEO ?

Oui, l’extension prend automatiquement en charge :

- **Yoast SEO** : méta-descriptions, titres, Open Graph, Twitter Cards, fils d’Ariane
- **Rank Math** : méta-descriptions, titres, Open Graph, Twitter Cards, fils d’Ariane
- **SEOPress** : méta-descriptions, titres, Open Graph, Twitter Cards, fils d’Ariane

L’extension détecte automatiquement ces extensions si elles sont installées et activées.

## Compatibilité

### L’extension est-elle compatible avec mon thème ?

L’extension fonctionne avec les thèmes WordPress qui affichent leur contenu par les filtres standard de WordPress, donc indépendamment du thème utilisé. Une réserve d’affichage toutefois : un thème dont la police ne contient pas l’espace fine insécable (U+202F) ou les lettres en exposant des ordinaux peut afficher un glyphe de remplacement. En cas de doute, testez sur votre site, ou choisissez l’espace insécable classique et décochez l’option d’exposant.

### L’extension est-elle compatible avec d’autres extensions de typographie ?

L’extension peut entrer en conflit avec d’autres extensions qui modifient aussi la typographie. Si vous utilisez plusieurs extensions de typographie, testez-les ensemble pour vérifier qu’elles ne se chevauchent pas.

### Mon contenu peut-il être corrigé pendant la saisie, dans la base de données ?

Pas par French Typo, qui n’agit qu’à l’affichage. [Consistency](https://wordpress.org/plugins/consistency/) ([source](https://github.com/webaxones/consistency/)), de Loïc Antignac, corrige la typographie pendant la saisie ou le collage dans l’éditeur de blocs et enregistre le résultat. Les deux fonctionnent ensemble : French Typo conserve les espaces insécables insérées par Consistency (U+00A0) et les affiche avec l’espace que vous avez choisie, et il couvre encore ce que Consistency n’atteint pas (titres, menus, widgets, champs personnalisés, balises SEO, commentaires, flux, contenus écrits auparavant). La carte « Extension complémentaire : Consistency », dans la colonne à côté des réglages, y renvoie ; rien n’est installé automatiquement.

### Où la typographie ne s’applique-t-elle pas ?

Voir [Configuration, zones HTML brutes et code](configuration.md#zones-html-brutes-et-code) : la typographie (espaces insécables et remplacements `(c)` / `(r)` / `(tm)`) est ignorée dans `<script>`, `<style>`, les `<pre>` / `<code>` imbriqués et `<textarea>`. Le bloc **Poésie** de Gutenberg (`wp-block-verse` sur `<pre>`) reste traité, sauf si `wp-block-code` figure sur le même `<pre>`. Détails aussi dans l’[Architecture technique](architecture.md).

### L’extension modifie-t-elle le texte dans les blocs de code ou préformatés ?

Les règles d’espaces insécables et les remplacements `(c)` / `(r)` / `(tm)` ne sont **pas** appliqués dans `<pre>`, `<code>`, `<script>`, `<style>` ou `<textarea>` (y compris `<code>` imbriqué dans `<pre>`). Le bloc **Poésie** de Gutenberg (`wp-block-verse`) reste traité comme du texte normal, sauf si le même `<pre>` porte aussi la classe du bloc Code (`wp-block-code`). Les shortcodes ne sont ignorés que lorsqu’un segment entier commence par `[` ; un mélange de texte et de shortcodes dans un même segment conserve le comportement historique de l’extension.

### L’extension fonctionne-t-elle avec les constructeurs de pages ?

Oui, l’extension fonctionne avec la plupart des constructeurs de pages (Elementor, Beaver Builder, Gutenberg, etc.) car elle traite le contenu par les filtres standard de WordPress. Certains constructeurs ont toutefois leur propre système de traitement du contenu : testez sur votre site pour vérifier.

### L’extension fonctionne-t-elle avec les extensions de cache ?

Oui, l’extension fonctionne avec les extensions de cache. Le traitement étant fait à la volée à l’affichage, le contenu mis en cache contient déjà les règles typographiques appliquées.

Si vous modifiez les réglages de l’extension, pensez à vider le cache de votre site pour voir les changements immédiatement.

## Problèmes courants

### Les espaces insécables ne s’affichent pas

Vérifiez que :

1. L’option « Espaces insécables » n’est pas désactivée dans les réglages
2. La zone de contenu concernée est activée
3. Vous utilisez bien des signes de ponctuation français (`:`, `;`, `!`, `?`, etc.)
4. Si vous utilisez des espaces fines insécables, essayez les espaces classiques
5. Vous avez vidé le cache de votre site (si vous utilisez une extension de cache)

### Les caractères spéciaux ne sont pas remplacés

Vérifiez que :

1. L’option « Caractères spéciaux » est activée
2. La zone de contenu concernée est activée
3. Vous utilisez exactement `(c)`, `(r)` et `(tm)` avec des parenthèses normales (et non des caractères spéciaux)

### L’extension ralentit mon site

L’extension est optimisée pour les performances :

- Elle utilise un cache statique pour les options
- Elle ne traite que le contenu nécessaire
- Elle évite les traitements inutiles (retours anticipés)

Si vous constatez un ralentissement :

1. Désactivez les zones de contenu que vous n’utilisez pas
2. Vérifiez qu’aucune autre extension ne traite aussi le contenu
3. Utilisez une extension de cache pour améliorer les performances globales

### L’extension ne traite pas certaines zones

Vérifiez que :

1. La zone est activée dans les réglages
2. Pour les champs personnalisés (ACF, Meta Box), les extensions sont installées et activées
3. Pour les extensions SEO, Yoast SEO, Rank Math ou SEOPress est installé et activé
4. Le contenu est affiché par les filtres standard de WordPress

## Usage avancé

### Puis-je utiliser l’extension pour traiter un contenu personnalisé ?

Oui, l’extension expose un hook `french_typo_process_text` que vous pouvez utiliser dans votre code. Voir la [documentation de l’API](api.md) pour plus de détails et d’exemples.

### Puis-je désactiver l’extension pour certains contenus ?

Oui, vous pouvez utiliser des filtres WordPress personnalisés pour désactiver le traitement de certains contenus. Voir la [documentation de l’API](api.md) pour des exemples.

### Puis-je exclure certaines balises de la typographie, par exemple les titres ?

Oui : les champs « Balises exclues » et « Blocs exclus » sous Réglages > French Typo > Afficher les options avancées, ou les filtres `french_typo_excluded_tags` et `french_typo_excluded_blocks` (même idée que `no_texturize_tags` de WordPress). Rien n’est exclu par défaut.

### Les titres de ma table des matières Kadence ne mènent nulle part, que faire ?

Le bloc Table des matières de Kadence Blocks compare le texte brut d’un titre avec son texte affiché, et les espaces insécables font échouer cette comparaison : le titre n’a pas d’`id` et le lien tombe dans le vide. Excluez les titres (`h1` à `h6`) de la typographie, et non le bloc de table des matières lui-même. La marche à suivre est décrite dans la page [Configuration](configuration.md#balises-et-blocs-exclus), section sur les balises et blocs exclus.

### L’extension respecte-t-elle le HTML et les shortcodes ?

Oui, l’extension est conçue pour ne pas casser le HTML ni les shortcodes. Elle ne traite que le texte situé en dehors des balises HTML et des shortcodes.

## Assistance et contribution

### Où signaler un bug ?

Vous pouvez créer une [issue sur GitHub](https://github.com/jaz-on/french-typo/issues) pour signaler un bug ou suggérer une amélioration.

### Puis-je contribuer au projet ?

Oui ! Les contributions sont les bienvenues. Voir le [guide de développement](development.md) pour plus d’informations.

### Où obtenir de l’aide supplémentaire ?

- Consultez la [documentation complète](../README.md)
- Consultez le [guide de configuration](configuration.md)
- Créez une [issue sur GitHub](https://github.com/jaz-on/french-typo/issues)
