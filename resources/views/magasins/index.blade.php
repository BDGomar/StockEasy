{{-- Fragment partiel sans layout/section --}}
<style>
/* Style "Visual Basic" / Windows classique */
.vb-window { background:#c0c0c0; padding:12px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; }
.vb-titlebar { background: linear-gradient(#000080, #0000a0); color:#fff; padding:6px 10px; font-weight:bold; margin:-12px -12px 12px -12px; border-bottom:2px solid #000; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; }
.vb-panel { background:#e0e0e0; padding:10px; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; }
.vb-table { width:100%; border-collapse:collapse; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; }
.vb-table th { background:#000080; color:#fff; text-align:left; padding:6px 8px; font-size:12px; }
.vb-table td { background:#fff; border:1px solid #808080; padding:6px 8px; font-size:13px; }
.vb-actions a, .vb-actions button { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; text-decoration:none; display:inline-block; }
.vb-actions a:hover, .vb-actions button:hover { filter:brightness(0.95); }
.vb-badge { background:#e6ffe6; color:#004400; padding:6px 8px; border:1px solid #008000; margin-bottom:8px; display:inline-block; }
.vb-pager { margin-top:10px; }
</style>

<div class="vb-window">
    <div class="vb-titlebar">Gestion des Magasins</div>

    @if (session('success'))
        <div class="vb-badge">{{ session('success') }}</div>
    @endif

    <div class="vb-actions" style="margin-bottom:10px; display:flex; justify-content:space-between; align-items:center; gap:8px;">
        <div style="font-family: 'MS Sans Serif', Tahoma, Arial, sans-serif; font-size:14px;">Liste des magasins</div>
        <a href="{{ route('magasins.create') }}">Nouveau</a>
    </div>

    <div class="vb-panel">
        <table class="vb-table">
            <thead>
                <tr>
                    <th style="width:80px;">ID</th>
                    <th>Nom</th>
                    <th style="width:240px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($magasins as $magasin)
                    <tr>
                        <td>{{ $magasin->id }}</td>
                        <td>{{ $magasin->nom }}</td>
                        <td style="text-align:right;">
                            <span class="vb-actions" style="display:inline-flex; gap:6px;">
                                <a href="{{ route('magasins.show', $magasin) }}">Voir</a>
                                <a href="{{ route('magasins.edit', $magasin) }}">Éditer</a>
                                <form action="{{ route('magasins.destroy', $magasin) }}" method="POST" style="display:inline;"
                                      onsubmit="return confirm('Supprimer ce magasin ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Supprimer</button>
                                </form>
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align:center; background:#f5f5f5;">Aucun magasin trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="vb-pager">{{ $magasins->links() }}</div>
</div>


