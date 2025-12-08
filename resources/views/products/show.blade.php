{{-- Fragment partiel sans layout/section --}}
<style>
/* Style "Visual Basic" / Windows classique */
.vb-window { background:#c0c0c0; padding:12px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; }
.vb-titlebar { background: linear-gradient(#000080, #0000a0); color:#fff; padding:6px 10px; font-weight:bold; margin:-12px -12px 12px -12px; border-bottom:2px solid #000; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; }
.vb-panel { background:#e0e0e0; padding:10px; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; }
.vb-field { margin-bottom:10px; }
.vb-label { display:block; margin-bottom:4px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; font-weight:bold; }
.vb-value { display:block; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; font-family: Tahoma, Arial, sans-serif; margin-bottom:10px; }
.vb-actions a, .vb-actions button { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; text-decoration:none; display:inline-block; margin-right:8px; }
.vb-actions a:hover, .vb-actions button:hover { filter:brightness(0.95); }
.vb-info { background:#e6f3ff; color:#0066cc; border:1px solid #0066cc; padding:8px; margin-bottom:10px; }
.vb-success { background:#e6ffe6; color:#006b00; border:1px solid #00a000; padding:8px; margin-bottom:10px; }
.vb-error { background:#ffe6e6; color:#6b0000; border:1px solid #a00000; padding:8px; margin-bottom:10px; }
</style>

<div class="vb-window">
    <div class="vb-titlebar">Détails du Produit</div>

    @if (session('success'))
        <div class="vb-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="vb-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="vb-panel">
        <div class="vb-field">
            <label class="vb-label">Nom du produit</label>
            <div class="vb-value">{{ $product->name }}</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Référence</label>
            <div class="vb-value">{{ $product->reference ? $product->reference->reference : 'Non définie' }}</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Catégorie</label>
            <div class="vb-value">{{ $product->category ? $product->category->name : 'Non définie' }}</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Magasin</label>
            <div class="vb-value">{{ $product->magasin ? $product->magasin->nom : 'Non assigné' }}</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Quantité en stock</label>
            <div class="vb-value">{{ $product->quantity }} unités</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Prix unitaire</label>
            <div class="vb-value">{{ number_format($product->price, 0, ',', ' ') }} FCFA</div>
        </div>

        @if($product->fournisseur)
        <div class="vb-field">
            <label class="vb-label">Fournisseur</label>
            <div class="vb-value">{{ $product->fournisseur }}</div>
        </div>
        @endif

        <div class="vb-field">
            <label class="vb-label">Date de création</label>
            <div class="vb-value">{{ $product->created_at->format('d/m/Y H:i') }}</div>
        </div>

        <div class="vb-field">
            <label class="vb-label">Dernière modification</label>
            <div class="vb-value">{{ $product->updated_at->format('d/m/Y H:i') }}</div>
        </div>

        <div class="vb-info">
            <strong>Valeur totale du stock:</strong> {{ number_format($product->quantity * $product->price, 0, ',', ' ') }} FCFA
        </div>

        <div class="vb-actions">
            <a href="{{ route('products.edit', $product->id) }}">Modifier</a>
            <a href="{{ route('products.index') }}">Retour à la liste</a>
            <a href="{{ route('dashboard') }}">Tableau de bord</a>
        </div>
    </div>
</div>












