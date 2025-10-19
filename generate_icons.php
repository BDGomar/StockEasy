<?php
/**
 * Générateur d'icônes PWA pour EasyStock
 * Ce script génère des icônes optimisées pour la PWA
 */

// Fonction pour créer une icône EasyStock
function createEasyStockIcon($size) {
    // Créer une image vide
    $image = imagecreatetruecolor($size, $size);
    
    // Couleurs
    $orange = imagecolorallocate($image, 255, 107, 53); // #ff6b35
    $white = imagecolorallocate($image, 255, 255, 255);
    $brown = imagecolorallocate($image, 139, 69, 19); // #8B4513
    $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
    
    // Rendre le fond transparent
    imagefill($image, 0, 0, $transparent);
    imagesavealpha($image, true);
    
    // Calculer les dimensions
    $padding = $size * 0.1;
    $drawSize = $size - ($padding * 2);
    
    // Fond orange avec coins arrondis
    imagefilledrectangle($image, $padding, $padding, $padding + $drawSize, $padding + $drawSize, $orange);
    
    // Dessiner la boîte (simplifiée pour les petites tailles)
    if ($size >= 64) {
        $boxSize = $drawSize * 0.4;
        $boxX = $padding + ($drawSize - $boxSize) / 2;
        $boxY = $padding + ($drawSize - $boxSize) / 2 - $size * 0.05;
        
        // Boîte principale
        imagefilledrectangle($image, $boxX, $boxY, $boxX + $boxSize, $boxY + $boxSize * 0.8, $white);
        
        // Ruban adhésif
        imagefilledrectangle($image, $boxX, $boxY, $boxX + $boxSize, $boxY + $boxSize * 0.15, $brown);
        imagefilledrectangle($image, $boxX, $boxY + $boxSize * 0.65, $boxX + $boxSize, $boxY + $boxSize * 0.8, $brown);
        imagefilledrectangle($image, $boxX, $boxY, $boxX + $boxSize * 0.15, $boxY + $boxSize * 0.8, $brown);
        
        // Clipboard avec coche (simplifié)
        if ($size >= 128) {
            $clipboardSize = $boxSize * 0.6;
            $clipboardX = $boxX + $boxSize * 0.2;
            $clipboardY = $boxY + $boxSize * 0.3;
            
            // Contour du clipboard
            imagerectangle($image, $clipboardX, $clipboardY, $clipboardX + $clipboardSize, $clipboardY + $clipboardSize * 0.8, $white);
            
            // Clip du clipboard
            imagefilledrectangle($image, $clipboardX + $clipboardSize * 0.1, $clipboardY - $clipboardSize * 0.1, $clipboardX + $clipboardSize * 0.9, $clipboardY + $clipboardSize * 0.05, $white);
        }
    } else {
        // Pour les très petites tailles, juste le fond orange avec un "E" blanc
        $fontSize = $size * 0.6;
        $textX = ($size - $fontSize) / 2;
        $textY = ($size + $fontSize) / 2;
        
        // Dessiner un "E" stylisé
        $eWidth = $size * 0.4;
        $eHeight = $size * 0.6;
        $eX = ($size - $eWidth) / 2;
        $eY = ($size - $eHeight) / 2;
        
        // Barres horizontales du E
        imagefilledrectangle($image, $eX, $eY, $eX + $eWidth, $eY + $size * 0.08, $white); // Haut
        imagefilledrectangle($image, $eX, $eY + $eHeight/2 - $size * 0.04, $eX + $eWidth, $eY + $eHeight/2 + $size * 0.04, $white); // Milieu
        imagefilledrectangle($image, $eX, $eY + $eHeight - $size * 0.08, $eX + $eWidth, $eY + $eHeight, $white); // Bas
        
        // Barre verticale du E
        imagefilledrectangle($image, $eX, $eY, $eX + $size * 0.08, $eY + $eHeight, $white);
    }
    
    return $image;
}

// Fonction pour sauvegarder l'icône
function saveIcon($image, $filename) {
    $success = imagepng($image, $filename);
    imagedestroy($image);
    return $success;
}

// Créer le dossier public s'il n'existe pas
if (!is_dir('public')) {
    mkdir('public', 0755, true);
}

// Tailles d'icônes à générer
$iconSizes = [
    16 => 'favicon-16x16.png',
    32 => 'favicon-32x32.png',
    180 => 'apple-touch-icon.png',
    192 => 'favicon-192x192.png',
    512 => 'pwa-icon-512x512.png'
];

echo "🚀 Génération des icônes PWA EasyStock...\n\n";

foreach ($iconSizes as $size => $filename) {
    echo "Génération de {$filename} ({$size}x{$size}px)... ";
    
    $image = createEasyStockIcon($size);
    $success = saveIcon($image, "public/{$filename}");
    
    if ($success) {
        echo "✅ OK\n";
    } else {
        echo "❌ ERREUR\n";
    }
}

// Créer aussi le favicon.ico (copie du 32x32)
echo "Génération du favicon.ico... ";
$image32 = createEasyStockIcon(32);
$success = saveIcon($image32, "public/favicon.ico");
echo $success ? "✅ OK\n" : "❌ ERREUR\n";

echo "\n🎯 Toutes les icônes PWA ont été générées avec succès !\n";
echo "📁 Fichiers créés dans le dossier public/\n";
echo "\n📝 Prochaines étapes :\n";
echo "1. Videz le cache de votre navigateur\n";
echo "2. Redémarrez votre serveur Laravel\n";
echo "3. Testez l'installation PWA\n";
echo "4. Les icônes devraient maintenant afficher le logo EasyStock !\n";
?>
