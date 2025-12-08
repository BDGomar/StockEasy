#!/bin/bash

# Script pour télécharger toutes les ressources externes nécessaires pour fonctionner hors ligne

BASE_DIR="public/vendor"

echo "Téléchargement des ressources pour fonctionnement hors ligne..."

# Bootstrap 4.5.2
echo "Téléchargement de Bootstrap 4.5.2..."
curl -L "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" -o "$BASE_DIR/bootstrap/css/bootstrap.min.css"
curl -L "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js" -o "$BASE_DIR/bootstrap/js/bootstrap.bundle.min.js"
curl -L "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" -o "$BASE_DIR/bootstrap/js/bootstrap.min.js"

# jQuery
echo "Téléchargement de jQuery..."
curl -L "https://code.jquery.com/jquery-3.7.0.min.js" -o "$BASE_DIR/jquery/jquery-3.7.0.min.js"
curl -L "https://code.jquery.com/jquery-3.5.1.slim.min.js" -o "$BASE_DIR/jquery/jquery-3.5.1.slim.min.js"

# Popper.js
echo "Téléchargement de Popper.js..."
curl -L "https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js" -o "$BASE_DIR/popperjs/popper.min.js"

# Font Awesome 6.0.0-beta3
echo "Téléchargement de Font Awesome..."
curl -L "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" -o "$BASE_DIR/fontawesome/css/all.min.css"

# Télécharger les webfonts de Font Awesome
echo "Téléchargement des webfonts de Font Awesome..."
mkdir -p "$BASE_DIR/fontawesome/webfonts"
curl -L "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/webfonts/fa-brands-400.woff2" -o "$BASE_DIR/fontawesome/webfonts/fa-brands-400.woff2"
curl -L "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/webfonts/fa-brands-400.woff" -o "$BASE_DIR/fontawesome/webfonts/fa-brands-400.woff"
curl -L "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/webfonts/fa-regular-400.woff2" -o "$BASE_DIR/fontawesome/webfonts/fa-regular-400.woff2"
curl -L "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/webfonts/fa-regular-400.woff" -o "$BASE_DIR/fontawesome/webfonts/fa-regular-400.woff"
curl -L "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/webfonts/fa-solid-900.woff2" -o "$BASE_DIR/fontawesome/webfonts/fa-solid-900.woff2"
curl -L "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/webfonts/fa-solid-900.woff" -o "$BASE_DIR/fontawesome/webfonts/fa-solid-900.woff"

# Mettre à jour les chemins dans le CSS de Font Awesome pour pointer vers les webfonts locales
echo "Mise à jour des chemins dans le CSS de Font Awesome..."
if [[ "$OSTYPE" == "darwin"* ]]; then
    # macOS
    sed -i '' 's|url(../webfonts/|url(../webfonts/|g' "$BASE_DIR/fontawesome/css/all.min.css"
else
    # Linux
    sed -i 's|url(../webfonts/|url(../webfonts/|g' "$BASE_DIR/fontawesome/css/all.min.css"
fi

# DataTables
echo "Téléchargement de DataTables..."
curl -L "https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" -o "$BASE_DIR/datatables/css/dataTables.bootstrap5.min.css"
curl -L "https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js" -o "$BASE_DIR/datatables/js/jquery.dataTables.min.js"
curl -L "https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js" -o "$BASE_DIR/datatables/js/dataTables.bootstrap5.min.js"
curl -L "https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js" -o "$BASE_DIR/datatables/js/dataTables.buttons.min.js"
curl -L "https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js" -o "$BASE_DIR/datatables/js/buttons.bootstrap5.min.js"
curl -L "https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js" -o "$BASE_DIR/datatables/js/buttons.html5.min.js"
curl -L "https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js" -o "$BASE_DIR/datatables/js/buttons.print.min.js"

# jsPDF
echo "Téléchargement de jsPDF..."
curl -L "https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" -o "$BASE_DIR/jspdf/jspdf.umd.min.js"
curl -L "https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js" -o "$BASE_DIR/jspdf/jspdf.plugin.autotable.min.js"

# XLSX (SheetJS)
echo "Téléchargement de XLSX..."
curl -L "https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" -o "$BASE_DIR/xlsx/xlsx.full.min.js"

# JSZip
echo "Téléchargement de JSZip..."
curl -L "https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js" -o "$BASE_DIR/jszip/jszip.min.js"

echo ""
echo "Téléchargement terminé!"
echo ""
echo "Tous les fichiers ont été téléchargés dans public/vendor/"
echo "L'application devrait maintenant fonctionner sans connexion Internet."

