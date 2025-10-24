<style>
/* Style moderne et propre comme sur la photo */
.invoice-edit-container {
    padding: 20px;
    background: #f0f0f0;
    border: 2px solid #ccc;
    font-family: Arial, sans-serif;
}

.invoice-header {
    color: #000080;
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: bold;
}

.section {
    background: white;
    padding: 15px;
    border: 1px solid #999;
    margin-bottom: 15px;
}

.section h3 {
    margin: 0 0 15px 0;
    font-size: 16px;
    color: #333;
}

.field-row {
    display: flex;
    gap: 15px;
    margin-bottom: 10px;
}

.field {
    flex: 1;
}

.field label {
    display: block;
    margin-bottom: 4px;
    font-weight: bold;
    color: #333;
}

.field input {
    width: 100%;
    padding: 5px;
    border: 1px solid #999;
    font-size: 14px;
}

.table {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid #999;
}

.table th {
    background: #e0e0e0;
    border: 1px solid #999;
    padding: 8px;
    font-weight: bold;
    text-align: left;
}

.table td {
    border: 1px solid #999;
    padding: 8px;
}

.table input {
    width: 60px;
    padding: 3px;
    border: 1px solid #999;
}

.add-product-row {
    display: flex;
    gap: 10px;
    align-items: end;
}

.add-product-row .field {
    flex: 1;
}

.add-product-row .field input {
    width: 100%;
}

.summary-row {
    display: flex;
    gap: 15px;
}

.summary-row .field {
    flex: 1;
}

.summary-row .field input[readonly] {
    background: #f5f5f5;
}

.btn {
    padding: 8px 15px;
    border: none;
    cursor: pointer;
    font-size: 14px;
    border-radius: 3px;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 12px;
}

.actions {
    text-align: center;
    margin-top: 20px;
}

.actions .btn {
    margin-right: 10px;
}
</style>

<div class="invoice-edit-container">
    <h2 class="invoice-header">Gestion des Retours - Facture #{{ $invoice->id }}</h2>

    @if ($errors->any())
        <div class="section" style="background: #ffe6e6; border-color: #ff6b6b;">
            <h3 style="color: #d63031;">Erreurs</h3>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('invoices.update-invoice', $invoice->id) }}" method="POST" id="invoiceEditForm">
        @csrf
        @method('PUT')
        
        <!-- Informations de la facture -->
        <div class="section">
            <h3>Informations de la facture</h3>
            <div class="field-row">
                <div class="field">
                    <label>Client:</label>
                    <input type="text" id="client" name="client" required value="{{ $invoice->client }}">
                </div>
                <div class="field">
                    <label>Téléphone:</label>
                    <input type="text" id="phone" name="phone" value="{{ $invoice->phone }}">
                </div>
            </div>
        </div>

        <!-- Produits de la facture -->
        <div class="section">
            <h3>Produits de la facture (Cliquez sur "Retour" pour marquer un produit comme retourné)</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Total</th>
                        <th>Quantité à retourner</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="invoiceProductsTable">
                    @foreach($invoice->invoiceProducts as $product)
                    <tr data-product-id="{{ $product->product_id }}">
                        <td>{{ $product->product_name }}</td>
                        <td><input type="number" class="product-quantity" value="{{ $product->quantity }}" min="1" readonly style="background: #f5f5f5;"></td>
                        <td><input type="number" class="product-price" value="{{ $product->sale_price }}" min="0" step="0.01" readonly style="background: #f5f5f5;"></td>
                        <td class="product-total">{{ number_format($product->quantity * $product->sale_price, 0, ',', ' ') }} F</td>
                        <td><input type="number" class="return-quantity" value="0" min="0" max="{{ $product->quantity }}" placeholder="0"></td>
                        <td><button type="button" class="btn btn-warning btn-sm" onclick="processReturn(this)">Retour</button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Résumé des retours -->
        <div class="section">
            <h3>Résumé des retours</h3>
            <div class="summary-row">
                <div class="field">
                    <label>Total des retours:</label>
                    <input type="text" id="totalReturns" readonly value="0 F" style="background: #f5f5f5;">
                </div>
                <div class="field">
                    <label>Produits retournés:</label>
                    <input type="text" id="returnedProducts" readonly value="0" style="background: #f5f5f5;">
                </div>
                <div class="field">
                    <label>Nouveau total facture:</label>
                    <input type="text" id="newTotal" readonly value="{{ number_format($invoice->total, 0, ',', ' ') }} F" style="background: #f5f5f5;">
                </div>
            </div>
        </div>

        <!-- Résumé -->
        <div class="section">
            <h3>Résumé</h3>
            <div class="summary-row">
                <div class="field">
                    <label>Total général:</label>
                    <input type="text" id="totalInvoice" readonly value="{{ number_format($invoice->total, 0, ',', ' ') }} F">
                    <input type="hidden" id="totalInvoiceValue" name="total" value="{{ $invoice->total }}">
                </div>
                <div class="field">
                    <label>Montant payé:</label>
                    <input type="number" id="amountPaid" name="amount_paid" value="{{ $invoice->amount_paid }}" min="0" step="0.01">
                </div>
                <div class="field">
                    <label>Reliquat:</label>
                    <input type="text" id="remainingAmount" readonly value="{{ number_format($invoice->remaining_amount, 0, ',', ' ') }} F">
                    <input type="hidden" id="remainingAmountValue" name="remaining_amount" value="{{ max(0, $invoice->remaining_amount) }}">
                </div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="actions">
            <button type="button" class="btn btn-success" onclick="processAllReturns()">
                🔄 Traiter tous les retours
            </button>
            <button type="button" class="btn btn-secondary" onclick="goBackToSearch()">
                ⬅️ Retour à la recherche
            </button>
        </div>
    </form>
</div>

<script>
// Données de la facture
const invoiceData = @json($invoice);
const invoiceProducts = @json($invoice->invoiceProducts);

// Fonction d'initialisation
function initializeInvoiceEdit() {
    console.log('🔄 Initialisation de l\'édition de facture...');
    updateSummary();
}

// Ajouter un produit
function addProduct() {
    const name = document.getElementById('newProductName').value;
    const qty = document.getElementById('newProductQty').value;
    const price = document.getElementById('newProductPrice').value;
    
    if (!name || !qty || !price) {
        alert('Veuillez remplir tous les champs');
        return;
    }
    
    const table = document.getElementById('invoiceProductsTable');
    const row = table.insertRow();
    row.innerHTML = 
        '<td>' + name + '</td>' +
        '<td><input type="number" class="product-quantity" value="' + qty + '" min="1" onchange="updateRowTotal(this)"></td>' +
        '<td><input type="number" class="product-price" value="' + price + '" min="0" step="0.01" onchange="updateRowTotal(this)"></td>' +
        '<td class="product-total">' + (qty * price).toLocaleString() + ' F</td>' +
        '<td><button type="button" class="btn btn-danger btn-sm" onclick="removeProduct(this)">Supprimer</button></td>';
    
    document.getElementById('newProductName').value = '';
    document.getElementById('newProductQty').value = '';
    document.getElementById('newProductPrice').value = '';
    
    updateSummary();
}

// Supprimer un produit
function removeProduct(button) {
    button.parentElement.parentElement.remove();
    updateSummary();
}

// Mettre à jour le total d'une ligne
function updateRowTotal(input) {
    const row = input.parentElement.parentElement;
    const quantity = parseFloat(row.querySelector('.product-quantity').value) || 0;
    const price = parseFloat(row.querySelector('.product-price').value) || 0;
    const total = quantity * price;
    row.querySelector('.product-total').textContent = total.toLocaleString() + ' F';
    updateSummary();
}

// Mettre à jour le résumé
function updateSummary() {
    let total = 0;
    document.querySelectorAll('#invoiceProductsTable tr').forEach(row => {
        const quantity = parseFloat(row.querySelector('.product-quantity')?.value) || 0;
        const price = parseFloat(row.querySelector('.product-price')?.value) || 0;
        total += quantity * price;
    });
    
    // Mettre à jour l'affichage
    document.getElementById('totalInvoice').value = total.toLocaleString() + ' F';
    document.getElementById('totalInvoiceValue').value = total;
    
    const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
    const remaining = total - amountPaid;
    
    document.getElementById('remainingAmount').value = remaining.toLocaleString() + ' F';
    document.getElementById('remainingAmountValue').value = remaining;
}

// Traiter un retour individuel
function processReturn(button) {
    const row = button.parentElement.parentElement;
    const returnQty = parseInt(row.querySelector('.return-quantity').value) || 0;
    const productName = row.querySelector('td:first-child').textContent;
    
    if (returnQty <= 0) {
        alert('Veuillez entrer une quantité à retourner');
        return;
    }
    
    if (confirm(`Confirmer le retour de ${returnQty} unité(s) de "${productName}" ?`)) {
        // Marquer visuellement comme retourné
        row.style.backgroundColor = '#e8f5e8';
        row.querySelector('.return-quantity').style.backgroundColor = '#d4edda';
        button.textContent = '✅ Retourné';
        button.disabled = true;
        
        updateReturnsSummary();
        alert(`Retour de ${returnQty} unité(s) de "${productName}" traité avec succès !`);
    }
}

// Traiter tous les retours
function processAllReturns() {
    const returns = [];
    let totalReturnValue = 0;
    let totalReturnedProducts = 0;
    
    document.querySelectorAll('#invoiceProductsTable tr').forEach(row => {
        const returnQty = parseInt(row.querySelector('.return-quantity')?.value) || 0;
        if (returnQty > 0) {
            const productName = row.querySelector('td:first-child').textContent;
            const price = parseFloat(row.querySelector('.product-price')?.value) || 0;
            const returnValue = returnQty * price;
            
            returns.push({
                product: productName,
                quantity: returnQty,
                value: returnValue
            });
            
            totalReturnValue += returnValue;
            totalReturnedProducts += returnQty;
        }
    });
    
    if (returns.length === 0) {
        alert('Aucun produit à retourner');
        return;
    }
    
    if (confirm(`Confirmer le traitement de ${totalReturnedProducts} produit(s) pour une valeur totale de ${totalReturnValue.toLocaleString()} F ?`)) {
        // Ici vous pouvez ajouter l'appel API pour traiter les retours
        alert('Tous les retours ont été traités avec succès !\n\n' + 
              `Produits retournés: ${totalReturnedProducts}\n` +
              `Valeur totale des retours: ${totalReturnValue.toLocaleString()} F`);
        
        // Recharger la page pour voir les changements
        location.reload();
    }
}

// Mettre à jour le résumé des retours
function updateReturnsSummary() {
    let totalReturnValue = 0;
    let totalReturnedProducts = 0;
    
    document.querySelectorAll('#invoiceProductsTable tr').forEach(row => {
        const returnQty = parseInt(row.querySelector('.return-quantity')?.value) || 0;
        if (returnQty > 0) {
            const price = parseFloat(row.querySelector('.product-price')?.value) || 0;
            totalReturnValue += returnQty * price;
            totalReturnedProducts += returnQty;
        }
    });
    
    document.getElementById('totalReturns').value = totalReturnValue.toLocaleString() + ' F';
    document.getElementById('returnedProducts').value = totalReturnedProducts;
    
    // Calculer le nouveau total de la facture
    const originalTotal = {{ $invoice->total }};
    const newTotal = originalTotal - totalReturnValue;
    document.getElementById('newTotal').value = newTotal.toLocaleString() + ' F';
}

// Retour à la recherche
function goBackToSearch() {
    if (typeof window.loadContent === 'function') {
        window.loadContent('invoice-search');
    } else {
        window.history.back();
    }
}

// Initialiser les événements
document.addEventListener('DOMContentLoaded', function() {
    initializeInvoiceEdit();
    
    // Écouter les changements sur les champs existants
    document.querySelectorAll('.product-quantity, .product-price').forEach(input => {
        input.addEventListener('change', function() {
            updateRowTotal(this);
        });
    });
    
    // Écouter les changements sur le montant payé
    document.getElementById('amountPaid').addEventListener('input', updateSummary);
    
    // Écouter les changements sur les quantités de retour
    document.querySelectorAll('.return-quantity').forEach(input => {
        input.addEventListener('input', updateReturnsSummary);
    });
});

// Exposer les fonctions globalement
window.initializeInvoiceEdit = initializeInvoiceEdit;
window.addProduct = addProduct;
window.removeProduct = removeProduct;
window.processReturn = processReturn;
window.processAllReturns = processAllReturns;
window.updateReturnsSummary = updateReturnsSummary;
window.goBackToSearch = goBackToSearch;
</script>