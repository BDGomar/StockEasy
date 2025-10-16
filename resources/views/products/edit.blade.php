<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le produit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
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
        
        h1 {
            margin-bottom: 20px;
            font-size: 1.8em;
            color: #333;
            text-align: center;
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
        
        .text-muted {
            color: #6c757d;
            font-size: 12px;
            margin-top: 5px;
            display: block;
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
    </style>
</head>
<body>
    <div class="container1">
        <h1><i class="fas fa-edit"></i> Modifier le produit</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
            
        <div class="form-group">
                <label for="name"><i class="fas fa-box"></i> Nom du produit</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
        </div>
            
            <div class="form-group">
                <label for="reference"><i class="fas fa-barcode"></i> Référence de l'article</label>
                <div class="autocomplete-container">
                    <input type="text" class="form-control" id="reference" name="reference" value="{{ $product->reference }}" placeholder="Tapez pour rechercher une référence existante ou ajoutez-en une nouvelle">
                    <div class="autocomplete-suggestions" id="referenceSuggestions"></div>
                </div>
                <small class="text-muted">Tapez les premières lettres pour rechercher une référence existante ou créez-en une nouvelle.</small>
            </div>
            
        <div class="form-group">
                <label for="category_id"><i class="fas fa-tag"></i> Catégorie</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach(\App\Models\Category::where('is_active', true)->get() as $category)
                        <option value="{{ $category->id }}" 
                                style="color: {{ $category->color }};"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
        </div>
            
        <div class="form-group">
                <label for="quantity"><i class="fas fa-layer-group"></i> Quantité</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $product->quantity }}" required>
        </div>
            
        <div class="form-group">
                <label for="price"><i class="fas fa-dollar-sign"></i> Prix (F CFA)</label>
                <input type="number" step="1" class="form-control" id="price" name="price" value="{{ $product->price }}" required>
        </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Mettre à jour
            </button>
            
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
    </form>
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