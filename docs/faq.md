# Foire aux questions (FAQ)

Cette page répond aux questions les plus fréquentes sur l’extension French Typo.

## Fonctionnalités générales

### Que fait cette extension ?

Elle applique les règles typographiques françaises à l’affichage de votre contenu : espaces insécables avant `; : ! ? %` et dans les guillemets « », `(c)` `(r)` `(tm)` remplacés par © ® ™, ordinaux normalisés (`1ère` devient `1ʳᵉ`). Chaque règle est illustrée dans [Règles appliquées](regles.md).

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

Oui, chaque règle et chaque zone de contenu se désactive séparément dans **Réglages > French Typo** : voir [Configuration](configuration.md).

### Que deviennent mes réglages si je supprime l’extension ?

La suppression depuis l’écran des extensions efface ses options (multisite compris). Votre contenu n’est jamais modifié.

## Ordinaux et exposants

### Comment désactiver l’écriture en exposant ?

Dans **Réglages > French Typo**, section « Caractères et ordinaux », décochez « Écrire la terminaison en lettres en exposant » et enregistrez. Les ordinaux restent normalisés (`1ère` devient `1re`) avec des lettres ordinaires. Pour conserver `3ème` tel quel, décochez aussi « Normaliser les abréviations ordinales françaises ». Videz ensuite le cache du site.

### Les lettres en exposant posent-elles un problème d’accessibilité ?

Elles peuvent en poser un : certains lecteurs d’écran les lisent mal, certaines polices les remplacent par un glyphe de secours, et une recherche sur `1re` ne trouve plus `1ʳᵉ`. Le détail est dans [Règles appliquées](regles.md#ordinaux). Si ces limites comptent pour votre public, décochez l’exposant.

## Zones de contenu

### Quelles zones de contenu sont couvertes ?

Titres, contenu et extraits (y compris les types de contenu personnalisés), taxonomies, archives, commentaires, widgets, menus, flux RSS, API REST, profils, fils d’Ariane et champs personnalisés (ACF, Meta Box), ainsi que les méta-descriptions, titres et balises sociales de Yoast SEO, Rank Math et SEOPress. Ces extensions sont détectées automatiquement. Les cases et leurs particularités sont dans [Configuration](configuration.md#zones-de-contenu).

## Compatibilité

### L’extension est-elle compatible avec mon thème ?

L’extension fonctionne avec les thèmes WordPress qui affichent leur contenu par les filtres standard de WordPress, donc indépendamment du thème utilisé. Une réserve d’affichage toutefois : un thème dont la police ne contient pas l’espace fine insécable (U+202F) ou les lettres en exposant des ordinaux peut afficher un glyphe de remplacement. En cas de doute, testez sur votre site, ou choisissez l’espace insécable classique et décochez l’option d’exposant.

### L’extension est-elle compatible avec d’autres extensions de typographie ?

L’extension peut entrer en conflit avec d’autres extensions qui modifient aussi la typographie. Si vous utilisez plusieurs extensions de typographie, testez-les ensemble pour vérifier qu’elles ne se chevauchent pas.

### Mon contenu peut-il être corrigé pendant la saisie, dans la base de données ?

Pas par French Typo, qui n’agit qu’à l’affichage. [Consistency](https://wordpress.org/plugins/consistency/) ([source](https://github.com/webaxones/consistency/)), de Loïc Antignac, corrige la typographie pendant la saisie ou le collage dans l’éditeur de blocs et enregistre le résultat. Les deux fonctionnent ensemble : French Typo conserve les espaces insécables insérées par Consistency (U+00A0) et les affiche avec l’espace que vous avez choisie, et il couvre encore ce que Consistency n’atteint pas (titres, menus, widgets, champs personnalisés, balises SEO, commentaires, flux, contenus écrits auparavant). La carte « Extension complémentaire : Consistency », dans la colonne à côté des réglages, y renvoie ; rien n’est installé automatiquement.

### Puis-je limiter les règles aux contenus en français ?

Oui, avec la restriction par langue : voir [Configuration](configuration.md#restriction-par-langue).

### Mon thème ou mon éditeur insère déjà des espaces insécables, y aura-t-il des doublons ?

Non. Toutes les variantes (`&nbsp;`, `&#160;`, `&#xA0;`, `&#8239;`, `&#x202F;` et les caractères U+00A0 et U+202F eux-mêmes) sont reconnues et fusionnées en un seul caractère, celui choisi dans les réglages.

### Où la typographie ne s’applique-t-elle pas ?

Dans `<script>`, `<style>`, `<pre>` et `<code>` imbriqués, `<textarea>`, ainsi que dans les URL, les adresses e-mail et les attributs HTML. Le bloc Poésie de Gutenberg reste traité, sauf si `wp-block-code` figure sur le même `<pre>`. Voir [Règles appliquées](regles.md#ce-qui-est-laissé-intact) et [Configuration](configuration.md#espaces-insécables). Vous pouvez aussi exclure des balises ou des blocs : voir plus bas.

### L’extension fonctionne-t-elle avec les constructeurs de pages ?

Oui, l’extension fonctionne avec la plupart des constructeurs de pages (Elementor, Beaver Builder, Gutenberg, etc.) car elle traite le contenu par les filtres standard de WordPress. Certains constructeurs ont toutefois leur propre système de traitement du contenu : testez sur votre site pour vérifier.

### L’extension fonctionne-t-elle avec les extensions de cache ?

Oui, l’extension fonctionne avec les extensions de cache. Le traitement étant fait à la volée à l’affichage, le contenu mis en cache contient déjà les règles typographiques appliquées.

Si vous modifiez les réglages de l’extension, pensez à vider le cache de votre site pour voir les changements immédiatement.

## Problèmes courants

### Les espaces insécables ne s’affichent pas

Vérifiez que l’option « Espaces insécables » n’est pas désactivée (c’est le cas juste après l’installation), que la zone de contenu concernée est activée, et que vous avez vidé le cache du site. Avec les espaces fines, essayez les classiques.

### Les caractères spéciaux ne sont pas remplacés

Vérifiez que l’option « Caractères spéciaux » et la zone concernée sont activées, et que le texte contient exactement `(c)`, `(r)` ou `(tm)` avec des parenthèses ordinaires.

### L’extension ralentit mon site

Elle met ses options en cache et ne traite que le nécessaire, l’impact est donc faible. Si vous constatez un ralentissement, désactivez les zones inutilisées et vérifiez qu’aucune autre extension ne traite aussi le contenu.

### L’extension ne traite pas certaines zones

Vérifiez que la zone est activée, que ACF, Meta Box ou l’extension SEO concernée est installée et activée, et que le thème affiche le contenu par les filtres standard de WordPress.

## Usage avancé

### Puis-je l’utiliser sur un contenu personnalisé, ou la désactiver pour certains contenus ?

Oui : le filtre `french_typo_process_text` traite n’importe quel texte, et les filtres d’exclusion limitent son action. Voir [API](api.md).

### Puis-je exclure certaines balises de la typographie, par exemple les titres ?

Oui : les champs « Balises exclues » et « Blocs exclus » sous Réglages > French Typo > Afficher les options avancées, ou les filtres `french_typo_excluded_tags` et `french_typo_excluded_blocks` (même idée que `no_texturize_tags` de WordPress). Rien n’est exclu par défaut.

### Les titres de ma table des matières Kadence ne mènent nulle part, que faire ?

Excluez les titres de la typographie, pas le bloc de table des matières : les espaces insécables font échouer la comparaison que fait ce bloc. L’explication et le code à copier sont dans [Configuration](configuration.md#exemple-avec-la-table-des-matières-de-kadence-blocks).

### L’extension respecte-t-elle le HTML et les shortcodes ?

Oui, l’extension est conçue pour ne pas casser le HTML ni les shortcodes. Elle ne traite que le texte situé en dehors des balises HTML et des shortcodes.

## Assistance et contribution

### Où signaler un bug ou obtenir de l’aide ?

Dans les [issues GitHub](https://github.com/jaz-on/french-typo/issues) ou sur le [forum de l’extension](https://wordpress.org/support/plugin/french-typo/). Les contributions sont les bienvenues : voir [Développement](dev/development.md).
