<?php
/**
 * Créateur d'icônes PWA avec logo EasyStock en noir sur fond orange
 */

echo "🎨 Création des icônes PWA avec logo EasyStock en noir...\n\n";

// Vérifier que le logo original existe
$originalLogo = 'public/images/EasyLogo.png';
if (!file_exists($originalLogo)) {
    echo "❌ Erreur: Le fichier $originalLogo n'existe pas !\n";
    exit(1);
}

echo "✅ Logo original trouvé: $originalLogo\n";

// Fonction pour convertir le logo en noir tout en gardant le fond orange
function convertLogoToBlack($sourceImage) {
    // Couleurs de conversion
    $black = [0, 0, 0]; // Noir pour le contenu du logo
    $white = [255, 255, 255]; // Blanc pour les détails
    $brown = [139, 69, 19]; // Marron pour le ruban adhésif
    
    $width = imagesx($sourceImage);
    $height = imagesy($sourceImage);
    
    // Créer une nouvelle image avec les mêmes dimensions
    $newImage = imagecreatetruecolor($width, $height);
    imagealphablending($newImage, false);
    imagesavealpha($newImage, true);
    
    // Remplir avec transparence
    $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
    imagefill($newImage, 0, 0, $transparent);
    
    // Parcourir chaque pixel
    for ($x = 0; $x < $width; $x++) {
        for ($y = 0; $y < $height; $y++) {
            $color = imagecolorat($sourceImage, $x, $y);
            $rgba = imagecolorsforindex($sourceImage, $color);
            
            // Ignorer les pixels transparents
            if ($rgba['alpha'] >= 127) {
                continue;
            }
            
            // Convertir les couleurs selon la logique
            $newColor = convertPixelToBlack($rgba, $black, $white, $brown);
            
            // Appliquer la nouvelle couleur
            $newPixelColor = imagecolorallocatealpha($newImage, $newColor[0], $newColor[1], $newColor[2], $rgba['alpha']);
            imagesetpixel($newImage, $x, $y, $newPixelColor);
        }
    }
    
    return $newImage;
}

// Fonction pour convertir un pixel en noir selon sa couleur originale
function convertPixelToBlack($rgba, $black, $white, $brown) {
    $r = $rgba['red'];
    $g = $rgba['green'];
    $b = $rgba['blue'];
    
    // Si c'est blanc, garder blanc
    if ($r > 200 && $g > 200 && $b > 200) {
        return $white;
    }
    
    // Si c'est une couleur sombre (déjà noir/marron), garder marron pour les détails
    if ($r < 100 && $g < 100 && $b < 100) {
        return $brown; // Marron pour le ruban adhésif
    }
    
    // Si c'est orange (le contenu du logo), convertir en noir
    if ($r > 200 && $g > 100 && $g < 200 && $b < 100) {
        return $black;
    }
    
    // Si c'est une couleur orange/rouge, convertir en noir
    if ($r > 150 && $g < 150 && $b < 150) {
        return $black;
    }
    
    // Si c'est une couleur jaune/orange clair, convertir en noir
    if ($r > 150 && $g > 100 && $b < 100) {
        return $black;
    }
    
    // Garder les autres couleurs telles quelles
    return [$r, $g, $b];
}

// Fonction pour créer une icône PWA avec logo noir sur fond orange
function createPWAIconWithBlackLogo($size, $outputPath) {
    global $originalLogo;
    
    // Charger l'image originale
    $original = imagecreatefrompng($originalLogo);
    if (!$original) {
        echo "❌ Impossible de charger l'image originale\n";
        return false;
    }
    
    // Convertir le logo en noir
    $blackLogo = convertLogoToBlack($original);
    
    // Créer une nouvelle image carrée
    $newImage = imagecreatetruecolor($size, $size);
    
    // Couleur de fond orange EasyStock
    $orange = imagecolorallocate($newImage, 255, 107, 53); // #ff6b35
    $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
    
    // Remplir le fond avec l'orange EasyStock
    imagefill($newImage, 0, 0, $orange);
    
    // Obtenir les dimensions du logo noir
    $logoWidth = imagesx($blackLogo);
    $logoHeight = imagesy($blackLogo);
    
    // Calculer les dimensions pour centrer le logo (avec padding)
    $padding = $size * 0.15; // 15% de padding
    $availableSize = $size - ($padding * 2);
    
    $scale = min($availableSize / $logoWidth, $availableSize / $logoHeight);
    $newWidth = $logoWidth * $scale;
    $newHeight = $logoHeight * $scale;
    
    // Centrer le logo
    $x = ($size - $newWidth) / 2;
    $y = ($size - $newHeight) / 2;
    
    // Redimensionner et copier le logo noir
    imagecopyresampled(
        $newImage, $blackLogo,
        $x, $y, 0, 0,
        $newWidth, $newHeight,
        $logoWidth, $logoHeight
    );
    
    // Sauvegarder l'icône
    $success = imagepng($newImage, $outputPath, 9); // Compression maximale
    
    // Nettoyer la mémoire
    imagedestroy($original);
    imagedestroy($blackLogo);
    imagedestroy($newImage);
    
    return $success;
}

// Fonction pour créer une icône avec logo noir sur fond transparent
function createPWAIconWithBlackLogoTransparent($size, $outputPath) {
    global $originalLogo;
    
    // Charger l'image originale
    $original = imagecreatefrompng($originalLogo);
    if (!$original) {
        echo "❌ Impossible de charger l'image originale\n";
        return false;
    }
    
    // Convertir le logo en noir
    $blackLogo = convertLogoToBlack($original);
    
    // Créer une nouvelle image carrée
    $newImage = imagecreatetruecolor($size, $size);
    
    // Rendre le fond transparent
    $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
    imagefill($newImage, 0, 0, $transparent);
    imagealphablending($newImage, false);
    imagesavealpha($newImage, true);
    
    // Obtenir les dimensions du logo noir
    $logoWidth = imagesx($blackLogo);
    $logoHeight = imagesy($blackLogo);
    
    // Calculer les dimensions pour centrer le logo
    $scale = min($size / $logoWidth, $size / $logoHeight);
    $newWidth = $logoWidth * $scale;
    $newHeight = $logoHeight * $scale;
    
    // Centrer le logo
    $x = ($size - $newWidth) / 2;
    $y = ($size - $newHeight) / 2;
    
    // Redimensionner et copier le logo noir
    imagecopyresampled(
        $newImage, $blackLogo,
        $x, $y, 0, 0,
        $newWidth, $newHeight,
        $logoWidth, $logoHeight
    );
    
    // Sauvegarder l'icône
    $success = imagepng($newImage, $outputPath, 9); // Compression maximale
    
    // Nettoyer la mémoire
    imagedestroy($original);
    imagedestroy($blackLogo);
    imagedestroy($newImage);
    
    return $success;
}

// Tailles d'icônes à générer
$iconSizes = [
    16 => ['favicon-16x16.png', 'createPWAIconWithBlackLogo'],
    32 => ['favicon-32x32.png', 'createPWAIconWithBlackLogo'],
    180 => ['apple-touch-icon.png', 'createPWAIconWithBlackLogoTransparent'],
    192 => ['favicon-192x192.png', 'createPWAIconWithBlackLogo'],
    512 => ['pwa-icon-512x512.png', 'createPWAIconWithBlackLogo']
];

echo "🚀 Génération des icônes PWA avec logo EasyStock en noir...\n\n";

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
$success = createPWAIconWithBlackLogo(32, "public/favicon.ico");
$fileSize = filesize("public/favicon.ico");
echo $success ? "✅ OK ({$fileSize} octets)\n" : "❌ ERREUR\n";

// Créer aussi une version noire du logo original pour référence
echo "Création du logo noir de référence... ";
$original = imagecreatefrompng($originalLogo);
if ($original) {
    $blackLogo = convertLogoToBlack($original);
    $success = imagepng($blackLogo, "public/images/EasyLogo_Black.png", 9);
    imagedestroy($original);
    imagedestroy($blackLogo);
    echo $success ? "✅ OK (public/images/EasyLogo_Black.png)\n" : "❌ ERREUR\n";
} else {
    echo "❌ ERREUR\n";
}

echo "\n🎯 Toutes les icônes PWA ont été créées avec le logo EasyStock en noir !\n";
echo "📁 Fichiers créés dans le dossier public/\n";
echo "🎨 Logo noir de référence créé : public/images/EasyLogo_Black.png\n";
echo "\n📝 Prochaines étapes :\n";
echo "1. Videz le cache de votre navigateur (Ctrl+F5)\n";
echo "2. Ou ouvrez une fenêtre de navigation privée\n";
echo "3. Testez l'installation PWA\n";
echo "4. Les icônes devraient maintenant afficher le logo EasyStock en noir sur fond orange !\n";
?>
