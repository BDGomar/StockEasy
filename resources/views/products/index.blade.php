<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- DataTables CSS avec thème personnalisé bleu/blanc -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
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
            margin: -2px;
            margin-bottom: -90px;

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

        /* Forcer le thème bleu/blanc pour DataTables */
        #productsTable_wrapper {
            background: white !important;
            background-color: white !important;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Ne pas forcer le fond blanc sur les boutons */
        #productsTable_wrapper .btn,
        #productsTable_wrapper .btn-primary,
        #productsTable_wrapper .btn-warning,
        #productsTable_wrapper .btn-danger,
        #productsTable_wrapper button {
            background-color: inherit !important;
        }

        #productsTable_wrapper .dataTables_length,
        #productsTable_wrapper .dataTables_filter,
        #productsTable_wrapper .dataTables_info,
        #productsTable_wrapper .dataTables_paginate {
            background: white !important;
            background-color: white !important;
            color: #333 !important;
        }

        /* Forcer le fond blanc pour tous les éléments du wrapper */
        #productsTable_wrapper .dataTables_length select,
        #productsTable_wrapper .dataTables_filter input,
        #productsTable_wrapper .dataTables_info,
        #productsTable_wrapper .dataTables_paginate .paginate_button {
            background: white !important;
            background-color: white !important;
        }

        #productsTable_wrapper .dataTables_length select,
        #productsTable_wrapper .dataTables_filter input {
            background: white !important;
            border: 1px solid #007bff !important;
            color: #333 !important;
        }

        #productsTable_wrapper .dataTables_paginate .paginate_button {
            background: white !important;
            border: 1px solid #007bff !important;
            color: #007bff !important;
        }

        #productsTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: #007bff !important;
            color: white !important;
        }

        #productsTable_wrapper .dataTables_paginate .pagate_button.current {
            background: #007bff !important;
            color: white !important;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            background: white !important;
        }

        .products-table thead {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%) !important;
            color: white !important;
        }

        .products-table th {
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%) !important;
            color: white !important;
        }

        .products-table th i {
            margin-right: 8px;
            opacity: 0.8;
        }

        .products-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
            background: white !important;
        }

        .products-table tbody tr:nth-child(even) {
            background: #f8f9fa !important;
        }

        .products-table tbody tr:hover {
            background-color: #e3f2fd !important;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.2);
        }

        .products-table td {
            padding: 18px 15px;
            vertical-align: middle;
            background: inherit !important;
        }

        /* Styles pour les lignes en rupture de stock */
        .products-table .low-stock {
            background-color: #ffebee !important;
            color: #c62828 !important;
        }

        .products-table .low-stock:hover {
            background-color: #ffcdd2 !important;
        }

        .products-table .low-stock td {
            background-color: inherit !important;
        }

        /* CSS pour forcer le style après le chargement */
        body {
            background: #f4f4f4 !important;
        }

        .container1 {
            background: white !important;
        }

        /* Forcer le style pour tous les éléments DataTables */
        .dataTables_wrapper {
            background: white !important;
            background-color: white !important;
        }

        .dataTables_wrapper * {
            background-color: white !important;
        }

        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate {
            background: white !important;
            background-color: white !important;
            color: #333 !important;
        }

        .dataTables_length select,
        .dataTables_filter input {
            background: white !important;
            background-color: white !important;
            border: 1px solid #007bff !important;
            color: #333 !important;
        }

        /* Actions du tableau - Style moderne comme les catégories */
        .table-actions {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .table-btn {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            position: relative;
            overflow: hidden;
        }

        .table-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .table-btn i {
            transition: transform 0.3s ease;
        }

        .table-btn:hover i {
            transform: scale(1.1);
        }

        /* Couleurs des boutons d'action */
        .table-btn.edit-btn {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: white;
        }

        .table-btn.delete-btn {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
        }

        /* Styles pour les boutons d'action dans le tableau (anciens - à supprimer progressivement) */
        .btn-warning {
            background-color: #ffc107 !important;
            color: #000 !important;
            border: 1px solid #ffc107 !important;
            padding: 5px 10px !important;
            font-size: 12px !important;
            border-radius: 4px !important;
            text-decoration: none !important;
            display: inline-block !important;
            margin: 2px !important;
        }

        .btn-warning:hover {
            background-color: #e0a800 !important;
            color: #000 !important;
            transform: translateY(-2px) !important;
        }

        .btn-danger {
            background-color: #dc3545 !important;
            color: #fff !important;
            border: 1px solid #dc3545 !important;
            padding: 5px 10px !important;
            font-size: 12px !important;
            border-radius: 4px !important;
            text-decoration: none !important;
            display: inline-block !important;
            margin: 2px !important;
        }

        .btn-danger:hover {
            background-color: #c82333 !important;
            color: #fff !important;
            transform: translateY(-2px) !important;
        }

        .btn-primary {
            background-color: #007bff !important;
            color: #fff !important;
            border: 1px solid #007bff !important;
            padding: 10px 15px !important;
            font-size: 14px !important;
            border-radius: 4px !important;
            text-decoration: none !important;
            display: inline-block !important;
            margin: 5px 0 !important;
        }

        .btn-primary:hover {
            background-color: #0056b3 !important;
            color: #fff !important;
        }

        /* Styles pour les boutons DataTables */
        .dataTables_wrapper .dt-buttons .dt-button {
            background-color: #28a745 !important;
            color: white !important;
            border: 1px solid #28a745 !important;
            border-radius: 4px !important;
            padding: 8px 12px !important;
            margin: 2px !important;
        }

        .dataTables_wrapper .dt-buttons .dt-button:hover {
            background-color: #218838 !important;
            color: white !important;
        }

        .dataTables_wrapper .paginate_button {
            background-color: white !important;
            color: #007bff !important;
            border: 1px solid #007bff !important;
            border-radius: 4px !important;
            padding: 8px 12px !important;
            margin: 2px !important;
        }

        .dataTables_wrapper .paginate_button:hover {
            background-color: #007bff !important;
            color: white !important;
        }

        .dataTables_wrapper .paginate_button.current {
            background-color: #007bff !important;
            color: white !important;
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
            padding: 7px 10px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: #ffc107; /* Couleur jaune pour le bouton Modifier */
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s, transform 0.2s; /* Ajout de transitions */
            margin-top: 1%;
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
                <button onclick="window.location.href='{{ route('products.create') }}'" class="btn-primary" style="margin: 0;">
                    <i class="fas fa-plus"></i> Ajouter un produit
                </button>
            </div>
        </div>

        <!-- DataTables fournira sa propre barre de recherche -->

       @if(Auth::user()->role === 'Admin')
            <button onclick="window.location.href='{{ route('invoices.index') }}'" class="btn btn-success mt-0" id="fact">Voir les Factures</button>
       @endif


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
                       <th style="width: 15%;">
                           <i class="fas fa-layer-group"></i> Quantité
                       </th>
                       <th style="width: 15%;">
                           <i class="fas fa-dollar-sign"></i> Prix
                       </th>
                   @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock')
                       <th style="width: 20%;">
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
                               @if($product->reference)
                                   <span style="font-family: monospace; background-color: #f8f9fa; padding: 2px 6px; border-radius: 3px; font-size: 12px;">
                                       {{ $product->reference }}
                                   </span>
                               @else
                                   <span style="color: #6c757d; font-style: italic;">Aucune référence</span>
                               @endif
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
                           <td class="actions-cell">
                               <div class="table-actions">
                                   <button class="table-btn edit-btn" onclick="window.location.href='{{ route('products.edit', $product->id) }}'" title="Modifier">
                                       <i class="fas fa-edit"></i>
                                   </button>
                                   <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                                       @csrf
                                       @method('DELETE')
                                       <button type="submit" 
                                               class="table-btn delete-btn" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')"
                                               title="Supprimer">
                                           <i class="fas fa-trash"></i>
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

    <!-- Scripts DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

    <script>
        function goBack() {
            window.history.back();
        }

        // Initialisation de DataTables
        $(document).ready(function() {
            // Détruire l'instance existante si elle existe
            if ($.fn.DataTable.isDataTable('#productsTable')) {
                $('#productsTable').DataTable().destroy();
            }
            
            // Compter le nombre de colonnes dynamiquement
            const columnCount = $('#productsTable thead th').length;
            const actionsColumnIndex = {{ Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock' ? '5' : '-1' }};
            
            $('#productsTable').DataTable({
                language: {
                    "decimal": "",
                    "emptyTable": "Aucune donnée disponible dans le tableau",
                    "info": "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
                    "infoEmpty": "Affichage de 0 à 0 sur 0 entrées",
                    "infoFiltered": "(filtré à partir de _MAX_ entrées au total)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Afficher _MENU_ entrées",
                    "loadingRecords": "Chargement...",
                    "processing": "Traitement en cours...",
                    "search": "Rechercher:",
                    "zeroRecords": "Aucun enregistrement correspondant trouvé",
                    "paginate": {
                        "first": "Premier",
                        "last": "Dernier",
                        "next": "Suivant",
                        "previous": "Précédent"
                    },
                    "aria": {
                        "sortAscending": ": activer pour trier la colonne par ordre croissant",
                        "sortDescending": ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Tous"]],
                responsive: true,
                autoWidth: false,
                columnDefs: [
                    { 
                        orderable: false, 
                        targets: actionsColumnIndex !== -1 ? [actionsColumnIndex] : []
                    }
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Exporter Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Liste des Produits',
                        messageTop: 'Liste des produits générée le ' + new Date().toLocaleDateString('fr-FR')
                    }
                ],
                initComplete: function() {
                    // Animation pour les boutons du tableau
                    $('.table-btn').on('mouseenter', function() {
                        $(this).css('transform', 'translateY(-2px)');
                    }).on('mouseleave', function() {
                        $(this).css('transform', 'translateY(0)');
                    });
                    
                    // Forcer le style bleu/blanc après initialisation
                    setTimeout(() => {
                        $('#productsTable_wrapper').css({
                            'background': 'white',
                            'background-color': 'white',
                            'border-radius': '8px',
                            'padding': '20px',
                            'box-shadow': '0 2px 8px rgba(0, 0, 0, 0.1)'
                        });
                        
                        // Forcer le style pour tous les éléments sauf les boutons
                        $('#productsTable_wrapper *').not('.btn, .btn-primary, .btn-warning, .btn-danger, button').css('background-color', 'white');
                        $('#productsTable_wrapper .dataTables_length, #productsTable_wrapper .dataTables_filter, #productsTable_wrapper .dataTables_info, #productsTable_wrapper .dataTables_paginate').css({
                            'background': 'white',
                            'background-color': 'white',
                            'color': '#333'
                        });
                        
                        // Forcer le style pour les inputs et selects
                        $('#productsTable_wrapper .dataTables_length select, #productsTable_wrapper .dataTables_filter input').css({
                            'background': 'white',
                            'background-color': 'white',
                            'border': '1px solid #007bff',
                            'color': '#333'
                        });
                    }, 100);
                }
            });
        });

        // Fonction pour réinitialiser DataTables (utile pour le chargement AJAX)
        function initializeProductsDataTable() {
            if (typeof $ !== 'undefined' && $.fn.DataTable) {
                if ($.fn.DataTable.isDataTable('#productsTable')) {
                    $('#productsTable').DataTable().destroy();
                }
                
                // Compter le nombre de colonnes dynamiquement
                const columnCount = $('#productsTable thead th').length;
                const actionsColumnIndex = {{ Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock' ? '5' : '-1' }};
                
                $('#productsTable').DataTable({
                    language: {
                        "decimal": "",
                        "emptyTable": "Aucune donnée disponible dans le tableau",
                        "info": "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
                        "infoEmpty": "Affichage de 0 à 0 sur 0 entrées",
                        "infoFiltered": "(filtré à partir de _MAX_ entrées au total)",
                        "infoPostFix": "",
                        "thousands": ",",
                        "lengthMenu": "Afficher _MENU_ entrées",
                        "loadingRecords": "Chargement...",
                        "processing": "Traitement en cours...",
                        "search": "Rechercher:",
                        "zeroRecords": "Aucun enregistrement correspondant trouvé",
                        "paginate": {
                            "first": "Premier",
                            "last": "Dernier",
                            "next": "Suivant",
                            "previous": "Précédent"
                        },
                        "aria": {
                            "sortAscending": ": activer pour trier la colonne par ordre croissant",
                            "sortDescending": ": activer pour trier la colonne par ordre décroissant"
                        }
                    },
                    pageLength: 10,
                    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Tous"]],
                    responsive: true,
                    autoWidth: false,
                    columnDefs: [
                        { 
                            orderable: false, 
                            targets: actionsColumnIndex !== -1 ? [actionsColumnIndex] : []
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [
                        {
                            extend: 'excel',
                            text: '<i class="fas fa-file-excel"></i> Exporter Excel',
                            className: 'btn btn-success btn-sm',
                            title: 'Liste des Produits',
                            messageTop: 'Liste des produits générée le ' + new Date().toLocaleDateString('fr-FR')
                        }
                    ],
                    initComplete: function() {
                        // Animation pour les boutons du tableau
                        $('.table-btn').on('mouseenter', function() {
                            $(this).css('transform', 'translateY(-2px)');
                        }).on('mouseleave', function() {
                            $(this).css('transform', 'translateY(0)');
                        });
                        
                        // Forcer le style bleu/blanc après initialisation
                        setTimeout(() => {
                            $('#productsTable_wrapper').css({
                                'background': 'white',
                                'background-color': 'white',
                                'border-radius': '8px',
                                'padding': '20px',
                                'box-shadow': '0 2px 8px rgba(0, 0, 0, 0.1)'
                            });
                            
                            // Forcer le style pour tous les éléments sauf les boutons
                            $('#productsTable_wrapper *').not('.btn, .btn-primary, .btn-warning, .btn-danger, button').css('background-color', 'white');
                            $('#productsTable_wrapper .dataTables_length, #productsTable_wrapper .dataTables_filter, #productsTable_wrapper .dataTables_info, #productsTable_wrapper .dataTables_paginate').css({
                                'background': 'white',
                                'background-color': 'white',
                                'color': '#333'
                            });
                            
                            // Forcer le style pour les inputs et selects
                            $('#productsTable_wrapper .dataTables_length select, #productsTable_wrapper .dataTables_filter input').css({
                                'background': 'white',
                                'background-color': 'white',
                                'border': '1px solid #007bff',
                                'color': '#333'
                            });
                        }, 100);
                    }
                });
            }
        }
    </script>
</body>
</html>
