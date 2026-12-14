# Règles typographiques appliquées

Cette page décrit ce que French Typo fait au texte, avec un exemple avant/après pour chaque règle, et ce qu’il laisse volontairement intact. Les exemples ci-dessous sont la sortie réelle du plugin avec ses réglages par défaut, sauf mention contraire. Rien n’est écrit en base : le texte enregistré reste celui de l’éditeur, seul l’affichage change.

Dans la colonne « Après », chaque espace marquée « insécable » est une espace qui ne peut pas être coupée par un retour à la ligne : le signe de ponctuation reste collé au mot qui le précède.

## Espaces insécables

| Avant | Après |
| --- | --- |
| `Résultat : une place` | `Résultat` + espace insécable + `: une place` |
| `Vraiment ?` | `Vraiment` + espace insécable + `?` |
| `Bravo !` | `Bravo` + espace insécable + `!` |
| `100 % méritée` | `100` + espace insécable + `% méritée` |
| `Il a dit « bonjour ».` | `Il a dit «` + espace insécable + `bonjour` + espace insécable + `».` |

La règle s’applique avant `: ; ! ? %` et à l’intérieur des guillemets français `« »`. Le réglage « Espaces insécables » choisit le caractère : normal (U+00A0) ou fin (U+202F, plus fidèle à la typographie, mais absent de certaines polices anciennes). Une espace insécable déjà présente dans le texte (de votre thème ou de votre éditeur) est reconnue et n’est jamais doublée.

## Symboles

| Avant | Après |
| --- | --- |
| `(c) 2026` | `© 2026` |
| `(r)` | `®` |
| `(tm)` ou `(TM)` | `™` |

## Ordinaux

Deux réglages, tous deux cochés par défaut depuis la 1.3.0 : « Abréviations ordinales » et « Écrire la terminaison en lettres en exposant ».

| Avant | Après (exposant coché) | Après (exposant décoché) |
| --- | --- | --- |
| `1ère` | `1ʳᵉ` | `1re` |
| `3ème` | `3ᵉ` | `3e` |
| `1er` | `1ᵉʳ` | `1er` |
| `2es` | `2ᵉˢ` | `2es` |
| `nième` | `nⁱᵉᵐᵉ` | `nième` |

Les lettres en exposant sont des caractères Unicode ordinaires, pas une balise `<sup>`. C’est ce qui permet de les utiliser aussi dans les titres, les attributs, les flux RSS et l’API REST. En contrepartie, certains lecteurs d’écran les lisent mal, une police sans ces lettres affiche un caractère de remplacement, et une recherche de texte sur `1re` ne trouve plus rien. Décochez l’option si cela compte sur votre site.

## Ce qui est laissé intact

| Texte | Pourquoi |
| --- | --- |
| `1e5`, `5e-3`, `3e4` | notation scientifique |
| `#2e2e2e`, `0x4e` | couleurs et nombres hexadécimaux |
| `1st`, `2nd` | ordinaux anglais |
| `1ème` | graphie non standard, laissée telle quelle (`3ème` devient bien `3e`) |
| au-delà de `999e` | borne du plugin pour les ordinaux écrits directement |
| `<code>a : b</code>` | zones brutes : `<pre>`, `<code>`, `<script>`, `<style>`, `<textarea>` |
| URL, adresses e-mail, attributs HTML | jamais modifiés |
| `:)`, `;-)`, `std::vector`, `C:\chemin` | émoticônes, code, chemins |

## Pour aller plus loin

- [Configuration](configuration.md) : chaque réglage, les zones de contenu, l’exclusion de balises et de blocs.
- [API](api.md) : les filtres pour traiter un texte ou exclure un contenu.
- [Questions fréquentes](faq.md)
