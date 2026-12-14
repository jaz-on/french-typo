# Architecture

Comment ce dépôt est organisé et pourquoi. Pour les commandes du quotidien,
voir `.claude/CLAUDE.md`.

## Repository layout

```text
.
├── .claude/                     # Config Claude Code
│   ├── CLAUDE.md                # Contexte de session (auto-chargé)
│   ├── ARCHITECTURE.md          # Ce fichier
│   ├── rules/                   # Toujours chargées : security, a11y
│   ├── guardrails.json          # Piloté par `.claude/guardrails.json` (plugin guardrails de jaz-ai) : bannière, lint
│   ├── skills/                  # À la demande — aucune pour l'instant
│   └── settings.json            # Permissions allow/deny
├── CLAUDE.md                    # Conventions détaillées (miroir historique,
│                                 # voir « Note historique » ci-dessous)
├── french-typo.php              # Moteur typographique et enregistrement des hooks
├── includes/admin.php           # Admin seulement : réglages, notices, liens (chargé en admin)
├── admin.css                    # Styles de la page de réglages admin
├── docs/                        # architecture.md, configuration.md, faq.md, api.md, …
├── tests/                       # Suite PHPUnit (*Test.php), bootstrap et stubs WordPress
├── languages/                   # french-typo.pot + french-typo-fr_FR.po/.mo (référence)
├── .wordpress-org/              # Assets de la fiche WordPress.org (screenshots, banner…)
├── .github/workflows/           # CI (lint, WPCS, POT, readme, release ZIP, wiki sync)
├── .distignore                  # Exclusions du ZIP/SVN WordPress.org
└── readme.txt                   # Fiche WordPress.org (miroir tendu de CHANGELOG.md)
```

## `french-typo.php` et `includes/admin.php` — deux fichiers

- Le moteur vit dans `french-typo.php`, l'admin dans `includes/admin.php`
  (`require_once` dans `french_typo_hooks()`, seulement si `is_admin()`).
  Pas d'autoload de code plugin ; le découpage s'arrête à cette frontière,
  ne pas éclater davantage sans raison forte (voir `docs/dev/architecture.md`
  pour le détail des fonctions et hooks).
- Préfixe `french_typo_` pour toutes les fonctions, hooks et clés d'options.
- `defined( 'ABSPATH' ) || die( ... );` en tête de chaque fichier PHP plugin.

## Comportement typographique

- Règles appliquées **à l'affichage** (filtres), jamais en réécrivant le
  contenu stocké en base.
- Périmètre : NBSP avant `; : ! ? % « »`, abréviations ordinales optionnelles
  (`1ère` → `1re`, etc.), `(c)` / `(r)` / `(tm)` → ©/®/™.
- **Laissés inchangés par design** : ordinaux anglais (`1st`, `2nd`), `1ème`
  non standard.
- **Zones brutes** : typographie désactivée dans `<pre>`, `<code>`,
  `<script>`, `<style>`, `<textarea>` via une pile imbriquée. Verse Gutenberg
  reste typographique sauf si `wp-block-code` est aussi présent sur le même
  `<pre>`. Ne pas « corriger » les littéraux dans ces régions.

## i18n

- Text domain : `french-typo` (doit matcher le header `Text Domain:`).
  Toujours `__()`, `_e()`, `esc_html__()`, etc. avec ce domaine.
- **`.pot` jamais édité à la main.** Régénération obligatoire via
  `wp i18n make-pot . languages/french-typo.pot --slug=french-typo --domain=french-typo --exclude=vendor,.git`
  à chaque commit touchant des chaînes traduisibles. Le job CI
  `i18n POT up to date` régénère et diffe — il échoue le PR si le POT dévie.
- `languages/french-typo-fr_FR.po` est la traduction de référence (suit le
  skill `wp-fr-typo`). Le `.mo` compilé est ignoré par Git, régénéré
  localement via `msgfmt`. `.po`/`.pot`/`.mo` restent hors du ZIP
  WordPress.org (`.distignore`) ; les language packs officiels sont servis
  par translate.wordpress.org.

## Design constraints à préserver

- Filtres, jamais de réécriture du contenu stocké — ne pas transformer ça en
  sanitize-on-save sans discussion préalable (casserait la réversibilité).
- Mémoire par requête (`french_typo_cache_store()`, qui se reconstruit dès que l'option stockée change) et early returns existants dans `french-typo.php` —
  performance déjà optimisée pour tourner sur `the_content` à chaque
  requête ; ne pas les retirer lors d'un refactor sans mesurer l'impact.
- Zones brutes (`<pre>`/`<code>`/`<script>`/`<style>`/`<textarea>`) : la pile
  imbriquée est la seule protection contre la corruption de littéraux — tout
  changement ici doit repasser par les tests d'idempotence.

## Tests

- Runner : suite PHPUnit 9.6 (`vendor/bin/phpunit`, config `phpunit.xml.dist`).
  Tout fichier `tests/*Test.php` est découvert automatiquement, aucune
  commande à ajouter dans la CI. Les classes héritent de
  `tests/FrenchTypoTestCase.php`, qui remet à zéro avant et après chaque test
  les globales `french_typo_test_*` lues par les stubs.
- `tests/bootstrap.php` charge les stubs WordPress et le plugin. `add_action`
  et `add_filter` y enregistrent réellement les callbacks
  (`$GLOBALS['french_typo_test_hooks']`). `tests/wp-html-split-wpstub.php`
  fournit les helpers WP HTML minimaux, `tests/polylang-stub.php` les stubs
  Polylang (chargés seulement par `PolylangTest`, processus séparé).
- Fichiers de tests : `ReplaceTest`, `OrdinalOptionsTest`, `IdempotenceTest`,
  `SymbolsTest`, `EntityPunctuationTest`, `InvalidUtf8Test`,
  `PerformanceGuardsTest`, `AdvancedOptionsTest`, `UserMetaTest`,
  `NoticeDismissTest`, `UninstallTest`, `HooksTest`, `SiteLocaleTest`,
  `PolylangTest`.
- Constantes de test lues par le plugin : `FRENCH_TYPO_TEST_NO_OPTIONS_CACHE`
  et `FRENCH_TYPO_TEST_NO_LOCALE_CACHE` désactivent les caches statiques des
  options et de la locale, pour les scripts de comparaison.
- Commandes : `composer lint` (PHPCS), `composer stan` (PHPStan niveau 5,
  baseline `phpstan-baseline.neon` qui ne doit que diminuer), `composer test`
  (PHPUnit), `composer ci` (les trois, comme la CI).
- Toute modification de `french_typo_replace()` ou des filtres associés :
  étendre le test correspondant et lancer `composer ci` avant de pousser. Un
  nouveau hook de `french_typo_hooks()` doit apparaître dans `HooksTest`.
- `tests/` est exclu du PHPCS principal. Garder les fichiers lisibles.

## Versions & release

- Cohérence à maintenir : `Version:` (header `french-typo.php`),
  `FRENCH_TYPO_VERSION` (constante), `Stable tag:` (`readme.txt`). La CI
  vérifie le ZIP de déploiement (`create-release-zip.yml`).
- `readme.txt` doit garder ses headers requis et ses sections standard
  (`== Description ==`, `== Installation ==`, `== FAQ ==`, `== Changelog ==`)
  — validé par le job `validate-readme`.

## Changelog

- `CHANGELOG.md` est la source unique de vérité (format Keep a Changelog).
  Versions publiées immuables — tout ajout va dans `## [Unreleased]` ou une
  nouvelle section.
- `readme.txt` section `== Changelog ==` : mirror tendu de `CHANGELOG.md`
  pour la visibilité WordPress.org, au plus les deux versions les plus
  récentes. En cas de divergence, `CHANGELOG.md` gagne.

## CI/CD (`.github/workflows/`)

| Workflow | Rôle |
| --- | --- |
| `ci.yml` | `lint-php` (syntaxe), `tests` (PHPUnit, matrice PHP 7.4 à 8.5), `phpstan`, `wpcs` (PHPCS WordPress-Extra), `validate-readme`, `i18n-pot` (POT à jour) |
| `release-drafter.yml` | Prépare les notes de release à chaque push/PR sur `main` |
| `create-release-zip.yml` | Construit le ZIP de distribution sur tag/release et déploie sur WordPress.org |
| `deploy-wordpress-org.yml` | Déploiement manuel (`workflow_dispatch`) vers WordPress.org |
| `sync-docs-to-wiki.yml` | Synchronise `docs/` vers le wiki GitHub |

## Distribution

- `.distignore` exclut `.git`, `.github`, `.cursor/`, `.claude/`,
  `CLAUDE.md`, `docs/`, `vendor/`, `tests/`, etc. du ZIP/SVN WordPress.org.
  Les règles d'agent ne sont jamais shippées au public.

## Note historique — `CLAUDE.md` racine vs `.claude/`

Ce dépôt a un `CLAUDE.md` à la racine (ex-`AGENTS.md`, renommé par PR #20 —
conventions partagées Claude Code / Cursor / Codex). Le pattern wpfr-2026
veut `CLAUDE.md` **dans** `.claude/`, pas à la racine, d'où une duplication
de contenu entre `CLAUDE.md` (racine) et `.claude/CLAUDE.md` +
`.claude/ARCHITECTURE.md`. À trancher : soit le `CLAUDE.md` racine devient
un pointeur court vers `.claude/`, soit il est supprimé si les autres
outils (Cursor, Codex) acceptent de lire `.claude/CLAUDE.md` directement.

## Known pitfalls

- Le job `i18n-pot` échoue si l'outillage local wp-cli diverge de la version
  utilisée en CI (2.12.0) — vérifier la version avant de régénérer le POT
  localement.
- Les tests tournent sur PHP 7.4 à 8.5 en CI : ne pas utiliser de syntaxe PHP
  plus récente que 7.4 dans le plugin.
