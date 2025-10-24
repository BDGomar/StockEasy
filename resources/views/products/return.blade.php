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

/* Styles pour la recherche et les factures - Style credit-payment */
.search-section {
    background: #f8f9fa;
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.search-section .form-group {
    margin-bottom: 15px;
}

.search-section .form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

.search-section .form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-size: 14px;
    background: white;
}

.search-section .form-control:focus {
    border-color: #0078d4;
    outline: none;
    box-shadow: 0 0 0 2px rgba(0,120,212,0.2);
}

.search-info {
    background: #e3f2fd;
    padding: 10px;
    border-radius: 3px;
    font-size: 13px;
    color: #1976d2;
    display: flex;
    align-items: center;
    gap: 8px;
}

.invoices-section {
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.invoices-section h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 16px;
    font-weight: 600;
}

.table-container {
    overflow-x: auto;
    border: 1px solid #ddd;
    border-radius: 3px;
}

.invoices-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.invoices-table th {
    background: #f5f5f5;
    color: #333;
    font-weight: 600;
    padding: 12px 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

.invoices-table td {
    padding: 10px 8px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.invoices-table tr:hover {
    background-color: #f8f9fa;
}

.invoices-table tr:last-child td {
    border-bottom: none;
}

.invoices-table .btn-sm {
    padding: 6px 12px;
    font-size: 12px;
    border: 1px solid #ccc;
    border-radius: 3px;
    background: white;
    color: #333;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
}

.invoices-table .btn-sm:hover {
    background: #f5f5f5;
}

.invoices-table .btn-primary {
    background: #0078d4;
    color: white;
    border-color: #0078d4;
}

.invoices-table .btn-primary:hover {
    background: #106ebe;
}

.status-paid {
    color: #28a745;
    font-weight: bold;
}

.status-partial {
    color: #ffc107;
    font-weight: bold;
}

.status-unpaid {
    color: #dc3545;
    font-weight: bold;
}
</style>

<div class="vb-window">
    <div class="vb-titlebar">Retour de Produits</div>

    @if ($errors->any())
        <div class="vb-errors">
            <ul style="margin-left:18px; list-style:disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Section de recherche de client -->
    <div class="search-section">
        <div class="form-group">
            <label for="clientName">Nom du client :</label>
            <input type="text" class="form-control" id="clientName" placeholder="Tapez le nom du client...">
        </div>
        <div class="search-info">
            <i class="fas fa-info-circle"></i> Les factures du client s'affichent automatiquement
        </div>
    </div>

    <!-- Section d'affichage des factures -->
    <div id="invoicesSection" class="invoices-section" style="display: none;">
        <h4>Factures du client</h4>
        <div class="table-container">
            <table class="invoices-table">
                <thead>
                    <tr>
                        <th>Facture #</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payé</th>
                        <th>Restant</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="invoicesTableBody">
                    <!-- Les factures seront chargées ici -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section de retour de produits (cachée initialement) -->
    <div class="vb-panel" id="returnSection" style="display:none;">
        <div class="vb-field">
            <label class="vb-label">Facture sélectionnée: <span id="selectedInvoiceInfo"></span></label>
            
            <!-- Informations de la facture -->
            <div class="vb-product-info">
                <strong>Client:</strong> <span id="invoiceClient"></span> | 
                <strong>Date:</strong> <span id="invoiceDate"></span> | 
                <strong>Total original:</strong> <span id="invoiceTotal"></span> F CFA
            </div>
        </div>

        <!-- Produits de la facture originale -->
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

        <!-- Formulaire pour ajouter de nouveaux produits -->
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

        <!-- Tableau des produits pour le retour -->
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
                            <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Type</th>
                            <th style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="returnProductsTable">
                        <tr id="noProductsRow">
                            <td colspan="6" style="border:1px solid #808080; padding:8px; text-align:center; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px; color:#666;">
                                Aucun produit sélectionné pour le retour
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Résumé du retour -->
        <div class="vb-field-row">
            <div class="vb-field" style="flex:1.5;">
                <label class="vb-label">Résumé du retour</label>
                <div style="background:#e6ffe6; border:1px solid #4caf50; padding:8px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">
                    <strong>Nombre de produits:</strong> <span id="totalProducts">0</span> | 
                    <strong>Total général:</strong> <span id="grandTotal">0</span> F CFA
                </div>
            </div>
        </div>

        <div class="vb-actions" style="display:flex; gap:8px; justify-content:center;">
            <button type="button" class="btn btn-primary" id="processReturn">Traiter le Retour</button>
            <button type="button" class="btn btn-danger" id="cancelReturn">Annuler</button>
        </div>

        <!-- Formulaire de traitement de retour -->
        <form action="{{ route('products.return.process') }}" method="POST" id="returnForm" style="display: none;">
            @csrf
            <input type="hidden" id="originalInvoiceId" name="original_invoice_id">
            <input type="hidden" id="clientId" name="client_id">
            
            <!-- Boutons d'action -->
            <div class="vb-actions" style="display:flex; gap:8px; justify-content:center; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">Traiter le Retour</button>
                <button type="button" class="btn btn-danger" onclick="resetReturnForm()">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Le JavaScript sera géré par dashboard-common.js -->
