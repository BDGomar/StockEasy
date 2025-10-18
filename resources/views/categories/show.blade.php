<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits dans la catégorie {{ $category->name }}</title>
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

        .category-info {
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid {{ $category->color }};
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
            background-color: {{ $category->color }};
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

        .btn-secondary {
            background-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="color: {{ $category->color }};">Catégorie: {{ $category->name }}</h1>

        <div class="category-info">
            <h3 style="margin-top: 0; color: {{ $category->color }};">{{ $category->name }}</h3>
            @if($category->description)
                <p><strong>Description:</strong> {{ $category->description }}</p>
            @endif
            <p><strong>Nombre de produits:</strong> {{ $category->products_count }}</p>
            <p><strong>Date de création:</strong> {{ $category->created_at->format('d/m/Y H:i') }}</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($products->isEmpty())
            <div class="alert-info">
                <h4>Aucun produit trouvé dans cette catégorie.</h4>
                <p>Vous pouvez ajouter des produits à cette catégorie depuis la section "Entrée" du menu principal.</p>
            </div>
        @else
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Quantité</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ number_format($product->price, 0, ',', ' ') }} FCFA</td>
                            <td>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn-primary btn-success">Modifier</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div style="margin-top: 30px; text-align: center;">
            @php
                $role = auth()->user()->role;
                $dashboardRoute = 'dashboard';
                switch ($role) {
                    case 'Admin':
                        $dashboardRoute = 'admin.dashboard';
                        break;
                    case 'Gestionnaire de Stock':
                        $dashboardRoute = 'gestionnaire.dashboard';
                        break;
                    case 'Vendeur':
                        $dashboardRoute = 'vendeur.dashboard';
                        break;
                    default:
                        $dashboardRoute = 'dashboard';
                        break;
                }
            @endphp
            <a href="{{ route($dashboardRoute) }}?tab=category" class="btn-primary btn-secondary">Retour aux catégories</a>
            <a href="{{ route('categories.edit', $category->id) }}" class="btn-primary" style="background-color: #28a745;">Modifier cette catégorie</a>
        </div>
    </div>
</body>
</html>
