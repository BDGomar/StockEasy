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
.vb-table { width:100%; border-collapse:collapse; background:#fff; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; }
.vb-table th { background:#c0c0c0; border:1px solid #808080; padding:4px 8px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; font-weight:bold; }
.vb-table td { border:1px solid #808080; padding:4px 8px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; }
.vb-table tr:hover { background:#e6f3ff; }
.vb-btn-small { padding:2px 6px; font-size:10px; }
.vb-status-paid { color:#4caf50; font-weight:bold; }
.vb-status-partial { color:#ff9800; font-weight:bold; }
.vb-status-unpaid { color:#f44336; font-weight:bold; }
</style>

<div class="vb-window">
    <div class="vb-titlebar">Recherche de Factures</div>

    <!-- Formulaire de recherche -->
    <div class="vb-panel">
        <div class="vb-field-row">
            <div class="vb-field">
                <label class="vb-label">Nom du Client</label>
                <input type="text" class="vb-input" id="clientSearch" placeholder="Tapez le nom du client...">
                <div class="vb-help">Recherche par nom de client</div>
            </div>
            <div class="vb-field">
                <label class="vb-label">Date de la Facture</label>
                <input type="date" class="vb-input" id="dateSearch">
                <div class="vb-help">Recherche par date de création</div>
            </div>
            <div class="vb-field">
                <label class="vb-label">Numéro de Facture</label>
                <input type="text" class="vb-input" id="invoiceNumberSearch" placeholder="Tapez le numéro...">
                <div class="vb-help">Recherche par numéro de facture</div>
            </div>
        </div>
        <div class="vb-actions">
            <button type="button" class="btn btn-primary" id="searchBtn">
                <i class="fas fa-search"></i> Rechercher
            </button>
            <button type="button" class="btn btn-secondary" id="clearBtn">
                <i class="fas fa-times"></i> Effacer
            </button>
        </div>
    </div>

    <!-- Résultats de recherche -->
    <div class="vb-panel" id="resultsPanel" style="display: none;">
        <div class="vb-field">
            <label class="vb-label">Résultats de la recherche</label>
            <div style="background:#fff; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff;">
                <table class="vb-table">
                    <thead>
                        <tr>
                            <th>N° Facture</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Total (F CFA)</th>
                            <th>Payé (F CFA)</th>
                            <th>Restant (F CFA)</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="searchResults">
                        <!-- Les résultats seront chargés ici -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Message d'information -->
    <div class="vb-panel" id="infoPanel">
        <div class="vb-field">
            <div style="background:#e6f3ff; border:1px solid #4a90e2; padding:8px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">
                <strong>Instructions :</strong>
                <ul style="margin:8px 0 0 20px;">
                    <li>Utilisez au moins un des champs de recherche</li>
                    <li>Cliquez sur "Modifier" pour éditer une facture</li>
                    <li>Vous pourrez ajouter, supprimer ou modifier les produits</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const clientSearch = document.getElementById('clientSearch');
    const dateSearch = document.getElementById('dateSearch');
    const invoiceNumberSearch = document.getElementById('invoiceNumberSearch');
    const searchBtn = document.getElementById('searchBtn');
    const clearBtn = document.getElementById('clearBtn');
    const resultsPanel = document.getElementById('resultsPanel');
    const searchResults = document.getElementById('searchResults');

    // Fonction de recherche
    function searchInvoices() {
        const client = clientSearch.value.trim();
        const date = dateSearch.value;
        const invoiceNumber = invoiceNumberSearch.value.trim();

        if (!client && !date && !invoiceNumber) {
            alert('Veuillez remplir au moins un champ de recherche');
            return;
        }

        // Afficher le loading
        searchResults.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:20px;">Recherche en cours...</td></tr>';
        resultsPanel.style.display = 'block';

        // Construire les paramètres de recherche
        const params = new URLSearchParams();
        if (client) params.append('client', client);
        if (date) params.append('date', date);
        if (invoiceNumber) params.append('invoice_number', invoiceNumber);

        // Effectuer la recherche
        fetch(`/invoices/search-api?${params.toString()}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    searchResults.innerHTML = `<tr><td colspan="8" style="text-align:center; color:red;">Erreur: ${data.error}</td></tr>`;
                    return;
                }

                if (data.length === 0) {
                    searchResults.innerHTML = '<tr><td colspan="8" style="text-align:center; color:#666;">Aucune facture trouvée</td></tr>';
                    return;
                }

                // Afficher les résultats
                searchResults.innerHTML = data.map(invoice => `
                    <tr>
                        <td>#${invoice.id}</td>
                        <td>${invoice.client}</td>
                        <td>${invoice.created_at}</td>
                        <td>${formatNumber(invoice.total)}</td>
                        <td>${formatNumber(invoice.amount_paid)}</td>
                        <td>${formatNumber(invoice.remaining_amount)}</td>
                        <td>
                            <span class="vb-status-${invoice.payment_status}">
                                ${getStatusText(invoice.payment_status)}
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm" onclick="editInvoice(${invoice.id})">
                                <i class="fas fa-edit"></i> Modifier
                            </button>
                        </td>
                    </tr>
                `).join('');
            })
            .catch(error => {
                console.error('Erreur lors de la recherche:', error);
                searchResults.innerHTML = '<tr><td colspan="8" style="text-align:center; color:red;">Erreur lors de la recherche</td></tr>';
            });
    }

    // Fonction pour effacer les champs
    function clearSearch() {
        clientSearch.value = '';
        dateSearch.value = '';
        invoiceNumberSearch.value = '';
        resultsPanel.style.display = 'none';
    }

    // Fonction de formatage des nombres
    function formatNumber(number) {
        return new Intl.NumberFormat('fr-FR').format(parseFloat(number));
    }

    // Fonction pour obtenir le texte du statut
    function getStatusText(status) {
        switch(status) {
            case 'paid': return 'Payée';
            case 'partial': return 'Partiellement payée';
            case 'unpaid': return 'Impayée';
            default: return status;
        }
    }

    // Fonction pour éditer une facture
    window.editInvoice = function(invoiceId) {
        // Charger la vue d'édition
        fetch(`/invoices/${invoiceId}/edit-form`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Initialiser les fonctionnalités d'édition
                setTimeout(() => {
                    if (typeof initializeInvoiceEdit === 'function') {
                        initializeInvoiceEdit();
                    }
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement de l\'édition:', error);
                alert('Erreur lors du chargement de la facture');
            });
    };

    // Événements
    searchBtn.addEventListener('click', searchInvoices);
    clearBtn.addEventListener('click', clearSearch);

    // Recherche en temps réel sur le nom du client
    clientSearch.addEventListener('input', function() {
        if (this.value.length >= 2) {
            searchInvoices();
        }
    });

    // Recherche automatique sur la date
    dateSearch.addEventListener('change', function() {
        if (this.value) {
            searchInvoices();
        }
    });

    // Recherche automatique sur le numéro de facture
    invoiceNumberSearch.addEventListener('input', function() {
        if (this.value.length >= 1) {
            searchInvoices();
        }
    });
});
</script>
