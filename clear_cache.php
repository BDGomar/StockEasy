<?php
/**
 * Script pour nettoyer le cache et forcer la mise à jour des icônes PWA
 */

echo "🧹 Nettoyage du cache EasyStock...\n\n";

// Vider le cache Laravel
echo "1. Vidage du cache Laravel...\n";
$cacheCommands = [
    'php artisan cache:clear',
    'php artisan config:clear',
    'php artisan route:clear',
    'php artisan view:clear'
];

foreach ($cacheCommands as $command) {
    echo "   Exécution: $command\n";
    $output = shell_exec($command . ' 2>&1');
    if ($output) {
        echo "   ✅ $output";
    }
}

// Créer un fichier .htaccess pour forcer la mise à jour des icônes
echo "\n2. Création du fichier .htaccess pour les icônes...\n";
$htaccessContent = <<<'EOT'
# Cache control pour les icônes PWA
<FilesMatch "\.(ico|png|jpg|jpeg|gif|svg)$">
    ExpiresActive On
    ExpiresDefault "access plus 1 month"
    Header set Cache-Control "public, max-age=2592000"
</FilesMatch>

# Force la mise à jour des icônes PWA
<FilesMatch "(favicon|apple-touch-icon|pwa-icon).*\.(ico|png)$">
    ExpiresActive Off
    Header set Cache-Control "no-cache, no-store, must-revalidate"
    Header set Pragma "no-cache"
    Header set Expires "0"
</FilesMatch>

# Compression pour les fichiers PWA
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
    AddOutputFilterByType DEFLATE application/json
    AddOutputFilterByType DEFLATE application/manifest+json
</IfModule>

# Headers pour PWA
<FilesMatch "manifest\.json$">
    Header set Content-Type "application/manifest+json"
    Header set Cache-Control "public, max-age=3600"
</FilesMatch>

<FilesMatch "sw\.js$">
    Header set Content-Type "application/javascript"
    Header set Cache-Control "no-cache, no-store, must-revalidate"
</FilesMatch>
EOT;

file_put_contents('public/.htaccess', $htaccessContent);
echo "   ✅ Fichier .htaccess créé dans public/\n";

// Créer un fichier de version pour forcer la mise à jour du service worker
echo "\n3. Création du fichier de version...\n";
$version = date('Y-m-d-H-i-s');
file_put_contents('public/version.txt', $version);
echo "   ✅ Version: $version\n";

echo "\n🎯 Cache nettoyé avec succès !\n\n";
echo "📝 Instructions pour voir les nouvelles icônes :\n";
echo "1. Videz le cache de votre navigateur (Ctrl+F5 ou Cmd+Shift+R)\n";
echo "2. Ou ouvrez une fenêtre de navigation privée\n";
echo "3. Ou supprimez l'application PWA et réinstallez-la\n";
echo "4. Les nouvelles icônes EasyStock devraient maintenant s'afficher !\n\n";
echo "🚀 Les icônes PWA sont maintenant optimisées et prêtes !\n";
?>
