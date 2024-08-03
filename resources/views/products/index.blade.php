<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%;

        }

        h1 {
            margin-bottom: 20px;
        }

        .btn-primary, .btn-warning, .btn-danger {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-warning {
            background-color: #ffc107;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            margin-top:
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            margin-top: 10px;
            margin-left: -20px;
            text-align: center;
            background-color: aliceblue;
        }

        .custom-table th, .custom-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .custom-table th {
            background-color: #007bff;
            color: white;
            text-align: center;
        }

        .custom-table tr:nth-child(even) {
            background-color: #93afc8;
        }

        .custom-table tr:hover {
            background-color: #9be9f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Liste des produits</h1>
         <!-- Formulaire de recherche -->
        <form method="GET" action="{{ route('products.index') }}" style="margin-bottom: 20px;">
            <input type="text" name="search" placeholder="Rechercher un produit..." value="{{ request('search') }}" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd; width: 300px;">
            <button type="submit" class="btn-primary" style="padding: 8px 12px; border: none; border-radius: 4px; color: white; background-color: #007bff; cursor: pointer;">Rechercher</button>
        </form>
        <a href="{{ route('products.create') }}" class="btn-primary">Ajouter un produit</a><br><br>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ $product->price }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn-warning">Modifier</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Aucun produit trouvé</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
    <script>
        Echo.channel('updates')
            .listen('UpdateOccurred', (e) => {
                document.getElementById('content-to-update').innerHTML = e.message;
            });
    </script>
</body>
</html>
