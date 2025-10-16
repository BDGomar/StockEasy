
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
        body {
            height: 100%;
            margin: 0;
            background-color: rgb(251, 251, 251) !important;
            /*background: linear-gradient(to left, rgb(55, 174, 243),white, rgb(42, 166, 228));*/
        }

        /* Assurez-vous que le conteneur prend toute la hauteur */
        .container-fluid {
            margin-top: -10px;
            height: 100vh; /* Hauteur de la fenêtre d'affichage */
            display: flex;
            flex-direction: column;
            border: #171515;
            background: rgba(55, 55, 55);
        }

        /* Assurez-vous que la ligne prend toute la hauteur du conteneur */
        .row {
            flex: 1; /* Remplit l'espace restant dans le conteneur */
            display: flex;
            background-color: #9a7c37;
        }

        /* La barre latérale prend toute la hauteur disponible */
        .sidebar {
            width: 200px; /* Largeur de la barre latérale */
            flex-direction: column;
            height: 100%;
            background-color: rgb(178, 226, 202) !important;
            padding: 1rem;
            border-top: 5px solid #7ec8e8;
            border-right: 1px solid #dee2e6; /* Bordure droite pour séparation */
        }

        /* Conteneur des boutons */
        .button-container {

            display: flex;
            flex-direction: row; /* Disposition en ligne pour les groupes de boutons */
            height: 50%;
            gap: 1rem; /* Espacement entre les groupes */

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
        }

        /* Style pour les boutons carrés */
        .btn-square {

            align-items: center;
            justify-content: center;
            width: 100px; /* Largeur du bouton */
            height: 100px; /* Hauteur du bouton */
            background-color: #f1f3f5; /* Couleur de fond du bouton */
            color: #fffefe; /* Couleur du texte */
            border: none;
            border-radius: 8px; /* Bordure arrondie si désiré */
            font-size: 1rem; /* Taille du texte */
            font-weight: bold;
            text-align: center;
            padding: 0;
            transition: background-color 0.5s, transform 0.9s; /* Transition pour l'effet au survol */
        }

        /* Style pour les icônes */
        .icon {
            width: 4rem; /* Largeur de l'icône */
            height: 50px; /* Hauteur de l'icône */
            margin-top: 0px;

             /* Espacement entre l'icône et le texte */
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
            padding: 1rem;
            background-color: #f1cd8f; /* Couleur de fond pour le contenu principal */
            border-left: 1px solid #dee2e6; /* Bordure gauche pour séparation */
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 bg-light border-right sidebar" id="gauche">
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
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content" id="main-content">
                <!-- Zone pour les messages de succès/erreur -->
                <div id="message-container" style="margin-bottom: 20px;"></div>
            </div>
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
                                responsive: true
                            });
                        }
                    }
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
            });
    }else if (section === 'bilan') {
    fetch('/bilans')
        .then(response => response.text())
        .then(html => {
            document.getElementById('main-content').innerHTML = html;
        });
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
    </script>



</body>
</html>

