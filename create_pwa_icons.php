<?php
/**
 * Créateur d'icônes PWA utilisant le logo EasyStock original
 */

echo "🎨 Création des icônes PWA avec le logo EasyStock original...\n\n";

// Vérifier que le logo original existe
$originalLogo = 'public/images/EasyLogo.png';
if (!file_exists($originalLogo)) {
    echo "❌ Erreur: Le fichier $originalLogo n'existe pas !\n";
    exit(1);
}

echo "✅ Logo original trouvé: $originalLogo\n";

// Fonction pour créer une icône PWA à partir du logo original
function createPWAIconFromOriginal($size, $outputPath) {
    global $originalLogo;
    
    // Charger l'image originale
    $original = imagecreatefrompng($originalLogo);
    if (!$original) {
        echo "❌ Impossible de charger l'image originale\n";
        return false;
    }
    
    // Obtenir les dimensions originales
    $originalWidth = imagesx($original);
    $originalHeight = imagesy($original);
    
    // Créer une nouvelle image carrée
    $newImage = imagecreatetruecolor($size, $size);
    
    // Couleur de fond orange EasyStock
    $orange = imagecolorallocate($newImage, 255, 107, 53); // #ff6b35
    $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
    
    // Rendre le fond transparent
    imagefill($newImage, 0, 0, $transparent);
    imagesavealpha($newImage, true);
    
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
    
    // Ajouter un fond orange si nécessaire (pour les petites tailles)
    if ($size <= 32) {
        // Créer un fond orange avec transparence
        $background = imagecreatetruecolor($size, $size);
        imagefill($background, 0, 0, $orange);
        
        // Fusionner avec le logo
        imagecopy($background, $newImage, 0, 0, 0, 0, $size, $size);
        
        // Remplacer l'image
        imagedestroy($newImage);
        $newImage = $background;
    }
    
    // Sauvegarder l'icône
    $success = imagepng($newImage, $outputPath, 9); // Compression maximale
    
    // Nettoyer la mémoire
    imagedestroy($original);
    imagedestroy($newImage);
    
    return $success;
}

// Fonction pour créer une icône avec fond orange et logo centré
function createPWAIconWithOrangeBackground($size, $outputPath) {
    global $originalLogo;
    
    // Charger l'image originale
    $original = imagecreatefrompng($originalLogo);
    if (!$original) {
        echo "❌ Impossible de charger l'image originale\n";
        return false;
    }
    
    // Créer une nouvelle image carrée
    $newImage = imagecreatetruecolor($size, $size);
    
    // Couleur de fond orange EasyStock
    $orange = imagecolorallocate($newImage, 255, 107, 53); // #ff6b35
    $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
    
    // Remplir le fond avec l'orange EasyStock
    imagefill($newImage, 0, 0, $orange);
    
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

// Tailles d'icônes à générer
$iconSizes = [
    16 => ['favicon-16x16.png', 'createPWAIconWithOrangeBackground'],
    32 => ['favicon-32x32.png', 'createPWAIconWithOrangeBackground'],
    180 => ['apple-touch-icon.png', 'createPWAIconFromOriginal'],
    192 => ['favicon-192x192.png', 'createPWAIconWithOrangeBackground'],
    512 => ['pwa-icon-512x512.png', 'createPWAIconWithOrangeBackground']
];

echo "🚀 Génération des icônes PWA...\n\n";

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
$success = createPWAIconWithOrangeBackground(32, "public/favicon.ico");
$fileSize = filesize("public/favicon.ico");
echo $success ? "✅ OK ({$fileSize} octets)\n" : "❌ ERREUR\n";

echo "\n🎯 Toutes les icônes PWA ont été créées avec le logo EasyStock original !\n";
echo "📁 Fichiers créés dans le dossier public/\n";
echo "\n📝 Prochaines étapes :\n";
echo "1. Videz le cache de votre navigateur (Ctrl+F5)\n";
echo "2. Ou ouvrez une fenêtre de navigation privée\n";
echo "3. Testez l'installation PWA\n";
echo "4. Les icônes devraient maintenant afficher clairement le logo EasyStock !\n";
?>
