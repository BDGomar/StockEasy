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
</style>

<div class="vb-window">
    <div class="vb-titlebar">Ajouter un nouveau produit</div>

    @if ($errors->any())
        <div class="vb-errors">
            <ul style="margin-left:18px; list-style:disc;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" class="vb-panel">
        @csrf

        <div class="vb-field">
            <label class="vb-label">Nom du produit</label>
            <input type="text" name="name" class="vb-input" value="{{ old('name') }}" />
        </div>
            
        <div class="vb-field">
            <label class="vb-label">Référence de l'article</label>
            <select name="reference_id" id="reference_id" class="vb-input" required>
                <option value="">Sélectionner une référence</option>
                @foreach(\App\Models\Reference::with('categorie')->get() as $reference)
                    <option value="{{ $reference->id }}" data-name="{{ $reference->reference }}" data-category="{{ $reference->categorie_id }}" {{ old('reference_id') == $reference->id ? 'selected' : '' }}>
                        {{ $reference->reference }}
                    </option>
                @endforeach
            </select>
            <div class="vb-help">Sélectionnez une référence existante dans la liste.</div>
        </div>


        <div class="vb-field">
            <label class="vb-label">Magasin</label>
            <select name="magasin_id" class="vb-input" required>
                <option value="">Sélectionner un magasin</option>
                @foreach(\App\Models\Magasin::orderBy('nom')->get() as $magasin)
                    <option value="{{ $magasin->id }}" {{ old('magasin_id') == $magasin->id ? 'selected' : '' }}>{{ $magasin->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="vb-field">
            <label class="vb-label">Quantité</label>
            <input type="number" name="quantity" class="vb-input" value="{{ old('quantity') }}" min="0" required />
        </div>

        <div class="vb-field">
            <label class="vb-label">Prix</label>
            <input type="number" name="price" class="vb-input" value="{{ old('price') }}" step="0.01" min="0" required />
        </div>

        <div class="vb-actions" style="display:flex; gap:8px;">
            <button type="submit">Ajouter</button>
            <a href="{{ route('dashboard') }}">Annuler</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const referenceSelect = document.getElementById('reference_id');
    const nameInput = document.querySelector('input[name="name"]');

    // Synchroniser le nom avec la référence sélectionnée
    referenceSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            // Récupérer la référence depuis l'attribut data-name
            const referenceCode = selectedOption.getAttribute('data-name');
            
            console.log('Référence sélectionnée:', {
                value: selectedOption.value,
                reference: referenceCode
            });
            
            // Remplir automatiquement le nom avec la référence
            if (referenceCode) {
                nameInput.value = referenceCode;
            }
        } else {
            // Si aucune référence sélectionnée, vider le nom
            nameInput.value = '';
        }
    });

    // Validation du formulaire
    document.querySelector('form').addEventListener('submit', function(e) {
        // Vérifier que tous les champs requis sont remplis
        const reference = document.querySelector('select[name="reference_id"]').value;
        const magasin = document.querySelector('select[name="magasin_id"]').value;
        const quantity = document.querySelector('input[name="quantity"]').value;
        const price = document.querySelector('input[name="price"]').value;

        if (!reference || !magasin || !quantity || !price) {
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
        if (isNaN(quantity) || parseInt(quantity) <= 0) {
            e.preventDefault();
            alert('Veuillez entrer une quantité valide.');
            return;
        }
    });
});
</script>