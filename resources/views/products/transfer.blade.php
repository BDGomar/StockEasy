{{-- Fragment partiel sans layout/section --}}
<style>
/* Style "Visual Basic" / Windows classique */
.vb-window { background:#c0c0c0; padding:12px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; }
.vb-titlebar { background: linear-gradient(#000080, #0000a0); color:#fff; padding:6px 10px; font-weight:bold; margin:-12px -12px 12px -12px; border-bottom:2px solid #000; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; }
.vb-panel { background:#e0e0e0; padding:10px; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; }
.vb-field { margin-bottom:10px; }
.vb-label { display:block; margin-bottom:4px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; }
.vb-input { width:100%; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; font-family: Tahoma, Arial, sans-serif; }
.vb-actions a, .vb-actions button { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; text-decoration:none; display:inline-block; }
.vb-actions a:hover, .vb-actions button:hover { filter:brightness(0.95); }
.vb-errors { background:#ffe6e6; color:#6b0000; border:1px solid #a00000; padding:8px; margin-bottom:10px; }
.vb-help { color:#404040; font-size:11px; margin-top:2px; }
.vb-success { background:#e6ffe6; color:#006b00; border:1px solid #00a000; padding:8px; margin-bottom:10px; }
.vb-info { background:#e6f3ff; color:#0066cc; border:1px solid #0066cc; padding:8px; margin-bottom:10px; }
</style>

<div class="vb-window">
    <div class="vb-titlebar">Transfert de Stock entre Magasins</div>

    @if ($errors->any())
        <div class="vb-errors">
            <ul style="margin-left:18px; list-style:disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="vb-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.transfer') }}" method="POST" class="vb-panel">
        @csrf

        <div class="vb-field">
            <label class="vb-label">Magasin Source</label>
            <select name="from_magasin_id" id="from_magasin_id" class="vb-input" required>
                <option value="">Sélectionner le magasin source</option>
                @foreach($magasins as $magasin)
                    <option value="{{ $magasin->id }}">{{ $magasin->nom }}</option>
                @endforeach
            </select>
            <div class="vb-help">Sélectionnez le magasin d'où provient le stock.</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Produit à transférer</label>
            <select name="product_id" id="product_id" class="vb-input" required disabled>
                <option value="">Sélectionnez d'abord le magasin source</option>
            </select>
            <div class="vb-help">Sélectionnez le produit à transférer.</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Magasin Destination</label>
            <select name="to_magasin_id" class="vb-input" required>
                <option value="">Sélectionner le magasin de destination</option>
                @foreach($magasins as $magasin)
                    <option value="{{ $magasin->id }}">{{ $magasin->nom }}</option>
                @endforeach
            </select>
            <div class="vb-help">Sélectionnez le magasin de destination.</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Quantité à transférer</label>
            <input type="number" name="quantity" id="quantity" class="vb-input" min="1" required disabled />
            <div class="vb-help">Quantité disponible: <span id="available_quantity">-</span></div>
        </div>

        <div class="vb-info" id="product_info" style="display: none;">
            <strong>Informations du produit:</strong><br>
            <span id="product_details"></span>
        </div>

        <div class="vb-actions" style="display:flex; gap:8px;">
            <button type="submit" id="submit_btn" disabled>Effectuer le transfert</button>
            <a href="{{ route('dashboard') }}">Annuler</a>
        </div>
    </form>
</div>

<script type="application/json" id="products-data">
@json($products)
</script>












