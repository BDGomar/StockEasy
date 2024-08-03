<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques des Sorties de Produits</title>
    <style>
        .cont{
            width: 90%;
            height: 800px;
            border-radius: 20px;
            background: white;
            text-align: center;
            align-items: center;
            margin-left: 65px;
            margin-top: 60px;
        }
        .h{
            margin-top: 40px;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="cont">
        <h1 class="h">Statistiques des Sorties de Produits</h1><br><br>
        <img src="{{ $chartUrl }}" alt="Diagramme Circulaire"><br>
        <br>
    </div>
    <div class ="cont">
        <h1>Statistics</h1>
        <img src="{{ asset('charts/pie_chart.png') }}" alt="Diagramme Circulaire">
    </div>
</body>
</html>
