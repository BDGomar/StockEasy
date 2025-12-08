{{-- Fragment partiel sans layout/section --}}
    <style>
/* Style "Visual Basic" / Windows classique */
.vb-window { background:#c0c0c0; padding:12px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; }
.vb-titlebar { background: linear-gradient(#000080, #0000a0); color:#fff; padding:6px 10px; font-weight:bold; margin:-12px -12px 12px -12px; border-bottom:2px solid #000; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; }
.vb-panel { background:#e0e0e0; padding:10px; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; }
.vb-field { margin-bottom:10px; }
.vb-field-row { display:flex; gap:12px; margin-bottom:10px; }
.vb-field-row .vb-field { flex:1; margin-bottom:0; }
.vb-label { display:block; margin-bottom:4px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; }
.vb-input { width:100%; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; font-family: Tahoma, Arial, sans-serif; }
.vb-actions a, .vb-actions button { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; text-decoration:none; display:inline-block; }
.vb-actions a:hover, .vb-actions button:hover { filter:brightness(0.95); }
.vb-errors { background:#ffe6e6; color:#6b0000; border:1px solid #a00000; padding:8px; margin-bottom:10px; }
.vb-help { color:#404040; font-size:11px; margin-top:2px; }
</style>

<div class="vb-window">
    <div class="vb-titlebar">Modifier le produit</div>

    @if ($errors->any())
        <div class="vb-errors">
            <ul style="margin-left:18px; list-style:disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="vb-panel">
        @csrf
        @method('PUT')
            
        <div class="vb-field">
            <label class="vb-label">Nom du produit</label>
            <input type="text" name="name" class="vb-input" value="{{ $product->name }}" required />
        </div>
            
        <div class="vb-field-row">
            <div class="vb-field">
                <label class="vb-label">Référence</label>
                <select name="reference_id" class="vb-input" required>
                    <option value="">Sélectionner une référence</option>
                    @foreach(\App\Models\Reference::with('categorie')->get() as $reference)
                        <option value="{{ $reference->id }}" 
                                data-category="{{ $reference->categorie_id }}"
                                {{ $product->reference_id == $reference->id ? 'selected' : '' }}>
                            {{ $reference->reference }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="vb-field">
                <label class="vb-label">Depot</label>
                <select name="magasin_id" class="vb-input" required>
                    <option value="">Sélectionner un depot</option>
                    @foreach($magasins as $magasin)
                        <option value="{{ $magasin->id }}" {{ $product->magasin_id == $magasin->id ? 'selected' : '' }}>
                            {{ $magasin->nom }}
                        </option>
                    @endforeach
                </select>
        </div>
        </div>
            
        <div class="vb-field-row">
            <div class="vb-field">
                <label class="vb-label">Quantité</label>
                <input type="number" name="quantity" class="vb-input" value="{{ $product->quantity }}" required />
            </div>
            <div class="vb-field">
                <label class="vb-label">Prix (F CFA)</label>
                <input type="number" step="1" name="price" class="vb-input" value="{{ $product->price }}" required />
            </div>
        </div>
            
        <div class="vb-actions" style="display:flex; gap:8px;">
            <button type="submit">Mettre à jour</button>
            <a href="{{ route('dashboard') }}?tab=stock">Annuler</a>
        </div>
    </form>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validation du formulaire
            document.querySelector('form').addEventListener('submit', function(e) {
                // Vérifier que tous les champs requis sont remplis
            const name = document.querySelector('input[name="name"]').value.trim();
            const reference = document.querySelector('select[name="reference_id"]').value;
            const magasin = document.querySelector('select[name="magasin_id"]').value;
            const quantity = document.querySelector('input[name="quantity"]').value;
            const price = document.querySelector('input[name="price"]').value;

            if (!name || !reference || !magasin || !quantity || !price) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires.');
                    return;
                }

                // Valider le format du prix
                if (isNaN(price) || parseFloat(price) <= 0) {
                    e.preventDefault();
                    alert('Veuillez entrer un prix valide.');
                    return;
                }

                // Valider la quantité
                if (isNaN(quantity) || parseInt(quantity) < 0) {
                    e.preventDefault();
                    alert('Veuillez entrer une quantité valide.');
                    return;
                }
            });
        });
    </script>