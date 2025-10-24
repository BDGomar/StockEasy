
{{-- Fragment partiel sans layout/section --}}
<style>
/* Style "Visual Basic" / Windows classique */
.vb-window { background:#c0c0c0; padding:12px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; }
.vb-titlebar { background: linear-gradient(#000080, #0000a0); color:#fff; padding:6px 10px; font-weight:bold; margin:-12px -12px 12px -12px; border-bottom:2px solid #000; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; }
.vb-panel { background:#e0e0e0; padding:10px; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; margin-bottom:12px; }
.vb-field { margin-bottom:10px; }
.vb-field-row { display:flex; gap:12px; margin-bottom:10px; }
.vb-field-row .vb-field { flex:1; margin-bottom:0; }
.vb-label { display:block; margin-bottom:4px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; }
.vb-input { width:100%; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; font-family: Tahoma, Arial, sans-serif; }
.vb-actions a, .vb-actions button { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; text-decoration:none; display:inline-block; }
.vb-actions a:hover, .vb-actions button:hover { filter:brightness(0.95); }
.vb-errors { background:#ffe6e6; color:#6b0000; border:1px solid #a00000; padding:8px; margin-bottom:10px; }
.vb-help { color:#404040; font-size:11px; margin-top:2px; }

/* Garder les classes existantes pour le JS */
.btn-primary { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.btn-info { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.btn-secondary { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.btn-export { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.form-control { font-family: Tahoma, Arial, sans-serif; font-size:12px; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; }

/* Tableau Visual Basic */
.vb-table-container { background:#fff; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; margin-bottom:12px; }
.vb-table { width:100%; border-collapse:collapse; font-family: Tahoma, Arial, sans-serif; font-size:12px; }
.vb-table thead { background:#000080; color:#fff; }
.vb-table th { padding:8px 12px; text-align:left; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; font-weight:bold; border:1px solid #404040; }
.vb-table td { padding:6px 12px; border:1px solid #808080; font-family: Tahoma, Arial, sans-serif; font-size:12px; }
.vb-table tbody tr:nth-child(even) { background:#f0f0f0; }
.vb-table tbody tr:hover { background:#e6f3ff; }

/* Contrôles */
.table-controls { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
.export-buttons { display:flex; gap:8px; }
.no-clients { padding:20px; text-align:center; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#404040; }
</style>
<div class="vb-window">
    <div class="vb-titlebar">Gestion des Clients</div>

    <!-- Filtre de recherche -->
    <div class="vb-panel">
        <div class="vb-label">Filtrer les clients</div>
        <div class="vb-field-row">
            <div class="vb-field">
                <label class="vb-label">Rechercher par nom ou téléphone</label>
                <input type="text" id="clientSearchInput" class="form-control" placeholder="Nom ou numéro de téléphone...">
            </div>
            <div class="vb-field">
                <label class="vb-label">&nbsp;</label>
                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="window.searchClients()" class="btn-info">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                    <button type="button" onclick="window.clearClientFilter()" class="btn-secondary">
                        <i class="fas fa-times"></i> Effacer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Contrôles du tableau -->
    <div class="vb-panel">
        <div class="vb-field-row">
            <div class="vb-field">
                <span id="clientCount" style="color: #404040; font-family: 'MS Sans Serif', Tahoma, Arial, sans-serif; font-size:12px;"></span>
            </div>
            <div class="vb-field">
                <div class="export-buttons">
                    <button onclick="window.printClientsTable()" class="btn-export print">
                        <i class="fas fa-print"></i> Imprimer
                    </button>
                    <button onclick="window.exportClientsToExcel()" class="btn-export excel">
                        <i class="fas fa-file-excel"></i> Exporter Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if($clients->isEmpty())
        <div class="no-clients">Aucun client trouvé.</div>
    @else
        <div class="vb-table-container">
            <table class="vb-table" id="clientsTable">
                <thead>
                    <tr>
                        <th><i class="fas fa-user"></i> Nom</th>
                        <th><i class="fas fa-phone"></i> Téléphone</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                        <tr>
                            <td><strong>{{ $client->name }}</strong></td>
                            <td>{{ $client->phone }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    </div>
        
    <div class="vb-actions" style="display:flex; gap:8px; justify-content:center; margin-top:12px;">
        <button class="btn-primary" onclick="goBack()">Retour</button>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    function goBack() {
        window.history.back();
    }

    // Initialisation
    $(document).ready(function() {
        // Mettre à jour le compteur de clients
        updateClientCount();
        
        // Ajouter un événement de recherche en temps réel
        $('#clientSearchInput').on('input', function() {
            searchClients();
        });
        
        // Ajouter un événement Enter pour la recherche
        $('#clientSearchInput').on('keypress', function(e) {
            if (e.which === 13) { // Enter
                searchClients();
            }
        });
    });
</script>
