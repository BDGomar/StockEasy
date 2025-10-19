
<!DOCTYPE html>
<html>
<head>
    <style>
    #client{
        background-color: white;
    }
    .container {
        background-color: #f9f9f9;
        padding: 10px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .form-control {
        border-radius: 4px;
        border: 1px solid #ced4da;
        box-shadow: none;
    }
    .form-group label {
        font-weight: bold;
        color: #333;
    }
    .btn-primary {
        background-color: #007bff;
        border: none;
        border-radius: 4px;
        padding: 10px 20px;
        font-size: 16px;
    }
    .btn-primary:hover {
        background-color: #0056b3;
    }
    .btn-primary:focus {
        box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.5);
    }
    .container1{
        background-color: #f9f9f9;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 40px;
    }
    
    /* Styles pour le menu déroulant des produits */
    select.form-control {
        font-size: 16px;
        padding: 12px;
        border: 2px solid #ced4da;
        border-radius: 6px;
        background-color: white;
        transition: border-color 0.3s ease;
    }
    
    select.form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        outline: none;
    }
    
    select.form-control option {
        padding: 8px;
        font-size: 14px;
    }
    
    /* Styles pour les informations du produit */
    #productInfo .alert {
        border-left: 4px solid #007bff;
        background-color: #e3f2fd;
        border-color: #bbdefb;
        color: #1565c0;
    }
    
    #productInfo h5 {
        color: #1976d2;
        margin-bottom: 15px;
    }
    
    #productInfo p {
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    /* Styles pour la validation */
    .form-control:invalid {
        border-color: #dc3545;
    }
    
    .form-control:valid {
        border-color: #28a745;
    }
    
    /* Styles pour les lignes de produits */
    .product-row {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6 !important;
        transition: all 0.3s ease;
    }
    
    .product-row:hover {
        background-color: #e9ecef;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .product-info {
        background-color: #e3f2fd;
        border-left: 4px solid #2196f3;
    }
    
    .product-info .alert {
        margin-bottom: 0;
        padding: 8px 12px;
    }
    
    /* Styles pour les boutons */
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }
    
    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    
    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }
    
    /* Styles pour le résumé */
    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }
    
    .alert-success h5 {
        color: #155724;
        margin-bottom: 10px;
    }
    
    /* Styles pour les messages de recherche de client */
    .client-search-message {
        font-size: 12px;
        padding: 8px 12px;
        margin-top: 5px;
        border-radius: 4px;
        animation: fadeIn 0.3s ease-in;
    }
    
    .client-search-message.alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }
    
    .client-search-message.alert-warning {
        background-color: #fff3cd;
        border-color: #ffeaa7;
        color: #856404;
    }
    
    .client-search-message.alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Styles pour les champs avec feedback visuel */
    .form-control.auto-filled {
        background-color: #d4edda !important;
        border-color: #28a745 !important;
    }
    
    .form-control.manual-input {
        background-color: #fff3cd !important;
        border-color: #ffc107 !important;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .col-md-4, .col-md-2, .col-md-3, .col-md-1 {
            margin-bottom: 10px;
        }
    }
</style>
</head>
<div class="container1">
    <h1 class="text-center mb-4">Sortie de Produit</h1>

    <form action="{{ route('products.decrement') }}" method="POST" id="saleForm">
        @csrf
        <div class="form-group">
            <label for="phone">Numéro de Téléphone :</label>
            <input type="text" class="form-control" id="phone" name="phone" placeholder="Saisissez le numéro de téléphone">
            <small class="text-muted">Le nom du client sera rempli automatiquement si le numéro existe déjà</small>
        </div>
        <div class="form-group">
            <label for="client">Client :</label>
            <input type="text" class="form-control" id="client" name="client" required style="color:rgb(0, 0, 0) !important; background-color:rgb(255, 255, 255) !important;" placeholder="Le nom sera rempli automatiquement">
        </div>

        <!-- Section des paiements -->
        

        <!-- Section des produits -->
        <div class="form-group">
            <label>Produits à vendre :</label>
            <div id="productsContainer">
                <div class="product-row mb-3 p-3 border rounded" data-index="0">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Produit :</label>
                            <select class="form-control product-select" name="products[0][name]" required style="height: 50px !important;">
                <option value="">Sélectionnez un produit...</option>
                @foreach($products as $product)
                    <option value="{{ $product->name }}" 
                            data-quantity="{{ $product->quantity }}"
                            data-price="{{ $product->price }}"
                            data-reference="{{ $product->reference }}">
                        {{ $product->name }} 
                        @if($product->reference)
                            ({{ $product->reference }})
                        @endif
                        - Stock: {{ $product->quantity }}
                    </option>
                @endforeach
            </select>
        </div>
                        <div class="col-md-2">
                            <label>Quantité :</label>
                            <input type="number" class="form-control quantity-input" name="products[0][quantity]" required min="1">
                        </div>
                        <div class="col-md-3">
                            <label>Prix de vente (F CFA) :</label>
                            <input type="number" class="form-control sale-price-input" name="products[0][sale_price]" required min="0" step="0.01">
                        </div>
                        <div class="col-md-2">
                            <label>Total :</label>
                            <input type="text" class="form-control total-input" readonly>
                        </div>
                        <div class="col-md-1">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-danger btn-sm remove-product" style="display: none;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-info mt-2" style="display: none;">
                        <div class="alert alert-info">
                            <small>
                                <strong>Stock disponible :</strong> <span class="available-quantity">-</span> | 
                                <strong>Prix unitaire :</strong> <span class="unit-price">-</span> F | 
                                <strong>Référence :</strong> <span class="product-reference">-</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-success btn-sm" id="addProduct">
                <i class="fas fa-plus"></i> Ajouter un produit
            </button>
        </div>

        <!-- Résumé de la vente -->
        <div class="form-group">
            <div class="alert alert-success">
                <h5>Résumé de la vente :</h5>
                <p><strong>Nombre de produits :</strong> <span id="totalProducts">0</span></p>
                <p><strong>Total général :</strong> <span id="grandTotal">0</span> F CFA</p>
            </div>
        </div>
        <div class="form-group">
            <label for="amount_paid">Somme versée (F CFA) :</label>
            <input type="number" class="form-control" id="amount_paid" name="amount_paid" min="0" step="0.01" value="0">
        </div>
        
        <div class="form-group">
            <label for="remaining_amount">Reliquat (F CFA) :</label>
            <input type="number" class="form-control" id="remaining_amount" name="remaining_amount" readonly>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Enregistrer la Vente</button>
        </div>
    </form>

    <!-- Le JavaScript est maintenant géré par dashboard-common.js -->

</html>
