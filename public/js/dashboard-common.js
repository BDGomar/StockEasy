

        document.addEventListener('DOMContentLoaded', function() {
        // Charger le contenu de la liste des produits par défaut
        loadContent('stock');  // Assurez-vous que 'stock' correspond à la route '/products'
        
        // Vérifier s'il y a un onglet actif à charger (après redirection)
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab') || '{{ session("active_tab") }}';
        if (activeTab) {
            loadContent(activeTab);
        }
        
        // Messages de session gérés par les vues individuelles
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
                // Messages de session gérés par les vues individuelles
                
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
                // Réinitialiser le formulaire de vente après le chargement du contenu
                setTimeout(() => {
                    if (typeof initializeSaleForm === 'function') {
                        initializeSaleForm();
                    }
                    // Initialiser le calcul du reliquat
                    initializePaymentCalculation();
                }, 100);
                
                // Initialiser la recherche de client avec un délai plus long
                setTimeout(() => {
                    initializeClientSearch();
                }, 200);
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
    }else if (section === 'credits') {
        // Afficher un indicateur de chargement
        document.getElementById('main-content').innerHTML = 
            '<div style="padding: 40px; text-align: center;">' +
            '<i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>' +
            '<p style="margin-top: 10px;">Chargement des crédits...</p>' +
            '</div>';
            
        fetch('/debtors')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur de chargement: ' + response.status);
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Messages de session gérés par les vues individuelles
                
                // Initialiser DataTables après le chargement du contenu
                setTimeout(() => {
                    initializeDataTables();
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement des crédits:', error);
                document.getElementById('main-content').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger les crédits. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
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
        // Cette fonction ne fait rien car les messages de session
        // sont gérés par les vues individuelles quand elles sont chargées directement
        // et ne doivent pas s'afficher lors du chargement dynamique via AJAX
        console.log('Messages de session gérés par les vues individuelles');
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
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        let tableHTML = '';
        
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour impression, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            const columns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour impression:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'impression');
                printWindow.close();
                return;
            }
            
            // Créer le HTML du tableau à partir des données DataTables
            tableHTML = createTableHTMLFromData(allData, columns);
        } else {
            console.log('DataTables non détecté pour impression, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour impression:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            const columns = Array.from(headerCells).map(th => th.textContent.trim());
            
            if (rows.length === 0) {
                alert('Aucune donnée trouvée pour l\'impression');
                printWindow.close();
                return;
            }
            
            // Créer le HTML du tableau à partir des données du DOM
            tableHTML = '<table class="products-table" style="width: 100%; border-collapse: collapse; font-size: 14px;">';
            
            // En-tête
            tableHTML += '<thead style="background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%); color: white;">';
            tableHTML += '<tr>';
            columns.forEach(column => {
                tableHTML += `<th style="padding: 20px 15px; text-align: left; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid rgba(255, 255, 255, 0.2);">${column}</th>`;
            });
            tableHTML += '</tr>';
            tableHTML += '</thead>';
            
            // Corps
            tableHTML += '<tbody>';
            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    const rowClass = index % 2 === 0 ? '' : 'style="background-color: #f9f9f9;"';
                    tableHTML += `<tr ${rowClass}>`;
                    
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${name}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${reference}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${category}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${quantity}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${price}</td>`;
                    tableHTML += '</tr>';
                }
            });
            tableHTML += '</tbody>';
            tableHTML += '</table>';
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
                ${tableHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Fonction pour extraire le texte propre d'une cellule DataTables
    function extractCleanText(cell) {
        if (typeof cell === 'string') {
            return cell.trim();
        }
        
        if (cell && cell.textContent) {
            return cell.textContent.replace(/\s+/g, ' ').trim();
        }
        
        if (cell && cell.innerHTML) {
            // Créer un élément temporaire pour extraire le texte
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = cell.innerHTML;
            const text = tempDiv.textContent || tempDiv.innerText || '';
            return text.replace(/\s+/g, ' ').trim();
        }
        
        return '';
    }

    // Fonction pour créer le HTML du tableau à partir des données DataTables
    function createTableHTMLFromData(data, columns) {
        let html = '<table class="products-table" style="width: 100%; border-collapse: collapse; font-size: 14px;">';
        
        // En-tête
        html += '<thead style="background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%); color: white;">';
        html += '<tr>';
        columns.forEach(column => {
            html += `<th style="padding: 20px 15px; text-align: left; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid rgba(255, 255, 255, 0.2);">${column}</th>`;
        });
        html += '</tr>';
        html += '</thead>';
        
        // Corps
        html += '<tbody>';
        data.forEach((row, index) => {
            const rowClass = index % 2 === 0 ? '' : 'style="background-color: #f9f9f9;"';
            html += `<tr ${rowClass}>`;
            row.forEach(cell => {
                const cellContent = extractCleanText(cell);
                html += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${cellContent}</td>`;
            });
            html += '</tr>';
        });
        html += '</tbody>';
        html += '</table>';
        
        return html;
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

    // Fonction d'impression spécifique pour les débiteurs
    function printDebtorsTable() {
        console.log('Fonction printDebtorsTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau des débiteurs dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('#debtorsTable') || mainContent.querySelector('.table');
        
        console.log('Tableau des débiteurs trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de débiteurs à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Supprimer la colonne Actions pour l'impression
        const actionHeaders = tableClone.querySelectorAll('th.d-print-none');
        actionHeaders.forEach(header => header.remove());
        
        const actionCells = tableClone.querySelectorAll('td.d-print-none');
        actionCells.forEach(cell => cell.remove());
        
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
                <title>Proposition de Paiement - Débiteurs</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
                    }
                    h1 { 
                        text-align: center; 
                        color: #dc3545; 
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
                        padding: 8px; 
                        text-align: left; 
                        font-size: 12px;
                    }
                    th { 
                        background-color: #dc3545; 
                        color: white; 
                        font-weight: bold; 
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }
                    tr:nth-child(even) { 
                        background-color: #f9f9f9; 
                    }
                    .invoice-list {
                        max-height: none;
                        overflow: visible;
                    }
                    .invoice-item {
                        border: 1px solid #ddd !important;
                        margin-bottom: 2px !important;
                        padding: 4px !important;
                        font-size: 0.8em !important;
                        page-break-inside: avoid;
                    }
                    .print-info {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #666;
                        font-size: 14px;
                    }
                    .badge {
                        font-size: 0.7em;
                    }
                    .text-success, .text-danger {
                        font-size: 0.8em !important;
                    }
                    @media print {
                        body { margin: 0; }
                        .print-info { display: none; }
                    }
                </style>
            </head>
            <body>
                <h1>Proposition de Paiement - Débiteurs</h1>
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
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau trouvé pour l\'export PDF');
            return;
        }
        
        // Préparer les données du tableau
        let tableData = [];
        let tableColumns = ['Nom', 'Référence', 'Catégorie', 'Quantité', 'Prix'];
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour PDF, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour PDF:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
            
            // Convertir les données DataTables en format pour PDF avec nettoyage du texte
            allData.forEach(row => {
                const rowData = [];
                row.forEach(cell => {
                    let cellContent = '';
                    if (typeof cell === 'string') {
                        cellContent = cell;
                    } else if (cell && cell.textContent) {
                        cellContent = cell.textContent;
                    } else if (cell && cell.innerHTML) {
                        // Créer un élément temporaire pour extraire le texte
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = cell.innerHTML;
                        cellContent = tempDiv.textContent || tempDiv.innerText || '';
                    }
                    // Nettoyer les espaces multiples et les retours à la ligne
                    cellContent = cellContent.replace(/\s+/g, ' ').trim();
                    rowData.push(cellContent);
                });
                tableData.push(rowData);
            });
        } else {
            console.log('DataTables non détecté pour PDF, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour PDF:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            tableColumns = Array.from(headerCells).map(th => th.textContent.trim());
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    tableData.push([name, reference, category, quantity, price]);
                }
            });
            
            if (tableData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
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

    // Fonction pour exporter les débiteurs en Excel
    function exportDebtorsToExcel() {
        console.log('Fonction exportDebtorsToExcel appelée');
        
        // Chercher le tableau des débiteurs dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('#debtorsTable') || mainContent.querySelector('.table');
        
        if (!table) {
            alert('Aucun tableau de débiteurs trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Client', 'Téléphone', 'Nbr factures', 'Total facturé', 'Total versé', 'Total dû', 'Statut']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 7) {
                const clientCell = cells[0];
                const clientName = clientCell.querySelector('strong') ? clientCell.querySelector('strong').textContent.trim() : '';
                const phone = clientCell.querySelector('small') ? clientCell.querySelector('small').textContent.trim() : '';
                
                const invoiceCount = cells[2].textContent.trim();
                const totalInvoiced = cells[3].textContent.trim();
                const totalPaid = cells[4].textContent.trim();
                const totalDue = cells[5].textContent.trim();
                const status = cells[6].textContent.trim();
                
                data.push([clientName, phone, invoiceCount, totalInvoiced, totalPaid, totalDue, status]);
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
            { wch: 25 }, // Client
            { wch: 15 }, // Téléphone
            { wch: 12 }, // Nbr factures
            { wch: 15 }, // Total facturé
            { wch: 15 }, // Total versé
            { wch: 15 }, // Total dû
            { wch: 12 }  // Statut
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Débiteurs');
        
        // Télécharger le fichier
        const fileName = 'debiteurs_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel des débiteurs terminé');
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

    // Fonction d'export PDF pour le stock
    function exportStockToPDF() {
        console.log('Fonction exportStockToPDF appelée');
        
        // Initialiser jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // En-tête du document
        doc.setFontSize(20);
        doc.setFont(undefined, 'bold');
        doc.text('Liste des Produits - Stock', 14, 22);
        
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de stock trouvé pour l\'export PDF');
            return;
        }
        
        // Préparer les données du tableau
        let tableData = [];
        let tableColumns = ['Nom', 'Référence', 'Catégorie', 'Quantité', 'Prix'];
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour stock PDF, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour stock PDF:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
            
            // Convertir les données DataTables en format pour PDF avec nettoyage du texte
            allData.forEach(row => {
                const rowData = [];
                row.forEach(cell => {
                    let cellContent = '';
                    if (typeof cell === 'string') {
                        cellContent = cell;
                    } else if (cell && cell.textContent) {
                        cellContent = cell.textContent;
                    } else if (cell && cell.innerHTML) {
                        // Créer un élément temporaire pour extraire le texte
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = cell.innerHTML;
                        cellContent = tempDiv.textContent || tempDiv.innerText || '';
                    }
                    // Nettoyer les espaces multiples et les retours à la ligne
                    cellContent = cellContent.replace(/\s+/g, ' ').trim();
                    rowData.push(cellContent);
                });
                tableData.push(rowData);
            });
        } else {
            console.log('DataTables non détecté pour stock PDF, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour stock PDF:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            tableColumns = Array.from(headerCells).map(th => th.textContent.trim());
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    tableData.push([name, reference, category, quantity, price]);
                }
            });
            
            if (tableData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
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
        doc.save('stock_produits_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
    }
    
    // Fonction d'impression pour le stock
    function printStockTable() {
        console.log('Fonction printStockTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        console.log('Tableau de stock trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de stock à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        // Vérifier si DataTables est initialisé sur ce tableau
        let tableHTML = '';
        
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour stock, récupération de toutes les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages)
            const allData = dataTable.data().toArray();
            const tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour stock:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'impression');
                printWindow.close();
                return;
            }
            
            // Créer le HTML du tableau avec toutes les données
            tableHTML = createTableHTMLFromData(allData, tableColumns);
        } else {
            console.log('DataTables non détecté pour stock, utilisation du DOM');
            // Fallback: utiliser le DOM normal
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
            console.log('Nombre de lignes trouvées pour stock:', rows.length);
            
            if (rows.length === 0) {
                alert('Le tableau ne contient aucune donnée à imprimer');
                printWindow.close();
                return;
            }
            
            tableHTML = tableClone.outerHTML;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Produits - Stock</title>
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
                <h1>Liste des Produits - Stock</h1>
                <div class="print-info">
                    Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                </div>
                ${tableHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Fonction d'export Excel pour le stock
    function exportStockToExcel() {
        console.log('Fonction exportStockToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de stock trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        let data = [];
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour stock Excel, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            const tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour stock Excel:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée à exporter');
                return;
            }
            
            // En-têtes
            data.push(tableColumns);
            
            // Données
            allData.forEach(row => {
                const rowData = [];
                row.forEach(cell => {
                    let cellContent = '';
                    if (typeof cell === 'string') {
                        cellContent = cell;
                    } else if (cell && cell.textContent) {
                        cellContent = cell.textContent;
                    } else if (cell && cell.innerHTML) {
                        // Créer un élément temporaire pour extraire le texte
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = cell.innerHTML;
                        cellContent = tempDiv.textContent || tempDiv.innerText || '';
                    }
                    // Nettoyer les espaces multiples et les retours à la ligne
                    cellContent = cellContent.replace(/\s+/g, ' ').trim();
                    rowData.push(cellContent);
                });
                data.push(rowData);
            });
        } else {
            console.log('DataTables non détecté pour stock Excel, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour stock Excel:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            const tableColumns = Array.from(headerCells).map(th => th.textContent.trim());
            
            // En-têtes
            data.push(tableColumns);
            
            // Données
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    data.push([name, reference, category, quantity, price]);
                }
            });
            
            if (data.length <= 1) {
                alert('Aucune donnée à exporter');
                return;
            }
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 30 }, // Nom
            { wch: 20 }, // Référence
            { wch: 25 }, // Catégorie
            { wch: 15 }, // Quantité
            { wch: 20 }  // Prix
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Stock');
        
        // Télécharger le fichier
        const fileName = 'stock_produits_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel du stock terminé');
    }

    // Rendre les fonctions accessibles globalement
    window.printTable = printTable;
    window.printInvoicesTable = printInvoicesTable;
    window.printDebtorsTable = printDebtorsTable;
    window.exportToPDF = exportToPDF;
    window.exportStockToPDF = exportStockToPDF;
    window.printStockTable = printStockTable;
    window.exportStockToExcel = exportStockToExcel;
    window.exportDebtorsToExcel = exportDebtorsToExcel;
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

    // Fonctions pour la gestion des ventes multiples
    function initializeSaleForm() {
        console.log('Initialisation du formulaire de vente...');
        let productIndex = 0;
        const productsContainer = document.getElementById('productsContainer');
        const addProductBtn = document.getElementById('addProduct');
        const totalProductsSpan = document.getElementById('totalProducts');
        const grandTotalSpan = document.getElementById('grandTotal');

        console.log('Éléments trouvés:', {
            productsContainer: !!productsContainer,
            addProductBtn: !!addProductBtn,
            totalProductsSpan: !!totalProductsSpan,
            grandTotalSpan: !!grandTotalSpan
        });

        if (!productsContainer || !addProductBtn) {
            console.error('Éléments requis non trouvés pour le formulaire de vente');
            return; // Éléments non trouvés, sortir de la fonction
        }

        // Supprimer les anciens événements pour éviter les doublons
        const newAddProductBtn = addProductBtn.cloneNode(true);
        addProductBtn.parentNode.replaceChild(newAddProductBtn, addProductBtn);
        
        // Nettoyer les anciens événements du conteneur de produits
        const newProductsContainer = productsContainer.cloneNode(true);
        productsContainer.parentNode.replaceChild(newProductsContainer, productsContainer);

        // Fonction pour créer un nouveau produit
        function createProductRow(index) {
            const productRow = document.createElement('div');
            productRow.className = 'product-row mb-3 p-3 border rounded';
            productRow.setAttribute('data-index', index);
            
            productRow.innerHTML = `
                <div class="row">
                    <div class="col-md-4">
                        <label>Produit :</label>
                        <select class="form-control product-select" name="products[${index}][name]" required style="height: 50px !important;">
                            <option value="">Sélectionnez un produit...</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Quantité :</label>
                        <input type="number" class="form-control quantity-input" name="products[${index}][quantity]" required min="1">
                    </div>
                    <div class="col-md-3">
                        <label>Prix de vente (F CFA) :</label>
                        <input type="number" class="form-control sale-price-input" name="products[${index}][sale_price]" required min="0" step="0.01">
                    </div>
                    <div class="col-md-2">
                        <label>Total :</label>
                        <input type="text" class="form-control total-input" readonly>
                    </div>
                    <div class="col-md-1">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-sm remove-product">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="product-info mt-2" style="display: none;">
                    <div class="alert alert-info">
                        <small>
                            <strong>Stock disponible :</strong> <span class="available-quantity">-</span> | 
                            <strong>Prix unitaire :</strong> <span class="unit-price">-</span> F | 
                            <strong>Référence :</strong> <span class="product-reference">-</span>
                        </small>
                    </div>
                </div>
            `;
            
            return productRow;
        }

        // Fonction pour afficher les informations du produit
        function showProductInfo(productRow) {
            const productSelect = productRow.querySelector('.product-select');
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const productInfo = productRow.querySelector('.product-info');
            const availableQuantity = productRow.querySelector('.available-quantity');
            const unitPrice = productRow.querySelector('.unit-price');
            const productReference = productRow.querySelector('.product-reference');
            const quantityInput = productRow.querySelector('.quantity-input');
            const salePriceInput = productRow.querySelector('.sale-price-input');

            if (selectedOption.value) {
                const quantity = selectedOption.getAttribute('data-quantity');
                const price = selectedOption.getAttribute('data-price');
                const reference = selectedOption.getAttribute('data-reference');

                availableQuantity.textContent = quantity;
                unitPrice.textContent = parseFloat(price).toLocaleString('fr-FR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                productReference.textContent = reference || 'Aucune';

                productInfo.style.display = 'block';
                
                // Définir la quantité maximale
                quantityInput.setAttribute('max', quantity);
                quantityInput.setAttribute('placeholder', `Max: ${quantity}`);
                
                // Pré-remplir le prix de vente avec le prix unitaire
                salePriceInput.value = parseFloat(price).toFixed(2);
                
                // Calculer le total
                calculateTotal(productRow);
            } else {
                productInfo.style.display = 'none';
                quantityInput.removeAttribute('max');
                quantityInput.removeAttribute('placeholder');
                salePriceInput.value = '';
                productRow.querySelector('.total-input').value = '';
            }
        }

        // Fonction pour calculer le total d'un produit
        function calculateTotal(productRow) {
            const quantityInput = productRow.querySelector('.quantity-input');
            const salePriceInput = productRow.querySelector('.sale-price-input');
            const totalInput = productRow.querySelector('.total-input');
            
            const quantity = parseFloat(quantityInput.value) || 0;
            const salePrice = parseFloat(salePriceInput.value) || 0;
            const total = quantity * salePrice;
            
            totalInput.value = total.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            
            updateGrandTotal();
        }

        // Fonction pour mettre à jour le total général
        function updateGrandTotal() {
            const productRows = newProductsContainer.querySelectorAll('.product-row');
            let totalProducts = 0;
            let grandTotal = 0;
            
            productRows.forEach(row => {
                const quantityInput = row.querySelector('.quantity-input');
                const salePriceInput = row.querySelector('.sale-price-input');
                const productSelect = row.querySelector('.product-select');
                
                if (productSelect.value && quantityInput.value && salePriceInput.value) {
                    const quantity = parseFloat(quantityInput.value) || 0;
                    const salePrice = parseFloat(salePriceInput.value) || 0;
                    
                    totalProducts += quantity;
                    grandTotal += quantity * salePrice;
                }
            });
            
            if (totalProductsSpan) totalProductsSpan.textContent = totalProducts;
            if (grandTotalSpan) {
                grandTotalSpan.textContent = grandTotal.toLocaleString('fr-FR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                console.log('Total général mis à jour:', grandTotalSpan.textContent);
            }
            
            // Déclencher le calcul du reliquat si la fonction existe
            if (typeof calculateRemainingAmount === 'function') {
                setTimeout(calculateRemainingAmount, 100);
            }
        }

        // Fonction pour valider la quantité
        function validateQuantity(productRow) {
            const productSelect = productRow.querySelector('.product-select');
            const quantityInput = productRow.querySelector('.quantity-input');
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const maxQuantity = parseInt(selectedOption.getAttribute('data-quantity'));
            const enteredQuantity = parseInt(quantityInput.value);

            if (enteredQuantity > maxQuantity) {
                quantityInput.setCustomValidity(`La quantité ne peut pas dépasser le stock disponible (${maxQuantity})`);
                quantityInput.style.borderColor = '#dc3545';
            } else if (enteredQuantity <= 0) {
                quantityInput.setCustomValidity('La quantité doit être supérieure à 0');
                quantityInput.style.borderColor = '#dc3545';
            } else {
                quantityInput.setCustomValidity('');
                quantityInput.style.borderColor = '#ced4da';
            }
        }

        // Ajouter un produit
        newAddProductBtn.addEventListener('click', function() {
            console.log('Bouton ajouter produit cliqué');
            productIndex++;
            const newProductRow = createProductRow(productIndex);
            newProductsContainer.appendChild(newProductRow);
            
            console.log('Nouvelle ligne de produit créée:', newProductRow);
            
            // Remplir les options du select avec les produits disponibles
            const productSelect = newProductRow.querySelector('.product-select');
            const firstProductSelect = document.querySelector('.product-select');
            
            console.log('Select du nouveau produit:', productSelect);
            console.log('Premier select trouvé:', firstProductSelect);
            
            if (firstProductSelect) {
                // Cloner toutes les options du premier select
                const options = firstProductSelect.querySelectorAll('option');
                console.log('Nombre d\'options trouvées:', options.length);
                
                productSelect.innerHTML = ''; // Vider le select
                
                options.forEach(option => {
                    const newOption = option.cloneNode(true);
                    productSelect.appendChild(newOption);
                });
                
                console.log('Options copiées dans le nouveau select');
            } else {
                console.error('Premier select de produit non trouvé');
            }
            
            // Ajouter les événements au nouveau produit
            addProductEvents(newProductRow);
            
            // Afficher le bouton de suppression pour tous les produits
            document.querySelectorAll('.remove-product').forEach(btn => {
                btn.style.display = 'inline-block';
            });
            
            updateGrandTotal();
            console.log('Fonction ajouter produit terminée');
        });

        // Supprimer un produit
        newProductsContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-product')) {
                const productRow = e.target.closest('.product-row');
                productRow.remove();
                
                // Masquer le bouton de suppression s'il n'y a qu'un seul produit
                const remainingProducts = document.querySelectorAll('.product-row');
                if (remainingProducts.length === 1) {
                    remainingProducts[0].querySelector('.remove-product').style.display = 'none';
                }
                
                updateGrandTotal();
            }
        });

        // Fonction pour ajouter les événements à un produit
        function addProductEvents(productRow) {
            const productSelect = productRow.querySelector('.product-select');
            const quantityInput = productRow.querySelector('.quantity-input');
            const salePriceInput = productRow.querySelector('.sale-price-input');
            
            productSelect.addEventListener('change', function() {
                showProductInfo(productRow);
            });
            
            quantityInput.addEventListener('input', function() {
                validateQuantity(productRow);
                calculateTotal(productRow);
            });
            
            salePriceInput.addEventListener('input', function() {
                calculateTotal(productRow);
            });
        }

        // Ajouter les événements au premier produit
        const firstProductRow = newProductsContainer.querySelector('.product-row');
        if (firstProductRow) {
            addProductEvents(firstProductRow);
        }

        // Validation du formulaire
        const saleForm = document.getElementById('saleForm');
        if (saleForm) {
            saleForm.addEventListener('submit', function(e) {
                const productRows = newProductsContainer.querySelectorAll('.product-row');
                let hasValidProduct = false;
                
                productRows.forEach(row => {
                    const productSelect = row.querySelector('.product-select');
                    const quantityInput = row.querySelector('.quantity-input');
                    const salePriceInput = row.querySelector('.sale-price-input');
                    
                    if (productSelect.value && quantityInput.value && salePriceInput.value) {
                        hasValidProduct = true;
                        
                        const selectedOption = productSelect.options[productSelect.selectedIndex];
                        const maxQuantity = parseInt(selectedOption.getAttribute('data-quantity'));
                        const enteredQuantity = parseInt(quantityInput.value);
                        
                        if (enteredQuantity > maxQuantity) {
                            e.preventDefault();
                            alert(`La quantité pour "${productSelect.value}" ne peut pas dépasser le stock disponible (${maxQuantity})`);
                            return;
                        }
                        
                        if (enteredQuantity <= 0) {
                            e.preventDefault();
                            alert(`La quantité pour "${productSelect.value}" doit être supérieure à 0`);
                            return;
                        }
                    }
                });
                
                if (!hasValidProduct) {
                    e.preventDefault();
                    alert('Veuillez ajouter au moins un produit à la vente');
                    return;
                }
            });
        }
    }

    // Rendre la fonction accessible globalement
    window.initializeSaleForm = initializeSaleForm;

    // Fonction pour initialiser le calcul des paiements
    function initializePaymentCalculation() {
        console.log('Initialisation du calcul des paiements...');
        
        // Fonction pour calculer le reliquat
        function calculateRemainingAmount() {
            console.log('=== CALCUL DU RELIQUAT ===');
            
            const totalElement = document.getElementById('grandTotal');
            const paidElement = document.getElementById('amount_paid');
            const remainingElement = document.getElementById('remaining_amount');
            
            console.log('Éléments trouvés:', {
                total: !!totalElement,
                paid: !!paidElement,
                remaining: !!remainingElement
            });
            
            if (totalElement) {
                console.log('Contenu du total:', totalElement.textContent);
            }
            
            if (paidElement) {
                console.log('Valeur payée:', paidElement.value);
            }
            
            if (totalElement && paidElement && remainingElement) {
                // Nettoyer le texte du total (enlever espaces, virgules, etc.)
                const totalText = totalElement.textContent.replace(/[^\d.,]/g, '').replace(',', '.');
                const total = parseFloat(totalText) || 0;
                const paid = parseFloat(paidElement.value) || 0;
                const remaining = total - paid;
                
                console.log('Calculs:', {
                    totalText: totalText,
                    total: total,
                    paid: paid,
                    remaining: remaining
                });
                
                remainingElement.value = remaining.toFixed(2);
                
                // Changer la couleur
                if (remaining <= 0) {
                    remainingElement.style.backgroundColor = '#d4edda';
                    remainingElement.style.color = '#155724';
                } else {
                    remainingElement.style.backgroundColor = '#f8d7da';
                    remainingElement.style.color = '#721c24';
                }
                
                console.log('Reliquat calculé:', remainingElement.value);
            } else {
                console.error('Éléments manquants pour le calcul');
            }
        }
        
        // Exposer la fonction globalement
        window.calculateRemainingAmount = calculateRemainingAmount;
        
        // Ajouter le bouton de test
        const testButton = document.createElement('button');
        testButton.type = 'button';
        testButton.textContent = 'Test Calcul';
        testButton.className = 'btn btn-warning btn-sm';
        testButton.style.marginLeft = '10px';
        testButton.onclick = function() {
            console.log('Test manuel du calcul...');
            calculateRemainingAmount();
        };
        
        // Ajouter le bouton à côté du bouton d'enregistrement
        const submitButton = document.querySelector('button[type="submit"]');
        if (submitButton && submitButton.parentNode) {
            submitButton.parentNode.appendChild(testButton);
            console.log('Bouton de test ajouté');
        } else {
            console.log('Bouton submit non trouvé');
        }
        
        // Écouter les changements du montant payé
        const paidElement = document.getElementById('amount_paid');
        if (paidElement) {
            paidElement.addEventListener('input', function() {
                console.log('Montant payé changé:', this.value);
                calculateRemainingAmount();
            });
        }
        
        // Calculer le reliquat après un délai
        setTimeout(function() {
            console.log('Calcul automatique du reliquat...');
            calculateRemainingAmount();
        }, 1000);
    }

    // Exposer la fonction globalement
    window.initializePaymentCalculation = initializePaymentCalculation;

    // Fonction pour initialiser la recherche de client par téléphone
    function initializeClientSearch() {
        console.log('Initialisation de la recherche de client...');
        
        // Attendre un peu plus longtemps pour que le DOM soit complètement chargé
        setTimeout(() => {
            // Chercher dans le main-content d'abord
            const mainContent = document.getElementById('main-content');
            const phoneInput = mainContent ? mainContent.querySelector('#phone') : document.getElementById('phone');
            const clientInput = mainContent ? mainContent.querySelector('#client') : document.getElementById('client');
            
            console.log('Éléments trouvés après délai:', {
                mainContent: !!mainContent,
                phoneInput: !!phoneInput,
                clientInput: !!clientInput,
                phoneInputId: phoneInput ? phoneInput.id : 'non trouvé',
                clientInputId: clientInput ? clientInput.id : 'non trouvé'
            });
            
            if (!phoneInput || !clientInput) {
                console.log('Champs téléphone ou client non trouvés après délai');
                console.log('Tentative de recherche alternative...');
                
                // Essayer de trouver les éléments par nom
                const phoneInputByName = document.querySelector('input[name="phone"]');
                const clientInputByName = document.querySelector('input[name="client"]');
                
                console.log('Recherche par nom:', {
                    phoneInputByName: !!phoneInputByName,
                    clientInputByName: !!clientInputByName
                });
                
                if (phoneInputByName && clientInputByName) {
                    setupClientSearch(phoneInputByName, clientInputByName);
                } else {
                    console.log('Impossible de trouver les champs de recherche de client');
                }
                return;
            }
            
            // Continuer avec l'initialisation...
            setupClientSearch(phoneInput, clientInput);
        }, 200);
    }
    
    // Fonction pour configurer la recherche de client
    function setupClientSearch(phoneInput, clientInput) {
        console.log('Configuration de la recherche de client...');
        
        let searchTimeout;

        // Fonction pour rechercher un client par numéro
        function searchClientByPhone(phone) {
            if (!phone || phone.length < 3) {
                return;
            }

            console.log('Recherche du client avec le numéro:', phone);

            fetch(`/api/search-client?phone=${encodeURIComponent(phone)}`)
                .then(response => response.json())
                .then(data => {
                    console.log('Réponse de l\'API:', data);
                    
                    if (data.success && data.client) {
                        console.log('Client trouvé:', data.client.name);
                        
                        // Remplir le champ client
                        clientInput.value = data.client.name;
                        clientInput.className = 'form-control auto-filled';
                        
                        // Afficher un message de confirmation
                        showClientSearchMessage('Client trouvé : ' + data.client.name, 'success');
                        
                        console.log('Champ client rempli avec:', clientInput.value);
                    } else {
                        console.log('Client non trouvé');
                        
                        // Client non trouvé, permettre la saisie manuelle
                        clientInput.className = 'form-control manual-input';
                        clientInput.placeholder = 'Saisissez le nom du client';
                        
                        if (phone.length >= 3) {
                            showClientSearchMessage('Client non trouvé. Veuillez saisir le nom manuellement.', 'warning');
                        }
                    }
                })
                .catch(error => {
                    console.error('Erreur lors de la recherche du client:', error);
                    showClientSearchMessage('Erreur lors de la recherche du client', 'danger');
                });
        }

        // Fonction pour afficher des messages de recherche de client
        function showClientSearchMessage(message, type) {
            // Supprimer les anciens messages
            const existingMessage = document.querySelector('.client-search-message');
            if (existingMessage) {
                existingMessage.remove();
            }

            // Créer le nouveau message
            const messageDiv = document.createElement('div');
            messageDiv.className = `alert alert-${type} client-search-message mt-2`;
            messageDiv.innerHTML = `<small>${message}</small>`;
            
            // Insérer le message après le champ téléphone
            phoneInput.parentNode.appendChild(messageDiv);
            
            // Supprimer le message après 3 secondes
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.remove();
                }
            }, 3000);
        }

        // Écouter les changements dans le champ téléphone
        phoneInput.addEventListener('input', function() {
            const phone = this.value.trim();
            
            // Annuler la recherche précédente
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            // Réinitialiser le style du champ client
            clientInput.className = 'form-control';
            
            // Supprimer les anciens messages
            const existingMessage = document.querySelector('.client-search-message');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            // Si le champ client est vide ou si on a effacé le téléphone, vider le client
            if (phone === '') {
                clientInput.value = '';
                clientInput.placeholder = 'Le nom sera rempli automatiquement';
                return;
            }
            
            // Rechercher le client après un délai de 500ms
            searchTimeout = setTimeout(() => {
                searchClientByPhone(phone);
            }, 500);
        });

        // Permettre la modification manuelle du nom du client
        clientInput.addEventListener('input', function() {
            this.className = 'form-control manual-input';
        });

        // Écouter la soumission du formulaire
        const saleForm = document.getElementById('saleForm');
        if (saleForm) {
            saleForm.addEventListener('submit', function(e) {
                const phone = phoneInput.value.trim();
                const client = clientInput.value.trim();
                
                if (!client) {
                    e.preventDefault();
                    showClientSearchMessage('Veuillez saisir le nom du client', 'danger');
                    clientInput.focus();
                    return;
                }
                
                if (!phone) {
                    e.preventDefault();
                    showClientSearchMessage('Veuillez saisir le numéro de téléphone', 'danger');
                    phoneInput.focus();
                    return;
                }
            });
        }
        
        console.log('Recherche de client configurée');
    }

    // Exposer la fonction globalement
    window.initializeClientSearch = initializeClientSearch;

