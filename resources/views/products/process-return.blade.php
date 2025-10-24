<style>
/* Style "Visual Basic" / Windows classique */
.vb-window { background:#c0c0c0; padding:12px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; }
.vb-titlebar { background: linear-gradient(#000080, #0000a0); color:#fff; padding:6px 10px; font-weight:bold; margin:-12px -12px 12px -12px; border-bottom:2px solid #000; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; }
.vb-panel { background:#e0e0e0; padding:10px; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; margin-bottom:12px; }
.vb-field { margin-bottom:10px; }
.vb-field-row { display:flex; gap:12px; margin-bottom:10px; }
.vb-field-row .vb-field { flex:1; margin-bottom:0; }
.vb-field-row .vb-field-small { flex:0.5; margin-bottom:0; }
.vb-label { display:block; margin-bottom:4px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; }
.vb-input { width:100%; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; font-family: Tahoma, Arial, sans-serif; }
.vb-actions a, .vb-actions button { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; text-decoration:none; display:inline-block; }
.vb-actions a:hover, .vb-actions button:hover { filter:brightness(0.95); }
.vb-errors { background:#ffe6e6; color:#6b0000; border:1px solid #a00000; padding:8px; margin-bottom:10px; }
.vb-help { color:#404040; font-size:11px; margin-top:2px; }
.vb-product-row { background:#f0f0f0; border:1px solid #808080; padding:8px; margin-bottom:8px; }
.vb-product-info { background:#e6f3ff; border:1px solid #4a90e2; padding:6px; margin-top:6px; font-size:11px; }
.vb-summary { background:#e6ffe6; border:1px solid #4caf50; padding:8px; margin-bottom:12px; }
.vb-btn-small { padding:2px 6px; font-size:10px; }

/* Garder les classes existantes pour le JS */
.form-control { width:100%; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; font-family: Tahoma, Arial, sans-serif; }
.form-group { margin-bottom:10px; }
.form-group label { display:block; margin-bottom:4px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; }
.btn-primary { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.btn-success { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.btn-danger { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.product-row { background:#f0f0f0; border:1px solid #808080; padding:8px; margin-bottom:8px; }
.product-info { background:#e6f3ff; border:1px solid #4a90e2; padding:6px; margin-top:6px; font-size:11px; }
.alert { background:#e6f3ff; border:1px solid #4a90e2; padding:6px; margin-top:6px; font-size:11px; }
.alert-success { background:#e6ffe6; border:1px solid #4caf50; padding:8px; margin-bottom:12px; }
.alert-info { background:#e6f3ff; border:1px solid #4a90e2; padding:6px; margin-top:6px; font-size:11px; }
.text-muted { color:#404040; font-size:11px; margin-top:2px; }
.text-center { text-align:center; }
.mb-4 { margin-bottom:16px; }
.mb-3 { margin-bottom:12px; }
.p-3 { padding:12px; }
.border { border:1px solid #808080; }
.rounded { border-radius:0; }
.row { display:flex; gap:12px; }
.col-md-4 { flex:2; }
.col-md-2 { flex:0.5; }
.col-md-3 { flex:1; }
.col-md-1 { flex:0.3; }
.btn-sm { padding:2px 6px; font-size:10px; }
</style>

<div class="vb-window">
    <div class="vb-titlebar">Traitement du Retour de Produits</div>

    @if ($errors->any())
        <div class="vb-errors">
            <ul style="margin-left:18px; list-style:disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.return.process') }}" method="POST" id="returnForm">
        @csrf
        <input type="hidden" id="originalInvoiceId" name="original_invoice_id">
        <input type="hidden" id="clientId" name="client_id">
        
        <!-- Informations de la facture originale -->
        <div class="vb-panel">
            <div class="vb-field">
                <label class="vb-label">Facture originale</label>
                <div class="vb-product-info">
                    <strong>Client:</strong> <span id="originalClient"></span> | 
                    <strong>Facture #:</strong> <span id="originalInvoiceNumber"></span> | 
                    <strong>Date:</strong> <span id="originalDate"></span> | 
                    <strong>Total original:</strong> <span id="originalTotal"></span> F CFA
                </div>
            </div>
        </div>

        <!-- Produits de la facture originale -->
        <div class="vb-panel">
            <div class="vb-field">
                <label class="vb-label">Produits de la facture originale</label>
                <div style="background:#fff; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff;">
                    <table class="table" style="margin:0; border-collapse:collapse;">
                        <thead style="background:#c0c0c0;">
                            <tr>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Produit</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Quantité achetée</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Prix unitaire</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Quantité à retourner</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="originalProductsTable">
                            <!-- Les produits de la facture seront chargés ici -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Formulaire pour ajouter de nouveaux produits -->
        <div class="vb-panel">
            <div class="vb-field">
                <label class="vb-label">Ajouter d'autres produits (optionnel)</label>
                <div class="row">
                    <div class="col-md-4">
                        <label class="vb-label">Produit</label>
                        <select class="form-control" id="productSelect">
                            <option value="">Sélectionnez un produit...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->quantity }}">
                                    {{ $product->name }} (Stock: {{ $product->quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="vb-label">Quantité</label>
                        <input type="number" class="form-control" id="quantityInput" min="1">
                    </div>
                    <div class="col-md-3">
                        <label class="vb-label">Prix de vente (F CFA)</label>
                        <input type="number" class="form-control" id="salePriceInput" min="0" step="0.01">
                    </div>
                    <div class="col-md-2">
                        <label class="vb-label">Total</label>
                        <input type="text" class="form-control" id="totalInput" readonly>
                    </div>
                    <div class="col-md-1">
                        <label class="vb-label">&nbsp;</label>
                        <button type="button" class="btn btn-success" id="addNewProduct">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des produits pour le retour -->
        <div class="vb-panel">
            <div class="vb-field">
                <label class="vb-label">Produits pour le retour</label>
                <div style="background:#fff; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff;">
                    <table class="table" style="margin:0; border-collapse:collapse;">
                        <thead style="background:#c0c0c0;">
                            <tr>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Produit</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Quantité</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Prix unitaire</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Total</th>
                                <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="returnProductsTable">
                            <tr id="noProductsRow">
                                <td colspan="5" style="border:1px solid #808080; padding:8px; text-align:center; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px; color:#666;">
                                    Aucun produit sélectionné pour le retour
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Résumé du retour -->
        <div class="vb-panel">
            <div class="vb-field-row">
                <div class="vb-field" style="flex:1.5;">
                    <label class="vb-label">Résumé du retour</label>
                    <div style="background:#e6ffe6; border:1px solid #4caf50; padding:8px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">
                        <strong>Nombre de produits:</strong> <span id="totalProducts">0</span> | 
                        <strong>Total général:</strong> <span id="grandTotal">0</span> F CFA
                    </div>
                </div>
            </div>
        </div>

        <div class="vb-actions" style="display:flex; gap:8px; justify-content:center;">
            <button type="submit" class="btn btn-primary">Traiter le Retour</button>
            <button type="button" class="btn btn-danger" onclick="window.history.back()">Annuler</button>
        </div>
    </form>
</div>

<!-- Script pour charger automatiquement les produits de la facture -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Charger les produits de la facture #{{ $invoice->id }}
    loadInvoiceProducts({{ $invoice->id }});
});

function loadInvoiceProducts(invoiceId) {
    // Remplir les informations de la facture
    document.getElementById('originalInvoiceId').value = invoiceId;
    document.getElementById('clientId').value = '{{ $invoice->client }}';
    
    // Afficher les informations de la facture
    const clientInfo = document.querySelector('.client-info');
    if (clientInfo) {
        clientInfo.innerHTML = `
            <strong>Client:</strong> {{ $invoice->client }} | 
            <strong>Facture #:</strong> {{ $invoice->id }} | 
            <strong>Date:</strong> {{ $invoice->created_at->format('d/m/Y') }} | 
            <strong>Total original:</strong> {{ number_format($invoice->total, 0, ',', ' ') }} F CFA
        `;
    }
    
    // Charger les produits de la facture
    const products = @json($invoice->invoiceProducts);
    const tableBody = document.getElementById('originalProductsTable');
    
    if (products.length > 0) {
        tableBody.innerHTML = products.map((product, index) => `
            <tr>
                <td>${product.product_name || product.product?.name || 'Produit supprimé'}</td>
                <td>${product.quantity}</td>
                <td>${new Intl.NumberFormat('fr-FR').format(product.sale_price || product.price || 0)} F</td>
                <td>
                    <input type="number" class="form-control" id="returnQty_${index}" 
                           min="0" max="${product.quantity}" value="0" 
                           onchange="updateReturnProduct(${index}, ${product.product_id}, '${product.product_name || product.product?.name || 'Produit supprimé'}', ${product.sale_price || product.price || 0})">
                </td>
                <td>
                    <button type="button" class="btn btn-success btn-sm" 
                            onclick="addReturnProduct(${index}, ${product.product_id}, '${product.product_name || product.product?.name || 'Produit supprimé'}', ${product.sale_price || product.price || 0})">
                        Ajouter au retour
                    </button>
                </td>
            </tr>
        `).join('');
    } else {
        tableBody.innerHTML = '<tr><td colspan="5" style="text-align:center; color:#666;">Aucun produit dans cette facture</td></tr>';
    }
}

// Fonctions pour gérer les retours (simplifiées)
let returnProducts = [];

function updateReturnProduct(index, productId, productName, price) {
    const quantityInput = document.getElementById(`returnQty_${index}`);
    const quantity = parseInt(quantityInput.value) || 0;
    
    if (quantity < 0) {
        alert('La quantité ne peut pas être négative');
        quantityInput.value = 0;
        return;
    }
}

function addReturnProduct(index, productId, productName, price) {
    const quantityInput = document.getElementById(`returnQty_${index}`);
    const quantity = parseInt(quantityInput.value) || 0;
    
    if (quantity <= 0) {
        alert('Veuillez saisir une quantité valide');
        return;
    }

    const existingProduct = returnProducts.find(p => p.product_id === productId);
    if (existingProduct) {
        existingProduct.quantity += quantity;
    } else {
        returnProducts.push({
            product_id: productId,
            name: productName,
            quantity: quantity,
            price: price,
            type: 'return'
        });
    }

    updateReturnTable();
    quantityInput.value = 0;
}

function updateReturnTable() {
    const tableBody = document.getElementById('returnProductsTable');
    const noProductsRow = document.getElementById('noProductsRow');
    
    if (returnProducts.length === 0) {
        if (noProductsRow) {
            noProductsRow.style.display = '';
        }
        return;
    }
    
    if (noProductsRow) {
        noProductsRow.style.display = 'none';
    }
    
    if (tableBody) {
        tableBody.innerHTML = returnProducts.map((product, index) => `
            <tr>
                <td>${product.name}</td>
                <td>${product.quantity}</td>
                <td>${new Intl.NumberFormat('fr-FR').format(product.price)} F</td>
                <td>${new Intl.NumberFormat('fr-FR').format(product.quantity * product.price)} F</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm" 
                            onclick="removeReturnProduct(${index})">
                        Supprimer
                    </button>
                </td>
            </tr>
        `).join('') + '<tr id="noProductsRow" style="display:none;"><td colspan="5" style="text-align:center; color:#666;">Aucun produit sélectionné pour le retour</td></tr>';
    }
    
    updateReturnSummary();
}

function removeReturnProduct(index) {
    returnProducts.splice(index, 1);
    updateReturnTable();
}

function updateReturnSummary() {
    const totalProducts = returnProducts.reduce((sum, product) => sum + product.quantity, 0);
    const grandTotal = returnProducts.reduce((sum, product) => sum + (product.quantity * product.price), 0);
    
    document.getElementById('totalProducts').textContent = totalProducts;
    document.getElementById('grandTotal').textContent = new Intl.NumberFormat('fr-FR').format(grandTotal);
}

// Gestion des nouveaux produits
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('productSelect');
    const quantityInput = document.getElementById('quantityInput');
    const salePriceInput = document.getElementById('salePriceInput');
    const totalInput = document.getElementById('totalInput');
    const addNewProductBtn = document.getElementById('addNewProduct');

    if (productSelect) {
        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const price = parseFloat(selectedOption.dataset.price);
                salePriceInput.value = price;
                calculateTotal();
            }
        });
    }

    if (quantityInput && salePriceInput) {
        [quantityInput, salePriceInput].forEach(input => {
            input.addEventListener('input', calculateTotal);
        });
    }

    function calculateTotal() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(salePriceInput.value) || 0;
        const total = quantity * price;
        totalInput.value = new Intl.NumberFormat('fr-FR').format(total);
    }

    if (addNewProductBtn) {
        addNewProductBtn.addEventListener('click', function() {
            const productId = productSelect.value;
            const quantity = parseInt(quantityInput.value) || 0;
            const price = parseFloat(salePriceInput.value) || 0;
            
            if (!productId || quantity <= 0 || price <= 0) {
                alert('Veuillez remplir tous les champs correctement');
                return;
            }

            const productName = productSelect.options[productSelect.selectedIndex].text.split(' (Stock:')[0];
            
            returnProducts.push({
                product_id: productId,
                name: productName,
                quantity: quantity,
                price: price,
                type: 'new'
            });

            updateReturnTable();
            
            // Réinitialiser les champs
            productSelect.value = '';
            quantityInput.value = '';
            salePriceInput.value = '';
            totalInput.value = '';
        });
    }

    // Gestion du formulaire de retour
    const returnForm = document.getElementById('returnForm');
    if (returnForm) {
        returnForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (returnProducts.length === 0) {
                alert('Veuillez ajouter au moins un produit au retour');
                return;
            }

            // Ajouter les produits au formulaire
            const productsInput = document.createElement('input');
            productsInput.type = 'hidden';
            productsInput.name = 'products';
            productsInput.value = JSON.stringify(returnProducts);
            this.appendChild(productsInput);

            // Soumettre le formulaire
            this.submit();
        });
    }
});
</script>
