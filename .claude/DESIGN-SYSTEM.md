# Design system de French Typo

À lire avant de produire un visuel. La charte vit dans Penpot : ne pas la recopier ici.

## Où est la source

- **Penpot** : fichier « French Typo Design System », identifiant `e60b3729-79ae-8190-8009-18532dbc52c1`, page « French Typo ». Palette, contrastes, typographie et principes sont dans la planche « Charte / palette, typographie, usage ».
- **Jetons** : jeux `core` et `light` dans Penpot, thème Light seulement (pas de thème sombre, voulu).
- **Interface du plugin** : la page de réglages reprend les couleurs de l’administration WordPress, pas la charte (voir `.claude/rules/a11y.md`).

## Fichiers WordPress.org

Dossier `.wordpress-org/`, chaque planche Penpot porte le nom du fichier :

- bannières `banner-1544x500.png` et `banner-772x250.png`, plus `-fr_FR` ;
- icônes `icon-256x256.png`, `icon-128x128.png` et `icon.svg` (une seule version) ;
- captures `screenshot-1` à `screenshot-4`, plus `-fr_FR`, prises sur le site de test sans barre d’administration.

## Pièges

- `export_shape` expire parfois : réessayer.
- Une image de plus de quelques Ko ne passe pas par le plugin Penpot : la glisser à la main dans le cadre.
- Après avoir modifié un texte par script, forcer le recalcul (`resize` de +1 puis retour) avant d’exporter.
- Relire chaque planche exportée avant de copier le fichier dans `.wordpress-org/`.
