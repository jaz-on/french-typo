# French Typo

![French Typo : la typographie française, appliquée automatiquement](.wordpress-org/banner-1544x500-fr_FR.png)

[![Version sur WordPress.org](https://img.shields.io/wordpress/plugin/v/french-typo)](https://wordpress.org/plugins/french-typo/)
[![Installations actives](https://img.shields.io/wordpress/plugin/installs/french-typo)](https://wordpress.org/plugins/french-typo/)
[![Licence GPLv2 ou ultérieure](https://img.shields.io/badge/licence-GPLv2%2B-blue)](https://www.gnu.org/licenses/gpl-2.0.html)
[![Essayer dans WordPress Playground](https://img.shields.io/badge/Playground-essayer-3858e9?logo=wordpress)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/jaz-on/french-typo/main/.wordpress-org/blueprints/blueprint.json)

[English below](#english).

French Typo applique les règles typographiques françaises **à l’affichage** de votre contenu. Votre texte reste exactement tel que vous l’avez écrit dans l’éditeur, seul le rendu visible est enrichi.

```text
Avant : Résultat : une 1ère place 100 % méritée !
Après : Résultat : une 1ʳᵉ place 100 % méritée !
        (espaces insécables avant : % !, 1ère devient 1re en exposant)
```

👉 Envie d’essayer French Typo ? [Lancez le Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/jaz-on/french-typo/main/.wordpress-org/blueprints/blueprint.json)

## Ce que fait l’extension

- Ajoute des espaces insécables avant `: ; ! ? %` et à l’intérieur des guillemets `« »`
- Remplace `(c)` par `©`, `(r)` par `®`, `(tm)` / `(TM)` par `™`
- Normalise les ordinaux français : `1ère` → `1re`, `3ème` → `3e`, `n-ième` → `nième`, avec la terminaison en exposant par défaut (`1ʳᵉ`, `3ᵉ`), à décocher dans les réglages
- S’applique aux articles, pages, widgets, menus, commentaires, flux RSS, API REST, champs ACF / Meta Box et au SEO (Yoast, Rank Math, SEOPress)
- Sur un site multilingue, peut ne traiter que les contenus français (Polylang et WPML détectés automatiquement)

## Ce qu’elle ne fait pas

- Toucher au HTML brut, au code, aux scripts, aux styles ni aux `<textarea>`
- Modifier le contenu en base : désactivez l’extension et votre contenu revient à l’identique

## Installation

1. Installez l’extension depuis le menu Extensions de WordPress, ou téléchargez-la et décompressez-la dans `/wp-content/plugins/french-typo`.
2. Activez-la.
3. Réglez-la dans **Réglages > French Typo**.

Compatible avec Git Updater pour les mises à jour depuis GitHub.

## Questions fréquentes

**L’extension modifie-t-elle mon contenu ?**

Non. Le texte enregistré en base n’est jamais altéré : French Typo intercepte la sortie juste avant l’affichage.

**Espaces insécables normales ou fines ?**

Normales (U+00A0) : compatibilité maximale. Fines (U+202F) : plus juste typographiquement avant `: ; ! ?`, mais certaines polices anciennes les affichent mal. Testez avant d’activer.

**L’exposant de `1ʳᵉ` pose-t-il un problème ?**

Il est activé par défaut et se décoche dans **Réglages > French Typo**. Ce sont des lettres Unicode, pas une balise `<sup>` : elles fonctionnent dans les titres et les flux, mais certains lecteurs d’écran et certaines polices les gèrent mal, et une recherche de `1re` ne les trouve plus.

**Un bloc ne fonctionne plus avec les espaces insécables (Sommaire de Kadence Blocks, par exemple).**

Excluez les titres avec le champ « Balises exclues » (réglages avancés) ou avec le filtre `french_typo_excluded_tags`. Le détail et un exemple de code sont dans la [page Configuration](docs/configuration.md).

Toutes les réponses, dont le multilingue, le code, les caches et les builders, sont dans la [FAQ complète](docs/faq.md).

## Documentation

- [Règles appliquées, avec exemples avant/après](docs/regles.md)
- [Configuration](docs/configuration.md) et [FAQ](docs/faq.md)
- [Installation](docs/installation.md), [API](docs/api.md), [architecture](docs/dev/architecture.md) et [développement](docs/dev/development.md)
- [Changelog](CHANGELOG.md)

Ces pages sont aussi publiées dans le [wiki du projet](https://github.com/jaz-on/french-typo/wiki).

## Auteur et crédits

**Jason Rouet** - [jasonrouet.com](https://jasonrouet.com) | [bonjour@jasonrouet.com](mailto:bonjour@jasonrouet.com) | [WordPress.org](https://profiles.wordpress.org/jaz_on/)

Vous pouvez soutenir ce projet sur [Buy Me a Coffee](https://buymeacoffee.com/jasonrouet) ou [GitHub Sponsors](https://github.com/sponsors/jaz-on).

Cette extension est un fork de **French Typo** créé par Gilles Marchand (master_shiva), entièrement refondu depuis mars 2024 avec l’aide de [Jean-Baptiste Audras](https://profiles.wordpress.org/audrasjb/).
Inspiré par [TypoFR](https://wordpress.org/plugins/typofr/), [Orthotypo](https://wordpress.org/plugins/orthotypo-orthotypographie-automatique/) et [Consistency](https://wordpress.org/plugins/consistency/).

## Licence

[GPLv2 ou ultérieure](https://www.gnu.org/licenses/gpl-2.0.html)

---

<a name="english"></a>
## English

French Typo applies French typography rules to your content **as it is displayed**. Your text stays exactly as you wrote it in the editor, only the rendered output is enriched.

```text
Before: Résultat : une 1ère place 100 % méritée !
After:  Résultat : une 1ʳᵉ place 100 % méritée !
        (non-breaking spaces before : % !, 1ère becomes 1re with a superscript ending)
```

👉 Want to try French Typo? [Launch the Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/jaz-on/french-typo/main/.wordpress-org/blueprints/blueprint.json)

### What it does

- Adds non-breaking spaces before `: ; ! ? %` and inside `« »`
- Replaces `(c)` with `©`, `(r)` with `®`, `(tm)` / `(TM)` with `™`
- Normalizes French ordinals: `1ère` → `1re`, `3ème` → `3e`, `n-ième` → `nième`, with a superscript ending by default (`1ʳᵉ`, `3ᵉ`) that can be switched off
- Works across posts, pages, widgets, menus, comments, RSS, REST, ACF / Meta Box fields, and SEO output (Yoast, Rank Math, SEOPress)
- On multilingual sites, can apply rules to French content only (Polylang and WPML auto-detected)

### What it does not do

- Touch your raw HTML, code blocks, scripts, styles, or `<textarea>` content
- Modify what is stored in the database: deactivate the plugin and your content comes back unchanged

### Installation

1. Install through the WordPress plugins screen, or download and extract to `/wp-content/plugins/french-typo`.
2. Activate the plugin.
3. Configure in **Settings > French Typo**.

### Frequently Asked Questions

**Does this plugin modify my content?**

No. The text saved in the database is never altered: French Typo intercepts the output just before display.

**Regular or thin non-breaking spaces?**

Regular (U+00A0) is universally supported. Thin (U+202F) is typographically purer before `: ; ! ?` but some older fonts render it badly. Test before enabling.

**Is the superscript in `1ʳᵉ` a problem?**

It is on by default and can be unticked in **Settings > French Typo**. These are plain Unicode letters, not a `<sup>` tag, so they work in titles and feeds, but some screen readers and fonts handle them poorly, and a search for `1re` no longer matches.

**A block breaks with non-breaking spaces (Kadence Blocks table of contents, for example).**

Exclude the headings with the "Excluded tags" field (advanced settings) or the `french_typo_excluded_tags` filter. Details and a code example are in the [Configuration page](docs/configuration.md) (French).

All answers, including multilingual sites, code, caches and page builders, are in the [full FAQ](docs/faq.md) (French).

### Author & Credits

**Jason Rouet** - [jasonrouet.com](https://jasonrouet.com) | [bonjour@jasonrouet.com](mailto:bonjour@jasonrouet.com) | [WordPress.org](https://profiles.wordpress.org/jaz_on/)

You can support this project on [Buy Me a Coffee](https://buymeacoffee.com/jasonrouet) or [GitHub Sponsors](https://github.com/sponsors/jaz-on).

This plugin is a fork of **French Typo** created by Gilles Marchand (master_shiva), completely rebuilt since March 2024 with the help of [Jean-Baptiste Audras](https://profiles.wordpress.org/audrasjb/). Inspired by [TypoFR](https://wordpress.org/plugins/typofr/), [Orthotypo](https://wordpress.org/plugins/orthotypo-orthotypographie-automatique/), and [Consistency](https://wordpress.org/plugins/consistency/).

### Documentation

- [Rules with before/after examples](docs/regles.md), [changelog](CHANGELOG.md) and the [project wiki](https://github.com/jaz-on/french-typo/wiki), all in French

### License

[GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)
