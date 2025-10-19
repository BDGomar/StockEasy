<?php
/**
 * Créateur d'icônes PWA avec carré noir au lieu du carré orange
 */

echo "🎨 Création des icônes PWA avec carré noir...\n\n";

// Vérifier que le logo original existe
$originalLogo = 'public/images/EasyLogo.png';
if (!file_exists($originalLogo)) {
    echo "❌ Erreur: Le fichier $originalLogo n'existe pas !\n";
    exit(1);
}

echo "✅ Logo original trouvé: $originalLogo\n";

// Fonction pour créer une icône PWA avec carré noir et logo centré
function createPWAIconWithBlackSquare($size, $outputPath) {
    global $originalLogo;
    
    // Charger l'image originale
    $original = imagecreatefrompng($originalLogo);
    if (!$original) {
        echo "❌ Impossible de charger l'image originale\n";
        return false;
    }
    
    // Créer une nouvelle image carrée
    $newImage = imagecreatetruecolor($size, $size);
    
    // Couleur de fond noir
    $black = imagecolorallocate($newImage, 0, 0, 0); // Noir
    
    // Remplir le fond avec le noir
    imagefill($newImage, 0, 0, $black);
    
    // Obtenir les dimensions originales
    $originalWidth = imagesx($original);
    $originalHeight = imagesy($original);
    
    // Calculer les dimensions pour centrer le logo (avec padding)
    $padding = $size * 0.15; // 15% de padding
    $availableSize = $size - ($padding * 2);
    
    $scale = min($availableSize / $originalWidth, $availableSize / $originalHeight);
    $newWidth = $originalWidth * $scale;
    $newHeight = $originalHeight * $scale;
    
    // Centrer le logo
    $x = ($size - $newWidth) / 2;
    $y = ($size - $newHeight) / 2;
    
    // Redimensionner et copier le logo
    imagecopyresampled(
        $newImage, $original,
        $x, $y, 0, 0,
        $newWidth, $newHeight,
        $originalWidth, $originalHeight
    );
    
    // Sauvegarder l'icône
    $success = imagepng($newImage, $outputPath, 9); // Compression maximale
    
    // Nettoyer la mémoire
    imagedestroy($original);
    imagedestroy($newImage);
    
    return $success;
}

// Fonction pour créer une icône avec logo sur fond transparent
function createPWAIconTransparent($size, $outputPath) {
    global $originalLogo;
    
    // Charger l'image originale
    $original = imagecreatefrompng($originalLogo);
    if (!$original) {
        echo "❌ Impossible de charger l'image originale\n";
        return false;
    }
    
    // Créer une nouvelle image carrée
    $newImage = imagecreatetruecolor($size, $size);
    
    // Rendre le fond transparent
    $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
    imagefill($newImage, 0, 0, $transparent);
    imagealphablending($newImage, false);
    imagesavealpha($newImage, true);
    
    // Obtenir les dimensions originales
    $originalWidth = imagesx($original);
    $originalHeight = imagesy($original);
    
    // Calculer les dimensions pour centrer le logo
    $scale = min($size / $originalWidth, $size / $originalHeight);
    $newWidth = $originalWidth * $scale;
    $newHeight = $originalHeight * $scale;
    
    // Centrer le logo
    $x = ($size - $newWidth) / 2;
    $y = ($size - $newHeight) / 2;
    
    // Redimensionner et copier le logo
    imagecopyresampled(
        $newImage, $original,
        $x, $y, 0, 0,
        $newWidth, $newHeight,
        $originalWidth, $originalHeight
    );
    
    // Sauvegarder l'icône
    $success = imagepng($newImage, $outputPath, 9); // Compression maximale
    
    // Nettoyer la mémoire
    imagedestroy($original);
    imagedestroy($newImage);
    
    return $success;
}

// Tailles d'icônes à générer
$iconSizes = [
    16 => ['favicon-16x16.png', 'createPWAIconWithBlackSquare'],
    32 => ['favicon-32x32.png', 'createPWAIconWithBlackSquare'],
    180 => ['apple-touch-icon.png', 'createPWAIconTransparent'],
    192 => ['favicon-192x192.png', 'createPWAIconWithBlackSquare'],
    512 => ['pwa-icon-512x512.png', 'createPWAIconWithBlackSquare']
];

echo "🚀 Génération des icônes PWA avec carré noir...\n\n";

foreach ($iconSizes as $size => [$filename, $function]) {
    echo "Génération de {$filename} ({$size}x{$size}px)... ";
    
    $success = $function($size, "public/{$filename}");
    
    if ($success) {
        $fileSize = filesize("public/{$filename}");
        echo "✅ OK ({$fileSize} octets)\n";
    } else {
        echo "❌ ERREUR\n";
    }
}

// Créer aussi le favicon.ico (copie du 32x32)
echo "Génération du favicon.ico... ";
$success = createPWAIconWithBlackSquare(32, "public/favicon.ico");
$fileSize = filesize("public/favicon.ico");
echo $success ? "✅ OK ({$fileSize} octets)\n" : "❌ ERREUR\n";

echo "\n🎯 Toutes les icônes PWA ont été créées avec le carré noir !\n";
echo "📁 Fichiers créés dans le dossier public/\n";
echo "\n📝 Prochaines étapes :\n";
echo "1. Videz le cache de votre navigateur (Ctrl+F5)\n";
echo "2. Ou ouvrez une fenêtre de navigation privée\n";
echo "3. Testez l'installation PWA\n";
echo "4. Les icônes devraient maintenant afficher le logo EasyStock sur fond noir !\n";
?>
