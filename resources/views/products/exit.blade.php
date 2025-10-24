
{{-- Fragment partiel sans layout/section --}}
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
    <div class="vb-titlebar">Sortie de Produit</div>

    @if ($errors->any())
        <div class="vb-errors">
            <ul style="margin-left:18px; list-style:disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.decrement') }}" method="POST" id="saleForm">
        @csrf
        
        <div class="vb-panel">
            <div class="vb-field-row">
                <div class="vb-field">
                    <label class="vb-label">Dépôt</label>
                    <select class="form-control" id="magasinSelect" name="magasin_id" required>
                        <option value="">Sélectionnez un depôt...</option>
                        @foreach($magasins as $magasin)
                            <option value="{{ $magasin->id }}">{{ $magasin->nom }}</option>
                        @endforeach
                    </select>
                    <div class="vb-help">Sélectionnez le magasin pour la sortie de produits</div>
                </div>
                <div class="vb-field">
                    <label class="vb-label">Numéro de Téléphone</label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Saisissez le numéro de téléphone">
                    <div class="vb-help">Le nom du client sera rempli automatiquement si le numéro existe déjà</div>
                </div>
                <div class="vb-field">
                    <label class="vb-label">Client</label>
                    <input type="text" class="form-control" id="client" name="client" required placeholder="Le nom sera rempli automatiquement" style="color:rgb(10, 9, 9) !important; background-color:rgb(255, 255, 255) !important;">
                </div>
        </div>
        </div>

        <!-- Formulaire pour ajouter un produit -->
        <div class="vb-panel">
            <div class="vb-field">
                <label class="vb-label">Ajouter un produit</label>
                <div class="row">
                    <div class="col-md-4">
                        <label class="vb-label">Produit</label>
                        <select class="form-control" id="productSelect" >
                            <option value="">Sélectionnez d'abord un magasin...</option>
                        </select>
                        <div class="vb-help">Les produits seront chargés selon le magasin sélectionné</div>
                    </div>
                    <div class="col-md-2">
                        <label class="vb-label">Quantité</label>
                        <input type="number" class="form-control" id="quantityInput" required min="1">
                    </div>
                    <div class="col-md-3">
                        <label class="vb-label">Prix de vente (F CFA)</label>
                        <input type="number" class="form-control" id="salePriceInput" required min="0" step="0.01">
                    </div>
                    <div class="col-md-2">
                        <label class="vb-label">Total</label>
                        <input type="text" class="form-control" id="totalInput" readonly>
                    </div>
                    <div class="col-md-1">
                        <label class="vb-label">&nbsp;</label>
                        <button type="button" class="btn btn-success" id="addToTable">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                    </div>
                </div>
                <div class="product-info mt-2" id="productInfo" style="display: none;">
                    <div class="alert alert-info">
                        <small>
                            <strong>Stock disponible :</strong> <span id="availableQuantity">-</span> | 
                            <strong>Prix unitaire :</strong> <span id="unitPrice">-</span> F | 
                            <strong>Référence :</strong> <span id="productReference">-</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des produits sélectionnés -->
        <div class="vb-panel">
            <div class="vb-field">
                <label class="vb-label">Produits sélectionnés</label>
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
                        <tbody id="selectedProductsTable">
                            <tr id="noProductsRow">
                                <td colspan="5" style="border:1px solid #808080; padding:8px; text-align:center; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px; color:#666;">
                                    Aucun produit sélectionné
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="vb-panel">
            <div class="vb-field-row">
                <div class="vb-field" style="flex:1.5;">
                    <label class="vb-label">Résumé de la vente</label>
                    <div style="background:#e6ffe6; border:1px solid #4caf50; padding:8px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">
                        <strong>Nombre de produits:</strong> <span id="totalProducts">0</span> | 
                        <strong>Total général:</strong> <span id="grandTotal">0</span> F CFA
                    </div>
                </div>
                <div class="vb-field">
                    <label class="vb-label">Somme versée (F CFA)</label>
                    <input type="number" class="form-control" id="amount_paid" name="amount_paid" min="0" step="0.01" value="0">
                </div>
                <div class="vb-field">
                    <label class="vb-label">Reliquat (F CFA)</label>
                    <input type="number" class="form-control" id="remaining_amount" name="remaining_amount" readonly>
                </div>
            </div>
        </div>

        <div class="vb-actions" style="display:flex; gap:8px; justify-content:center;">
            <button type="submit" class="btn btn-primary">Enregistrer la Vente</button>
        </div>
    </form>
</div>

    <!-- Le JavaScript est maintenant géré par dashboard-common.js -->
