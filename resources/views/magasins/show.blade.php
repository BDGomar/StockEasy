{{-- Fragment partiel sans layout/section --}}
<style>
.vb-window { background:#c0c0c0; padding:12px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; }
.vb-titlebar { background: linear-gradient(#000080, #0000a0); color:#fff; padding:6px 10px; font-weight:bold; margin:-12px -12px 12px -12px; border-bottom:2px solid #000; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; display:flex; justify-content:space-between; align-items:center; }
.vb-panel { background:#e0e0e0; padding:10px; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; }
.vb-row { margin-bottom:6px; font-family: Tahoma, Arial, sans-serif; }
.vb-label { color:#404040; margin-right:6px; }
.vb-actions a { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; text-decoration:none; display:inline-block; }
.vb-actions a:hover { filter:brightness(0.95); }
.vb-badge { background:#e6ffe6; color:#004400; padding:6px 8px; border:1px solid #008000; margin:8px 0; display:inline-block; }
</style>

<div class="vb-window">
    <div class="vb-titlebar">
        <div>Détails magasin #{{ $magasin->id }}</div>
        <div class="vb-actions" style="display:flex; gap:6px;">
            <a href="{{ route('magasins.edit', $magasin) }}">Éditer</a>
            <a href="{{ route('magasins.index') }}">Retour</a>
        </div>
    </div>

    @if (session('success'))
        <div class="vb-badge">{{ session('success') }}</div>
    @endif

    <div class="vb-panel">
        <div class="vb-row"><span class="vb-label">Nom:</span> <strong>{{ $magasin->nom }}</strong></div>
        <div class="vb-row" style="color:#606060;">Créé le {{ $magasin->created_at->format('d/m/Y H:i') }}</div>
        <div class="vb-row" style="color:#606060;">Mis à jour le {{ $magasin->updated_at->format('d/m/Y H:i') }}</div>
    </div>
</div>


