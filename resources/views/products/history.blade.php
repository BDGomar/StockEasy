<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des transactions</title>
    <style>
        /* Ajoutez ici le CSS précédent */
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
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 30px;
            background-color: #f5f5f5;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .container1 {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 30px;
            margin-top: 60px;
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
        .btn-danger {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: #dc3545; /* Couleur rouge pour la suppression */
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s; /* Ajout de transitions */
            display: inline-block;
            margin: 10px;
        }
        .btn-danger:hover {
            background-color: #c82333; /* Couleur rouge foncé au survol */
            transform: scale(1.05); /* Légère augmentation de la taille au survol */
        }
        .btn-danger:active {
            background-color: #bd2130; /* Couleur rouge encore plus foncée lorsque le bouton est enfoncé */
            transform: scale(0.98); /* Réduction de la taille lorsque le bouton est cliqué */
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
    </style>
</head>
<body>
    <div class="container1">
        <h1>Historique des transactions</h1>
        
        <!-- Filtres avancés -->
        <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #dee2e6; margin-bottom: 20px;">
            <h5 style="margin-bottom: 15px; color: #495057;">Filtrer les transactions</h5>
            <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; min-width: 150px;">
                    <label for="journalType" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Type</label>
                    <select id="journalType" class="form-control" style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                        <option value="">Tous les types</option>
                        <option value="entré">Entré</option>
                        <option value="sortie">Sortie</option>
                    </select>
                </div>
                <div style="display: flex; flex-direction: column; min-width: 200px;">
                    <label for="journalProduct" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Produit</label>
                    <input type="text" id="journalProduct" class="form-control" placeholder="Nom du produit..." style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column; min-width: 150px;">
                    <label for="journalStartDate" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Date de début</label>
                    <input type="date" id="journalStartDate" class="form-control" style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column; min-width: 150px;">
                    <label for="journalEndDate" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Date de fin</label>
                    <input type="date" id="journalEndDate" class="form-control" style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="window.applyJournalFilter()" class="btn btn-info" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                        <i class="fas fa-filter"></i> Filtrer
                    </button>
                    <button type="button" onclick="window.clearJournalFilter()" class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                        <i class="fas fa-times"></i> Effacer
                    </button>
                </div>
            </div>
        </div>

        <!-- Boutons d'export -->
        <div class="mb-4" style="display: flex; gap: 15px; justify-content: center; align-items: center; flex-wrap: wrap;">
            <button onclick="window.printJournalTable()" class="btn btn-info" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">
                <i class="fas fa-print"></i> Imprimer
            </button>
            <button onclick="window.exportJournalToPDF()" class="btn btn-danger" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">
                <i class="fas fa-file-pdf"></i> Exporter PDF
            </button>
            <button onclick="window.exportJournalToExcel()" class="btn btn-success" style="padding: 10px 20px; font-size: 14px; border-radius: 6px; min-width: 120px;">
                <i class="fas fa-file-excel"></i> Exporter Excel
            </button>
        </div>

        @if($histories->isEmpty())
            <p>Aucune donnée disponible.</p>
        @else
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Type</th>
                        <th>Quantité</th>
                        <th>Date</th>
                        @if(Auth::user()->role === 'Admin')
                            <th>Utilisateur</th> <!-- Colonne pour le nom de l'utilisateur -->
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($histories as $history)
                        <tr>
                            <td>{{ $history->product_name }}</td>
                            <td>{{ $history->type }}</td>
                            <td>{{ $history->quantity }}</td>
                            <td>{{ $history->created_at->format('d/m/Y H:i:s') }}</td>
                            @if(Auth::user()->role === 'Admin')
                                <td>{{ $history->user ? $history->user->name : 'N/A' }}</td> <!-- Nom de l'utilisateur -->
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <button class="btn-primary" onclick="goBack()" id="buton">Retour</button>
        <button class="btn-danger" onclick="promptPassword()">Supprimer l'historique</button>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
        function promptPassword() {
            const password = prompt("Veuillez entrer le mot de passe pour supprimer l'historique :");
            if (password) {
                fetch("{{ route('admin.delete_history') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ password: password })
                }).then(response => response.json()).then(data => {
                    if (data.success) {
                        alert("Historique supprimé avec succès.");
                        location.reload();
                    } else {
                        alert("Mot de passe incorrect.");
                    }
                });
            }
        }
    </script>
</body>
</html>
