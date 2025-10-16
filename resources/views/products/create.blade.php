<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un nouveau produit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        .container1 {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 40px !important;
            background-color: #f5f5f5;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 40px;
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
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .custom-table th, .custom-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        .custom-table th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        .custom-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .custom-table tr:hover {
            background-color: #b5e1a4;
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
        
        /* Styles pour les champs de formulaire */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }
        
        /* Styles pour l'autocomplétion */
        .autocomplete-container {
            position: relative;
        }
        
        .autocomplete-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }
        
        .autocomplete-suggestion {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .autocomplete-suggestion:hover,
        .autocomplete-suggestion.selected {
            background-color: #f8f9fa;
        }
        
        .autocomplete-suggestion:last-child {
            border-bottom: none;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
            margin-top: 10px;
        }
        
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #0056b3;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
        }
        
        .btn-info {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-info:hover {
            background-color: #138496;
        }
    </style>
</head>
<body>
    <div class="container1">
        <h1>Ajouter un nouveau produit</h1>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name"><i class="fas fa-box"></i> Nom du produit</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="reference"><i class="fas fa-barcode"></i> Référence de l'article</label>
                <div class="autocomplete-container">
                    <input type="text" class="form-control" id="reference" name="reference" placeholder="Tapez pour rechercher une référence existante ou ajoutez-en une nouvelle">
                    <div class="autocomplete-suggestions" id="referenceSuggestions"></div>
                </div>
                <small class="text-muted">Tapez les premières lettres pour rechercher une référence existante ou créez-en une nouvelle.</small>
            </div>
            <div class="form-group">
            <label for="category_id">Catégorie</label>
            <select class="form-control" id="category_id" name="category_id" required>
                <option value="">Sélectionner une catégorie</option>
                @foreach(\App\Models\Category::where('is_active', true)->get() as $category)
                    <option value="{{ $category->id }}" style="color: {{ $category->color }};">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
            <div class="form-group">
                <label for="quantity">Quantité</label>
                <input type="number" class="form-control" id="quantity" name="quantity" required>
            </div>
            <div class="form-group">
                <label for="price">Prix</label>
                <input type="text" class="form-control" id="price" name="price" required>
            </div>
            <div class="form-group">
                <label for="fournisseur">Nom du Fournisseur :</label>
                <input type="text" class="form-control" id="fournisseur" name="fournisseur" required>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>

        <a href="{{ url('/dashboard') }}" class="btn btn-secondary mt-2">Retour à la liste des produits</a>
        <a href="{{ url('/dashboard') }}" class="btn btn-info mt-2">Retour au Tableau de Bord</a>


    </div>

    <script>
        // Fonctionnalité d'autocomplétion pour les références
        document.addEventListener('DOMContentLoaded', function() {
            const referenceInput = document.getElementById('reference');
            const suggestionsContainer = document.getElementById('referenceSuggestions');
            let currentSuggestions = [];
            let selectedIndex = -1;

            // Fonction pour rechercher les références
            async function searchReferences(query) {
                if (query.length < 2) {
                    hideSuggestions();
                    return;
                }

                try {
                    const response = await fetch(`/api/references/search?q=${encodeURIComponent(query)}`);
                    const suggestions = await response.json();
                    currentSuggestions = suggestions;
                    showSuggestions(suggestions);
                } catch (error) {
                    console.error('Erreur lors de la recherche:', error);
                    hideSuggestions();
                }
            }

            // Fonction pour afficher les suggestions
            function showSuggestions(suggestions) {
                if (suggestions.length === 0) {
                    hideSuggestions();
                    return;
                }

                suggestionsContainer.innerHTML = '';
                suggestions.forEach((suggestion, index) => {
                    const div = document.createElement('div');
                    div.className = 'autocomplete-suggestion';
                    div.textContent = suggestion.label;
                    div.addEventListener('click', () => {
                        referenceInput.value = suggestion.value;
                        hideSuggestions();
                    });
                    suggestionsContainer.appendChild(div);
                });
                suggestionsContainer.style.display = 'block';
                selectedIndex = -1;
            }

            // Fonction pour masquer les suggestions
            function hideSuggestions() {
                suggestionsContainer.style.display = 'none';
                selectedIndex = -1;
            }

            // Fonction pour sélectionner une suggestion
            function selectSuggestion(index) {
                const suggestions = suggestionsContainer.children;
                if (suggestions.length === 0) return;

                // Retirer la sélection précédente
                for (let i = 0; i < suggestions.length; i++) {
                    suggestions[i].classList.remove('selected');
                }

                // Ajouter la sélection actuelle
                if (index >= 0 && index < suggestions.length) {
                    suggestions[index].classList.add('selected');
                }
            }

            // Événements sur le champ de référence
            referenceInput.addEventListener('input', function() {
                const query = this.value;
                searchReferences(query);
            });

            referenceInput.addEventListener('keydown', function(e) {
                const suggestions = suggestionsContainer.children;
                
                if (suggestions.length === 0) return;

                switch(e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        selectedIndex = Math.min(selectedIndex + 1, suggestions.length - 1);
                        selectSuggestion(selectedIndex);
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        selectedIndex = Math.max(selectedIndex - 1, -1);
                        selectSuggestion(selectedIndex);
                        break;
                    case 'Enter':
                        e.preventDefault();
                        if (selectedIndex >= 0 && selectedIndex < suggestions.length) {
                            this.value = currentSuggestions[selectedIndex].value;
                            hideSuggestions();
                        }
                        break;
                    case 'Escape':
                        hideSuggestions();
                        break;
                }
            });

            // Masquer les suggestions quand on clique ailleurs
            document.addEventListener('click', function(e) {
                if (!referenceInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
                    hideSuggestions();
                }
            });

            // Validation du formulaire
            document.querySelector('form').addEventListener('submit', function(e) {
                // Vérifier que tous les champs requis sont remplis
                const name = document.getElementById('name').value.trim();
                const category = document.getElementById('category_id').value;
                const quantity = document.getElementById('quantity').value;
                const price = document.getElementById('price').value;

                if (!name || !category || !quantity || !price) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires.');
                    return;
                }

                // Optionnel: valider le format du prix
                if (isNaN(price) || parseFloat(price) <= 0) {
                    e.preventDefault();
                    alert('Veuillez entrer un prix valide.');
                    return;
                }
            });
        });
    </script>

</body>
</html>
