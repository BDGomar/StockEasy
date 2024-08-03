<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits dans la catégorie {{ $category }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        #buton{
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
            padding: 20px;
            background-color: #a7eeee;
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

        form input[type="text"] {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
            width: calc(100% - 120px);
            display: inline-block;
            margin-right: 10px;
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
    <div class="container">

        <h1>Produits dans la catégorie: {{ $category }}</h1>

        @if($products->isEmpty())
            <p>Aucun produit trouvé dans cette catégorie.</p>
        @else
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Quantité</th>
                        <th>Prix</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->price }} Fcfa</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <button class="btn-return" onclick="goBack()" id="buton">Retour</button>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>
