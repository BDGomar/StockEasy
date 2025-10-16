
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Clients</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css">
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
            margin: 10px auto;
            margin-top: 30px;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .client-table-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .client-table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        .client-table th, .client-table td {
            border: 1px solid #ddd;
            padding: 12px;
        }

        .client-table th {
            background-color: #007bff;
            color: white;
        }

        .client-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .client-table tr:hover {
            background-color: #f1f1f1;
        }

        .table-header {
            background-color: #f1f1f1;
            padding: 10px;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h1 {
            margin: 0;
            font-size: 24px;
        }

        .no-clients {
            padding: 20px;
            text-align: center;
            font-size: 18px;
            color: #777;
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
        
        /* Style spécifique pour le bouton Imprimer */
        .btn-export.print {
            background-color: #17a2b8;
            border-color: #17a2b8;
        }
        
        .btn-export.print:hover {
            background-color: #138496;
            border-color: #117a8b;
        }

        /* Style spécifique pour le bouton Excel */
        .btn-export.excel {
            background-color: #28a745;
            border-color: #28a745;
        }
        
        .btn-export.excel:hover {
            background-color: #218838;
            border-color: #1e7e34;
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
    </style>
</head>
<body>
    <div class="container1">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="margin: 0;">Gestion des Clients</h1>
        </div>

        <!-- Filtre de recherche -->
        <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #dee2e6; margin-bottom: 20px;">
            <h5 style="margin-bottom: 15px; color: #495057;">Filtrer les clients</h5>
            <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; min-width: 200px;">
                    <label for="clientSearchInput" style="font-weight: 500; margin-bottom: 5px; color: #495057;">Rechercher par nom ou téléphone</label>
                    <input type="text" id="clientSearchInput" class="form-control" placeholder="Nom ou numéro de téléphone..." style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="window.searchClients()" class="btn btn-info" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                    <button type="button" onclick="window.clearClientFilter()" class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px; border-radius: 4px;">
                        <i class="fas fa-times"></i> Effacer
                    </button>
                </div>
            </div>
        </div>

        <!-- Contrôles du tableau -->
        <div class="table-controls">
            <div>
                <span id="clientCount" style="color: #495057; font-weight: 500;"></span>
            </div>
            <div class="export-buttons">
                <button onclick="window.printClientsTable()" class="btn-export print">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button onclick="window.exportClientsToExcel()" class="btn-export excel">
                    <i class="fas fa-file-excel"></i> Exporter Excel
                </button>
            </div>
        </div>

        @if($clients->isEmpty())
            <div class="no-clients">Aucun client trouvé.</div>
        @else
            <div class="table-container">
                <table class="table client-table table-striped" id="clientsTable">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> Nom</th>
                            <th><i class="fas fa-phone"></i> Téléphone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                            <tr>
                                <td><strong>{{ $client->name }}</strong></td>
                                <td>{{ $client->phone }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        
        <button class="btn-primary" onclick="goBack()" id="buton">Retour</button>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        function goBack() {
            window.history.back();
        }

        // Initialisation
        $(document).ready(function() {
            // Mettre à jour le compteur de clients
            updateClientCount();
        });
    </script>
</body>

</html>
