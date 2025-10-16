<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories</title>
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

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 20px;
            text-align: center;
            font-size: 2em;
            color: #333;
        }

        .omar {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .col-md-6 {
            flex: 1 1 calc(50% - 30px);
            box-sizing: border-box;
            margin-bottom: 15px;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
        }

        .card-body {
            padding: 20px;
            text-align: center;
        }

        .card-title {
            font-size: 1.5em;
            margin-bottom: 15px;
            color: #007bff;
        }

        .btn-primary {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-return {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #6c757d;
            color: white;
            font-size: 16px;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .btn-return:hover {
            background-color: #5a6268;
        }

        /* Styles pour le tableau professionnel */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
            overflow: hidden;
            margin-bottom: 20px;
            border: 2px solid #e3f2fd;
        }

        .categories-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .categories-table thead {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
        }

        .categories-table th {
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .categories-table th i {
            margin-right: 8px;
            opacity: 0.8;
        }

        .categories-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .categories-table tbody tr:hover {
            background-color: #e3f2fd;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.2);
        }

        .categories-table td {
            padding: 18px 15px;
            vertical-align: middle;
        }

        /* Indicateur de couleur */
        .color-indicator {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            margin: 0 auto;
        }

        /* Cellules spécialisées */
        .name-cell strong {
            font-size: 16px;
            font-weight: 600;
        }

        .description-text {
            color: #495057;
            line-height: 1.4;
        }

        .no-description {
            color: #6c757d;
            font-style: italic;
        }

        .products-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .products-count.has-products {
            background-color: #d4edda;
            color: #155724;
        }

        .products-count.no-products {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Actions du tableau */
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
        .table-btn.view-btn {
            background: linear-gradient(135deg, #1976d2, #1565c0);
            color: white;
        }

        .table-btn.edit-btn {
            background: linear-gradient(135deg, #1976d2, #1565c0);
            color: white;
        }

        .table-btn.delete-btn {
            background: linear-gradient(135deg, #1976d2, #1565c0);
            color: white;
        }

        .table-btn.delete-btn.disabled {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            cursor: not-allowed;
            opacity: 0.6;
        }

        .table-btn.delete-btn.disabled:hover {
            transform: none;
            box-shadow: none;
        }

        /* Styles pour la barre de recherche */
        #searchInput {
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        #searchInput:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
        }

        /* Styles pour les lignes filtrées */
        .category-row.hidden {
            display: none;
        }

        /* Styles d'impression */
        @media print {
            .no-print {
                display: none !important;
            }
            
            .table-container {
                box-shadow: none;
                border: 1px solid #000;
            }
            
            .categories-table {
                font-size: 12px;
            }
            
            .table-btn {
                display: none;
            }
            
            .color-indicator {
                border: 1px solid #000;
            }
        }

        /* Message d'erreur pour suppression */
        .delete-error {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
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
    </style>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="margin: 0;">Gestion des Catégories</h1>
            <div style="display: flex; gap: 10px; align-items: center;" class="no-print">
                <button id="printBtn" class="btn-secondary" style="padding: 10px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn-primary" id="addCategoryBtn" style="margin: 0;">
                    <i class="fas fa-plus"></i> Ajouter une catégorie
                </button>
            </div>
        </div>

        <!-- DataTables fournira sa propre barre de recherche -->

        <!-- Messages de succès/erreur -->
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                {{ session('error') }}
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <!-- Formulaire d'ajout de catégorie (caché par défaut) -->
        <div id="addCategoryForm" style="display: none; background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #dee2e6;">
            <h3 style="margin-top: 0; color: #495057;">Ajouter une nouvelle catégorie</h3>
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="text" name="name" placeholder="Nom de la catégorie" required 
                               style="flex: 1; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 16px;">
                        <input type="color" name="color" value="#007bff" 
                               style="width: 50px; height: 40px; border: 1px solid #ced4da; border-radius: 4px; cursor: pointer;">
                    </div>
                    <div>
                        <textarea name="description" placeholder="Description (optionnelle)" 
                                  style="width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 16px; resize: vertical; min-height: 60px;"></textarea>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <button type="submit" class="btn-primary" style="padding: 10px 20px;">
                            Créer la catégorie
                        </button>
                        <button type="button" id="cancelCategoryBtn" 
                                style="padding: 10px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            Annuler
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Tableau des catégories -->
        <div class="table-container">
            <table class="categories-table table table-striped" id="categoriesTable">
                <thead>
                    <tr>
                        <th style="width: 10%;">
                            <i class="fas fa-palette"></i> Couleur
                        </th>
                        <th style="width: 25%;">
                            <i class="fas fa-tag"></i> Nom de la catégorie
                        </th>
                        <th style="width: 35%;">
                            <i class="fas fa-info-circle"></i> Description
                        </th>
                        <th style="width: 15%;">
                            <i class="fas fa-box"></i> Produits
                        </th>
                        <th style="width: 15%;">
                            <i class="fas fa-cogs"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr class="category-row" data-category-name="{{ strtolower($category->name) }}">
                            <td class="color-cell">
                                <div class="color-indicator" style="background-color: {{ $category->color }};" title="{{ $category->color }}"></div>
                            </td>
                            <td class="name-cell">
                                <strong style="color: {{ $category->color }};">{{ $category->name }}</strong>
                            </td>
                            <td class="description-cell">
                                @if($category->description)
                                    <span class="description-text">{{ $category->description }}</span>
                                @else
                                    <span class="no-description">Aucune description</span>
                                @endif
                            </td>
                            <td class="products-cell">
                                <span class="products-count {{ $category->products_count > 0 ? 'has-products' : 'no-products' }}">
                                    <i class="fas fa-box"></i>
                                    {{ $category->products_count }} produit(s)
                                </span>
                            </td>
                            <td class="actions-cell">
                                <div class="table-actions">
                                    <button class="table-btn view-btn" onclick="window.location.href='{{ route('categories.show', $category->id) }}'" title="Voir les produits">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="table-btn edit-btn" onclick="window.location.href='{{ route('categories.edit', $category->id) }}'" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="table-btn delete-btn {{ $category->products_count > 0 ? 'disabled' : '' }}" 
                                            onclick="{{ $category->products_count == 0 ? 'confirmDelete(' . $category->id . ', \'' . addslashes($category->name) . '\')' : 'showDeleteError()' }}"
                                            title="{{ $category->products_count > 0 ? 'Impossible de supprimer (contient des produits)' : 'Supprimer la catégorie' }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                
                                <!-- Formulaires cachés pour la suppression -->
                                @if($category->products_count == 0)
                                    <form id="delete-form-{{ $category->id }}" method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Message si aucune catégorie trouvée -->
            <div id="noResults" style="display: none; text-align: center; padding: 40px; color: #6c757d;">
                <i class="fas fa-search" style="font-size: 48px; margin-bottom: 20px; opacity: 0.3;"></i>
                <h3>Aucune catégorie trouvée</h3>
                <p>Essayez de modifier vos critères de recherche.</p>
            </div>
        </div>
    </div>

    <!-- Scripts DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <script>
        // Fonction pour confirmer la suppression
        function confirmDelete(categoryId, categoryName) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la catégorie "${categoryName}" ?\n\nCette action est irréversible.`)) {
                document.getElementById('delete-form-' + categoryId).submit();
            }
        }

        // Fonction pour afficher un message d'erreur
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
            const searchTerm = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('.category-row');
            const noResults = document.getElementById('noResults');
            let visibleCount = 0;

            rows.forEach(row => {
                const categoryName = row.getAttribute('data-category-name');
                if (categoryName.includes(searchTerm)) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            // Afficher/masquer le message "aucun résultat"
            if (visibleCount === 0 && searchTerm !== '') {
                noResults.style.display = 'block';
                document.querySelector('.table-container').style.display = 'none';
            } else {
                noResults.style.display = 'none';
                document.querySelector('.table-container').style.display = 'block';
            }
        }

        // Fonction d'impression
        function printCategories() {
            // Créer une version imprimable
            const printWindow = window.open('', '_blank');
            const table = document.querySelector('.categories-table').cloneNode(true);
            
            // Supprimer complètement la colonne Actions
            const actionHeader = table.querySelector('thead tr th:last-child');
            if (actionHeader) {
                actionHeader.remove();
            }
            
            const actionCells = table.querySelectorAll('tbody tr .actions-cell');
            actionCells.forEach(cell => {
                cell.remove();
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
                    ${table.outerHTML}
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
        }

        // Initialisation basique (DataTables sera initialisé par le dashboard)
        $(document).ready(function() {
            // Animation pour les boutons du tableau
            $('.table-btn').on('mouseenter', function() {
                if (!$(this).hasClass('disabled')) {
                    $(this).css('transform', 'translateY(-2px)');
                }
            }).on('mouseleave', function() {
                $(this).css('transform', 'translateY(0)');
            });
        });
    </script>

</body>
</html>
