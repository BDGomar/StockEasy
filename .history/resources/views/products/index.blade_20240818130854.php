<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des transactions</title>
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
            margin: 10px auto;
            margin-top: 30px;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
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
        .custom-table th{
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;

        }
        .custom-table td {
            border: 1px solid #ddd;
            text-align: center;
            padding: 0px;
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
        .btn-warning {
            padding: 7px 10px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: #ffc107; /* Couleur jaune pour le bouton Modifier */
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s, transform 0.2s; /* Ajout de transitions */
            margin-top: 4%;
        }

        .btn-warning:hover {
            background-color: #e0a800; /* Couleur jaune foncé au survol */
            transform: scale(1.05); /* Légère augmentation de la taille au survol */
        }

        .btn-warning:active {
            background-color: #d39e00; /* Couleur jaune encore plus foncée lorsque le bouton est enfoncé */
            transform: scale(0.98); /* Réduction de la taille lorsque le bouton est cliqué */
        }
#fact{
    margin-left: 400px;
    width: 300px;
    font-size: 22px;
}
.low-stock {
        background-color: #e19ba1; /* Couleur de fond rouge clair */
        color: #0a0101; /* Couleur du texte rouge foncé */
    }
    .large-cell {
    padding: 20px;
    font-size: 18px;
}

    </style>
</head>
<body>
    <div class="container1">
        <h1>Liste des produits</h1>
        <!-- Formulaire de recherche -->
       <form method="GET" action="{{ route('products.index') }}" style="margin-bottom: 20px;">
           <input type="text" name="search" placeholder="Rechercher un produit..." value="{{ request('search') }}" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd; width: 300px;">
           <button type="submit" class="btn-primary" style="padding: 8px 12px; border: none; border-radius: 4px; color: white; background-color: #007bff; cursor: pointer;">Rechercher</button>
       </form>
       <button onclick="window.location.href='{{ route('invoices.index') }}'" class="btn btn-success mt-0" id="fact">Voir les Factures</button>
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
                   @if(Auth::user()->role === 'Admin')
                   <th>Actions</th>
                   @endif
               </tr>
           </thead>
           <tbody>
               @forelse ($products as $product)
                   <tr class="{{ $product->quantity <= 20 ? 'low-stock' : '' }}">
                    <tr class="{{ $product->quantity <= 20 ? 'low-stock' : '' }}">
                        <td class="{{ auth()->user()->hasRole('Vendeur') ? 'large-cell' : '' }}">{{ $product->name }}</td>
                        <td class="{{ auth()->user()->hasRole('Vendeur') ? 'large-cell' : '' }}">{{ $product->category }}</td>
                        <td class="{{ auth()->user()->hasRole('Vendeur') ? 'large-cell' : '' }}">{{ $product->quantity }}</td>
                        <td class="{{ auth()->user()->hasRole('Vendeur') ? 'large-cell' : '' }}">{{ $product->price }}</td>
                    </tr>

                       @if(Auth::user()->role === 'Admin')
                       <td>
                           <a href="{{ route('products.edit', $product->id) }}" class="btn-warning">Modifier</a>
                           <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                               @csrf
                               @method('DELETE')
                               <button type="submit" class="btn-danger">Supprimer</button>
                           </form>
                       </td>
                       @endif
                   </tr>
               @empty
                   <tr>
                       <td colspan="4" class="text-center">Aucun produit trouvé</td>
                   </tr>
               @endforelse
           </tbody>
       </table><br>
       <button class="btn-primary" onclick="goBack()" id="buton">Retour</button>

    </div>

    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>
