<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test Autocomplétion des Références</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .test-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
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
        .results {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        .debug-info {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            font-family: monospace;
            font-size: 12px;
        }
        .status {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .status.loading { background-color: #fff3cd; color: #856404; }
        .status.success { background-color: #d4edda; color: #155724; }
        .status.error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test de l'Autocomplétion des Références</h1>
        
        <div class="test-section">
            <h2>📋 Test de la Fonction JavaScript</h2>
            <p>Cette section teste la fonction JavaScript que nous avons créée pour l'autocomplétion.</p>
            
            <div class="form-group">
                <label for="testReference">Rechercher une référence :</label>
                <div class="autocomplete-container">
                    <input type="text" class="form-control" id="testReference" placeholder="Tapez pour rechercher une référence...">
                    <div class="autocomplete-suggestions" id="testSuggestions"></div>
                    <div class="status loading" id="testStatus">Chargement des références...</div>
                </div>
            </div>
            
            <div class="results" id="testResults">
                <h3>Résultats du test :</h3>
                <p id="resultsText">Aucune recherche effectuée</p>
            </div>
        </div>
        
        <div class="test-section">
            <h2>🔍 Comparaison avec l'API</h2>
            <p>Testons l'API directement pour comparer les résultats.</p>
            
            <button onclick="testAPI()" class="btn btn-primary">Tester l'API /api/products/references</button>
            <div class="results" id="apiResults">
                <p>Cliquez sur le bouton pour tester l'API</p>
            </div>
        </div>
        
        <div class="debug-info" id="debugInfo">
            <h3>Informations de débogage :</h3>
            <div id="debugContent">En attente...</div>
        </div>
    </div>

    <script>
        let allReferences = [];
        let currentSuggestions = [];
        let selectedIndex = -1;

        // Fonction pour charger toutes les références
        async function loadAllReferences() {
            const statusElement = document.getElementById('testStatus');
            const debugContent = document.getElementById('debugContent');
            
            try {
                console.log('Chargement des références...');
                statusElement.textContent = 'Chargement des références...';
                statusElement.className = 'status loading';
                
                const response = await fetch('/api/products/references');
                if (response.ok) {
                    allReferences = await response.json();
                    console.log('Références chargées via API:', allReferences.length, 'références');
                    statusElement.textContent = `${allReferences.length} références disponibles`;
                    statusElement.className = 'status success';
                    
                    debugContent.innerHTML = `
                        <strong>Références chargées :</strong><br>
                        <strong>Nombre :</strong> ${allReferences.length}<br>
                        <strong>Liste :</strong> ${allReferences.map(r => r.value).join(', ')}
                    `;
                } else {
                    statusElement.textContent = 'Erreur API';
                    statusElement.className = 'status error';
                    debugContent.innerHTML = '<strong>Erreur :</strong> API non disponible';
                }
            } catch (error) {
                console.error('Erreur lors du chargement des références:', error);
                allReferences = [];
                statusElement.textContent = 'Erreur lors du chargement des références';
                statusElement.className = 'status error';
                debugContent.innerHTML = `<strong>Erreur :</strong> ${error.message}`;
            }
        }

        // Fonction pour rechercher les références
        function searchReferences(query) {
            const resultsText = document.getElementById('resultsText');
            const debugContent = document.getElementById('debugContent');
            
            if (query.length < 1) {
                hideSuggestions();
                resultsText.textContent = 'Aucune recherche effectuée';
                return;
            }

            const filteredReferences = allReferences.filter(ref => 
                ref.value.toLowerCase().includes(query.toLowerCase()) ||
                ref.label.toLowerCase().includes(query.toLowerCase()) ||
                ref.value.toLowerCase().startsWith(query.toLowerCase())
            );

            // Trier les résultats
            filteredReferences.sort((a, b) => {
                const aStarts = a.value.toLowerCase().startsWith(query.toLowerCase());
                const bStarts = b.value.toLowerCase().startsWith(query.toLowerCase());
                
                if (aStarts && !bStarts) return -1;
                if (!aStarts && bStarts) return 1;
                return a.value.localeCompare(b.value);
            });

            currentSuggestions = filteredReferences;
            showSuggestions(filteredReferences);
            
            // Afficher les résultats
            resultsText.innerHTML = `
                <strong>Recherche :</strong> "${query}"<br>
                <strong>Résultats trouvés :</strong> ${filteredReferences.length}<br>
                <strong>Liste :</strong> ${filteredReferences.map(r => r.value).join(', ') || 'Aucune correspondance'}
            `;
            
            debugContent.innerHTML = `
                <strong>Recherche :</strong> "${query}"<br>
                <strong>Total références disponibles :</strong> ${allReferences.length}<br>
                <strong>Résultats filtrés :</strong> ${filteredReferences.length}<br>
                <strong>Critères de recherche :</strong> includes() + startsWith()<br>
                <strong>Résultats :</strong> ${filteredReferences.map(r => r.value).join(', ') || 'Aucune correspondance'}
            `;
        }

        // Fonction pour afficher les suggestions
        function showSuggestions(suggestions) {
            const suggestionsContainer = document.getElementById('testSuggestions');
            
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
                    document.getElementById('testReference').value = suggestion.value;
                    hideSuggestions();
                });
                suggestionsContainer.appendChild(div);
            });
            suggestionsContainer.style.display = 'block';
            selectedIndex = -1;
        }

        // Fonction pour masquer les suggestions
        function hideSuggestions() {
            const suggestionsContainer = document.getElementById('testSuggestions');
            suggestionsContainer.style.display = 'none';
            selectedIndex = -1;
        }

        // Fonction pour tester l'API directement
        async function testAPI() {
            const apiResults = document.getElementById('apiResults');
            
            try {
                apiResults.innerHTML = '<p>Test de l\'API en cours...</p>';
                
                const response = await fetch('/api/products/references');
                const data = await response.json();
                
                apiResults.innerHTML = `
                    <h3>Résultats de l'API :</h3>
                    <p><strong>Status :</strong> ${response.status} ${response.statusText}</p>
                    <p><strong>Nombre de références :</strong> ${data.length}</p>
                    <p><strong>Données :</strong></p>
                    <pre>${JSON.stringify(data, null, 2)}</pre>
                `;
            } catch (error) {
                apiResults.innerHTML = `
                    <h3>Erreur API :</h3>
                    <p style="color: red;">${error.message}</p>
                `;
            }
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            loadAllReferences();
            
            const referenceInput = document.getElementById('testReference');
            referenceInput.addEventListener('input', function() {
                const query = this.value;
                searchReferences(query);
            });
        });
    </script>
</body>
</html>

