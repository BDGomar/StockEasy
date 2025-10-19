<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        #buton {
            margin-top: 50px;
            height: 50px;
            width: 100px;
            border-radius: 10px;
            background-color: rgb(13, 100, 231);
            font-weight: bold;
            font-size: 20px;
            color: #fff;
        }
        .btn-danger{
            margin: 0;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: #dc3545;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }
        
        .btn-danger i {
            color: #000000 !important; /* Icône en noir pour le bouton rouge */
        }
        
        /* Styles pour les boutons d'export */
        .export-buttons {
            margin-bottom: 20px;
            text-align: right;
        }
        
        .btn-export {
            background-color: #28a745;
            color: #ffffff;
            border: 1px solid #28a745;
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 4px;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-export:hover {
            background-color: #218838;
            color: #ffffff;
            border-color: #1e7e34;
        }
        
        .btn-export i {
            color: #ffffff;
            margin-right: 5px;
        }
        
        /* Style spécifique pour le bouton PDF */
        .btn-export.pdf {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        
        .btn-export.pdf:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        
        /* Style spécifique pour le bouton Imprimer */
        .btn-export.print {
            background-color: #17a2b8;
            border-color: #17a2b8;
        }
        
        .btn-export.print:hover {
            background-color: #138496;
            border-color: #117a8b;
        }
        
        /* Styles pour l'en-tête du tableau */
        .products-table thead {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%) !important;
            color: white !important;
        }
        
        .products-table thead th {
            background: transparent !important;
            color: white !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
            padding: 20px 15px !important;
            text-align: left !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }
        
        .products-table thead th i {
            color: white !important;
            margin-right: 8px !important;
            opacity: 0.8 !important;
        }
        
        /* Styles pour les contrôles du tableau */
        .table-controls {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .search-box {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            width: 300px;
        }
        
        .search-box:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }
        .container1 {
            width: 90%;
            max-width: 1200px;
            margin: 10px auto;
            margin-top: 30px;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            margin-bottom: 20px;
            font-size: 1.8em;
            color: #333;
            text-align: center;
        }
        /* Styles pour le tableau professionnel bleu/blanc */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
            overflow: hidden;
            margin-bottom: 20px;
            border: 2px solid #e3f2fd;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .products-table thead {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
        }

        .products-table th {
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .products-table th i {
            margin-right: 8px;
            opacity: 0.8;
        }

        .products-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .products-table tbody tr:hover {
            background-color: #e3f2fd;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.2);
        }

        .products-table td {
            padding: 18px 15px;
            vertical-align: middle;
        }

        /* Styles pour les lignes en rupture de stock */
        .products-table .low-stock {
            background-color: #ffebee;
            color: #c62828;
        }

        .products-table .low-stock:hover {
            background-color: #ffcdd2;
        }

        /* Styles pour les catégories */
        .category-name {
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .btn-primary {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            color: white;
            background-color: #007bff;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
            margin: 5px 0;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 20px;
        }
        form select {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
            margin-right: 10px;
            display: inline-block;
        }
        form button {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            background-color: #007bff;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
        }
        form button:hover {
            background-color: #0056b3;
        }
        .btn-warning {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: #ffc107; /* Couleur jaune pour le bouton Modifier */
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s, transform 0.2s; /* Ajout de transitions */
            margin: 0;
        }
        
        .btn-warning i {
            color: #000000 !important; /* Icône en noir */
        }

        .btn-warning:hover {
            background-color: #e0a800; /* Couleur jaune foncé au survol */
            transform: scale(1.05); /* Légère augmentation de la taille au survol */
        }

        .btn-warning:active {
            background-color: #c5b163; /* Couleur jaune encore plus foncée lorsque le bouton est enfoncé */
            transform: scale(0.98); /* Réduction de la taille lorsque le bouton est cliqué */
        }
#fact{
    margin-left: 400px;
    width: 300px;
    font-size: 22px;
}
.low-stock {
        background-color: #e19ba1; /* Couleur de fond rouge clair */
        color: #0a0101; /* Couleur du texte rouge foncé */
    }
    </style>
</head>
<body>
    <div class="container1">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="margin: 0;">Gestion des Produits</h1>
            <div style="display: flex; gap: 10px; align-items: center;">
                <button onclick="loadContent('entry')" class="btn-primary" style="margin: 0;">
                    <i class="fas fa-plus"></i> Ajouter un produit
                </button>
            </div>
        </div>

        <!-- Contrôles du tableau -->
        <div class="table-controls">
            <div>
                <input type="text" id="searchInput" class="search-box" placeholder="Rechercher un produit...">
            </div>
            <div class="export-buttons">
       @if(Auth::user()->role === 'Admin')
                    <button onclick="window.location.href='{{ route('invoices.index') }}'" class="btn btn-success" id="fact">Voir les Factures</button>
       @endif
                <button class="btn-export print" onclick="window.printTable()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn-export pdf" onclick="window.exportToPDF()">
                    <i class="fas fa-file-pdf"></i> Exporter PDF
                </button>
            </div>
        </div>


       @if (session('success'))
           <div class="alert-success">
               {{ session('success') }}
           </div>
       @endif
       <!-- Tableau des produits -->
       <div class="table-container">
           <table class="products-table table table-striped" id="productsTable">
               <thead>
                   <tr>
                       <th style="width: 20%;">
                           <i class="fas fa-box"></i> Nom du produit
                       </th>
                       <th style="width: 15%;">
                           <i class="fas fa-barcode"></i> Référence
                       </th>
                       <th style="width: 15%;">
                           <i class="fas fa-tag"></i> Catégorie
                       </th>
                       <th style="width: 12%;">
                           <i class="fas fa-layer-group"></i> Quantité
                       </th>
                       <th style="width: 12%;">
                           <i class="fas fa-dollar-sign"></i> Prix
                       </th>
                       @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock')
                       <th style="width: 26%;">
                           <i class="fas fa-cogs"></i> Actions
                       </th>
                       @endif
                   </tr>
               </thead>
               <tbody>
                   @forelse ($products as $product)
                       <tr class="{{ $product->quantity <= 20 ? 'low-stock' : '' }}">
                           <td>
                               <strong>{{ $product->name }}</strong>
                           </td>
                           <td>
                               <span style="font-family: monospace; font-weight: bold; color: #495057;">
                                   {{ $product->reference_name ?? 'N/A' }}
                               </span>
                           </td>
                           <td>
                               @if($product->category)
                                   <span class="category-name" style="color: {{ $product->category->color }}; background-color: {{ $product->category->color }}20;">
                                       {{ $product->category->name }}
                                   </span>
                               @else
                                   <span style="color: #6c757d; font-style: italic;">Aucune catégorie</span>
                               @endif
                           </td>
                           <td>
                               <span style="font-weight: bold; color: {{ $product->quantity <= 20 ? '#d32f2f' : '#1976d2' }};">
                                   {{ $product->quantity }}
                               </span>
                               @if($product->quantity <= 20)
                                   <i class="fas fa-exclamation-triangle" style="color: #d32f2f; margin-left: 5px;" title="Stock faible"></i>
                               @endif
                           </td>
                           <td>
                               <strong>{{ number_format($product->price, 0) }} F CFA</strong>
                           </td>
                           @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock')
                           <td>
                               <div style="display: flex; gap: 8px; align-items: center; flex-wrap: nowrap;">
                                   <a href="{{ route('products.edit', $product->id) }}" 
                                      class="btn-warning" 
                                      title="Modifier">
                                       <i class="fas fa-edit"></i> Modifier
                                   </a>
                                   <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline-block; margin: 0;">
                                       @csrf
                                       @method('DELETE')
                                       <button type="submit" 
                                               class="btn-danger" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')"
                                               title="Supprimer">
                                           <i class="fas fa-trash"></i> Supprimer
                                       </button>
                                   </form>
                               </div>
                           </td>
                           @endif
                       </tr>
                   @empty
                       <tr>
                           <td colspan="{{ Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock' ? '6' : '5' }}" class="text-center">
                               Aucun produit trouvé
                           </td>
                       </tr>
                   @endforelse
               </tbody>
           </table>
       </div>
       <button class="btn-primary" onclick="goBack()" id="buton">Retour</button>

    </div>

    <!-- Scripts simples -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    <script>
        function goBack() {
            window.history.back();
        }

        // Fonction de recherche simple
        function searchProducts() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const rows = $('#productsTable tbody tr');
            
            rows.each(function() {
                const row = $(this);
                const text = row.text().toLowerCase();
                
                if (text.includes(searchTerm)) {
                    row.show();
                } else {
                    row.hide();
                }
            });
        }

        // Fonction d'impression
        function printTable() {
            // Créer une version imprimable
            const printWindow = window.open('', '_blank');
            const table = document.querySelector('.products-table');
            if (!table) {
                alert('Aucun tableau à imprimer trouvé');
                return;
            }
            
            const tableClone = table.cloneNode(true);
            
            // Supprimer les boutons d'action pour l'impression
            const actionCells = tableClone.querySelectorAll('td:last-child');
            actionCells.forEach(cell => {
                if (cell.querySelector('.btn-warning, .btn-danger')) {
                    cell.innerHTML = '-';
                }
            });

            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Liste des Produits</title>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            margin: 20px; 
                            color: #333;
                        }
                        h1 { 
                            text-align: center; 
                            color: #1976d2; 
                            margin-bottom: 30px;
                        }
                        table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin-top: 20px; 
                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                        }
                        th, td { 
                            border: 1px solid #ddd; 
                            padding: 12px; 
                            text-align: left; 
                        }
                        th { 
                            background-color: #1976d2; 
                            color: white; 
                            font-weight: bold; 
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                        }
                        tr:nth-child(even) { 
                            background-color: #f9f9f9; 
                        }
                        tr:hover { 
                            background-color: #e3f2fd; 
                        }
                        .low-stock { 
                            background-color: #ffebee !important; 
                            color: #c62828 !important; 
                        }
                        .category-name { 
                            font-weight: bold; 
                            padding: 4px 8px; 
                            border-radius: 4px; 
                            font-size: 12px; 
                        }
                        .print-info {
                            text-align: center;
                            margin-bottom: 20px;
                            color: #666;
                            font-size: 14px;
                        }
                        @media print {
                            body { margin: 0; }
                            .print-info { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <h1>Liste des Produits</h1>
                    <div class="print-info">
                        Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                    </div>
                    ${tableClone.outerHTML}
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
        }

        // Rendre la fonction accessible globalement
        window.printTable = printTable;

        // Fonction d'export PDF
        function exportToPDF() {
            // Initialiser jsPDF
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // En-tête du document
            doc.setFontSize(20);
            doc.setFont(undefined, 'bold');
            doc.text('Liste des Produits', 14, 22);
            
            doc.setFontSize(10);
            doc.setFont(undefined, 'normal');
            doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
            
            // Préparer les données du tableau
            const tableData = [];
            const tableColumns = ['Nom', 'Référence', 'Catégorie', 'Quantité', 'Prix'];
            
            $('#productsTable tbody tr:visible').each(function() {
                const row = $(this);
                const cells = row.find('td');
                
                if (cells.length > 0) {
                    const name = cells.eq(0).text().trim();
                    const reference = cells.eq(1).text().trim();
                    const category = cells.eq(2).text().trim();
                    const quantity = cells.eq(3).text().trim();
                    const price = cells.eq(4).text().trim();
                    
                    tableData.push([name, reference, category, quantity, price]);
                }
            });
            
            // Générer le tableau PDF
            doc.autoTable({
                head: [tableColumns],
                body: tableData,
                startY: 40,
                styles: {
                    fontSize: 9,
                    cellPadding: 3
                },
                headStyles: {
                    fillColor: [25, 118, 210],
                    textColor: 255,
                    fontStyle: 'bold'
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245]
                },
                columnStyles: {
                    0: { cellWidth: 40 }, // Nom
                    1: { cellWidth: 30 }, // Référence
                    2: { cellWidth: 35 }, // Catégorie
                    3: { cellWidth: 25 }, // Quantité
                    4: { cellWidth: 30 }  // Prix
                }
            });
            
            // Pied de page
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(8);
                doc.text('Page ' + i + ' sur ' + pageCount, 
                    doc.internal.pageSize.width - 40, 
                    doc.internal.pageSize.height - 10);
            }
            
            // Télécharger le PDF
            doc.save('liste_produits_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
        }

        // Rendre la fonction accessible globalement
        window.exportToPDF = exportToPDF;

        // Initialisation
        $(document).ready(function() {
            // Recherche en temps réel
            $('#searchInput').on('keyup', searchProducts);
            
            // Animation pour les boutons
            $('.btn-warning, .btn-danger').on('mouseenter', function() {
                $(this).css('transform', 'translateY(-2px)');
            }).on('mouseleave', function() {
                $(this).css('transform', 'translateY(0)');
            });

            // Les boutons utilisent maintenant onclick directement
        });
    </script>
</body>
</html>
