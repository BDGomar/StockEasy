
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        @tailwind base;
        @tailwind components;
        @tailwind utilities;

        /* Assurez-vous que le body et html prennent toute la hauteur */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden; /* Empêche le scroll global */
        }
        
        body {
            padding-top: 70px; /* Compenser la navbar fixe */
            background-color: rgb(251, 251, 251) !important;
            /*background: linear-gradient(to left, rgb(55, 174, 243),white, rgb(42, 166, 228));*/
        }
        
        /* Styles pour la barre de navigation */
        .navbar-dashboard {
            height: 70px;
            background-color:rgb(94, 156, 218);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 1000;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .navbar-brand {
            color: brown !important;
            font-weight: bold;
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 24px;
        }
        
        .navbar-nav .nav-link {
            color: #333 !important;
            font-weight: 500;
        }
        
        .navbar-nav .nav-link:hover {
            color: #007bff !important;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .dropdown-item {
            color: #333;
            padding: 10px 20px;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #007bff;
        }

        /* Conteneur principal du dashboard */
        .dashboard-container {
            height: 100vh; /* Hauteur de la fenêtre d'affichage moins la navbar */
            display: flex;
            flex-direction: column;
            background: rgba(55, 55, 55);
            margin-top: 0;
            overflow: hidden; /* Empêche le scroll sur le conteneur principal */
        }

        /* Assurez-vous que la ligne prend toute la hauteur du conteneur */
        .row {
            flex: 1; /* Remplit l'espace restant dans le conteneur */
            display: flex;
            background-color: #9a7c37;
            height: 100%; /* Force la hauteur complète */
            overflow: hidden; /* Empêche le scroll sur la ligne */
        }

        /* La barre latérale prend toute la hauteur disponible */
        .sidebar {
            width: 200px; /* Largeur de la barre latérale */
            flex-direction: column;
            height: calc(100vh - 70px); /* Hauteur complète moins la navbar */
            background-color: rgb(178, 226, 202) !important;
            padding: 1rem;
            border-top: 5px solid #7ec8e8;
            border-right: 1px solid #dee2e6; /* Bordure droite pour séparation */
            position: fixed; /* Sidebar fixe */
            left: 0;
            top: 70px; /* Position sous la navbar */
            z-index: 999; /* Au-dessus du contenu */
            overflow-y: auto; /* Scroll vertical si nécessaire */
        }

        /* Conteneur des boutons */
        .button-container {
            display: flex;
            flex-direction: row; /* Disposition en ligne pour les groupes de boutons */
            height: auto; /* Hauteur automatique pour s'adapter au contenu */
            margin-left: 5px !important;
            gap: 0.5rem; /* Espacement réduit entre les groupes */
            flex-wrap: wrap; /* Permet le retour à la ligne si nécessaire */
        }
        #gauche{
            background: rgba(55, 55, 55);
        }

        /* Chaque groupe de boutons est affiché en colonne */
        .button-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex: 1; /* Chaque groupe prend une largeur égale */
            min-width: 0; /* Permet la réduction de largeur */
        }

        /* Style pour les boutons carrés */
        .btn-square {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 80px; /* Largeur réduite du bouton */
            height: 80px; /* Hauteur réduite du bouton */
            background-color: #f1f3f5; /* Couleur de fond du bouton */
            color: #fffefe; /* Couleur du texte */
            border: none;
            border-radius: 8px; /* Bordure arrondie si désiré */
            font-size: 0.8rem; /* Taille du texte réduite */
            font-weight: bold;
            text-align: center;
            padding: 5px;
            transition: background-color 0.5s, transform 0.9s; /* Transition pour l'effet au survol */
            margin-bottom: 5px; /* Espacement entre les boutons */
        }

        /* Style pour les icônes */
        .icon {
            width: 2rem; /* Largeur réduite de l'icône */
            height: 2rem; /* Hauteur réduite de l'icône */
            margin-bottom: 5px; /* Espacement entre l'icône et le texte */
            font-size: 1.2rem; /* Taille de l'icône */
        }
        .btn-square:hover {
            background-color: #007bff; /* Couleur du bouton au survol */
            transform: scale(1.05); /* Effet de zoom léger au survol */
        }
        /* Style pour le texte du bouton */
        .btn-square span {
            display: flexbox;
             /* Espacement entre l'icône et le texte */
        }

        /* Le contenu principal prend tout l'espace restant */
        .main-content {
            display: flex;
            flex-direction: column;
            flex: 1; /* Remplit l'espace restant */
            padding: 2rem;
            background-color: #f1cd8f; /* Couleur de fond pour le contenu principal */
            border-left: 1px solid #dee2e6; /* Bordure gauche pour séparation */
            margin-left: 200px; /* Compenser la sidebar fixe */
            width: calc(100% - 200px); /* Largeur complète moins la sidebar */
            height: 100vh; /* Hauteur complète moins la navbar */
            overflow-y: auto; /* Scroll vertical pour le contenu principal */
            overflow-x: hidden; /* Pas de scroll horizontal */
            position: relative; /* Position relative pour le contenu */
        }
        #photo{
            width: 100%;
            height: 110px;
            object-fit: cover;
            margin-bottom: 50px;

        }
        #entré{
            background-color: rgb(18, 207, 87);
        }
        #sortie{
            background-color: brown;
        }
        #stock{
            background-color: #50bbec;
        }
        #journal{
            background-color: #FFC107
        }
        #client{
            background-color: #3F51B5
        }
        #journal{
            background-color: cadetblue;
        }
        #bilan{
            background-color: burlywood;
        }
        #stat{
            background-color: rgb(22, 18, 233);
        }
        #cat{
            background: rgb(163, 131, 195);
        }
        #invoices{
            background: #28a745;
        }
        #reference{
            background: #17a2b8;
        }
        .bg-light {
    background-color: white !important; /* Remplacez par la couleur désirée */
}

/* Protection spécifique pour le bouton Client */
#client {
    background-color: #3F51B5 !important;
}
#board{
    text-align: center;
    margin-bottom: 30px;
    margin-top: 20px;
    font-weight: bold;
}
#menu{
    margin-top: -35px;

}
#gauche{
    background-color: rgba(234, 241, 241, 0.978) !important;
}
    #main-content{
    background-color: rgb(5, 57, 78) ;
}

/* Styles minimaux pour le dashboard - pas de forçage */
#main-content .table-container {
    margin: 20px 0;
}

#main-content .dataTables_wrapper {
    margin: 20px 0;
}
    </style>
</head>
<body>
    <!-- Navigation avec utilisateur connecté -->
    <nav class="navbar navbar-expand-md navbar-light navbar-dashboard">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">EasyStock</a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Left Side Of Navbar -->
                <ul class="navbar-nav mr-auto">

                </ul>

                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ml-auto">
                    <!-- Authentication Links -->
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <!-- Sidebar fixe -->
        <div class="sidebar" id="gauche">
            <h3 id="board">Tableau de bord</h3>
            <img src="{{ asset('images/easy.jpg') }}" alt="Logo" id="photo"><br><br>

            <div class="button-container" id="menu">
                <!-- Group 1 (left) -->
                <div class="button-group">
                    <button class="btn-square" onclick="loadContent('entry')" id="entré">
                        <i class="fa-solid fa-cart-shopping icon"></i>
                        <span>Entrée</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('stock')" id="stock">
                        <i class="fa-solid fa-box icon"></i>
                        <span>Stock</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('bilan')" id="bilan">
                        <i class="fa-solid fa-calendar-alt icon"></i>
                        <span>Bilan</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('statistics')" id="stat">
                        <i class="fa-solid fa-chart-bar icon"></i>
                        <span>Statistiques</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('invoices')" id="invoices">
                        <i class="fa-solid fa-file-invoice icon"></i>
                        <span>Factures</span>
                    </button>
                </div>
                <!-- Group 2 (right) -->
                <div class="button-group">
                    <button class="btn-square" onclick="loadContent('exit')" id="sortie">
                        <i class="fa-solid fa-cube icon"></i>
                        <span>Sortie</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('journal')" id="journal">
                        <i class="fa-solid fa-book icon"></i>
                        <span>Journal</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('client')" id="client">
                        <i class="fa-solid fa-user icon"></i>
                        <span>Client</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('category')" id="cat">
                        <i class="fa-solid fa-tags icon"></i>
                        <span>Catégorie</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('reference')" id="reference">
                        <i class="fa-solid fa-barcode icon"></i>
                        <span>Référence</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content scrollable -->
        <div class="main-content" id="main-content">
            <!-- Zone pour les messages de succès/erreur -->
            <div id="message-container" style="margin-bottom: 20px;"></div>
        </div>
    </div>

    <!-- Charger jQuery et DataTables pour le dashboard -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    
    <!-- Bibliothèques pour l'export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    
    <!-- Bibliothèque pour l'export Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    
    <!-- Fichier JS commun pour les fonctions d'export -->
    <script src="{{ asset('js/dashboard-common.js') }}"></script>
    
    <!-- Bootstrap JS pour les dropdowns -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
        // Charger le contenu de la liste des produits par défaut
        loadContent('stock');  // Assurez-vous que 'stock' correspond à la route '/products'
        
        // Vérifier s'il y a un onglet actif à charger (après redirection)
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab') || '{{ session("active_tab") }}';
        if (activeTab) {
            loadContent(activeTab);
        }
        
        // Afficher les messages de session
        showSessionMessages();
    });

    function loadContent(section) {
    // Effacer les messages précédents
    clearMessages();
    
    if (section === 'category') {
        // Afficher un indicateur de chargement
        document.getElementById('main-content').innerHTML = 
            '<div style="padding: 40px; text-align: center;">' +
            '<i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>' +
            '<p style="margin-top: 10px;">Chargement des catégories...</p>' +
            '</div>';
            
        fetch('/categories')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur de chargement: ' + response.status);
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                showSessionMessages(); // Afficher les messages après le chargement
                
                // Initialiser DataTables après le chargement du contenu
                setTimeout(() => {
                    initializeDataTables();
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement des catégories:', error);
                document.getElementById('main-content').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger les catégories. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
            });
    } else if (section.startsWith('category/')) {
        const category = section.split('/')[1];
        fetch(`/categories/${category}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'journal') {
            fetch('/history')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('main-content').innerHTML = html;
                });
        }else if (section === 'entry') {
        fetch('/products/create')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'exit') {
        fetch('/exit-product')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'stock') {
        // Afficher un indicateur de chargement
        document.getElementById('main-content').innerHTML = 
            '<div style="padding: 40px; text-align: center;">' +
            '<i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>' +
            '<p style="margin-top: 10px;">Chargement des produits...</p>' +
            '</div>';
            
        fetch('/products')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                
                // Initialiser DataTables après le chargement du contenu
                setTimeout(() => {
                    if (typeof initializeProductsDataTable === 'function') {
                        initializeProductsDataTable();
                    } else {
                        // Fallback si la fonction n'est pas disponible
                        if (typeof $ !== 'undefined' && $.fn.DataTable) {
                            const columnCount = $('#productsTable thead th').length;
                            const actionsColumnIndex = columnCount - 1;
                            
                            $('#productsTable').DataTable({
                                language: {
                                    "search": "Rechercher:",
                                    "paginate": {
                                        "first": "Premier",
                                        "last": "Dernier", 
                                        "next": "Suivant",
                                        "previous": "Précédent"
                                    }
                                },
                                pageLength: 10,
                                responsive: true,
                                columnDefs: [
                                    { orderable: false, targets: [actionsColumnIndex] }
                                ]
                            });
                        }
                    }
                    
                    // Réattacher les événements pour les boutons d'export
                    attachExportButtons();
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement des produits:', error);
                document.getElementById('main-content').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger les produits. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
            });
    } else if (section === 'statistics') {
        fetch('/statistics')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    }else if (section === 'client') {
        fetch('/clients')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Initialiser le compteur de clients après le chargement du contenu
                setTimeout(() => {
                    if (typeof updateClientCount === 'function') {
                        updateClientCount();
                    }
                }, 100);
            });
    }else if (section === 'bilan') {
    fetch('/bilans')
        .then(response => response.text())
        .then(html => {
            document.getElementById('main-content').innerHTML = html;
        });
    }else if (section === 'invoices') {
        fetch('/invoices')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Initialiser le filtre de date après le chargement du contenu
                setTimeout(() => {
                    if (typeof initializeDateFilter === 'function') {
                        initializeDateFilter();
                    }
                }, 100);
            });
    }else if (section === 'reference') {
        // Pour l'instant, afficher un message de développement
        document.getElementById('main-content').innerHTML = 
            '<div style="padding: 40px; text-align: center;">' +
            '<h2>Gestion des Références</h2>' +
            '<p>Cette fonctionnalité est en cours de développement.</p>' +
            '<p>Ici vous pourrez gérer les références des produits.</p>' +
            '</div>';
    }
    }

    // Fonctions pour la gestion des catégories
    function showAddCategoryForm() {
        const form = document.getElementById('addCategoryForm');
        const input = document.querySelector('input[name="category"]');
        if (form) {
            form.style.display = 'block';
            if (input) input.focus();
        }
    }

    function hideAddCategoryForm() {
        const form = document.getElementById('addCategoryForm');
        const input = document.querySelector('input[name="category"]');
        if (form) {
            form.style.display = 'none';
            if (input) input.value = '';
        }
    }

    // Fonctions pour la gestion des catégories
    function confirmDelete(categoryId, categoryName) {
        if (confirm(`Êtes-vous sûr de vouloir supprimer la catégorie "${categoryName}" ?\n\nCette action est irréversible.`)) {
            document.getElementById('delete-form-' + categoryId).submit();
        }
    }

    function showDeleteError() {
        // Supprimer les messages d'erreur existants
        const existingError = document.querySelector('.delete-error');
        if (existingError) {
            existingError.remove();
        }

        // Créer le message d'erreur
        const errorDiv = document.createElement('div');
        errorDiv.className = 'delete-error';
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
            Impossible de supprimer cette catégorie car elle contient des produits.
        `;

        // Ajouter au body
        document.body.appendChild(errorDiv);

        // Supprimer automatiquement après 4 secondes
        setTimeout(() => {
            if (errorDiv.parentElement) {
                errorDiv.remove();
            }
        }, 4000);
    }

    // Fonction de recherche
    function searchCategories() {
        const searchInput = document.getElementById('searchInput');
        if (!searchInput) return;
        
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('.category-row');
        const noResults = document.getElementById('noResults');
        let visibleCount = 0;

        rows.forEach(row => {
            const categoryName = row.getAttribute('data-category-name');
            if (categoryName && categoryName.includes(searchTerm)) {
                row.classList.remove('hidden');
                visibleCount++;
            } else {
                row.classList.add('hidden');
            }
        });

        // Afficher/masquer le message "aucun résultat"
        if (noResults) {
            if (visibleCount === 0 && searchTerm !== '') {
                noResults.style.display = 'block';
                const tableContainer = document.querySelector('.table-container');
                if (tableContainer) tableContainer.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                const tableContainer = document.querySelector('.table-container');
                if (tableContainer) tableContainer.style.display = 'block';
            }
        }
    }

    // Fonction pour initialiser DataTables
    function initializeDataTables() {
        // Vérifier si jQuery et DataTables sont disponibles
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            // Détruire l'instance existante si elle existe
            if ($.fn.DataTable.isDataTable('#categoriesTable')) {
                $('#categoriesTable').DataTable().destroy();
            }
            
            // Initialiser DataTables
            $('#categoriesTable').DataTable({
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
                columnDefs: [
                    { orderable: false, targets: [0, 4] } // Désactiver le tri sur couleur et actions
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Exporter Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Liste des Catégories',
                        messageTop: 'Liste des catégories générée le ' + new Date().toLocaleDateString('fr-FR')
                    }
                ],
                initComplete: function() {
                    // Masquer le message "aucun résultat" car DataTables le gère
                    const noResults = document.getElementById('noResults');
                    if (noResults) {
                        noResults.style.display = 'none';
                    }
                    
                    // Réinitialiser les événements des boutons
                    initializeButtonEvents();
                }
            });
        } else {
            console.log('DataTables non disponible, utilisation de la recherche manuelle');
            // Fallback vers la recherche manuelle
            initializeManualSearch();
        }
    }

    // Fonction pour initialiser DataTables des produits
    function initializeProductsDataTable() {
        // Vérifier si jQuery et DataTables sont disponibles
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            // Détruire l'instance existante si elle existe
            if ($.fn.DataTable.isDataTable('#productsTable')) {
                $('#productsTable').DataTable().destroy();
            }
            
            // Compter le nombre de colonnes dynamiquement
            const columnCount = $('#productsTable thead th').length;
            const actionsColumnIndex = columnCount - 1; // Dernière colonne (Actions)
            
            // Vérifier que l'index est valide
            if (actionsColumnIndex < 0 || actionsColumnIndex >= columnCount) {
                console.warn('Index de colonne Actions invalide:', actionsColumnIndex, 'pour', columnCount, 'colonnes');
                return; // Arrêter l'initialisation si l'index est invalide
            }
            
            // Initialiser DataTables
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
                        targets: [actionsColumnIndex]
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
                        if (!$(this).hasClass('disabled')) {
                            $(this).css('transform', 'translateY(-2px)');
                        }
                    }).on('mouseleave', function() {
                        $(this).css('transform', 'translateY(0)');
                    });
                    
                    // Pas de forçage de styles - laissons le CSS naturel faire son travail
                }
            });
        } else {
            console.log('DataTables non disponible pour les produits');
        }
    }

    // Fonction pour initialiser les événements des boutons
    function initializeButtonEvents() {
        // Animation pour les boutons du tableau
        $('.table-btn').off('mouseenter mouseleave').on('mouseenter', function() {
            if (!$(this).hasClass('disabled')) {
                $(this).css('transform', 'translateY(-2px)');
            }
        }).on('mouseleave', function() {
            $(this).css('transform', 'translateY(0)');
        });
    }

    // Fonction de fallback pour la recherche manuelle
    function initializeManualSearch() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', searchCategories);
        }
        
        const printBtn = document.getElementById('printBtn');
        if (printBtn) {
            printBtn.addEventListener('click', printCategories);
        }
    }

    // Fonction d'impression
    function printCategories() {
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        const table = document.querySelector('.categories-table');
        if (!table) {
            alert('Aucun tableau à imprimer trouvé');
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Supprimer les boutons d'action pour l'impression
        const actionCells = tableClone.querySelectorAll('.actions-cell');
        actionCells.forEach(cell => {
            cell.innerHTML = '-';
        });

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Catégories</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                    th { background-color: #f2f2f2; font-weight: bold; }
                    .color-indicator { width: 20px; height: 20px; border-radius: 50%; border: 1px solid #000; }
                    .products-count { padding: 4px 8px; border-radius: 12px; font-size: 11px; }
                    .has-products { background-color: #d4edda; color: #155724; }
                    .no-products { background-color: #f8d7da; color: #721c24; }
                </style>
            </head>
            <body>
                <h1>Liste des Catégories</h1>
                <p>Date d'impression: ${new Date().toLocaleDateString('fr-FR')}</p>
                ${tableClone.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.print();
    }

    // Gestion des événements avec délégation
    document.addEventListener('click', function(event) {
        // Bouton d'ajout de catégorie
        if (event.target && event.target.id === 'addCategoryBtn') {
            showAddCategoryForm();
        }
        
        // Bouton d'annulation
        if (event.target && event.target.id === 'cancelCategoryBtn') {
            hideAddCategoryForm();
        }

        // Bouton d'impression
        if (event.target && event.target.id === 'printBtn') {
            printCategories();
        }
        
        // Masquer le formulaire si on clique en dehors
        const form = document.getElementById('addCategoryForm');
        const button = document.getElementById('addCategoryBtn');
        
        if (form && form.style.display === 'block' && 
            !form.contains(event.target) && 
            event.target !== button) {
            hideAddCategoryForm();
        }
    });

    // Ajouter l'événement de recherche
    document.addEventListener('input', function(event) {
        if (event.target && event.target.id === 'searchInput') {
            searchCategories();
        }
    });

    // Fonctions pour gérer les messages
    function showSessionMessages() {
        const successMessage = '{{ session("success") }}';
        const errorMessage = '{{ session("error") }}';
        
        if (successMessage) {
            showMessage(successMessage, 'success');
        }
        
        if (errorMessage) {
            showMessage(errorMessage, 'error');
        }
    }

    function showMessage(message, type) {
        let container = document.getElementById('message-container');
        if (!container) {
            // Créer le conteneur s'il n'existe pas
            container = document.createElement('div');
            container.id = 'message-container';
            container.style.cssText = 'margin-bottom: 20px;';
            
            const mainContent = document.getElementById('main-content');
            if (mainContent) {
                mainContent.insertBefore(container, mainContent.firstChild);
            } else {
                return; // Si main-content n'existe pas, on ne peut rien faire
            }
        }
        
        const messageDiv = document.createElement('div');
        
        messageDiv.style.cssText = `
            padding: 12px 20px;
            margin-bottom: 15px;
            border-radius: 4px;
            font-weight: 500;
            animation: slideIn 0.3s ease-out;
        `;
        
        if (type === 'success') {
            messageDiv.style.backgroundColor = '#d4edda';
            messageDiv.style.color = '#155724';
            messageDiv.style.border = '1px solid #c3e6cb';
        } else {
            messageDiv.style.backgroundColor = '#f8d7da';
            messageDiv.style.color = '#721c24';
            messageDiv.style.border = '1px solid #f5c6cb';
        }
        
        messageDiv.innerHTML = `
            ${message}
            <button onclick="this.parentElement.remove()" style="
                float: right; 
                background: none; 
                border: none; 
                font-size: 18px; 
                cursor: pointer; 
                margin-left: 10px;
                color: inherit;
            ">×</button>
        `;
        
        container.appendChild(messageDiv);
        
        // Auto-suppression après 5 secondes
        setTimeout(() => {
            if (messageDiv.parentElement) {
                messageDiv.remove();
            }
        }, 5000);
    }

    function clearMessages() {
        const container = document.getElementById('message-container');
        if (container) {
            container.innerHTML = '';
        }
        // Si le conteneur n'existe pas, on n'a rien à effacer
    }

    // CSS pour l'animation et les fonctionnalités des catégories
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Styles pour les messages d'erreur */
        .delete-error {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #1976d2, #1565c0);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
            z-index: 1000;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Styles pour les lignes cachées */
        .category-row.hidden {
            display: none !important;
        }
    `;
    document.head.appendChild(style);
    
    // Fonction d'export PDF pour le dashboard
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
    
    // Fonction de recherche simple pour le dashboard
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

    // Fonctions d'export pour le dashboard
    function printTable() {
        console.log('Fonction printTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        console.log('Tableau trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau à imprimer trouvé dans le contenu principal');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Supprimer les boutons d'action pour l'impression
        const actionCells = tableClone.querySelectorAll('td:last-child');
        actionCells.forEach(cell => {
            if (cell.querySelector('.btn-warning, .btn-danger, .btn-primary')) {
                cell.innerHTML = '-';
            }
        });

        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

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

    // Fonction d'impression spécifique pour les factures
    function printInvoicesTable() {
        console.log('Fonction printInvoicesTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        console.log('Tableau de factures trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de factures à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Modifier l'en-tête du tableau pour afficher "Liste des factures"
        const thead = tableClone.querySelector('thead');
        if (thead) {
            thead.innerHTML = `
                <tr>
                    <th colspan="6" style="text-align: center; font-size: 18px; padding: 20px; background-color: #1976d2; color: white;">
                        Liste des factures
                    </th>
                </tr>
                <tr>
                    <th>Produit</th>
                    <th>Client</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            `;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Factures</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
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

    function exportToPDF() {
        console.log('Fonction exportToPDF appelée');
        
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
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau trouvé pour l\'export PDF');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        console.log('Nombre de lignes pour PDF:', rows.length);
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 5) {
                const name = cells[0].textContent.trim();
                const reference = cells[1].textContent.trim();
                const category = cells[2].textContent.trim();
                const quantity = cells[3].textContent.trim();
                const price = cells[4].textContent.trim();
                
                tableData.push([name, reference, category, quantity, price]);
            }
        });
        
        if (tableData.length === 0) {
            alert('Aucune donnée trouvée pour l\'export PDF');
            return;
        }
        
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

    // Fonction pour appliquer le filtre par date des factures
    function applyDateFilter() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (!table) {
            alert('Aucun tableau trouvé dans le contenu principal');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Filtrage des factures...');
        console.log('Date de début:', startDate);
        console.log('Date de fin:', endDate);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const dateCell = row.querySelector('td:last-child'); // Dernière colonne (Date)
            if (!dateCell) {
                console.log('Pas de cellule de date trouvée pour la ligne', index);
                return;
            }
            
            const cellDate = dateCell.textContent.trim();
            console.log('Date de la facture:', cellDate);
            
            const invoiceDate = parseDate(cellDate);
            console.log('Date parsée:', invoiceDate);
            
            let showRow = true;
            
            if (startDate) {
                const startDateObj = new Date(startDate);
                if (invoiceDate < startDateObj) {
                    showRow = false;
                    console.log('Facture masquée: date antérieure à la date de début');
                }
            }
            
            if (endDate) {
                const endDateObj = new Date(endDate);
                if (invoiceDate > endDateObj) {
                    showRow = false;
                    console.log('Facture masquée: date postérieure à la date de fin');
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Facture visible:', cellDate);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de factures visibles:', visibleCount);
        
        // Afficher un message si aucun résultat
        showFilterMessage(visibleCount);
    }
    
    // Fonction pour effacer le filtre des factures
    function clearDateFilter() {
        document.getElementById('startDate').value = '';
        document.getElementById('endDate').value = '';
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre effacé, toutes les factures sont visibles');
        }
        
        // Masquer le message de filtre
        hideFilterMessage();
    }
    
    // Fonction pour parser la date française (dd/mm/yyyy)
    function parseDate(dateString) {
        const parts = dateString.split(' ');
        const datePart = parts[0]; // "dd/mm/yyyy"
        const [day, month, year] = datePart.split('/');
        return new Date(year, month - 1, day);
    }
    
    // Fonction pour afficher un message de filtre
    function showFilterMessage(visibleCount) {
        // Supprimer l'ancien message s'il existe
        hideFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container');
        const table = mainContent.querySelector('.table-responsive');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message');
            return;
        }
        
        if (visibleCount === 0) {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'filterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Aucune facture trouvée pour la période sélectionnée.';
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucune facture trouvée');
        } else {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'filterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} facture(s) trouvée(s) pour la période sélectionnée.`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} factures trouvées`);
        }
    }
    
    // Fonction pour masquer le message de filtre
    function hideFilterMessage() {
        const messageDiv = document.getElementById('filterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }
    
    // Fonction pour initialiser les dates par défaut
    function initializeDateFilter() {
        const today = new Date();
        const thirtyDaysAgo = new Date(today);
        thirtyDaysAgo.setDate(today.getDate() - 30);
        
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        
        if (startDateInput && endDateInput) {
            endDateInput.value = today.toISOString().split('T')[0];
            startDateInput.value = thirtyDaysAgo.toISOString().split('T')[0];
            console.log('Filtre de date initialisé avec les 30 derniers jours');
        }
    }

    // Fonction pour rechercher des clients par nom ou téléphone
    function searchClients() {
        const searchTerm = document.getElementById('clientSearchInput').value.toLowerCase().trim();
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.client-table tbody');
        
        if (!table) {
            console.log('Tableau des clients non trouvé');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Recherche de clients...');
        console.log('Terme de recherche:', searchTerm);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const nameCell = row.querySelector('td:first-child'); // Première colonne (Nom)
            const phoneCell = row.querySelector('td:last-child'); // Dernière colonne (Téléphone)
            
            if (!nameCell || !phoneCell) {
                console.log('Cellules non trouvées pour la ligne', index);
                return;
            }
            
            const clientName = nameCell.textContent.toLowerCase().trim();
            const clientPhone = phoneCell.textContent.toLowerCase().trim();
            
            console.log('Client:', clientName, 'Téléphone:', clientPhone);
            
            let showRow = false;
            
            if (searchTerm === '') {
                showRow = true; // Afficher tous si pas de recherche
            } else {
                // Rechercher dans le nom ou le téléphone
                if (clientName.includes(searchTerm) || clientPhone.includes(searchTerm)) {
                    showRow = true;
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Client visible:', clientName);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de clients visibles:', visibleCount);
        
        // Mettre à jour le compteur
        updateClientCount();
        
        // Afficher un message si aucun résultat
        showClientFilterMessage(visibleCount, searchTerm);
    }
    
    // Fonction pour effacer le filtre des clients
    function clearClientFilter() {
        const searchInput = document.getElementById('clientSearchInput');
        if (searchInput) {
            searchInput.value = '';
        }
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.client-table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre des clients effacé, tous les clients sont visibles');
        }
        
        // Mettre à jour le compteur
        updateClientCount();
        
        // Masquer le message de filtre
        hideClientFilterMessage();
    }
    
    // Fonction pour mettre à jour le compteur de clients
    function updateClientCount() {
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.client-table tbody');
        const countElement = mainContent.querySelector('#clientCount');
        
        if (table && countElement) {
            const visibleRows = table.querySelectorAll('tr[style=""], tr:not([style])');
            const totalRows = table.querySelectorAll('tr');
            
            let visibleCount = 0;
            visibleRows.forEach(row => {
                if (row.style.display !== 'none') {
                    visibleCount++;
                }
            });
            
            countElement.textContent = `${visibleCount} client(s) affiché(s) sur ${totalRows.length} total`;
            console.log(`Compteur mis à jour: ${visibleCount}/${totalRows.length} clients`);
        }
    }
    
    // Fonction pour afficher un message de filtre des clients
    function showClientFilterMessage(visibleCount, searchTerm) {
        // Supprimer l'ancien message s'il existe
        hideClientFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container1');
        const table = mainContent.querySelector('.table-container');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message des clients');
            return;
        }
        
        if (visibleCount === 0 && searchTerm !== '') {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'clientFilterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> Aucun client trouvé pour "${searchTerm}".`;
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucun client trouvé');
        } else if (visibleCount > 0 && searchTerm !== '') {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'clientFilterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} client(s) trouvé(s) pour "${searchTerm}".`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} clients trouvés`);
        }
    }
    
    // Fonction pour masquer le message de filtre des clients
    function hideClientFilterMessage() {
        const messageDiv = document.getElementById('clientFilterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }
    
    // Fonction pour imprimer le tableau des clients
    function printClientsTable() {
        console.log('Fonction printClientsTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.client-table') || mainContent.querySelector('table');
        
        console.log('Tableau des clients trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de clients à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Clients</title>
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
                <h1>Liste des Clients</h1>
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
    
    // Fonction pour exporter les clients en Excel
    function exportClientsToExcel() {
        console.log('Fonction exportClientsToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.client-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de clients trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Nom', 'Téléphone']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 2) {
                const name = cells[0].textContent.trim();
                const phone = cells[1].textContent.trim();
                data.push([name, phone]);
            }
        });
        
        if (data.length <= 1) {
            alert('Aucune donnée à exporter');
            return;
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 30 }, // Nom
            { wch: 20 }  // Téléphone
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Clients');
        
        // Télécharger le fichier
        const fileName = 'clients_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel des clients terminé');
    }

    // Fonction pour appliquer le filtre par date des bilans
    function applyBilanDateFilter() {
        const startDate = document.getElementById('bilanStartDate').value;
        const endDate = document.getElementById('bilanEndDate').value;
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (!table) {
            console.log('Tableau des bilans non trouvé');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Filtrage des bilans...');
        console.log('Date de début:', startDate);
        console.log('Date de fin:', endDate);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const dateCell = row.querySelector('td:first-child'); // Première colonne (Date)
            if (!dateCell) {
                console.log('Pas de cellule de date trouvée pour la ligne', index);
                return;
            }
            
            const cellDate = dateCell.textContent.trim();
            console.log('Date du bilan:', cellDate);
            
            const bilanDate = parseDate(cellDate);
            console.log('Date parsée:', bilanDate);
            
            let showRow = true;
            
            if (startDate) {
                const startDateObj = new Date(startDate);
                if (bilanDate < startDateObj) {
                    showRow = false;
                    console.log('Bilan masqué: date antérieure à la date de début');
                }
            }
            
            if (endDate) {
                const endDateObj = new Date(endDate);
                if (bilanDate > endDateObj) {
                    showRow = false;
                    console.log('Bilan masqué: date postérieure à la date de fin');
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Bilan visible:', cellDate);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de bilans visibles:', visibleCount);
        
        // Afficher un message si aucun résultat
        showBilanFilterMessage(visibleCount);
    }
    
    // Fonction pour effacer le filtre des bilans
    function clearBilanDateFilter() {
        document.getElementById('bilanStartDate').value = '';
        document.getElementById('bilanEndDate').value = '';
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre des bilans effacé, tous les bilans sont visibles');
        }
        
        // Masquer le message de filtre
        hideBilanFilterMessage();
    }
    
    // Fonction pour afficher un message de filtre des bilans
    function showBilanFilterMessage(visibleCount) {
        // Supprimer l'ancien message s'il existe
        hideBilanFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container');
        const table = mainContent.querySelector('.table-responsive');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message des bilans');
            return;
        }
        
        if (visibleCount === 0) {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'bilanFilterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Aucun bilan trouvé pour la période sélectionnée.';
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucun bilan trouvé');
        } else {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'bilanFilterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} bilan(s) trouvé(s) pour la période sélectionnée.`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} bilans trouvés`);
        }
    }
    
    // Fonction pour masquer le message de filtre des bilans
    function hideBilanFilterMessage() {
        const messageDiv = document.getElementById('bilanFilterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }
    
    // Fonction pour appliquer le filtre du journal
    function applyJournalFilter() {
        const type = document.getElementById('journalType').value.toLowerCase().trim();
        const product = document.getElementById('journalProduct').value.toLowerCase().trim();
        const startDate = document.getElementById('journalStartDate').value;
        const endDate = document.getElementById('journalEndDate').value;
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table tbody');
        
        if (!table) {
            console.log('Tableau du journal non trouvé');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Filtrage du journal...');
        console.log('Type:', type);
        console.log('Produit:', product);
        console.log('Date de début:', startDate);
        console.log('Date de fin:', endDate);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 3) {
                console.log('Pas assez de cellules pour la ligne', index);
                return;
            }
            
            const productCell = cells[0]; // Première colonne (Produit)
            const typeCell = cells[1]; // Deuxième colonne (Type)
            const dateCell = cells[3]; // Quatrième colonne (Date)
            
            const productName = productCell.textContent.toLowerCase().trim();
            const transactionType = typeCell.textContent.toLowerCase().trim();
            const cellDate = dateCell.textContent.trim();
            
            console.log('Transaction:', productName, type, cellDate);
            
            let showRow = true;
            
            // Filtre par type
            if (type && !transactionType.includes(type)) {
                showRow = false;
                console.log('Transaction masquée: type ne correspond pas');
            }
            
            // Filtre par produit
            if (product && !productName.includes(product)) {
                showRow = false;
                console.log('Transaction masquée: produit ne correspond pas');
            }
            
            // Filtre par date
            if (showRow && (startDate || endDate)) {
                const transactionDate = parseDate(cellDate);
                
                if (startDate) {
                    const startDateObj = new Date(startDate);
                    if (transactionDate < startDateObj) {
                        showRow = false;
                        console.log('Transaction masquée: date antérieure à la date de début');
                    }
                }
                
                if (endDate) {
                    const endDateObj = new Date(endDate);
                    if (transactionDate > endDateObj) {
                        showRow = false;
                        console.log('Transaction masquée: date postérieure à la date de fin');
                    }
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Transaction visible:', productName, transactionType);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de transactions visibles:', visibleCount);
        
        // Afficher un message si aucun résultat
        showJournalFilterMessage(visibleCount);
    }
    
    // Fonction pour effacer le filtre du journal
    function clearJournalFilter() {
        document.getElementById('journalType').value = '';
        document.getElementById('journalProduct').value = '';
        document.getElementById('journalStartDate').value = '';
        document.getElementById('journalEndDate').value = '';
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre du journal effacé, toutes les transactions sont visibles');
        }
        
        // Masquer le message de filtre
        hideJournalFilterMessage();
    }
    
    // Fonction pour afficher un message de filtre du journal
    function showJournalFilterMessage(visibleCount) {
        // Supprimer l'ancien message s'il existe
        hideJournalFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container1');
        const table = mainContent.querySelector('.custom-table');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message du journal');
            return;
        }
        
        if (visibleCount === 0) {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'journalFilterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Aucune transaction trouvée pour les critères sélectionnés.';
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucune transaction trouvée');
        } else {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'journalFilterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} transaction(s) trouvée(s) pour les critères sélectionnés.`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} transactions trouvées`);
        }
    }
    
    // Fonction pour masquer le message de filtre du journal
    function hideJournalFilterMessage() {
        const messageDiv = document.getElementById('journalFilterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }

    // Fonction pour imprimer le tableau des bilans
    function printBilansTable() {
        console.log('Fonction printBilansTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        console.log('Tableau des bilans trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de bilans à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Bilan des Encaissements</title>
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
                <h1>Bilan des Encaissements</h1>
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
    
    // Fonction pour exporter les bilans en PDF
    function exportBilansToPDF() {
        console.log('Fonction exportBilansToPDF appelée');
        
        // Initialiser jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // En-tête du document
        doc.setFontSize(20);
        doc.setFont(undefined, 'bold');
        doc.text('Bilan des Encaissements', 14, 22);
        
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
        
        // Préparer les données du tableau
        const tableData = [];
        const tableColumns = ['Date', 'Montant', 'Utilisateur'];
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de bilans trouvé pour l\'export PDF');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        console.log('Nombre de lignes pour PDF:', rows.length);
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 3) {
                const date = cells[0].textContent.trim();
                const montant = cells[1].textContent.trim();
                const utilisateur = cells[2].textContent.trim();
                
                tableData.push([date, montant, utilisateur]);
            }
        });
        
        if (tableData.length === 0) {
            alert('Aucune donnée trouvée pour l\'export PDF');
            return;
        }
        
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
                0: { cellWidth: 50 }, // Date
                1: { cellWidth: 60 }, // Montant
                2: { cellWidth: 50 }  // Utilisateur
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
        doc.save('bilan_encaissements_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
    }
    
    // Fonction pour exporter les bilans en Excel
    function exportBilansToExcel() {
        console.log('Fonction exportBilansToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de bilans trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Date', 'Montant', 'Utilisateur']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 3) {
                const date = cells[0].textContent.trim();
                const montant = cells[1].textContent.trim();
                const utilisateur = cells[2].textContent.trim();
                data.push([date, montant, utilisateur]);
            }
        });
        
        if (data.length <= 1) {
            alert('Aucune donnée à exporter');
            return;
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 15 }, // Date
            { wch: 20 }, // Montant
            { wch: 25 }  // Utilisateur
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Bilans');
        
        // Télécharger le fichier
        const fileName = 'bilan_encaissements_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel des bilans terminé');
    }
    
    // Fonction pour imprimer le tableau du journal
    function printJournalTable() {
        console.log('Fonction printJournalTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table') || mainContent.querySelector('table');
        
        console.log('Tableau du journal trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau du journal à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Journal des Transactions</title>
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
                <h1>Journal des Transactions</h1>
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
    
    // Fonction pour exporter le journal en PDF
    function exportJournalToPDF() {
        console.log('Fonction exportJournalToPDF appelée');
        
        // Initialiser jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // En-tête du document
        doc.setFontSize(20);
        doc.setFont(undefined, 'bold');
        doc.text('Journal des Transactions', 14, 22);
        
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
        
        // Préparer les données du tableau
        const tableData = [];
        const tableColumns = ['Produit', 'Type', 'Quantité', 'Date', 'Utilisateur'];
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau du journal trouvé pour l\'export PDF');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        console.log('Nombre de lignes pour PDF:', rows.length);
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 4) {
                const produit = cells[0].textContent.trim();
                const type = cells[1].textContent.trim();
                const quantite = cells[2].textContent.trim();
                const date = cells[3].textContent.trim();
                const utilisateur = cells.length > 4 ? cells[4].textContent.trim() : '';
                
                tableData.push([produit, type, quantite, date, utilisateur]);
            }
        });
        
        if (tableData.length === 0) {
            alert('Aucune donnée trouvée pour l\'export PDF');
            return;
        }
        
        // Générer le tableau PDF
        doc.autoTable({
            head: [tableColumns],
            body: tableData,
            startY: 40,
            styles: {
                fontSize: 8,
                cellPadding: 2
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
                0: { cellWidth: 40 }, // Produit
                1: { cellWidth: 20 }, // Type
                2: { cellWidth: 20 }, // Quantité
                3: { cellWidth: 30 }, // Date
                4: { cellWidth: 30 }  // Utilisateur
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
        doc.save('journal_transactions_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
    }
    
    // Fonction pour exporter le journal en Excel
    function exportJournalToExcel() {
        console.log('Fonction exportJournalToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau du journal trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Produit', 'Type', 'Quantité', 'Date', 'Utilisateur']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 4) {
                const produit = cells[0].textContent.trim();
                const type = cells[1].textContent.trim();
                const quantite = cells[2].textContent.trim();
                const date = cells[3].textContent.trim();
                const utilisateur = cells.length > 4 ? cells[4].textContent.trim() : '';
                data.push([produit, type, quantite, date, utilisateur]);
            }
        });
        
        if (data.length <= 1) {
            alert('Aucune donnée à exporter');
            return;
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 30 }, // Produit
            { wch: 15 }, // Type
            { wch: 15 }, // Quantité
            { wch: 20 }, // Date
            { wch: 25 }  // Utilisateur
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Journal');
        
        // Télécharger le fichier
        const fileName = 'journal_transactions_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel du journal terminé');
    }

    // Rendre les fonctions accessibles globalement
    window.printTable = printTable;
    window.printInvoicesTable = printInvoicesTable;
    window.exportToPDF = exportToPDF;
    window.applyDateFilter = applyDateFilter;
    window.clearDateFilter = clearDateFilter;
    window.initializeDateFilter = initializeDateFilter;
    window.searchClients = searchClients;
    window.clearClientFilter = clearClientFilter;
    window.updateClientCount = updateClientCount;
    window.printClientsTable = printClientsTable;
    window.exportClientsToExcel = exportClientsToExcel;
    window.applyBilanDateFilter = applyBilanDateFilter;
    window.clearBilanDateFilter = clearBilanDateFilter;
    window.applyJournalFilter = applyJournalFilter;
    window.clearJournalFilter = clearJournalFilter;
    window.printBilansTable = printBilansTable;
    window.exportBilansToPDF = exportBilansToPDF;
    window.exportBilansToExcel = exportBilansToExcel;
    window.printJournalTable = printJournalTable;
    window.exportJournalToPDF = exportJournalToPDF;
    window.exportJournalToExcel = exportJournalToExcel;

    // Fonction pour attacher les événements des boutons d'export
    function attachExportButtons() {
        // Attacher les événements aux boutons d'impression
        const printButtons = document.querySelectorAll('.btn-export.print');
        printButtons.forEach(button => {
            button.onclick = function() {
                printTable();
            };
        });

        // Attacher les événements aux boutons d'export PDF
        const pdfButtons = document.querySelectorAll('.btn-export.pdf');
        pdfButtons.forEach(button => {
            button.onclick = function() {
                exportToPDF();
            };
        });
    }

    // S'assurer que les fonctions sont disponibles immédiatement
    if (typeof window.printTable === 'undefined') {
        window.printTable = function() {
            console.log('Fonction printTable non disponible');
        };
    }
    
    if (typeof window.exportToPDF === 'undefined') {
        window.exportToPDF = function() {
            console.log('Fonction exportToPDF non disponible');
        };
    }
    </script>



</body>
</html>

