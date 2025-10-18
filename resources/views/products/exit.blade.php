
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
</style>
</head>
<div class="container1">
    <h1 class="text-center mb-4">Sortie de Produit</h1>

    <form action="{{ route('products.decrement') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nom du produit :</label>
            <select class="form-control" id="name" name="name" required>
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
        <div class="form-group">
            <label for="quantity">Quantité :</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>
        <div class="form-group">
            <label for="client">Client :</label>
            <input type="text" class="form-control" id="client" name="client" required style="color:rgb(0, 0, 0) !important; background-color:rgb(255, 255, 255) !important;">
        </div>
        <div class="form-group">
            <label for="phone">Numéro de Téléphone :</label>
            <input type="text" class="form-control" id="phone" name="phone">
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Enregistrer la Sortie</button>
        </div>
    </form>

    <!-- Informations sur le produit sélectionné -->
    <div id="productInfo" class="mt-4" style="display: none;">
        <div class="alert alert-info">
            <h5>Informations du produit sélectionné :</h5>
            <p><strong>Stock disponible :</strong> <span id="availableQuantity">-</span></p>
            <p><strong>Prix unitaire :</strong> <span id="productPrice">-</span> F</p>
            <p><strong>Référence :</strong> <span id="productReference">-</span></p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productSelect = document.getElementById('name');
            const quantityInput = document.getElementById('quantity');
            const productInfo = document.getElementById('productInfo');
            const availableQuantity = document.getElementById('availableQuantity');
            const productPrice = document.getElementById('productPrice');
            const productReference = document.getElementById('productReference');

            // Fonction pour afficher les informations du produit
            function showProductInfo() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                if (selectedOption.value) {
                    const quantity = selectedOption.getAttribute('data-quantity');
                    const price = selectedOption.getAttribute('data-price');
                    const reference = selectedOption.getAttribute('data-reference');

                    availableQuantity.textContent = quantity;
                    productPrice.textContent = parseFloat(price).toLocaleString('fr-FR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    productReference.textContent = reference || 'Aucune';

                    productInfo.style.display = 'block';
                    
                    // Définir la quantité maximale
                    quantityInput.setAttribute('max', quantity);
                    quantityInput.setAttribute('placeholder', `Max: ${quantity}`);
                } else {
                    productInfo.style.display = 'none';
                    quantityInput.removeAttribute('max');
                    quantityInput.removeAttribute('placeholder');
                }
            }

            // Fonction pour valider la quantité
            function validateQuantity() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                const maxQuantity = parseInt(selectedOption.getAttribute('data-quantity'));
                const enteredQuantity = parseInt(quantityInput.value);

                if (enteredQuantity > maxQuantity) {
                    quantityInput.setCustomValidity(`La quantité ne peut pas dépasser le stock disponible (${maxQuantity})`);
                    quantityInput.style.borderColor = '#dc3545';
                } else if (enteredQuantity <= 0) {
                    quantityInput.setCustomValidity('La quantité doit être supérieure à 0');
                    quantityInput.style.borderColor = '#dc3545';
                } else {
                    quantityInput.setCustomValidity('');
                    quantityInput.style.borderColor = '#ced4da';
                }
            }

            // Événements
            productSelect.addEventListener('change', showProductInfo);
            quantityInput.addEventListener('input', validateQuantity);

            // Validation du formulaire
            document.querySelector('form').addEventListener('submit', function(e) {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                const maxQuantity = parseInt(selectedOption.getAttribute('data-quantity'));
                const enteredQuantity = parseInt(quantityInput.value);

                if (!selectedOption.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner un produit');
                    return;
                }

                if (enteredQuantity > maxQuantity) {
                    e.preventDefault();
                    alert(`La quantité ne peut pas dépasser le stock disponible (${maxQuantity})`);
                    return;
                }

                if (enteredQuantity <= 0) {
                    e.preventDefault();
                    alert('La quantité doit être supérieure à 0');
                    return;
                }
            });
        });
    </script>

</html>
