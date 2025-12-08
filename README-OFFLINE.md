
# Configuration pour fonctionnement hors ligne

Ce document explique comment configurer l'application pour qu'elle fonctionne sans connexion Internet.

## Problème

Par défaut, l'application charge des ressources CSS et JavaScript depuis des CDN (Content Delivery Networks) externes. Si l'application est déployée dans un environnement sans Internet, ces ressources ne peuvent pas être chargées et les styles ne s'affichent pas correctement.

## Solution

Toutes les références aux CDN ont été remplacées par des références locales utilisant `asset()`. Il faut maintenant télécharger les fichiers nécessaires.

## Étapes pour configurer le mode hors ligne

### 1. Exécuter le script de téléchargement

Exécutez le script `download-assets.sh` qui télécharge automatiquement toutes les ressources nécessaires :

```bash
./download-assets.sh
```

**Note:** Ce script nécessite `curl` et une connexion Internet pour télécharger les fichiers.

### 2. Télécharger les webfonts de Font Awesome (optionnel mais recommandé)

Les webfonts de Font Awesome doivent être téléchargées séparément. Vous pouvez :

1. Télécharger Font Awesome depuis https://fontawesome.com/download
2. Extraire les fichiers dans `public/vendor/fontawesome/webfonts/`
3. Ou utiliser le script amélioré ci-dessous

### 3. Vérifier la structure des dossiers

Après le téléchargement, vous devriez avoir la structure suivante :

```
public/vendor/
├── bootstrap/
│   ├── css/
│   │   └── bootstrap.min.css
│   └── js/
│       ├── bootstrap.min.js
│       └── bootstrap.bundle.min.js
├── jquery/
│   ├── jquery-3.7.0.min.js
│   └── jquery-3.5.1.slim.min.js
├── popperjs/
│   └── popper.min.js
├── fontawesome/
│   ├── css/
│   │   └── all.min.css
│   └── webfonts/
│       └── (fichiers de polices)
├── datatables/
│   ├── css/
│   │   └── dataTables.bootstrap5.min.css
│   └── js/
│       ├── jquery.dataTables.min.js
│       ├── dataTables.bootstrap5.min.js
│       ├── dataTables.buttons.min.js
│       ├── buttons.bootstrap5.min.js
│       ├── buttons.html5.min.js
│       └── buttons.print.min.js
├── jspdf/
│   ├── jspdf.umd.min.js
│   └── jspdf.plugin.autotable.min.js
├── xlsx/
│   └── xlsx.full.min.js
└── jszip/
    └── jszip.min.js
```

## Fichiers modifiés

Les fichiers suivants ont été mis à jour pour utiliser les ressources locales :

- `resources/views/dashboard.blade.php`
- `resources/views/vendeur/dashboard.blade.php`
- `resources/views/gestionnaire/dashboard.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/products/index.blade.php`
- `resources/views/clients/index.blade.php`
- `resources/views/categories/index.blade.php`
- `resources/views/admin/set_password.blade.php`
- `resources/views/accueil.blade.php`
- `resources/views/test.blade.php`

## Notes importantes

1. **Font Awesome webfonts** : Les chemins dans le fichier CSS de Font Awesome pointent vers `../webfonts/`. Assurez-vous que les fichiers de polices sont dans le bon dossier.

2. **Permissions** : Assurez-vous que les fichiers téléchargés ont les bonnes permissions pour être lus par le serveur web.

3. **Cache du navigateur** : Après avoir téléchargé les fichiers, videz le cache de votre navigateur pour voir les changements.

4. **Déploiement** : N'oubliez pas d'inclure le dossier `public/vendor/` lors du déploiement de l'application.

## Alternative : Utiliser npm/yarn

Si vous préférez utiliser un gestionnaire de paquets, vous pouvez installer les dépendances via npm :

```bash
npm install bootstrap@4.5.2 jquery@3.7.0 datatables.net-bs5 jspdf jspdf-autotable xlsx jszip
```

Puis copier les fichiers depuis `node_modules/` vers `public/vendor/`.


