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
            <div style="margin-bottom: 8px;">
                <label style="display: inline-flex; align-items: center; margin-right: 15px; cursor: pointer;">
                    <input type="radio" name="reference_mode" value="existing" id="ref_existing" checked style="margin-right: 5px;">
                    <span>Sélectionner une référence existante</span>
                </label>
                <label style="display: inline-flex; align-items: center; cursor: pointer;">
                    <input type="radio" name="reference_mode" value="new" id="ref_new" style="margin-right: 5px;">
                    <span>Créer une nouvelle référence</span>
                </label>
            </div>
            
            <!-- Sélection de référence existante -->
            <select name="reference_id" id="reference_id" class="vb-input">
                <option value="">Sélectionner une référence</option>
                @foreach(\App\Models\Reference::with('categorie')->get() as $reference)
                    <option value="{{ $reference->id }}" data-name="{{ $reference->reference }}" data-category="{{ $reference->categorie_id }}" {{ old('reference_id') == $reference->id ? 'selected' : '' }}>
                        {{ $reference->reference }}
                    </option>
                @endforeach
            </select>
            
            <!-- Création de nouvelle référence -->
            <div id="new_reference_fields" style="display: none; margin-top: 10px;">
                <input type="hidden" name="new_reference_category_id" id="new_reference_category_id" value="1">
                <div class="vb-help">La référence sera créée automatiquement avec le nom du produit (catégorie par défaut: ID 1).</div>
            </div>
            <div class="vb-help" id="reference_help">Sélectionnez une référence existante dans la liste.</div>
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
    const refExisting = document.getElementById('ref_existing');
    const refNew = document.getElementById('ref_new');
    const newReferenceFields = document.getElementById('new_reference_fields');
    const referenceHelp = document.getElementById('reference_help');
    const newReferenceCategory = document.getElementById('new_reference_category_id');

    // Initialiser l'état au chargement de la page
    function updateReferenceFields() {
        if (refExisting.checked) {
            referenceSelect.style.display = 'block';
            referenceSelect.setAttribute('required', 'required');
            referenceSelect.disabled = false; // S'assurer que le champ n'est pas désactivé
            newReferenceFields.style.display = 'none';
            nameInput.removeAttribute('required');
            referenceHelp.textContent = 'Sélectionnez une référence existante dans la liste.';
        } else if (refNew.checked) {
            referenceSelect.style.display = 'none';
            referenceSelect.removeAttribute('required');
            referenceSelect.disabled = true; // Désactiver pour qu'il ne soit pas envoyé
            newReferenceFields.style.display = 'block';
            nameInput.setAttribute('required', 'required');
            referenceHelp.textContent = 'La référence sera créée automatiquement avec le nom du produit (catégorie par défaut: ID 1).';
        }
    }

    // Gérer le basculement entre référence existante et nouvelle référence
    refExisting.addEventListener('change', updateReferenceFields);
    refNew.addEventListener('change', updateReferenceFields);
    
    // Initialiser au chargement
    updateReferenceFields();

    // Synchroniser le nom avec la référence sélectionnée (mode existant)
    referenceSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            const referenceCode = selectedOption.getAttribute('data-name');
            
            if (referenceCode) {
                nameInput.value = referenceCode;
            }
        } else {
            nameInput.value = '';
        }
    });


    // Validation du formulaire
    document.querySelector('form').addEventListener('submit', function(e) {
        const referenceMode = document.querySelector('input[name="reference_mode"]:checked').value;
        const magasin = document.querySelector('select[name="magasin_id"]').value;
        const quantity = document.querySelector('input[name="quantity"]').value;
        const price = document.querySelector('input[name="price"]').value;

        // Désactiver les champs non nécessaires avant la soumission pour éviter les problèmes de validation
        if (referenceMode === 'existing') {
            // Désactiver le champ de catégorie pour nouvelle référence
            newReferenceCategory.disabled = true;
            // S'assurer que le select de référence est activé
            referenceSelect.disabled = false;
        } else {
            // Désactiver le select de référence existante
            referenceSelect.disabled = true;
            // S'assurer que le champ de catégorie est activé
            newReferenceCategory.disabled = false;
        }

        // Valider selon le mode de référence
        if (referenceMode === 'existing') {
            const reference = referenceSelect.value;
            if (!reference) {
                e.preventDefault();
                alert('Veuillez sélectionner une référence existante.');
                return;
            }
        } else {
            const productName = nameInput.value.trim();
            
            if (!productName) {
                e.preventDefault();
                alert('Veuillez entrer un nom de produit (il servira de référence).');
                return;
            }
        }

        // Valider les autres champs
        if (!magasin || !quantity || !price) {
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