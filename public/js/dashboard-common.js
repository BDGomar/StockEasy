// Fonction pour récupérer le token CSRF
function getCsrfToken() {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        return token.getAttribute('content');
    }
    
    // Fallback: chercher dans les formulaires
    const formToken = document.querySelector('input[name="_token"]');
    if (formToken) {
        return formToken.value;
    }
    
    console.warn('CSRF token not found');
    return '';
}

// Exposer getCsrfToken globalement
window.getCsrfToken = getCsrfToken;

window.loadContent = function(section) {
    console.log('🚀 loadContent appelée avec section:', section);
    // Effacer les messages précédents
    if (typeof clearMessages === 'function') {
        clearMessages();
    } else {
        console.warn('⚠️ clearMessages non disponible');
    }
    
    if (section === 'credit-payment') {
        // Charger la vue de règlement des crédits directement
        document.getElementById('main-content').innerHTML = `
            <div class="credit-payment-container">
                <div class="main-container">
                    <div class="header-section">
                        <h3><i class="fas fa-credit-card"></i> Règlement des Crédits</h3>
                    </div>

                    <!-- Formulaire de règlement -->
                    <div id="paymentSection" class="payment-section" style="display: none; order: 1;">
                        <h4>Règlement de la facture</h4>
                        
                        <form id="creditPaymentForm" method="POST" action="/credit-payment/process">
                            <input type="hidden" name="_token" value="${getCsrfToken()}">
                            <input type="hidden" id="selectedInvoiceId" name="selected_invoice_id">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="invoiceNumber">Numéro de facture :</label>
                                    <input type="text" class="form-control" id="invoiceNumber" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="clientInfo">Client :</label>
                                    <input type="text" class="form-control" id="clientInfo" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="totalAmount">Montant total :</label>
                                    <input type="text" class="form-control" id="totalAmount" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="remainingAmount">Somme restante :</label>
                                    <input type="text" class="form-control" id="remainingAmount" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="paymentAmount">Montant à payer :</label>
                                    <input type="number" class="form-control" id="paymentAmount" name="payment_amount" 
                                           step="0.01" min="0.01" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="checkbox-group">
                                    <input type="checkbox" id="confirmPayment" required>
                                    <label for="confirmPayment">Je confirme les informations de règlement</label>
                                </div>
                            </div>

                            <div class="button-group">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </button>
                                <button type="submit" class="btn btn-primary" id="confirmPaymentBtn" disabled>
                                    <i class="fas fa-check"></i> Confirmer le règlement
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Section de recherche -->
                    <div class="search-section" style="order: 2;">
                        <div class="form-group">
                            <label for="clientName">Nom du client :</label>
                            <input type="text" class="form-control" id="clientName" placeholder="Tapez le nom du client...">
                        </div>
                        <div class="search-info">
                            <i class="fas fa-info-circle"></i> Les factures impayées s'affichent automatiquement
                        </div>
                    </div>

                    <!-- Liste des factures en tableau -->
                    <div id="invoicesSection" class="invoices-section" style="display: none; order: 3;">
                        <h4>Factures impayées</h4>
                        <div class="table-container">
                            <table class="invoices-table">
                                <thead>
                                    <tr>
                                        <th>Facture #</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Payé</th>
                                        <th>Restant</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="invoicesTableBody">
                                    <!-- Les factures seront chargées ici -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Initialiser la recherche automatique des factures
        initializeCreditPaymentSearch();
    } else if (section === 'category') {
        // Afficher un indicateur de chargement
        document.getElementById('main-content').innerHTML = 
            '<div style="padding: 40px; text-align: center;">' +
            '<i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>' +
            '<p style="margin-top: 10px;">Chargement des catégories...</p>' +
            '</div>';
        
        fetch('/categories')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur de chargement: ' + response.status);
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Messages de session gérés par les vues individuelles
                
                // Initialiser DataTables après le chargement du contenu
                setTimeout(() => {
                    initializeDataTables();
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement des catégories:', error);
                document.getElementById('main-content').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger les catégories. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
            });
    } else if (section.startsWith('category/')) {
        const category = section.split('/')[1];
        fetch(`/categories/${category}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'journal') {
            fetch('/history')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('main-content').innerHTML = html;
                });
        } else if (section === 'entry') {
        fetch('/products/create')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'transfer') {
        // Ouvrir le modal de transfert au lieu de charger une page
        openTransferModal();
    } else if (section === 'exit') {
        fetch('/products/exit')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Réinitialiser le formulaire de vente après le chargement du contenu
                setTimeout(() => {
                    if (typeof initializeSaleForm === 'function') {
                        initializeSaleForm();
                    }
                    // Initialiser le calcul du reliquat
                    initializePaymentCalculation();
                }, 100);
                
                // Initialiser la recherche de client avec un délai plus long
                setTimeout(() => {
                    initializeClientSearch();
                }, 200);
            });
    } else if (section === 'invoice-search') {
        console.log('🔄 Chargement de la recherche de factures...');
        
        // Charger directement le contenu de la recherche de factures
        const searchContent = `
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

`;

        console.log('✅ Contenu de recherche chargé directement');
        document.getElementById('main-content').innerHTML = searchContent;
        
        // Réinitialiser les événements après injection du HTML
        setTimeout(() => {
            console.log('🔄 Réinitialisation des événements...');
            initializeSearchEvents();
        }, 100);
    } else if (section === 'stock') {
        // Afficher un indicateur de chargement
        document.getElementById('main-content').innerHTML = 
            '<div style="padding: 40px; text-align: center;">' +
            '<i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>' +
            '<p style="margin-top: 10px;">Chargement des produits...</p>' +
            '</div>';
            
        fetch('/products')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                
                // Initialiser DataTables après le chargement du contenu
                setTimeout(() => {
                    if (typeof initializeProductsDataTable === 'function') {
                        initializeProductsDataTable();
                    } else {
                        // Fallback si la fonction n'est pas disponible
                        if (typeof $ !== 'undefined' && $.fn.DataTable) {
                            const columnCount = $('#productsTable thead th').length;
                            const actionsColumnIndex = columnCount - 1;
                            
                            $('#productsTable').DataTable({
                                language: {
                                    "search": "Rechercher:",
                                    "paginate": {
                                        "first": "Premier",
                                        "last": "Dernier", 
                                        "next": "Suivant",
                                        "previous": "Précédent"
                                    }
                                },
                                pageLength: 10,
                                responsive: true,
                                columnDefs: [
                                    { orderable: false, targets: [actionsColumnIndex] }
                                ]
                            });
                        }
                    }
                    
                    // Réattacher les événements pour les boutons d'export
                    attachExportButtons();
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement des produits:', error);
                document.getElementById('main-content').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger les produits. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
            });
    } else if (section === 'statistics') {
        fetch('/statistics')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'client') {
        fetch('/clients')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Initialiser le compteur de clients après le chargement du contenu
                setTimeout(() => {
                    if (typeof updateClientCount === 'function') {
                        updateClientCount();
                    }
                }, 100);
            });
    } else if (section === 'bilan') {
    fetch('/bilans')
        .then(response => response.text())
        .then(html => {
            document.getElementById('main-content').innerHTML = html;
            // Réinitialiser les event listeners après le chargement du contenu
            // Utiliser un petit délai pour s'assurer que le DOM est prêt
            setTimeout(() => {
                initializeBilanDetails();
            }, 100);
        });
    } else if (section === 'invoices') {
        fetch('/invoices')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                // Initialiser le filtre de date après le chargement du contenu
                setTimeout(() => {
                    if (typeof initializeDateFilter === 'function') {
                        initializeDateFilter();
                    }
                }, 100);
            });
    } else if (section === 'credits' || section === 'debtors') {
        console.log('🔄 Chargement de la vue debtors...', section);
        // Charger la vue des débiteurs directement dans main-content
        console.log('📡 Début du fetch vers /debtors');
        fetch('/debtors')
            .then(response => {
                console.log('📡 Réponse reçue:', response.status, response.statusText);
                if (!response.ok) {
                    throw new Error('Erreur de chargement: ' + response.status);
                }
                return response.text();
            })
            .then(html => {
                console.log('📥 HTML reçu, longueur:', html.length);
                const mainContent = document.getElementById('main-content');
                if (!mainContent) {
                    console.error('❌ main-content non trouvé!');
                    return;
                }
                mainContent.innerHTML = html;
                console.log('✅ HTML injecté dans main-content');
                
                // Exécuter les scripts qui sont dans le HTML chargé
                // innerHTML n'exécute pas automatiquement les balises <script>
                const scripts = mainContent.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    const newScript = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(attr => {
                        newScript.setAttribute(attr.name, attr.value);
                    });
                    newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
                
                console.log('✅ Contenu debtors chargé et scripts exécutés');
                
                // Vérifier que les boutons existent après chargement et réattacher les événements
                setTimeout(() => {
                    const printBtn = document.getElementById('printDebtorsBtn');
                    const exportBtn = document.getElementById('exportDebtorsBtn');
                    console.log('🔍 Vérification après chargement:', {
                        printBtn: !!printBtn,
                        exportBtn: !!exportBtn,
                        printOnclick: printBtn ? printBtn.getAttribute('onclick') : null,
                        exportOnclick: exportBtn ? exportBtn.getAttribute('onclick') : null,
                        printDebtorsTable: typeof window.printDebtorsTable,
                        exportDebtorsToExcel: typeof window.exportDebtorsToExcel
                    });
                    
                    // Réattacher les événements via addEventListener pour garantir qu'ils fonctionnent
                    if (printBtn) {
                        // Forcer les styles pour garantir que le bouton est cliquable
                        printBtn.style.pointerEvents = 'auto';
                        printBtn.style.zIndex = '10000';
                        printBtn.style.position = 'relative';
                        printBtn.style.cursor = 'pointer';
                        
                        // Supprimer l'ancien onclick et utiliser addEventListener
                        printBtn.removeAttribute('onclick');
                        
                        // Attacher l'événement avec plusieurs méthodes pour garantir qu'il fonctionne
                        const printHandler = function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            console.log('🖨️ Clic sur printDebtorsBtn capturé!', e);
                            if (typeof window.printDebtorsTable === 'function') {
                                window.printDebtorsTable();
                            } else {
                                console.error('printDebtorsTable non disponible');
                                window.print();
                            }
                            return false;
                        };
                        
                        // Attacher avec capture et bubble
                        printBtn.addEventListener('click', printHandler, true);
                        printBtn.addEventListener('click', printHandler, false);
                        printBtn.onclick = printHandler;
                        
                        console.log('✅ Événements click attachés à printDebtorsBtn (3 méthodes)');
                        console.log('✅ Styles appliqués:', {
                            pointerEvents: printBtn.style.pointerEvents,
                            zIndex: printBtn.style.zIndex,
                            position: printBtn.style.position,
                            cursor: printBtn.style.cursor
                        });
                    }
                    
                    if (exportBtn) {
                        // Forcer les styles pour garantir que le bouton est cliquable
                        exportBtn.style.pointerEvents = 'auto';
                        exportBtn.style.zIndex = '10000';
                        exportBtn.style.position = 'relative';
                        exportBtn.style.cursor = 'pointer';
                        
                        // Supprimer l'ancien onclick et utiliser addEventListener
                        exportBtn.removeAttribute('onclick');
                        
                        // Attacher l'événement avec plusieurs méthodes pour garantir qu'il fonctionne
                        const exportHandler = function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            console.log('📊 Clic sur exportDebtorsBtn capturé!', e);
                            if (typeof window.exportDebtorsToExcel === 'function') {
                                window.exportDebtorsToExcel();
                            } else {
                                console.error('exportDebtorsToExcel non disponible');
                                alert('Fonction d\'export indisponible.');
                            }
                            return false;
                        };
                        
                        // Attacher avec capture et bubble
                        exportBtn.addEventListener('click', exportHandler, true);
                        exportBtn.addEventListener('click', exportHandler, false);
                        exportBtn.onclick = exportHandler;
                        
                        console.log('✅ Événements click attachés à exportDebtorsBtn (3 méthodes)');
                        console.log('✅ Styles appliqués:', {
                            pointerEvents: exportBtn.style.pointerEvents,
                            zIndex: exportBtn.style.zIndex,
                            position: exportBtn.style.position,
                            cursor: exportBtn.style.cursor
                        });
                    }
                    
                    // Vérifier s'il y a un overlay qui bloque
                    const overlays = document.querySelectorAll('.modal, .overlay, [style*="position: fixed"], [style*="position: absolute"]');
                    console.log('🔍 Overlays trouvés:', overlays.length);
                    overlays.forEach((overlay, index) => {
                        const rect = overlay.getBoundingClientRect();
                        const printRect = printBtn ? printBtn.getBoundingClientRect() : null;
                        const exportRect = exportBtn ? exportBtn.getBoundingClientRect() : null;
                        const computedStyle = window.getComputedStyle(overlay);
                        
                        console.log(`Overlay ${index}:`, {
                            tag: overlay.tagName,
                            id: overlay.id,
                            class: overlay.className,
                            display: computedStyle.display,
                            visibility: computedStyle.visibility,
                            opacity: computedStyle.opacity,
                            zIndex: computedStyle.zIndex,
                            pointerEvents: computedStyle.pointerEvents
                        });
                        
                        if (printRect && exportRect) {
                            const printOverlaps = !(rect.right < printRect.left || rect.left > printRect.right || rect.bottom < printRect.top || rect.top > printRect.bottom);
                            const exportOverlaps = !(rect.right < exportRect.left || rect.left > exportRect.right || rect.bottom < exportRect.top || rect.top > exportRect.bottom);
                            
                            if (printOverlaps || exportOverlaps) {
                                console.warn('⚠️ Overlay détecté qui pourrait bloquer:', {
                                    element: overlay,
                                    id: overlay.id,
                                    zIndex: computedStyle.zIndex,
                                    display: computedStyle.display,
                                    pointerEvents: computedStyle.pointerEvents,
                                    printOverlaps: printOverlaps,
                                    exportOverlaps: exportOverlaps
                                });
                                
                                // Si c'est un modal caché ou qui ne devrait pas être visible, s'assurer qu'il ne bloque pas
                                if (computedStyle.display === 'none' || computedStyle.visibility === 'hidden') {
                                    overlay.style.pointerEvents = 'none';
                                    console.log('✅ Overlay caché - pointer-events désactivé');
                                } else if (overlay.id === 'clientInvoicesModal' || overlay.id === 'paymentReceiptModal') {
                                    // Pour les modals Bootstrap, vérifier s'ils sont vraiment ouverts
                                    const isModalOpen = overlay.classList.contains('show') && overlay.style.display !== 'none';
                                    if (!isModalOpen) {
                                        // Le modal n'est pas vraiment ouvert, le cacher complètement et désactiver pointer-events
                                        overlay.style.setProperty('display', 'none', 'important');
                                        overlay.style.setProperty('pointer-events', 'none', 'important');
                                        overlay.style.setProperty('visibility', 'hidden', 'important');
                                        overlay.style.setProperty('opacity', '0', 'important');
                                        console.log('✅ Modal fermé et pointer-events désactivé:', overlay.id);
                                    } else {
                                        // Le modal est vraiment ouvert, mais on peut quand même permettre les clics sur les boutons
                                        // en s'assurant que les boutons ont un z-index plus élevé
                                        if (printBtn) {
                                            printBtn.style.setProperty('z-index', '10001', 'important');
                                            printBtn.style.setProperty('position', 'relative', 'important');
                                        }
                                        if (exportBtn) {
                                            exportBtn.style.setProperty('z-index', '10001', 'important');
                                            exportBtn.style.setProperty('position', 'relative', 'important');
                                        }
                                        console.log('⚠️ Modal ouvert détecté, z-index des boutons augmenté');
                                    }
                                }
                            }
                        }
                    });
                    
                    // Délégation d'événements au niveau du document comme solution de secours
                    const documentClickHandler = function(e) {
                        const target = e.target;
                        const printBtn = target.closest('#printDebtorsBtn');
                        const exportBtn = target.closest('#exportDebtorsBtn');
                        
                        if (printBtn) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            console.log('🖨️ Clic capturé via délégation document sur printDebtorsBtn!');
                            if (typeof window.printDebtorsTable === 'function') {
                                window.printDebtorsTable();
                            } else {
                                console.error('printDebtorsTable non disponible');
                                window.print();
                            }
                            return false;
                        }
                        
                        if (exportBtn) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            console.log('📊 Clic capturé via délégation document sur exportDebtorsBtn!');
                            if (typeof window.exportDebtorsToExcel === 'function') {
                                window.exportDebtorsToExcel();
                            } else {
                                console.error('exportDebtorsToExcel non disponible');
                                alert('Fonction d\'export indisponible.');
                            }
                            return false;
                        }
                    };
                    
                    // Attacher la délégation au document avec capture
                    document.addEventListener('click', documentClickHandler, true);
                    console.log('✅ Délégation d\'événements au niveau document activée');
                    
                    // Initialiser DataTables après le chargement du contenu
                    if (typeof initializeDataTables === 'function') {
                        initializeDataTables();
                    }
                }, 200);
            })
            .catch(error => {
                console.error('❌ Erreur lors du chargement des débiteurs:', error);
                console.error('❌ Stack trace:', error.stack);
                const mainContent = document.getElementById('main-content');
                if (mainContent) {
                    mainContent.innerHTML = 
                        '<div style="padding: 20px; text-align: center; color: red;">' +
                        '<h3>Erreur de chargement</h3>' +
                        '<p>Impossible de charger les débiteurs. Vérifiez votre connexion.</p>' +
                        '<p>Erreur: ' + error.message + '</p>' +
                        '</div>';
                } else {
                    console.error('❌ main-content non trouvé pour afficher l\'erreur!');
                }
            });
    } else if (section === 'inventory') {
        // Ouvrir le modal d'inventaire au lieu de charger une page
        openInventoryModal();
    } else if (section === 'return') {
        // Charger la vue de retour de produits
        fetch('/products/return')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur de chargement: ' + response.status);
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
                
                // Initialiser les fonctionnalités de retour
                setTimeout(() => {
                    initializeReturnFunctionality();
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement du retour:', error);
                document.getElementById('main-content').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger la page de retour. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
            });
    }
    }

    // Fonctions pour la gestion des catégories
    function showAddCategoryForm() {
        const form = document.getElementById('addCategoryForm');
        const input = document.querySelector('input[name="category"]');
        if (form) {
            form.style.display = 'block';
            if (input) input.focus();
        }
    }

    function hideAddCategoryForm() {
        const form = document.getElementById('addCategoryForm');
        const input = document.querySelector('input[name="category"]');
        if (form) {
            form.style.display = 'none';
            if (input) input.value = '';
        }
    }

    // Fonctions pour la gestion des catégories
    function confirmDelete(categoryId, categoryName) {
        if (confirm(`Êtes-vous sûr de vouloir supprimer la catégorie "${categoryName}" ?\n\nCette action est irréversible.`)) {
            document.getElementById('delete-form-' + categoryId).submit();
        }
    }

    function showDeleteError() {
        // Supprimer les messages d'erreur existants
        const existingError = document.querySelector('.delete-error');
        if (existingError) {
            existingError.remove();
        }

        // Créer le message d'erreur
        const errorDiv = document.createElement('div');
        errorDiv.className = 'delete-error';
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
            Impossible de supprimer cette catégorie car elle contient des produits.
        `;

        // Ajouter au body
        document.body.appendChild(errorDiv);

        // Supprimer automatiquement après 4 secondes
        setTimeout(() => {
            if (errorDiv.parentElement) {
                errorDiv.remove();
            }
        }, 4000);
    }

    // Fonction de recherche
    function searchCategories() {
        const searchInput = document.getElementById('searchInput');
        if (!searchInput) return;
        
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('.category-row');
        const noResults = document.getElementById('noResults');
        let visibleCount = 0;

        rows.forEach(row => {
            const categoryName = row.getAttribute('data-category-name');
            if (categoryName && categoryName.includes(searchTerm)) {
                row.classList.remove('hidden');
                visibleCount++;
            } else {
                row.classList.add('hidden');
            }
        });

        // Afficher/masquer le message "aucun résultat"
        if (noResults) {
            if (visibleCount === 0 && searchTerm !== '') {
                noResults.style.display = 'block';
                const tableContainer = document.querySelector('.table-container');
                if (tableContainer) tableContainer.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                const tableContainer = document.querySelector('.table-container');
                if (tableContainer) tableContainer.style.display = 'block';
            }
        }
    }

    // Fonction pour initialiser DataTables
    function initializeDataTables() {
        // Vérifier si jQuery et DataTables sont disponibles
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            // Détruire l'instance existante si elle existe
            if ($.fn.DataTable.isDataTable('#categoriesTable')) {
                $('#categoriesTable').DataTable().destroy();
            }
            
            // Initialiser DataTables
            $('#categoriesTable').DataTable({
                language: {
                    "decimal": "",
                    "emptyTable": "Aucune donnée disponible dans le tableau",
                    "info": "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
                    "infoEmpty": "Affichage de 0 à 0 sur 0 entrées",
                    "infoFiltered": "(filtré à partir de _MAX_ entrées au total)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Afficher _MENU_ entrées",
                    "loadingRecords": "Chargement...",
                    "processing": "Traitement en cours...",
                    "search": "Rechercher:",
                    "zeroRecords": "Aucun enregistrement correspondant trouvé",
                    "paginate": {
                        "first": "Premier",
                        "last": "Dernier",
                        "next": "Suivant",
                        "previous": "Précédent"
                    },
                    "aria": {
                        "sortAscending": ": activer pour trier la colonne par ordre croissant",
                        "sortDescending": ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Tous"]],
                responsive: true,
                columnDefs: [
                    { orderable: false, targets: [0, 4] } // Désactiver le tri sur couleur et actions
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Exporter Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Liste des Catégories',
                        messageTop: 'Liste des catégories générée le ' + new Date().toLocaleDateString('fr-FR')
                    }
                ],
                initComplete: function() {
                    // Masquer le message "aucun résultat" car DataTables le gère
                    const noResults = document.getElementById('noResults');
                    if (noResults) {
                        noResults.style.display = 'none';
                    }
                    
                    // Réinitialiser les événements des boutons
                    initializeButtonEvents();
                }
            });
        } else {
            console.log('DataTables non disponible, utilisation de la recherche manuelle');
            // Fallback vers la recherche manuelle
            initializeManualSearch();
        }
    }

    // Fonction pour initialiser DataTables des produits
    function initializeProductsDataTable() {
        // Vérifier si jQuery et DataTables sont disponibles
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            // Détruire l'instance existante si elle existe
            if ($.fn.DataTable.isDataTable('#productsTable')) {
                $('#productsTable').DataTable().destroy();
            }
            
            // Compter le nombre de colonnes dynamiquement
            const columnCount = $('#productsTable thead th').length;
            
            // Vérifier qu'il y a au moins une colonne
            if (columnCount === 0) {
                console.warn('Aucune colonne trouvée dans le tableau');
                return;
            }
            
            const actionsColumnIndex = columnCount - 1; // Dernière colonne (Actions)
            
            // Initialiser DataTables
            $('#productsTable').DataTable({
                language: {
                    "decimal": "",
                    "emptyTable": "Aucune donnée disponible dans le tableau",
                    "info": "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
                    "infoEmpty": "Affichage de 0 à 0 sur 0 entrées",
                    "infoFiltered": "(filtré à partir de _MAX_ entrées au total)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Afficher _MENU_ entrées",
                    "loadingRecords": "Chargement...",
                    "processing": "Traitement en cours...",
                    "search": "Rechercher:",
                    "zeroRecords": "Aucun enregistrement correspondant trouvé",
                    "paginate": {
                        "first": "Premier",
                        "last": "Dernier",
                        "next": "Suivant",
                        "previous": "Précédent"
                    },
                    "aria": {
                        "sortAscending": ": activer pour trier la colonne par ordre croissant",
                        "sortDescending": ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Tous"]],
                responsive: true,
                autoWidth: false,
                columnDefs: [
                    { 
                        orderable: false, 
                        targets: actionsColumnIndex >= 0 ? [actionsColumnIndex] : []
                    }
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Exporter Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Liste des Produits',
                        messageTop: 'Liste des produits générée le ' + new Date().toLocaleDateString('fr-FR')
                    }
                ],
                initComplete: function() {
                    // Animation pour les boutons du tableau
                    $('.table-btn').on('mouseenter', function() {
                        if (!$(this).hasClass('disabled')) {
                            $(this).css('transform', 'translateY(-2px)');
                        }
                    }).on('mouseleave', function() {
                        $(this).css('transform', 'translateY(0)');
                    });
                    
                    // Pas de forçage de styles - laissons le CSS naturel faire son travail
                }
            });
        } else {
            console.log('DataTables non disponible pour les produits');
        }
    }

    // Fonction pour initialiser les événements des boutons
    function initializeButtonEvents() {
        // Animation pour les boutons du tableau
        $('.table-btn').off('mouseenter mouseleave').on('mouseenter', function() {
            if (!$(this).hasClass('disabled')) {
                $(this).css('transform', 'translateY(-2px)');
            }
        }).on('mouseleave', function() {
            $(this).css('transform', 'translateY(0)');
        });
    }

    // Fonction de fallback pour la recherche manuelle
    function initializeManualSearch() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', searchCategories);
        }
        
        const printBtn = document.getElementById('printBtn');
        if (printBtn) {
            printBtn.addEventListener('click', printCategories);
        }
    }

    // Fonction d'impression
    function printCategories() {
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        const table = document.querySelector('.categories-table');
        if (!table) {
            alert('Aucun tableau à imprimer trouvé');
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Supprimer les boutons d'action pour l'impression
        const actionCells = tableClone.querySelectorAll('.actions-cell');
        actionCells.forEach(cell => {
            cell.innerHTML = '-';
        });

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Catégories</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                    th { background-color: #f2f2f2; font-weight: bold; }
                    .color-indicator { width: 20px; height: 20px; border-radius: 50%; border: 1px solid #000; }
                    .products-count { padding: 4px 8px; border-radius: 12px; font-size: 11px; }
                    .has-products { background-color: #d4edda; color: #155724; }
                    .no-products { background-color: #f8d7da; color: #721c24; }
                </style>
            </head>
            <body>
                <h1>Liste des Catégories</h1>
                <p>Date d'impression: ${new Date().toLocaleDateString('fr-FR')}</p>
                ${tableClone.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.print();
    }

    // Gestion des événements avec délégation
    document.addEventListener('click', function(event) {
        // Bouton d'ajout de catégorie
        if (event.target && event.target.id === 'addCategoryBtn') {
            showAddCategoryForm();
        }
        
        // Bouton d'annulation
        if (event.target && event.target.id === 'cancelCategoryBtn') {
            hideAddCategoryForm();
        }

        // Bouton d'impression
        if (event.target && event.target.id === 'printBtn') {
            printCategories();
        }
        
        // Masquer le formulaire si on clique en dehors
        const form = document.getElementById('addCategoryForm');
        const button = document.getElementById('addCategoryBtn');
        
        if (form && form.style.display === 'block' && 
            !form.contains(event.target) && 
            event.target !== button) {
            hideAddCategoryForm();
        }
    });

    // Ajouter l'événement de recherche
    document.addEventListener('input', function(event) {
        if (event.target && event.target.id === 'searchInput') {
            searchCategories();
        }
    });

    // Fonctions pour gérer les messages
    function showSessionMessages() {
        // Cette fonction ne fait rien car les messages de session
        // sont gérés par les vues individuelles quand elles sont chargées directement
        // et ne doivent pas s'afficher lors du chargement dynamique via AJAX
        console.log('Messages de session gérés par les vues individuelles');
    }

    function showMessage(message, type) {
        let container = document.getElementById('message-container');
        if (!container) {
            // Créer le conteneur s'il n'existe pas
            container = document.createElement('div');
            container.id = 'message-container';
            container.style.cssText = 'margin-bottom: 20px;';
            
            const mainContent = document.getElementById('main-content');
            if (mainContent) {
                mainContent.insertBefore(container, mainContent.firstChild);
            } else {
                return; // Si main-content n'existe pas, on ne peut rien faire
            }
        }
        
        const messageDiv = document.createElement('div');
        
        messageDiv.style.cssText = `
            padding: 12px 20px;
            margin-bottom: 15px;
            border-radius: 4px;
            font-weight: 500;
            animation: slideIn 0.3s ease-out;
        `;
        
        if (type === 'success') {
            messageDiv.style.backgroundColor = '#d4edda';
            messageDiv.style.color = '#155724';
            messageDiv.style.border = '1px solid #c3e6cb';
        } else {
            messageDiv.style.backgroundColor = '#f8d7da';
            messageDiv.style.color = '#721c24';
            messageDiv.style.border = '1px solid #f5c6cb';
        }
        
        messageDiv.innerHTML = `
            ${message}
            <button onclick="this.parentElement.remove()" style="
                float: right; 
                background: none; 
                border: none; 
                font-size: 18px; 
                cursor: pointer; 
                margin-left: 10px;
                color: inherit;
            ">×</button>
        `;
        
        container.appendChild(messageDiv);
        
        // Auto-suppression après 5 secondes
        setTimeout(() => {
            if (messageDiv.parentElement) {
                messageDiv.remove();
            }
        }, 5000);
    }

    function clearMessages() {
        const container = document.getElementById('message-container');
        if (container) {
            container.innerHTML = '';
        }
        // Si le conteneur n'existe pas, on n'a rien à effacer
    }

    // Exposer les fonctions globalement
    window.showMessage = showMessage;
    window.clearMessages = clearMessages;
    window.showSessionMessages = showSessionMessages;

    // CSS pour l'animation et les fonctionnalités des catégories
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Styles pour les messages d'erreur */
        .delete-error {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #1976d2, #1565c0);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
            z-index: 1000;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Styles pour les lignes cachées */
        .category-row.hidden {
            display: none !important;
        }
    `;
    document.head.appendChild(style);
    
    
    // Fonction de recherche simple pour le dashboard
    function searchProducts() {
        const searchTerm = $('#searchInput').val().toLowerCase();
        const rows = $('#productsTable tbody tr');
        
        rows.each(function() {
            const row = $(this);
            const text = row.text().toLowerCase();
            
            if (text.includes(searchTerm)) {
                row.show();
            } else {
                row.hide();
            }
        });
    }

    // Fonctions d'export pour le dashboard
    function printTable() {
        console.log('Fonction printTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        console.log('Tableau trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau à imprimer trouvé dans le contenu principal');
            printWindow.close();
            return;
        }
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        let tableHTML = '';
        
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour impression, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            const columns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour impression:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'impression');
                printWindow.close();
                return;
            }
            
            // Créer le HTML du tableau à partir des données DataTables
            tableHTML = createTableHTMLFromData(allData, columns);
        } else {
            console.log('DataTables non détecté pour impression, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour impression:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            const columns = Array.from(headerCells).map(th => th.textContent.trim());
            
            if (rows.length === 0) {
                alert('Aucune donnée trouvée pour l\'impression');
                printWindow.close();
                return;
            }
            
            // Créer le HTML du tableau à partir des données du DOM
            tableHTML = '<table class="products-table" style="width: 100%; border-collapse: collapse; font-size: 14px;">';
            
            // En-tête
            tableHTML += '<thead style="background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%); color: white;">';
            tableHTML += '<tr>';
            columns.forEach(column => {
                tableHTML += `<th style="padding: 20px 15px; text-align: left; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid rgba(255, 255, 255, 0.2);">${column}</th>`;
            });
            tableHTML += '</tr>';
            tableHTML += '</thead>';
            
            // Corps
            tableHTML += '<tbody>';
            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    const rowClass = index % 2 === 0 ? '' : 'style="background-color: #f9f9f9;"';
                    tableHTML += `<tr ${rowClass}>`;
                    
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${name}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${reference}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${category}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${quantity}</td>`;
                    tableHTML += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${price}</td>`;
                    tableHTML += '</tr>';
                }
            });
            tableHTML += '</tbody>';
            tableHTML += '</table>';
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Produits</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
                    }
                    h1 { 
                        text-align: center; 
                        color: #1976d2; 
                        margin-bottom: 30px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px; 
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 12px; 
                        text-align: left; 
                    }
                    th { 
                        background-color: #1976d2; 
                        color: white; 
                        font-weight: bold; 
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }
                    tr:nth-child(even) { 
                        background-color: #f9f9f9; 
                    }
                    tr:hover { 
                        background-color: #e3f2fd; 
                    }
                    .low-stock { 
                        background-color: #ffebee !important; 
                        color: #c62828 !important; 
                    }
                    .category-name { 
                        font-weight: bold; 
                        padding: 4px 8px; 
                        border-radius: 4px; 
                        font-size: 12px; 
                    }
                    .print-info {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #666;
                        font-size: 14px;
                    }
                    @media print {
                        body { margin: 0; }
                        .print-info { display: none; }
                    }
                </style>
            </head>
            <body>
                <h1>Liste des Produits</h1>
                <div class="print-info">
                    Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                </div>
                ${tableHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Fonction pour extraire le texte propre d'une cellule DataTables
    function extractCleanText(cell) {
        if (typeof cell === 'string') {
            return cell.trim();
        }
        
        if (cell && cell.textContent) {
            return cell.textContent.replace(/\s+/g, ' ').trim();
        }
        
        if (cell && cell.innerHTML) {
            // Créer un élément temporaire pour extraire le texte
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = cell.innerHTML;
            const text = tempDiv.textContent || tempDiv.innerText || '';
            return text.replace(/\s+/g, ' ').trim();
        }
        
        return '';
    }

    // Fonction pour créer le HTML du tableau à partir des données DataTables
    function createTableHTMLFromData(data, columns) {
        let html = '<table class="products-table" style="width: 100%; border-collapse: collapse; font-size: 14px;">';
        
        // En-tête
        html += '<thead style="background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%); color: white;">';
        html += '<tr>';
        columns.forEach(column => {
            html += `<th style="padding: 20px 15px; text-align: left; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid rgba(255, 255, 255, 0.2);">${column}</th>`;
        });
        html += '</tr>';
        html += '</thead>';
        
        // Corps
        html += '<tbody>';
        data.forEach((row, index) => {
            const rowClass = index % 2 === 0 ? '' : 'style="background-color: #f9f9f9;"';
            html += `<tr ${rowClass}>`;
            row.forEach(cell => {
                const cellContent = extractCleanText(cell);
                html += `<td style="padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e9ecef;">${cellContent}</td>`;
            });
            html += '</tr>';
        });
        html += '</tbody>';
        html += '</table>';
        
        return html;
    }

    // Fonction d'impression spécifique pour les factures
    function printInvoicesTable() {
        console.log('Fonction printInvoicesTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        console.log('Tableau de factures trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de factures à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Modifier l'en-tête du tableau pour afficher "Liste des factures"
        const thead = tableClone.querySelector('thead');
        if (thead) {
            thead.innerHTML = `
                <tr>
                    <th colspan="6" style="text-align: center; font-size: 18px; padding: 20px; background-color: #1976d2; color: white;">
                        Liste des factures
                    </th>
                </tr>
                <tr>
                    <th>Produit</th>
                    <th>Client</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            `;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Factures</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px; 
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 12px; 
                        text-align: left; 
                    }
                    th { 
                        background-color: #1976d2; 
                        color: white; 
                        font-weight: bold; 
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }
                    tr:nth-child(even) { 
                        background-color: #f9f9f9; 
                    }
                    .print-info {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #666;
                        font-size: 14px;
                    }
                    @media print {
                        body { margin: 0; }
                        .print-info { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="print-info">
                    Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                </div>
                ${tableClone.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }

    // Fonction d'impression spécifique pour les débiteurs
    function printDebtorsTable() {
        console.log('Fonction printDebtorsTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau des débiteurs dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('#debtorsTable') || 
                     mainContent.querySelector('.debtors-proposition') ||
                     mainContent.querySelector('table.debtors-proposition') ||
                     mainContent.querySelector('.table');
        
        console.log('Tableau des débiteurs trouvé:', table);
        console.log('Main content:', mainContent);
        console.log('Tous les tableaux:', mainContent.querySelectorAll('table'));
        
        if (!table) {
            alert('Aucun tableau de débiteurs à imprimer trouvé dans main-content');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Supprimer les boutons d'action pour l'impression
        const actionButtons = tableClone.querySelectorAll('.action-buttons-wrapper, .action-buttons, .d-print-none');
        actionButtons.forEach(btn => btn.remove());
        
        // Supprimer la colonne Actions si elle existe
        const actionHeaders = tableClone.querySelectorAll('th.d-print-none');
        actionHeaders.forEach(header => header.remove());
        
        const actionCells = tableClone.querySelectorAll('td.d-print-none');
        actionCells.forEach(cell => cell.remove());
        
        // Récupérer le conteneur complet avec header et footer si disponible
        const debtorsContainer = mainContent.querySelector('.debtors-container');
        let containerClone = null;
        
        if (debtorsContainer) {
            // Cloner tout le conteneur pour préserver header, info-section et footer
            containerClone = debtorsContainer.cloneNode(true);
            
            // Supprimer les boutons d'action du clone
            const actionButtonsInClone = containerClone.querySelectorAll('.action-buttons-wrapper, .action-buttons, .d-print-none');
            actionButtonsInClone.forEach(btn => btn.remove());
            
            // Supprimer les colonnes d'action dans le tableau cloné
            const tableInClone = containerClone.querySelector('#debtorsTable');
            if (tableInClone) {
                const actionHeaders = tableInClone.querySelectorAll('th.d-print-none');
                actionHeaders.forEach(header => header.remove());
                const actionCells = tableInClone.querySelectorAll('td.d-print-none');
                actionCells.forEach(cell => cell.remove());
            }
        }
        
        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

        // Utiliser le conteneur complet si disponible, sinon juste le tableau
        const contentHTML = containerClone ? containerClone.outerHTML : tableClone.outerHTML;

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Proposition de Paiement - Débiteurs</title>
                <meta charset="UTF-8">
                <style>
                    body { 
                        font-family: Arial, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; 
                        margin: 20px; 
                        color: #333;
                        font-size: 10pt;
                    }
                    .debtors-container {
                        background-color: white;
                        border: 1px solid #ccc;
                        padding: 20px;
                        box-shadow: 0 0 5px rgba(0,0,0,0.1);
                    }
                    .header {
                        margin-bottom: 15px;
                        padding-bottom: 10px;
                        border-bottom: 1px solid #ccc;
                    }
                    .title {
                        font-weight: bold;
                        font-size: 12pt;
                        margin-bottom: 5px;
                        color: #000080;
                    }
                    .info-section {
                        background-color: #f8f8f8;
                        padding: 8px;
                        border: 1px solid #e0e0e0;
                        margin-bottom: 15px;
                    }
                    .client-info {
                        display: flex;
                        justify-content: space-between;
                        margin-bottom: 10px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px; 
                        font-size: 10pt;
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 6px 8px; 
                        text-align: left; 
                        vertical-align: top;
                    }
                    th { 
                        background-color: #e8e8e8; 
                        color: #000080; 
                        font-weight: bold; 
                        border-bottom: 1px solid #ccc;
                    }
                    .client-group {
                        background-color: #f0f0f0;
                    }
                    .client-name {
                        font-weight: bold;
                        background-color: #e0e0e0;
                        color: #000080;
                    }
                    .total-row {
                        font-weight: bold;
                        background-color: #f8f8f8;
                    }
                    .montant {
                        text-align: right;
                        padding-right: 10px;
                    }
                    .col-non-proposees, .col-proposees {
                        border-left: 3px solid #000 !important;
                        border-right: 3px solid #000 !important;
                    }
                    .footer {
                        margin-top: 15px;
                        padding-top: 10px;
                        border-top: 1px solid #ccc;
                        text-align: center;
                        font-size: 9pt;
                        color: #666;
                    }
                    @media print {
                        body { margin: 0; }
                        .debtors-container {
                            box-shadow: none;
                            border: none;
                        }
                    }
                </style>
            </head>
            <body>
                ${contentHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }

    function exportToPDF() {
        console.log('Fonction exportToPDF appelée');
        
        // Initialiser jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // En-tête du document
        doc.setFontSize(20);
        doc.setFont(undefined, 'bold');
        doc.text('Liste des Produits', 14, 22);
        
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau trouvé pour l\'export PDF');
            return;
        }
        
        // Préparer les données du tableau
        let tableData = [];
        let tableColumns = ['Nom', 'Référence', 'Catégorie', 'Quantité', 'Prix'];
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour PDF, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour PDF:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
            
            // Convertir les données DataTables en format pour PDF avec nettoyage du texte
            allData.forEach(row => {
                const rowData = [];
                row.forEach(cell => {
                    let cellContent = '';
                    if (typeof cell === 'string') {
                        cellContent = cell;
                    } else if (cell && cell.textContent) {
                        cellContent = cell.textContent;
                    } else if (cell && cell.innerHTML) {
                        // Créer un élément temporaire pour extraire le texte
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = cell.innerHTML;
                        cellContent = tempDiv.textContent || tempDiv.innerText || '';
                    }
                    // Nettoyer les espaces multiples et les retours à la ligne
                    cellContent = cellContent.replace(/\s+/g, ' ').trim();
                    rowData.push(cellContent);
                });
                tableData.push(rowData);
            });
        } else {
            console.log('DataTables non détecté pour PDF, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour PDF:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            tableColumns = Array.from(headerCells).map(th => th.textContent.trim());
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    tableData.push([name, reference, category, quantity, price]);
                }
            });
            
            if (tableData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
        }
        
        // Générer le tableau PDF
        doc.autoTable({
            head: [tableColumns],
            body: tableData,
            startY: 40,
            styles: {
                fontSize: 9,
                cellPadding: 3
            },
            headStyles: {
                fillColor: [25, 118, 210],
                textColor: 255,
                fontStyle: 'bold'
            },
            alternateRowStyles: {
                fillColor: [245, 245, 245]
            },
            columnStyles: {
                0: { cellWidth: 40 }, // Nom
                1: { cellWidth: 30 }, // Référence
                2: { cellWidth: 35 }, // Catégorie
                3: { cellWidth: 25 }, // Quantité
                4: { cellWidth: 30 }  // Prix
            }
        });
        
        // Pied de page
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(8);
            doc.text('Page ' + i + ' sur ' + pageCount, 
                doc.internal.pageSize.width - 40, 
                doc.internal.pageSize.height - 10);
        }
        
        // Télécharger le PDF
        doc.save('liste_produits_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
    }

    // Fonction pour appliquer le filtre par date des factures
    function applyDateFilter() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (!table) {
            alert('Aucun tableau trouvé dans le contenu principal');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Filtrage des factures...');
        console.log('Date de début:', startDate);
        console.log('Date de fin:', endDate);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const dateCell = row.querySelector('td:last-child'); // Dernière colonne (Date)
            if (!dateCell) {
                console.log('Pas de cellule de date trouvée pour la ligne', index);
                return;
            }
            
            const cellDate = dateCell.textContent.trim();
            console.log('Date de la facture:', cellDate);
            
            const invoiceDate = parseDate(cellDate);
            console.log('Date parsée:', invoiceDate);
            
            let showRow = true;
            
            if (startDate) {
                const startDateObj = new Date(startDate);
                if (invoiceDate < startDateObj) {
                    showRow = false;
                    console.log('Facture masquée: date antérieure à la date de début');
                }
            }
            
            if (endDate) {
                const endDateObj = new Date(endDate);
                if (invoiceDate > endDateObj) {
                    showRow = false;
                    console.log('Facture masquée: date postérieure à la date de fin');
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Facture visible:', cellDate);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de factures visibles:', visibleCount);
        
        // Afficher un message si aucun résultat
        showFilterMessage(visibleCount);
    }
    
    // Fonction pour effacer le filtre des factures
    function clearDateFilter() {
        document.getElementById('startDate').value = '';
        document.getElementById('endDate').value = '';
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre effacé, toutes les factures sont visibles');
        }
        
        // Masquer le message de filtre
        hideFilterMessage();
    }
    
    // Fonction pour parser la date française (dd/mm/yyyy)
    function parseDate(dateString) {
        const parts = dateString.split(' ');
        const datePart = parts[0]; // "dd/mm/yyyy"
        const [day, month, year] = datePart.split('/');
        return new Date(year, month - 1, day);
    }
    
    // Fonction pour afficher un message de filtre
    function showFilterMessage(visibleCount) {
        // Supprimer l'ancien message s'il existe
        hideFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container');
        const table = mainContent.querySelector('.table-responsive');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message');
            return;
        }
        
        if (visibleCount === 0) {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'filterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Aucune facture trouvée pour la période sélectionnée.';
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucune facture trouvée');
        } else {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'filterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} facture(s) trouvée(s) pour la période sélectionnée.`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} factures trouvées`);
        }
    }
    
    // Fonction pour masquer le message de filtre
    function hideFilterMessage() {
        const messageDiv = document.getElementById('filterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }
    
    // Fonction pour initialiser les dates par défaut
    function initializeDateFilter() {
        const today = new Date();
        const thirtyDaysAgo = new Date(today);
        thirtyDaysAgo.setDate(today.getDate() - 30);
        
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        
        if (startDateInput && endDateInput) {
            if (startDateInput.dataset.noAuto === 'true' || endDateInput.dataset.noAuto === 'true') {
                console.log('Filtre de date: auto-initialisation ignorée (noAuto)');
                return;
            }
            endDateInput.value = today.toISOString().split('T')[0];
            startDateInput.value = thirtyDaysAgo.toISOString().split('T')[0];
            console.log('Filtre de date initialisé avec les 30 derniers jours');
        }
    }

    // Fonction pour rechercher des clients par nom ou téléphone
    function searchClients() {
        const searchTerm = document.getElementById('clientSearchInput').value.toLowerCase().trim();
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.vb-table tbody') || mainContent.querySelector('.client-table tbody');
        
        if (!table) {
            console.log('Tableau des clients non trouvé');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Recherche de clients...');
        console.log('Terme de recherche:', searchTerm);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const nameCell = row.querySelector('td:first-child'); // Première colonne (Nom)
            const phoneCell = row.querySelector('td:last-child'); // Dernière colonne (Téléphone)
            
            if (!nameCell || !phoneCell) {
                console.log('Cellules non trouvées pour la ligne', index);
                return;
            }
            
            const clientName = nameCell.textContent.toLowerCase().trim();
            const clientPhone = phoneCell.textContent.toLowerCase().trim();
            
            console.log('Client:', clientName, 'Téléphone:', clientPhone);
            
            let showRow = false;
            
            if (searchTerm === '') {
                showRow = true; // Afficher tous si pas de recherche
            } else {
                // Rechercher dans le nom ou le téléphone
                if (clientName.includes(searchTerm) || clientPhone.includes(searchTerm)) {
                    showRow = true;
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Client visible:', clientName);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de clients visibles:', visibleCount);
        
        // Mettre à jour le compteur
        updateClientCount();
        
        // Afficher un message si aucun résultat
        showClientFilterMessage(visibleCount, searchTerm);
    }
    
    // Fonction pour effacer le filtre des clients
    function clearClientFilter() {
        const searchInput = document.getElementById('clientSearchInput');
        if (searchInput) {
            searchInput.value = '';
        }
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.vb-table tbody') || mainContent.querySelector('.client-table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre des clients effacé, tous les clients sont visibles');
        }
        
        // Mettre à jour le compteur
        updateClientCount();
        
        // Masquer le message de filtre
        hideClientFilterMessage();
    }
    
    // Fonction pour mettre à jour le compteur de clients
    function updateClientCount() {
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.vb-table tbody') || mainContent.querySelector('.client-table tbody');
        const countElement = mainContent.querySelector('#clientCount');
        
        if (table && countElement) {
            const visibleRows = table.querySelectorAll('tr[style=""], tr:not([style])');
            const totalRows = table.querySelectorAll('tr');
            
            let visibleCount = 0;
            visibleRows.forEach(row => {
                if (row.style.display !== 'none') {
                    visibleCount++;
                }
            });
            
            countElement.textContent = `${visibleCount} client(s) affiché(s) sur ${totalRows.length} total`;
            console.log(`Compteur mis à jour: ${visibleCount}/${totalRows.length} clients`);
        }
    }
    
    // Fonction pour afficher un message de filtre des clients
    function showClientFilterMessage(visibleCount, searchTerm) {
        // Supprimer l'ancien message s'il existe
        hideClientFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container1');
        const table = mainContent.querySelector('.table-container');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message des clients');
            return;
        }
        
        if (visibleCount === 0 && searchTerm !== '') {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'clientFilterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> Aucun client trouvé pour "${searchTerm}".`;
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucun client trouvé');
        } else if (visibleCount > 0 && searchTerm !== '') {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'clientFilterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} client(s) trouvé(s) pour "${searchTerm}".`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} clients trouvés`);
        }
    }
    
    // Fonction pour masquer le message de filtre des clients
    function hideClientFilterMessage() {
        const messageDiv = document.getElementById('clientFilterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }
    
    // Fonction pour imprimer le tableau des clients
    function printClientsTable() {
        console.log('Fonction printClientsTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.vb-table') || mainContent.querySelector('.client-table') || mainContent.querySelector('table');
        
        console.log('Tableau des clients trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de clients à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Clients</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
                    }
                    h1 { 
                        text-align: center; 
                        color: #1976d2; 
                        margin-bottom: 30px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px; 
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 12px; 
                        text-align: left; 
                    }
                    th { 
                        background-color: #1976d2; 
                        color: white; 
                        font-weight: bold; 
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }
                    tr:nth-child(even) { 
                        background-color: #f9f9f9; 
                    }
                    .print-info {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #666;
                        font-size: 14px;
                    }
                    @media print {
                        body { margin: 0; }
                        .print-info { display: none; }
                    }
                </style>
            </head>
            <body>
                <h1>Liste des Clients</h1>
                <div class="print-info">
                    Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                </div>
                ${tableClone.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Fonction pour exporter les clients en Excel
    function exportClientsToExcel() {
        console.log('Fonction exportClientsToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.vb-table') || mainContent.querySelector('.client-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de clients trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Nom', 'Téléphone']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 2) {
                const name = cells[0].textContent.trim();
                const phone = cells[1].textContent.trim();
                data.push([name, phone]);
            }
        });
        
        if (data.length <= 1) {
            alert('Aucune donnée à exporter');
            return;
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 30 }, // Nom
            { wch: 20 }  // Téléphone
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Clients');
        
        // Télécharger le fichier
        const fileName = 'clients_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel des clients terminé');
    }

    // Fonction pour exporter les débiteurs en Excel
    function exportDebtorsToExcel() {
        console.log('Fonction exportDebtorsToExcel appelée');
        
        // Chercher le tableau des débiteurs dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('#debtorsTable') || mainContent.querySelector('.table');
        
        if (!table) {
            alert('Aucun tableau de débiteurs trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Client', 'Téléphone', 'Nbr factures', 'Total facturé', 'Total versé', 'Total dû', 'Statut']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 7) {
                const clientCell = cells[0];
                const clientName = clientCell.querySelector('strong') ? clientCell.querySelector('strong').textContent.trim() : '';
                const phone = clientCell.querySelector('small') ? clientCell.querySelector('small').textContent.trim() : '';
                
                const invoiceCount = cells[2].textContent.trim();
                const totalInvoiced = cells[3].textContent.trim();
                const totalPaid = cells[4].textContent.trim();
                const totalDue = cells[5].textContent.trim();
                const status = cells[6].textContent.trim();
                
                data.push([clientName, phone, invoiceCount, totalInvoiced, totalPaid, totalDue, status]);
            }
        });
        
        if (data.length <= 1) {
            alert('Aucune donnée à exporter');
            return;
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 25 }, // Client
            { wch: 15 }, // Téléphone
            { wch: 12 }, // Nbr factures
            { wch: 15 }, // Total facturé
            { wch: 15 }, // Total versé
            { wch: 15 }, // Total dû
            { wch: 12 }  // Statut
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Débiteurs');
        
        // Télécharger le fichier
        const fileName = 'debiteurs_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel des débiteurs terminé');
    }

    // Fonction pour appliquer le filtre par date des bilans
    function applyBilanDateFilter() {
        const startDate = document.getElementById('bilanStartDate').value;
        const endDate = document.getElementById('bilanEndDate').value;
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (!table) {
            console.log('Tableau des bilans non trouvé');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Filtrage des bilans...');
        console.log('Date de début:', startDate);
        console.log('Date de fin:', endDate);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const dateCell = row.querySelector('td:first-child'); // Première colonne (Date)
            if (!dateCell) {
                console.log('Pas de cellule de date trouvée pour la ligne', index);
                return;
            }
            
            const cellDate = dateCell.textContent.trim();
            console.log('Date du bilan:', cellDate);
            
            const bilanDate = parseDate(cellDate);
            console.log('Date parsée:', bilanDate);
            
            let showRow = true;
            
            if (startDate) {
                const startDateObj = new Date(startDate);
                if (bilanDate < startDateObj) {
                    showRow = false;
                    console.log('Bilan masqué: date antérieure à la date de début');
                }
            }
            
            if (endDate) {
                const endDateObj = new Date(endDate);
                if (bilanDate > endDateObj) {
                    showRow = false;
                    console.log('Bilan masqué: date postérieure à la date de fin');
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Bilan visible:', cellDate);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de bilans visibles:', visibleCount);
        
        // Afficher un message si aucun résultat
        showBilanFilterMessage(visibleCount);
    }
    
    // Fonction pour effacer le filtre des bilans
    function clearBilanDateFilter() {
        document.getElementById('bilanStartDate').value = '';
        document.getElementById('bilanEndDate').value = '';
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre des bilans effacé, tous les bilans sont visibles');
        }
        
        // Masquer le message de filtre
        hideBilanFilterMessage();
    }
    
    // Fonction pour afficher un message de filtre des bilans
    function showBilanFilterMessage(visibleCount) {
        // Supprimer l'ancien message s'il existe
        hideBilanFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container');
        const table = mainContent.querySelector('.table-responsive');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message des bilans');
            return;
        }
        
        if (visibleCount === 0) {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'bilanFilterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Aucun bilan trouvé pour la période sélectionnée.';
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucun bilan trouvé');
        } else {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'bilanFilterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} bilan(s) trouvé(s) pour la période sélectionnée.`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} bilans trouvés`);
        }
    }
    
    // Fonction pour masquer le message de filtre des bilans
    function hideBilanFilterMessage() {
        const messageDiv = document.getElementById('bilanFilterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }
    
    // Fonction pour appliquer le filtre du journal
    function applyJournalFilter() {
        const type = document.getElementById('journalType').value.toLowerCase().trim();
        const product = document.getElementById('journalProduct').value.toLowerCase().trim();
        const startDate = document.getElementById('journalStartDate').value;
        const endDate = document.getElementById('journalEndDate').value;
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table tbody');
        
        if (!table) {
            console.log('Tableau du journal non trouvé');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Filtrage du journal...');
        console.log('Type:', type);
        console.log('Produit:', product);
        console.log('Date de début:', startDate);
        console.log('Date de fin:', endDate);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 3) {
                console.log('Pas assez de cellules pour la ligne', index);
                return;
            }
            
            const productCell = cells[0]; // Première colonne (Produit)
            const typeCell = cells[1]; // Deuxième colonne (Type)
            const dateCell = cells[3]; // Quatrième colonne (Date)
            
            const productName = productCell.textContent.toLowerCase().trim();
            const transactionType = typeCell.textContent.toLowerCase().trim();
            const cellDate = dateCell.textContent.trim();
            
            console.log('Transaction:', productName, type, cellDate);
            
            let showRow = true;
            
            // Filtre par type
            if (type && !transactionType.includes(type)) {
                showRow = false;
                console.log('Transaction masquée: type ne correspond pas');
            }
            
            // Filtre par produit
            if (product && !productName.includes(product)) {
                showRow = false;
                console.log('Transaction masquée: produit ne correspond pas');
            }
            
            // Filtre par date
            if (showRow && (startDate || endDate)) {
                const transactionDate = parseDate(cellDate);
                
                if (startDate) {
                    const startDateObj = new Date(startDate);
                    if (transactionDate < startDateObj) {
                        showRow = false;
                        console.log('Transaction masquée: date antérieure à la date de début');
                    }
                }
                
                if (endDate) {
                    const endDateObj = new Date(endDate);
                    if (transactionDate > endDateObj) {
                        showRow = false;
                        console.log('Transaction masquée: date postérieure à la date de fin');
                    }
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
                console.log('Transaction visible:', productName, transactionType);
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de transactions visibles:', visibleCount);
        
        // Afficher un message si aucun résultat
        showJournalFilterMessage(visibleCount);
    }
    
    // Fonction pour effacer le filtre du journal
    function clearJournalFilter() {
        document.getElementById('journalType').value = '';
        document.getElementById('journalProduct').value = '';
        document.getElementById('journalStartDate').value = '';
        document.getElementById('journalEndDate').value = '';
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Filtre du journal effacé, toutes les transactions sont visibles');
        }
        
        // Masquer le message de filtre
        hideJournalFilterMessage();
    }
    
    // Fonction pour afficher un message de filtre du journal
    function showJournalFilterMessage(visibleCount) {
        // Supprimer l'ancien message s'il existe
        hideJournalFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container1');
        const table = mainContent.querySelector('.custom-table');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message du journal');
            return;
        }
        
        if (visibleCount === 0) {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'journalFilterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Aucune transaction trouvée pour les critères sélectionnés.';
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucune transaction trouvée');
        } else {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'journalFilterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} transaction(s) trouvée(s) pour les critères sélectionnés.`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} transactions trouvées`);
        }
    }
    
    // Fonction pour masquer le message de filtre du journal
    function hideJournalFilterMessage() {
        const messageDiv = document.getElementById('journalFilterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }

    // Fonction pour imprimer le tableau des bilans
    function printBilansTable() {
        console.log('Fonction printBilansTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        console.log('Tableau des bilans trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de bilans à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Bilan des Encaissements</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
                    }
                    h1 { 
                        text-align: center; 
                        color: #1976d2; 
                        margin-bottom: 30px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px; 
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 12px; 
                        text-align: left; 
                    }
                    th { 
                        background-color: #1976d2; 
                        color: white; 
                        font-weight: bold; 
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }
                    tr:nth-child(even) { 
                        background-color: #f9f9f9; 
                    }
                    .print-info {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #666;
                        font-size: 14px;
                    }
                    @media print {
                        body { margin: 0; }
                        .print-info { display: none; }
                    }
                </style>
            </head>
            <body>
                <h1>Bilan des Encaissements</h1>
                <div class="print-info">
                    Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                </div>
                ${tableClone.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Fonction pour exporter les bilans en PDF
    function exportBilansToPDF() {
        console.log('Fonction exportBilansToPDF appelée');
        
        // Initialiser jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // En-tête du document
        doc.setFontSize(20);
        doc.setFont(undefined, 'bold');
        doc.text('Bilan des Encaissements', 14, 22);
        
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
        
        // Préparer les données du tableau
        const tableData = [];
        const tableColumns = ['Date', 'Montant', 'Utilisateur'];
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de bilans trouvé pour l\'export PDF');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        console.log('Nombre de lignes pour PDF:', rows.length);
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 3) {
                const date = cells[0].textContent.trim();
                const montant = cells[1].textContent.trim();
                const utilisateur = cells[2].textContent.trim();
                
                tableData.push([date, montant, utilisateur]);
            }
        });
        
        if (tableData.length === 0) {
            alert('Aucune donnée trouvée pour l\'export PDF');
            return;
        }
        
        // Générer le tableau PDF
        doc.autoTable({
            head: [tableColumns],
            body: tableData,
            startY: 40,
            styles: {
                fontSize: 9,
                cellPadding: 3
            },
            headStyles: {
                fillColor: [25, 118, 210],
                textColor: 255,
                fontStyle: 'bold'
            },
            alternateRowStyles: {
                fillColor: [245, 245, 245]
            },
            columnStyles: {
                0: { cellWidth: 50 }, // Date
                1: { cellWidth: 60 }, // Montant
                2: { cellWidth: 50 }  // Utilisateur
            }
        });
        
        // Pied de page
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(8);
            doc.text('Page ' + i + ' sur ' + pageCount, 
                doc.internal.pageSize.width - 40, 
                doc.internal.pageSize.height - 10);
        }
        
        // Télécharger le PDF
        doc.save('bilan_encaissements_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
    }
    
    // Fonction pour exporter les bilans en Excel
    function exportBilansToExcel() {
        console.log('Fonction exportBilansToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de bilans trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Date', 'Montant', 'Utilisateur']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 3) {
                const date = cells[0].textContent.trim();
                const montant = cells[1].textContent.trim();
                const utilisateur = cells[2].textContent.trim();
                data.push([date, montant, utilisateur]);
            }
        });
        
        if (data.length <= 1) {
            alert('Aucune donnée à exporter');
            return;
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 15 }, // Date
            { wch: 20 }, // Montant
            { wch: 25 }  // Utilisateur
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Bilans');
        
        // Télécharger le fichier
        const fileName = 'bilan_encaissements_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel des bilans terminé');
    }
    
    // Fonction pour afficher les détails d'un bilan
    window.showBilanDetails = function(bilanId) {
        const modal = document.getElementById('bilanDetailsModal');
        const content = document.getElementById('bilanDetailsContent');
        
        if (!modal) {
            console.error('Modal bilanDetailsModal non trouvé');
            return;
        }
        
        modal.style.display = 'flex';
        content.innerHTML = '<p>Chargement des détails...</p>';
        
        fetch(`/bilans/${bilanId}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let html = `
                        <div style="margin-bottom: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 6px;">
                            <h3 style="margin-top: 0;">Bilan du ${data.bilan.date}</h3>
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                                <p style="margin: 5px 0;"><strong>Montant total:</strong> ${formatBilanNumber(data.bilan.montant_total)} F</p>
                                <p style="margin: 5px 0;"><strong>Créé par:</strong> ${data.bilan.user_name}</p>
                                <p style="margin: 5px 0;"><strong>Total factures:</strong> ${formatBilanNumber(data.total_factures)} F</p>
                                <p style="margin: 5px 0;"><strong>Total règlements:</strong> ${formatBilanNumber(data.total_reglements)} F</p>
                            </div>
                        </div>
                        
                        <h4 style="margin-top: 20px; margin-bottom: 15px;">Détail des entrées d'argent:</h4>
                        <div style="overflow-x: auto;">
                            <table class="table table-striped table-bordered" style="width: 100%; border-collapse: collapse;">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Type</th>
                                        <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Libellé</th>
                                        <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Client</th>
                                        <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Montant</th>
                                        <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Date/Heure</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    // Calculer le total des sommes encaissées
                    let totalEncaissements = 0;
                    
                    if (data.entrees.length === 0) {
                        html += `
                            <tr>
                                <td colspan="5" style="padding: 20px; text-align: center; color: #666;">
                                    Aucune entrée d'argent enregistrée pour ce jour.
                                </td>
                            </tr>
                        `;
                    } else {
                        data.entrees.forEach(entree => {
                            const typeLabel = entree.type === 'facture' ? 'Facture' : 'Règlement crédit';
                            const typeColor = entree.type === 'facture' ? '#28a745' : '#007bff';
                            
                            // Ajouter le montant au total
                            totalEncaissements += parseFloat(entree.montant) || 0;
                            
                            html += `
                                <tr>
                                    <td style="padding: 8px; border: 1px solid #ddd;">
                                        <span style="background-color: ${typeColor}; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                                            ${typeLabel}
                                        </span>
                                    </td>
                                    <td style="padding: 8px; border: 1px solid #ddd;">${entree.libelle}</td>
                                    <td style="padding: 8px; border: 1px solid #ddd;">${entree.client}</td>
                                    <td style="padding: 8px; border: 1px solid #ddd; text-align: right; font-weight: bold;">
                                        ${formatBilanNumber(entree.montant)} F
                                    </td>
                                    <td style="padding: 8px; border: 1px solid #ddd;">${entree.date}</td>
                                </tr>
                            `;
                        });
                        
                        // Ajouter la ligne de total à la fin
                        html += `
                            <tr style="background-color: #f8f9fa; font-weight: bold; border-top: 3px solid #dee2e6;">
                                <td colspan="3" style="padding: 15px; text-align: right; font-size: 15px; letter-spacing: 0.5px; color: #495057;">
                                    <i class="fas fa-calculator" style="margin-right: 8px; color: #6c757d;"></i>TOTAL GENERAL
                                </td>
                                <td style="padding: 15px; text-align: right; font-size: 18px; font-weight: 700; color: #212529;">
                                    ${formatBilanNumber(totalEncaissements)} F
                                </td>
                                <td style="padding: 15px;"></td>
                            </tr>
                        `;
                    }
                    
                    html += `
                                </tbody>
                            </table>
                        </div>
                    `;
                    
                    content.innerHTML = html;
                } else {
                    content.innerHTML = '<p style="color: red;">Erreur lors du chargement des détails.</p>';
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                content.innerHTML = '<p style="color: red;">Erreur lors du chargement des détails: ' + error.message + '</p>';
            });
    };
    
    // Fonction pour fermer le modal des détails du bilan
    window.closeBilanDetailsModal = function() {
        const modal = document.getElementById('bilanDetailsModal');
        if (modal) {
            modal.style.display = 'none';
        }
    };
    
    // Fonction pour imprimer les détails du bilan
    window.printBilanDetails = function() {
        const modal = document.getElementById('bilanDetailsModal');
        const content = document.getElementById('bilanDetailsContent');
        
        if (!modal || !content) {
            console.error('Modal ou contenu non trouvé pour l\'impression');
            return;
        }
        
        // Créer une fenêtre d'impression
        const printWindow = window.open('', '_blank');
        
        // Récupérer le contenu du modal
        const modalContent = content.innerHTML;
        
        // Créer le HTML pour l'impression
        const printHTML = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Détails du Bilan - Impression</title>
                <style>
                    @media print {
                        @page {
                            margin: 1cm;
                        }
                        body {
                            margin: 0;
                            padding: 20px;
                            font-family: Arial, sans-serif;
                            font-size: 12px;
                        }
                        .print-header {
                            text-align: center;
                            margin-bottom: 20px;
                            border-bottom: 2px solid #000;
                            padding-bottom: 10px;
                        }
                        .print-header h2 {
                            margin: 0;
                            font-size: 18px;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-top: 15px;
                        }
                        th, td {
                            border: 1px solid #000;
                            padding: 8px;
                            text-align: left;
                        }
                        th {
                            background-color: #f0f0f0;
                            font-weight: bold;
                        }
                        .summary-box {
                            background-color: #f8f9fa;
                            padding: 15px;
                            border-radius: 6px;
                            margin-bottom: 20px;
                        }
                        .summary-box h3 {
                            margin-top: 0;
                            font-size: 16px;
                        }
                        .summary-grid {
                            display: grid;
                            grid-template-columns: repeat(2, 1fr);
                            gap: 10px;
                        }
                        .no-print {
                            display: none;
                        }
                    }
                    body {
                        font-family: Arial, sans-serif;
                        font-size: 12px;
                        padding: 20px;
                    }
                    .print-header {
                        text-align: center;
                        margin-bottom: 20px;
                        border-bottom: 2px solid #000;
                        padding-bottom: 10px;
                    }
                    .print-header h2 {
                        margin: 0;
                        font-size: 18px;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 15px;
                    }
                    th, td {
                        border: 1px solid #000;
                        padding: 8px;
                        text-align: left;
                    }
                    th {
                        background-color: #f0f0f0;
                        font-weight: bold;
                    }
                    .summary-box {
                        background-color: #f8f9fa;
                        padding: 15px;
                        border-radius: 6px;
                        margin-bottom: 20px;
                    }
                    .summary-box h3 {
                        margin-top: 0;
                        font-size: 16px;
                    }
                    .summary-grid {
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 10px;
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h2>Détails du Bilan</h2>
                </div>
                ${modalContent}
            </body>
            </html>
        `;
        
        printWindow.document.write(printHTML);
        printWindow.document.close();
        
        // Attendre que le contenu soit chargé avant d'imprimer
        printWindow.onload = function() {
            setTimeout(() => {
                printWindow.print();
            }, 250);
        };
    };
    
    // Fonction utilitaire pour formater les nombres
    function formatBilanNumber(num) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(num);
    }
    
    // Initialiser les event listeners pour les détails de bilan
    function initializeBilanDetails() {
        console.log('🔧 Initialisation des détails de bilan...');
        // Attacher les event listeners aux lignes du tableau
        const bilanRows = document.querySelectorAll('.bilan-row');
        console.log(`📊 ${bilanRows.length} ligne(s) de bilan trouvée(s)`);
        bilanRows.forEach(row => {
            const bilanId = row.getAttribute('data-bilan-id');
            if (bilanId) {
                // Retirer l'ancien onclick et utiliser addEventListener
                row.removeAttribute('onclick');
                row.addEventListener('click', function() {
                    console.log('🖱️ Clic sur la ligne de bilan:', bilanId);
                    if (typeof window.showBilanDetails === 'function') {
                        window.showBilanDetails(bilanId);
                    } else {
                        console.error('❌ showBilanDetails n\'est pas définie');
                    }
                });
            }
        });
        
        // Initialiser le modal s'il n'existe pas encore
        let modal = document.getElementById('bilanDetailsModal');
        if (!modal) {
            // Créer le modal
            const mainContent = document.getElementById('main-content');
            if (mainContent) {
                const modalHTML = `
                    <div id="bilanDetailsModal" style="display: none; position: fixed; top: 70px; left: 0; width: 100%; height: calc(100% - 70px); background: rgba(0,0,0,0.5); z-index: 10000; overflow-y: auto; align-items: center; justify-content: center; padding: 20px;">
                        <div style="background: white; max-width: 900px; width: 100%; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); margin: auto;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px;">
                                <h2 style="margin: 0;">Détails du Bilan</h2>
                                <div style="display: flex; gap: 10px;">
                                    <button onclick="window.printBilanDetails()" style="background: #007bff; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 14px; display: flex; align-items: center; gap: 5px;">
                                        <i class="fas fa-print"></i> Imprimer
                                    </button>
                                    <button onclick="window.closeBilanDetailsModal()" style="background: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 16px;">&times; Fermer</button>
                                </div>
                            </div>
                            <div id="bilanDetailsContent">
                                <p>Chargement...</p>
                            </div>
                        </div>
                    </div>
                `;
                mainContent.insertAdjacentHTML('beforeend', modalHTML);
            }
        }
        
        // Fermer le modal en cliquant en dehors
        modal = document.getElementById('bilanDetailsModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    window.closeBilanDetailsModal();
                }
            });
        }
    }
    
    // Listener global pour la touche Escape (une seule fois)
    if (!window.bilanEscapeListenerAdded) {
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('bilanDetailsModal');
                if (modal && modal.style.display !== 'none') {
                    window.closeBilanDetailsModal();
                }
            }
        });
        window.bilanEscapeListenerAdded = true;
    }
    
    // Fonction pour imprimer le tableau du journal
    function printJournalTable() {
        console.log('Fonction printJournalTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table') || mainContent.querySelector('table');
        
        console.log('Tableau du journal trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau du journal à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        const tableClone = table.cloneNode(true);
        
        // Vérifier que le tableau a du contenu
        const rows = tableClone.querySelectorAll('tbody tr');
        console.log('Nombre de lignes trouvées:', rows.length);
        
        if (rows.length === 0) {
            alert('Le tableau ne contient aucune donnée à imprimer');
            printWindow.close();
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Journal des Transactions</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
                    }
                    h1 { 
                        text-align: center; 
                        color: #1976d2; 
                        margin-bottom: 30px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px; 
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 12px; 
                        text-align: left; 
                    }
                    th { 
                        background-color: #1976d2; 
                        color: white; 
                        font-weight: bold; 
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }
                    tr:nth-child(even) { 
                        background-color: #f9f9f9; 
                    }
                    .print-info {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #666;
                        font-size: 14px;
                    }
                    @media print {
                        body { margin: 0; }
                        .print-info { display: none; }
                    }
                </style>
            </head>
            <body>
                <h1>Journal des Transactions</h1>
                <div class="print-info">
                    Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                </div>
                ${tableClone.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Fonction pour exporter le journal en PDF
    function exportJournalToPDF() {
        console.log('Fonction exportJournalToPDF appelée');
        
        // Initialiser jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // En-tête du document
        doc.setFontSize(20);
        doc.setFont(undefined, 'bold');
        doc.text('Journal des Transactions', 14, 22);
        
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
        
        // Préparer les données du tableau
        const tableData = [];
        const tableColumns = ['Produit', 'Type', 'Quantité', 'Date', 'Utilisateur'];
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau du journal trouvé pour l\'export PDF');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        console.log('Nombre de lignes pour PDF:', rows.length);
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 4) {
                const produit = cells[0].textContent.trim();
                const type = cells[1].textContent.trim();
                const quantite = cells[2].textContent.trim();
                const date = cells[3].textContent.trim();
                const utilisateur = cells.length > 4 ? cells[4].textContent.trim() : '';
                
                tableData.push([produit, type, quantite, date, utilisateur]);
            }
        });
        
        if (tableData.length === 0) {
            alert('Aucune donnée trouvée pour l\'export PDF');
            return;
        }
        
        // Générer le tableau PDF
        doc.autoTable({
            head: [tableColumns],
            body: tableData,
            startY: 40,
            styles: {
                fontSize: 8,
                cellPadding: 2
            },
            headStyles: {
                fillColor: [25, 118, 210],
                textColor: 255,
                fontStyle: 'bold'
            },
            alternateRowStyles: {
                fillColor: [245, 245, 245]
            },
            columnStyles: {
                0: { cellWidth: 40 }, // Produit
                1: { cellWidth: 20 }, // Type
                2: { cellWidth: 20 }, // Quantité
                3: { cellWidth: 30 }, // Date
                4: { cellWidth: 30 }  // Utilisateur
            }
        });
        
        // Pied de page
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(8);
            doc.text('Page ' + i + ' sur ' + pageCount, 
                doc.internal.pageSize.width - 40, 
                doc.internal.pageSize.height - 10);
        }
        
        // Télécharger le PDF
        doc.save('journal_transactions_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
    }
    
    // Fonction pour exporter le journal en Excel
    function exportJournalToExcel() {
        console.log('Fonction exportJournalToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.custom-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau du journal trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        const rows = table.querySelectorAll('tbody tr');
        const data = [];
        
        // En-têtes
        data.push(['Produit', 'Type', 'Quantité', 'Date', 'Utilisateur']);
        
        // Données
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 4) {
                const produit = cells[0].textContent.trim();
                const type = cells[1].textContent.trim();
                const quantite = cells[2].textContent.trim();
                const date = cells[3].textContent.trim();
                const utilisateur = cells.length > 4 ? cells[4].textContent.trim() : '';
                data.push([produit, type, quantite, date, utilisateur]);
            }
        });
        
        if (data.length <= 1) {
            alert('Aucune donnée à exporter');
            return;
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 30 }, // Produit
            { wch: 15 }, // Type
            { wch: 15 }, // Quantité
            { wch: 20 }, // Date
            { wch: 25 }  // Utilisateur
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Journal');
        
        // Télécharger le fichier
        const fileName = 'journal_transactions_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel du journal terminé');
    }

    // Fonction d'export PDF pour le stock
    function exportStockToPDF() {
        console.log('Fonction exportStockToPDF appelée');
        
        // Initialiser jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // En-tête du document
        doc.setFontSize(20);
        doc.setFont(undefined, 'bold');
        doc.text('Liste des Produits - Stock', 14, 22);
        
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text('Généré le ' + new Date().toLocaleDateString('fr-FR'), 14, 30);
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de stock trouvé pour l\'export PDF');
            return;
        }
        
        // Préparer les données du tableau
        let tableData = [];
        let tableColumns = ['Nom', 'Référence', 'Catégorie', 'Quantité', 'Prix'];
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour stock PDF, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour stock PDF:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
            
            // Convertir les données DataTables en format pour PDF avec nettoyage du texte
            allData.forEach(row => {
                const rowData = [];
                row.forEach(cell => {
                    let cellContent = '';
                    if (typeof cell === 'string') {
                        cellContent = cell;
                    } else if (cell && cell.textContent) {
                        cellContent = cell.textContent;
                    } else if (cell && cell.innerHTML) {
                        // Créer un élément temporaire pour extraire le texte
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = cell.innerHTML;
                        cellContent = tempDiv.textContent || tempDiv.innerText || '';
                    }
                    // Nettoyer les espaces multiples et les retours à la ligne
                    cellContent = cellContent.replace(/\s+/g, ' ').trim();
                    rowData.push(cellContent);
                });
                tableData.push(rowData);
            });
        } else {
            console.log('DataTables non détecté pour stock PDF, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour stock PDF:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            tableColumns = Array.from(headerCells).map(th => th.textContent.trim());
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    tableData.push([name, reference, category, quantity, price]);
                }
            });
            
            if (tableData.length === 0) {
                alert('Aucune donnée trouvée pour l\'export PDF');
                return;
            }
        }
        
        // Générer le tableau PDF
        doc.autoTable({
            head: [tableColumns],
            body: tableData,
            startY: 40,
            styles: {
                fontSize: 9,
                cellPadding: 3
            },
            headStyles: {
                fillColor: [25, 118, 210],
                textColor: 255,
                fontStyle: 'bold'
            },
            alternateRowStyles: {
                fillColor: [245, 245, 245]
            },
            columnStyles: {
                0: { cellWidth: 40 }, // Nom
                1: { cellWidth: 30 }, // Référence
                2: { cellWidth: 35 }, // Catégorie
                3: { cellWidth: 25 }, // Quantité
                4: { cellWidth: 30 }  // Prix
            }
        });
        
        // Pied de page
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(8);
            doc.text('Page ' + i + ' sur ' + pageCount, 
                doc.internal.pageSize.width - 40, 
                doc.internal.pageSize.height - 10);
        }
        
        // Télécharger le PDF
        doc.save('stock_produits_' + new Date().toLocaleDateString('fr-FR') + '.pdf');
    }
    
    // Fonction d'impression pour le stock
    function printStockTable() {
        console.log('Fonction printStockTable appelée');
        
        // Créer une version imprimable
        const printWindow = window.open('', '_blank');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        console.log('Tableau de stock trouvé:', table);
        
        if (!table) {
            alert('Aucun tableau de stock à imprimer trouvé');
            printWindow.close();
            return;
        }
        
        // Vérifier si DataTables est initialisé sur ce tableau
        let tableHTML = '';
        
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour stock, récupération de toutes les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages)
            const allData = dataTable.data().toArray();
            const tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour stock:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée trouvée pour l\'impression');
                printWindow.close();
                return;
            }
            
            // Créer le HTML du tableau avec toutes les données
            tableHTML = createTableHTMLFromData(allData, tableColumns);
        } else {
            console.log('DataTables non détecté pour stock, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const tableClone = table.cloneNode(true);
            
            // Supprimer les boutons d'action pour l'impression
            const actionCells = tableClone.querySelectorAll('td:last-child');
            actionCells.forEach(cell => {
                if (cell.querySelector('.btn-warning, .btn-danger, .btn-primary')) {
                    cell.innerHTML = '-';
                }
            });

            // Vérifier que le tableau a du contenu
            const rows = tableClone.querySelectorAll('tbody tr');
            console.log('Nombre de lignes trouvées pour stock:', rows.length);
            
            if (rows.length === 0) {
                alert('Le tableau ne contient aucune donnée à imprimer');
                printWindow.close();
                return;
            }
            
            tableHTML = tableClone.outerHTML;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Liste des Produits - Stock</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px; 
                        color: #333;
                    }
                    h1 { 
                        text-align: center; 
                        color: #1976d2; 
                        margin-bottom: 30px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px; 
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    }
                    th, td { 
                        border: 1px solid #ddd; 
                        padding: 12px; 
                        text-align: left; 
                    }
                    th { 
                        background-color: #1976d2; 
                        color: white; 
                        font-weight: bold; 
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }
                    tr:nth-child(even) { 
                        background-color: #f9f9f9; 
                    }
                    tr:hover { 
                        background-color: #e3f2fd; 
                    }
                    .low-stock { 
                        background-color: #ffebee !important; 
                        color: #c62828 !important; 
                    }
                    .category-name { 
                        font-weight: bold; 
                        padding: 4px 8px; 
                        border-radius: 4px; 
                        font-size: 12px; 
                    }
                    .print-info {
                        text-align: center;
                        margin-bottom: 20px;
                        color: #666;
                        font-size: 14px;
                    }
                    @media print {
                        body { margin: 0; }
                        .print-info { display: none; }
                    }
                </style>
            </head>
            <body>
                <h1>Liste des Produits - Stock</h1>
                <div class="print-info">
                    Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
                </div>
                ${tableHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Fonction d'export Excel pour le stock
    function exportStockToExcel() {
        console.log('Fonction exportStockToExcel appelée');
        
        // Chercher le tableau dans le main-content
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.products-table') || mainContent.querySelector('table');
        
        if (!table) {
            alert('Aucun tableau de stock trouvé pour l\'export');
            return;
        }
        
        // Récupérer les données du tableau
        let data = [];
        
        // Vérifier si DataTables est initialisé pour récupérer TOUTES les données
        if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
            console.log('DataTables détecté pour stock Excel, récupération de TOUTES les données');
            const dataTable = $(table).DataTable();
            
            // Récupérer toutes les données (toutes les pages) via l'API DataTables
            const allData = dataTable.data().toArray();
            const tableColumns = dataTable.columns().header().toArray().map(th => th.textContent.trim());
            
            console.log('Données récupérées pour stock Excel:', allData.length, 'lignes');
            
            if (allData.length === 0) {
                alert('Aucune donnée à exporter');
                return;
            }
            
            // En-têtes
            data.push(tableColumns);
            
            // Données
            allData.forEach(row => {
                const rowData = [];
                row.forEach(cell => {
                    let cellContent = '';
                    if (typeof cell === 'string') {
                        cellContent = cell;
                    } else if (cell && cell.textContent) {
                        cellContent = cell.textContent;
                    } else if (cell && cell.innerHTML) {
                        // Créer un élément temporaire pour extraire le texte
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = cell.innerHTML;
                        cellContent = tempDiv.textContent || tempDiv.innerText || '';
                    }
                    // Nettoyer les espaces multiples et les retours à la ligne
                    cellContent = cellContent.replace(/\s+/g, ' ').trim();
                    rowData.push(cellContent);
                });
                data.push(rowData);
            });
        } else {
            console.log('DataTables non détecté pour stock Excel, utilisation du DOM');
            // Fallback: utiliser le DOM normal
            const rows = table.querySelectorAll('tbody tr');
            console.log('Nombre de lignes pour stock Excel:', rows.length);
            
            // Récupérer les en-têtes
            const headerCells = table.querySelectorAll('thead th');
            const tableColumns = Array.from(headerCells).map(th => th.textContent.trim());
            
            // En-têtes
            data.push(tableColumns);
            
            // Données
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 5) {
                    // Extraire le texte de chaque cellule en ignorant les éléments HTML
                    const name = cells[0].textContent.replace(/\s+/g, ' ').trim();
                    const reference = cells[1].textContent.replace(/\s+/g, ' ').trim();
                    const category = cells[2].textContent.replace(/\s+/g, ' ').trim();
                    const quantity = cells[3].textContent.replace(/\s+/g, ' ').trim();
                    const price = cells[4].textContent.replace(/\s+/g, ' ').trim();
                    
                    data.push([name, reference, category, quantity, price]);
                }
            });
            
            if (data.length <= 1) {
                alert('Aucune donnée à exporter');
                return;
            }
        }
        
        // Créer le fichier Excel
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        // Ajuster la largeur des colonnes
        ws['!cols'] = [
            { wch: 30 }, // Nom
            { wch: 20 }, // Référence
            { wch: 25 }, // Catégorie
            { wch: 15 }, // Quantité
            { wch: 20 }  // Prix
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Stock');
        
        // Télécharger le fichier
        const fileName = 'stock_produits_' + new Date().toISOString().split('T')[0] + '.xlsx';
        XLSX.writeFile(wb, fileName);
        
        console.log('Export Excel du stock terminé');
    }

    // Fonction pour appliquer tous les filtres (client + dates) pour les factures
    function applyFilters() {
        const clientFilter = document.getElementById('clientFilter');
        const startDate = document.getElementById('startDate');
        const endDate = document.getElementById('endDate');
        
        if (!clientFilter || !startDate || !endDate) {
            console.log('Éléments de filtre non trouvés');
            return;
        }
        
        const clientValue = clientFilter.value.toLowerCase();
        const startDateValue = startDate.value;
        const endDateValue = endDate.value;
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (!table) {
            console.log('Tableau des factures non trouvé');
            return;
        }
        
        const rows = table.querySelectorAll('tr');
        let visibleCount = 0;
        
        console.log('Application des filtres...');
        console.log('Client:', clientValue);
        console.log('Date début:', startDateValue);
        console.log('Date fin:', endDateValue);
        console.log('Nombre de lignes à traiter:', rows.length);
        
        rows.forEach((row, index) => {
            let showRow = true;
            
            // Filtre par client
            if (clientValue) {
                const clientCell = row.cells[1]; // La colonne client est à l'index 1
                if (clientCell) {
                    const clientText = clientCell.textContent.toLowerCase();
                    if (!clientText.includes(clientValue)) {
                        showRow = false;
                    }
                }
            }
            
            // Filtre par date
            if (showRow && (startDateValue || endDateValue)) {
                const dateCell = row.cells[5]; // La colonne date est à l'index 5
                if (dateCell) {
                    const dateText = dateCell.textContent;
                    const rowDate = new Date(dateText.split(' ')[0].split('/').reverse().join('-'));
                    
                    if (startDateValue) {
                        const start = new Date(startDateValue);
                        if (rowDate < start) {
                            showRow = false;
                        }
                    }
                    
                    if (endDateValue) {
                        const end = new Date(endDateValue);
                        if (rowDate > end) {
                            showRow = false;
                        }
                    }
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log('Nombre de factures visibles:', visibleCount);
        
        // Afficher un message si aucun résultat
        showFilterMessage(visibleCount);
    }

    // Fonction pour effacer tous les filtres des factures
    function clearFilters() {
        const clientFilter = document.getElementById('clientFilter');
        const startDate = document.getElementById('startDate');
        const endDate = document.getElementById('endDate');
        
        if (clientFilter) clientFilter.value = '';
        if (startDate) startDate.value = '';
        if (endDate) endDate.value = '';
        
        // Chercher le tableau dans le main-content (contenu chargé dynamiquement)
        const mainContent = document.getElementById('main-content');
        const table = mainContent.querySelector('.table tbody');
        
        if (table) {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                row.style.display = '';
            });
            console.log('Tous les filtres effacés, toutes les factures sont visibles');
        }
        
        // Masquer le message de filtre
        hideFilterMessage();
    }

    // Fonction pour afficher un message de filtre des factures
    function showFilterMessage(visibleCount) {
        // Supprimer l'ancien message s'il existe
        hideFilterMessage();
        
        // Chercher le conteneur dans le main-content
        const mainContent = document.getElementById('main-content');
        const container = mainContent.querySelector('.container');
        const table = mainContent.querySelector('.table-responsive');
        
        if (!container || !table) {
            console.log('Conteneur ou tableau non trouvé pour afficher le message');
            return;
        }
        
        if (visibleCount === 0) {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'filterMessage';
            messageDiv.className = 'alert alert-warning';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Aucune facture trouvée pour les critères sélectionnés.';
            
            container.insertBefore(messageDiv, table);
            console.log('Message d\'avertissement affiché: aucune facture trouvée');
        } else {
            const messageDiv = document.createElement('div');
            messageDiv.id = 'filterMessage';
            messageDiv.className = 'alert alert-info';
            messageDiv.style.marginTop = '15px';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${visibleCount} facture(s) trouvée(s) pour les critères sélectionnés.`;
            
            container.insertBefore(messageDiv, table);
            console.log(`Message d'information affiché: ${visibleCount} factures trouvées`);
        }
    }
    
    // Fonction pour masquer le message de filtre des factures
    function hideFilterMessage() {
        const messageDiv = document.getElementById('filterMessage');
        if (messageDiv) {
            messageDiv.remove();
        }
    }

    // Rendre les fonctions accessibles globalement
    window.printTable = printTable;
    window.printInvoicesTable = printInvoicesTable;
    window.printDebtorsTable = printDebtorsTable;
    window.exportToPDF = exportToPDF;
    window.exportStockToPDF = exportStockToPDF;
    window.printStockTable = printStockTable;
    window.exportStockToExcel = exportStockToExcel;
    window.exportDebtorsToExcel = exportDebtorsToExcel;
    window.applyDateFilter = applyDateFilter;
    window.clearDateFilter = clearDateFilter;
    window.initializeDateFilter = initializeDateFilter;
    window.searchClients = searchClients;
    window.clearClientFilter = clearClientFilter;
    window.updateClientCount = updateClientCount;
    window.printClientsTable = printClientsTable;
    window.exportClientsToExcel = exportClientsToExcel;
    window.applyBilanDateFilter = applyBilanDateFilter;
    window.clearBilanDateFilter = clearBilanDateFilter;
    window.applyJournalFilter = applyJournalFilter;
    window.clearJournalFilter = clearJournalFilter;
    window.printBilansTable = printBilansTable;
    window.exportBilansToPDF = exportBilansToPDF;
    window.exportBilansToExcel = exportBilansToExcel;
    window.printJournalTable = printJournalTable;
    window.exportJournalToPDF = exportJournalToPDF;
    window.exportJournalToExcel = exportJournalToExcel;
    window.applyFilters = applyFilters;
    window.clearFilters = clearFilters;

    // Fonction pour attacher les événements des boutons d'export
    function attachExportButtons() {
        // Attacher les événements aux boutons d'impression
        const printButtons = document.querySelectorAll('.btn-export.print');
        printButtons.forEach(button => {
            button.onclick = function() {
                printTable();
            };
        });

        // Attacher les événements aux boutons d'export PDF
        const pdfButtons = document.querySelectorAll('.btn-export.pdf');
        pdfButtons.forEach(button => {
            button.onclick = function() {
                exportToPDF();
            };
        });
    }

    // S'assurer que les fonctions sont disponibles immédiatement
    if (typeof window.printTable === 'undefined') {
        window.printTable = function() {
            console.log('Fonction printTable non disponible');
        };
    }
    
    if (typeof window.exportToPDF === 'undefined') {
        window.exportToPDF = function() {
            console.log('Fonction exportToPDF non disponible');
        };
    }

    // Fonctions pour la gestion des ventes multiples
    function initializeSaleForm() {
        console.log('Initialisation du formulaire de vente...');
        
        // Éléments pour la nouvelle structure de exit.blade.php
        const magasinSelect = document.getElementById('magasinSelect');
        const productSelect = document.getElementById('productSelect');
        const quantityInput = document.getElementById('quantityInput');
        const salePriceInput = document.getElementById('salePriceInput');
        const totalInput = document.getElementById('totalInput');
        const addToTableBtn = document.getElementById('addToTable');
        const selectedProductsTable = document.getElementById('selectedProductsTable');
        const totalProductsSpan = document.getElementById('totalProducts');
        const grandTotalSpan = document.getElementById('grandTotal');
        const amountPaidInput = document.getElementById('amount_paid');
        const remainingAmountInput = document.getElementById('remaining_amount');

        console.log('Éléments trouvés:', {
            magasinSelect: !!magasinSelect,
            productSelect: !!productSelect,
            quantityInput: !!quantityInput,
            salePriceInput: !!salePriceInput,
            totalInput: !!totalInput,
            addToTableBtn: !!addToTableBtn,
            selectedProductsTable: !!selectedProductsTable,
            totalProductsSpan: !!totalProductsSpan,
            grandTotalSpan: !!grandTotalSpan
        });

        // Fonction pour charger les produits selon le magasin sélectionné
        function loadProductsByMagasin(magasinId) {
            if (!magasinId) {
                productSelect.innerHTML = '<option value="">Sélectionnez d\'abord un magasin...</option>';
                return;
            }

            productSelect.innerHTML = '<option value="">Chargement des produits...</option>';
            
            fetch(`/products/by-magasin/${magasinId}`)
                .then(response => response.json())
                .then(products => {
                    productSelect.innerHTML = '<option value="">Sélectionnez un produit...</option>';
                    
                    products.forEach(product => {
                        const option = document.createElement('option');
                        option.value = product.name;
                        option.setAttribute('data-quantity', product.quantity);
                        option.setAttribute('data-price', product.price);
                        option.setAttribute('data-reference', product.reference || '');
                        option.setAttribute('data-product-id', product.id);
                        option.textContent = `${product.name} ${product.reference ? '(' + product.reference + ')' : ''} - Stock: ${product.quantity}`;
                        productSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Erreur lors du chargement des produits:', error);
                    productSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        }

        // Écouter les changements de magasin
        if (magasinSelect) {
            magasinSelect.addEventListener('change', function() {
                loadProductsByMagasin(this.value);
                // Réinitialiser les champs de produit
                productSelect.value = '';
                quantityInput.value = '';
                salePriceInput.value = '';
                totalInput.value = '';
                document.getElementById('productInfo').style.display = 'none';
            });
        }

        if (!productSelect || !quantityInput || !salePriceInput || !totalInput || !addToTableBtn) {
            console.error('Éléments requis non trouvés pour le formulaire de vente');
            return; // Éléments non trouvés, sortir de la fonction
        }

        // Variables pour gérer les produits sélectionnés
        let selectedProducts = [];
        let productCounter = 0;

        // Fonction pour afficher les informations du produit sélectionné
        function showProductInfo() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const productInfo = document.getElementById('productInfo');
            const availableQuantity = document.getElementById('availableQuantity');
            const unitPrice = document.getElementById('unitPrice');
            const productReference = document.getElementById('productReference');

            if (selectedOption.value) {
                const quantity = selectedOption.getAttribute('data-quantity');
                const price = selectedOption.getAttribute('data-price');
                const reference = selectedOption.getAttribute('data-reference');

                availableQuantity.textContent = quantity;
                unitPrice.textContent = parseFloat(price).toLocaleString('fr-FR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                productReference.textContent = reference || 'Aucune';

                productInfo.style.display = 'block';
                
                // Définir la quantité maximale
                quantityInput.setAttribute('max', quantity);
                quantityInput.setAttribute('placeholder', `Max: ${quantity}`);
                
                // Pré-remplir le prix de vente avec le prix unitaire
                salePriceInput.value = parseFloat(price).toFixed(2);
                
                // Calculer le total
                calculateTotal();
            } else {
                productInfo.style.display = 'none';
                quantityInput.removeAttribute('max');
                quantityInput.removeAttribute('placeholder');
                salePriceInput.value = '';
                totalInput.value = '';
            }
        }

        // Fonction pour calculer le total
        function calculateTotal() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const salePrice = parseFloat(salePriceInput.value) || 0;
            const total = quantity * salePrice;
            
            totalInput.value = total.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Fonction pour ajouter un produit au tableau
        function addProductToTable() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const quantity = parseFloat(quantityInput.value) || 0;
            const salePrice = parseFloat(salePriceInput.value) || 0;
            
            if (!selectedOption.value) {
                alert('Veuillez sélectionner un produit');
                return;
            }
            
            if (quantity <= 0) {
                alert('Veuillez saisir une quantité valide');
                return;
            }
            
            if (salePrice <= 0) {
                alert('Veuillez saisir un prix de vente valide');
                return;
            }
            
            // Vérifier si le produit est déjà dans le tableau
            const existingProduct = selectedProducts.find(p => p.productId === selectedOption.getAttribute('data-product-id'));
            if (existingProduct) {
                alert('Ce produit est déjà dans le tableau');
                return;
            }
            
            // Ajouter le produit à la liste
            const product = {
                id: productCounter++,
                productId: selectedOption.getAttribute('data-product-id'),
                name: selectedOption.value,
                reference: selectedOption.getAttribute('data-reference'),
                quantity: quantity,
                salePrice: salePrice,
                total: quantity * salePrice
            };
            
            selectedProducts.push(product);
            
            // Désactiver l'attribut required des champs d'ajout de produit dès qu'un produit est ajouté
            productSelect.removeAttribute('required');
            quantityInput.removeAttribute('required');
            salePriceInput.removeAttribute('required');
            
            console.log('Attributs required désactivés après ajout d\'un produit');
            
            // Mettre à jour le tableau
            updateProductsTable();
            
            // Réinitialiser les champs
            productSelect.value = '';
            quantityInput.value = '';
            salePriceInput.value = '';
            totalInput.value = '';
            document.getElementById('productInfo').style.display = 'none';
        }

        // Fonction pour mettre à jour le tableau des produits
        function updateProductsTable() {
            const tbody = selectedProductsTable;
            const noProductsRow = document.getElementById('noProductsRow');
            
            // Supprimer toutes les lignes existantes sauf la ligne "Aucun produit"
            const existingRows = tbody.querySelectorAll('tr:not(#noProductsRow)');
            existingRows.forEach(row => row.remove());
            
            if (selectedProducts.length === 0) {
                noProductsRow.style.display = '';
                return;
            }
            
            noProductsRow.style.display = 'none';
            
            // Ajouter chaque produit au tableau
            selectedProducts.forEach(product => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">
                        ${product.name}
                        ${product.reference ? ` (${product.reference})` : ''}
                    </td>
                    <td style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">${product.quantity}</td>
                    <td style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">${product.salePrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">${product.total.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td style="border:1px solid #808080; padding:4px; font-family:'MS Sans Serif',Tahoma,Arial,sans-serif; font-size:12px;">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeProduct(${product.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
            
            updateGrandTotal();
        }
        
        // Fonction pour supprimer un produit du tableau
        function removeProduct(productId) {
            selectedProducts = selectedProducts.filter(p => p.id !== productId);
            updateProductsTable();
        }
        
        // Fonction pour mettre à jour le total général
        function updateGrandTotal() {
            let totalProducts = 0;
            let grandTotal = 0;
            
            selectedProducts.forEach(product => {
                totalProducts += product.quantity;
                grandTotal += product.total;
            });
            
            if (totalProductsSpan) totalProductsSpan.textContent = totalProducts;
            if (grandTotalSpan) {
                grandTotalSpan.textContent = grandTotal.toLocaleString('fr-FR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
            
            // Calculer le reliquat
            if (amountPaidInput && remainingAmountInput) {
                const amountPaid = parseFloat(amountPaidInput.value) || 0;
                const remaining = grandTotal - amountPaid;
                remainingAmountInput.value = remaining.toFixed(2);
            }
        }

        // Événements pour les champs de saisie
        productSelect.addEventListener('change', showProductInfo);
        quantityInput.addEventListener('input', calculateTotal);
        salePriceInput.addEventListener('input', calculateTotal);
        addToTableBtn.addEventListener('click', addProductToTable);
        
        // Événement pour le calcul du reliquat
        if (amountPaidInput) {
            amountPaidInput.addEventListener('input', updateGrandTotal);
        }
        
        
        // Validation du formulaire principal
        const saleForm = document.getElementById('saleForm');
        if (saleForm) {
            saleForm.addEventListener('submit', function(e) {
                console.log('=== DÉBUT DE LA SOUMISSION ===');
                console.log('Produits sélectionnés:', selectedProducts);
                
                if (selectedProducts.length === 0) {
                    e.preventDefault();
                    alert('Veuillez ajouter au moins un produit à la vente');
                    return false;
                }
                
                // Vérifier que les champs requis sont remplis
                const clientField = document.querySelector('input[name="client"]');
                const amountPaidField = document.querySelector('input[name="amount_paid"]');
                const remainingAmountField = document.querySelector('input[name="remaining_amount"]');
                
                console.log('Champs trouvés par name:', {
                    client: !!clientField,
                    amountPaid: !!amountPaidField,
                    remainingAmount: !!remainingAmountField
                });
                
                if (clientField) {
                    console.log('Valeur du client (par name):', clientField.value);
                }
                
                // Essayer aussi par ID
                const clientFieldById = document.getElementById('client');
                if (clientFieldById) {
                    console.log('Valeur du client (par ID):', clientFieldById.value);
                }
                
                // Utiliser le champ trouvé par name ou par ID
                const finalClientField = clientField || clientFieldById;
                
                if (!finalClientField || !finalClientField.value || !finalClientField.value.trim()) {
                    e.preventDefault();
                    alert('Veuillez saisir le nom du client');
                    if (finalClientField) finalClientField.focus();
                    return false;
                }
                
                if (!amountPaidField || !amountPaidField.value || amountPaidField.value < 0) {
                    e.preventDefault();
                    alert('Veuillez saisir la somme versée (0 si aucun paiement)');
                    if (amountPaidField) amountPaidField.focus();
                    return false;
                }
                
                if (!remainingAmountField || !remainingAmountField.value || remainingAmountField.value < 0) {
                    e.preventDefault();
                    alert('Veuillez saisir le reliquat (0 si paiement complet)');
                    if (remainingAmountField) remainingAmountField.focus();
                    return false;
                }
                
                // Nettoyer les anciens champs cachés s'ils existent
                const existingHiddenInputs = saleForm.querySelectorAll('input[name^="products["]');
                existingHiddenInputs.forEach(input => input.remove());
                
                // Ajouter les produits sélectionnés au formulaire
                selectedProducts.forEach((product, index) => {
                    console.log(`Ajout du produit ${index}:`, product);
                    
                    // Créer des champs cachés pour chaque produit
                    const productNameInput = document.createElement('input');
                    productNameInput.type = 'hidden';
                    productNameInput.name = `products[${index}][name]`;
                    productNameInput.value = product.name;
                    saleForm.appendChild(productNameInput);
                    
                    const quantityInput = document.createElement('input');
                    quantityInput.type = 'hidden';
                    quantityInput.name = `products[${index}][quantity]`;
                    quantityInput.value = product.quantity;
                    saleForm.appendChild(quantityInput);
                    
                    const salePriceInput = document.createElement('input');
                    salePriceInput.type = 'hidden';
                    salePriceInput.name = `products[${index}][sale_price]`;
                    salePriceInput.value = product.salePrice;
                    saleForm.appendChild(salePriceInput);
                });
                
                // Vérifier que les champs sont bien ajoutés
                const allHiddenInputs = saleForm.querySelectorAll('input[name^="products["]');
                console.log('Champs cachés ajoutés:', allHiddenInputs.length);
                allHiddenInputs.forEach(input => {
                    console.log(`${input.name} = ${input.value}`);
                });
                
                console.log('Formulaire soumis avec', selectedProducts.length, 'produits');
                console.log('=== FIN DE LA SOUMISSION ===');
            });
        }
        
        // Exposer les fonctions globalement
        window.removeProduct = removeProduct;
        window.updateGrandTotal = updateGrandTotal;
        
        console.log('Formulaire de vente initialisé avec succès');
    }

    // Fonction pour calculer le reliquat (supprimée - doublon)

    // Rendre la fonction accessible globalement
    window.initializeSaleForm = initializeSaleForm;

    // Fonction pour initialiser le calcul des paiements
    function initializePaymentCalculation() {
        console.log('Initialisation du calcul des paiements...');
        
        // Fonction pour calculer le reliquat
        function calculateRemainingAmount() {
            console.log('=== CALCUL DU RELIQUAT ===');
            
            const totalElement = document.getElementById('grandTotal');
            const paidElement = document.getElementById('amount_paid');
            const remainingElement = document.getElementById('remaining_amount');
            
            console.log('Éléments trouvés:', {
                total: !!totalElement,
                paid: !!paidElement,
                remaining: !!remainingElement
            });
            
            if (totalElement) {
                console.log('Contenu du total:', totalElement.textContent);
            }
            
            if (paidElement) {
                console.log('Valeur payée:', paidElement.value);
            }
            
            if (totalElement && paidElement && remainingElement) {
                // Nettoyer le texte du total (enlever espaces, virgules, etc.)
                const totalText = totalElement.textContent.replace(/[^\d.,]/g, '').replace(',', '.');
                const total = parseFloat(totalText) || 0;
                const paid = parseFloat(paidElement.value) || 0;
                const remaining = total - paid;
                
                console.log('Calculs:', {
                    totalText: totalText,
                    total: total,
                    paid: paid,
                    remaining: remaining
                });
                
                remainingElement.value = remaining.toFixed(2);
                
                // Changer la couleur
                if (remaining <= 0) {
                    remainingElement.style.backgroundColor = '#d4edda';
                    remainingElement.style.color = '#155724';
                } else {
                    remainingElement.style.backgroundColor = '#f8d7da';
                    remainingElement.style.color = '#721c24';
                }
                
                console.log('Reliquat calculé:', remainingElement.value);
            } else {
                console.log('Éléments manquants pour le calcul - ce n\'est pas une erreur critique');
                // Ne pas afficher d'erreur car cette fonction peut être appelée sur des pages qui n'ont pas ces éléments
            }
        }
        
        // Exposer la fonction globalement
        window.calculateRemainingAmount = calculateRemainingAmount;
        
        // Ajouter le bouton de test
        const testButton = document.createElement('button');
        testButton.type = 'button';
        testButton.textContent = 'Test Calcul';
        testButton.className = 'btn btn-warning btn-sm';
        testButton.style.marginLeft = '10px';
        testButton.onclick = function() {
            console.log('Test manuel du calcul...');
            calculateRemainingAmount();
        };
        
        // Ajouter le bouton à côté du bouton d'enregistrement
        const submitButton = document.querySelector('button[type="submit"]');
        if (submitButton && submitButton.parentNode) {
            submitButton.parentNode.appendChild(testButton);
            console.log('Bouton de test ajouté');
        } else {
            console.log('Bouton submit non trouvé');
        }
        
        // Écouter les changements du montant payé
        const paidElement = document.getElementById('amount_paid');
        if (paidElement) {
            paidElement.addEventListener('input', function() {
                console.log('Montant payé changé:', this.value);
                calculateRemainingAmount();
            });
        }
        
        // Calculer le reliquat après un délai
        setTimeout(function() {
            console.log('Calcul automatique du reliquat...');
            calculateRemainingAmount();
        }, 1000);
    }

    // Exposer la fonction globalement
    window.initializePaymentCalculation = initializePaymentCalculation;

    // Fonction pour initialiser la recherche de client par téléphone
    function initializeClientSearch() {
        console.log('Initialisation de la recherche de client...');
        
        // Attendre un peu plus longtemps pour que le DOM soit complètement chargé
        setTimeout(() => {
            // Chercher dans le main-content d\'abord
            const mainContent = document.getElementById('main-content');
            const phoneInput = mainContent ? mainContent.querySelector('#phone') : document.getElementById('phone');
            const clientInput = mainContent ? mainContent.querySelector('#client') : document.getElementById('client');
            
            console.log('Éléments trouvés après délai:', {
                mainContent: !!mainContent,
                phoneInput: !!phoneInput,
                clientInput: !!clientInput,
                phoneInputId: phoneInput ? phoneInput.id : 'non trouvé',
                clientInputId: clientInput ? clientInput.id : 'non trouvé'
            });
            
            if (!phoneInput || !clientInput) {
                console.log('Champs téléphone ou client non trouvés après délai');
                console.log('Tentative de recherche alternative...');
                
                // Essayer de trouver les éléments par nom
                const phoneInputByName = document.querySelector('input[name="phone"]');
                const clientInputByName = document.querySelector('input[name="client"]');
                
                console.log('Recherche par nom:', {
                    phoneInputByName: !!phoneInputByName,
                    clientInputByName: !!clientInputByName
                });
                
                if (phoneInputByName && clientInputByName) {
                    setupClientSearch(phoneInputByName, clientInputByName);
                } else {
                    console.log('Impossible de trouver les champs de recherche de client');
                }
                return;
            }
            
            // Continuer avec l'initialisation...
            setupClientSearch(phoneInput, clientInput);
        }, 200);
    }
    
    // Fonction pour configurer la recherche de client
    function setupClientSearch(phoneInput, clientInput) {
        console.log('Configuration de la recherche de client...');
        
        let searchTimeout;

        // Fonction pour rechercher un client par numéro
        function searchClientByPhone(phone) {
            if (!phone || phone.length < 3) {
                return;
            }

            console.log('Recherche du client avec le numéro:', phone);

            fetch(`/api/search-client?phone=${encodeURIComponent(phone)}`)
                .then(response => response.json())
                .then(data => {
                    console.log('Réponse de l\'API:', data);
                    
                    if (data.success && data.client) {
                        console.log('Client trouvé:', data.client.name);
                        
                        // Remplir le champ client
                        clientInput.value = data.client.name;
                        clientInput.className = 'form-control auto-filled';
                        
                        // Afficher un message de confirmation
                        showClientSearchMessage('Client trouvé : ' + data.client.name, 'success');
                        
                        console.log('Champ client rempli avec:', clientInput.value);
                    } else {
                        console.log('Client non trouvé');
                        
                        // Client non trouvé, permettre la saisie manuelle
                        clientInput.className = 'form-control manual-input';
                        clientInput.placeholder = 'Saisissez le nom du client';
                        
                        if (phone.length >= 3) {
                            showClientSearchMessage('Client non trouvé. Veuillez saisir le nom manuellement.', 'warning');
                        }
                    }
                })
                .catch(error => {
                    console.error('Erreur lors de la recherche du client:', error);
                    showClientSearchMessage('Erreur lors de la recherche du client', 'danger');
                });
        }

        // Fonction pour afficher des messages de recherche de client
        function showClientSearchMessage(message, type) {
            // Supprimer les anciens messages
            const existingMessage = document.querySelector('.client-search-message');
            if (existingMessage) {
                existingMessage.remove();
            }

            // Créer le nouveau message
            const messageDiv = document.createElement('div');
            messageDiv.className = `alert alert-${type} client-search-message mt-2`;
            messageDiv.innerHTML = `<small>${message}</small>`;
            
            // Insérer le message après le champ téléphone
            phoneInput.parentNode.appendChild(messageDiv);
            
            // Supprimer le message après 3 secondes
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.remove();
                }
            }, 3000);
        }

        // Écouter les changements dans le champ téléphone
        phoneInput.addEventListener('input', function() {
            const phone = this.value.trim();
            
            // Annuler la recherche précédente
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            // Réinitialiser le style du champ client
            clientInput.className = 'form-control';
            
            // Supprimer les anciens messages
            const existingMessage = document.querySelector('.client-search-message');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            // Si le champ client est vide ou si on a effacé le téléphone, vider le client
            if (phone === '') {
                clientInput.value = '';
                clientInput.placeholder = 'Le nom sera rempli automatiquement';
                return;
            }
            
            // Rechercher le client après un délai de 500ms
            searchTimeout = setTimeout(() => {
                searchClientByPhone(phone);
            }, 500);
        });

        // Permettre la modification manuelle du nom du client
        clientInput.addEventListener('input', function() {
            this.className = 'form-control manual-input';
        });

        // Écouter la soumission du formulaire
        const saleForm = document.getElementById('saleForm');
        if (saleForm) {
            saleForm.addEventListener('submit', function(e) {
                const phone = phoneInput.value.trim();
                const client = clientInput.value.trim();
                
                if (!client) {
                    e.preventDefault();
                    showClientSearchMessage('Veuillez saisir le nom du client', 'danger');
                    clientInput.focus();
                    return;
                }
                
                if (!phone) {
                    e.preventDefault();
                    showClientSearchMessage('Veuillez saisir le numéro de téléphone', 'danger');
                    phoneInput.focus();
                    return;
                }
            });
        }
        
        console.log('Recherche de client configurée');
    }

    // Exposer la fonction globalement
    window.initializeClientSearch = initializeClientSearch;

    // Fonction pour initialiser le formulaire de transfert de stock
    function initializeTransferForm() {
        // Vérifier d'abord si on est bien sur la page de transfert
        const transferForm = document.querySelector('form[action*="transfer"]');
        if (!transferForm) {
            console.log('Pas sur la page de transfert - initialisation ignorée');
            return;
        }
        
        console.log('Initialisation du formulaire de transfert...');
        
        const fromMagasinSelect = document.getElementById('from_magasin_id');
        const productSelect = document.getElementById('product_id');
        const quantityInput = document.getElementById('quantity');
        const availableQuantitySpan = document.getElementById('available_quantity');
        const productInfoDiv = document.getElementById('product_info');
        const productDetailsSpan = document.getElementById('product_details');
        const submitBtn = document.getElementById('submit_btn');

        if (!fromMagasinSelect || !productSelect || !quantityInput) {
            console.log('Éléments du formulaire de transfert non trouvés');
            return;
        }

        // Récupérer les données des produits depuis le script JSON
        const productsScript = document.getElementById('products-data');
        if (!productsScript) {
            console.log('Script de données des produits non trouvé');
            return;
        }

        let products;
        try {
            products = JSON.parse(productsScript.textContent);
            console.log('Produits chargés pour le transfert:', products.length);
        } catch (e) {
            console.error('Erreur lors du parsing des données des produits:', e);
            return;
        }

        // Filtrer les produits par magasin source
        fromMagasinSelect.addEventListener('change', function() {
            const selectedMagasinId = this.value;
            
            if (selectedMagasinId) {
                // Filtrer les produits du magasin sélectionné
                const magasinProducts = products.filter(product => product.magasin_id == selectedMagasinId);
                
                // Vider et remplir la liste des produits
                productSelect.innerHTML = '<option value="">Sélectionner un produit</option>';
                magasinProducts.forEach(product => {
                    const option = document.createElement('option');
                    option.value = product.id;
                    option.textContent = `${product.name} (Stock: ${product.quantity})`;
                    option.dataset.quantity = product.quantity;
                    option.dataset.price = product.price;
                    option.dataset.category = product.category ? product.category.name : 'N/A';
                    option.dataset.reference = product.reference ? product.reference.reference : 'N/A';
                    productSelect.appendChild(option);
                });
                
                productSelect.disabled = false;
            } else {
                productSelect.innerHTML = '<option value="">Sélectionnez d\'abord le magasin source</option>';
                productSelect.disabled = true;
                quantityInput.disabled = true;
                submitBtn.disabled = true;
                productInfoDiv.style.display = 'none';
            }
        });

        // Afficher les informations du produit sélectionné
        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const quantity = selectedOption.dataset.quantity;
                const price = selectedOption.dataset.price;
                const category = selectedOption.dataset.category;
                const reference = selectedOption.dataset.reference;
                
                availableQuantitySpan.textContent = quantity;
                quantityInput.max = quantity;
                quantityInput.disabled = false;
                
                productDetailsSpan.innerHTML = `
                    <strong>Nom:</strong> ${selectedOption.textContent.split(' (Stock:')[0]}<br>
                    <strong>Catégorie:</strong> ${category}<br>
                    <strong>Référence:</strong> ${reference}<br>
                    <strong>Prix:</strong> ${price} FCFA<br>
                    <strong>Stock disponible:</strong> ${quantity} unités
                `;
                productInfoDiv.style.display = 'block';
                
                // Réinitialiser la quantité
                quantityInput.value = '';
            } else {
                quantityInput.disabled = true;
                submitBtn.disabled = true;
                productInfoDiv.style.display = 'none';
            }
        });

        // Valider la quantité et activer le bouton de soumission
        quantityInput.addEventListener('input', function() {
            const maxQuantity = parseInt(this.max);
            const enteredQuantity = parseInt(this.value);
            
            if (enteredQuantity > 0 && enteredQuantity <= maxQuantity) {
                submitBtn.disabled = false;
            } else {
                submitBtn.disabled = true;
            }
        });

        // Validation du formulaire
        if (transferForm) {
            transferForm.addEventListener('submit', function(e) {
                const fromMagasin = document.querySelector('select[name="from_magasin_id"]').value;
                const toMagasin = document.querySelector('select[name="to_magasin_id"]').value;
                const product = document.querySelector('select[name="product_id"]').value;
                const quantity = document.querySelector('input[name="quantity"]').value;

                if (!fromMagasin || !toMagasin || !product || !quantity) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires.');
                    return;
                }

                if (fromMagasin === toMagasin) {
                    e.preventDefault();
                    alert('Le magasin source et le magasin de destination doivent être différents.');
                    return;
                }

                if (isNaN(quantity) || parseInt(quantity) <= 0) {
                    e.preventDefault();
                    alert('Veuillez entrer une quantité valide.');
                    return;
                }

                const maxQuantity = parseInt(document.getElementById('quantity').max);
                if (parseInt(quantity) > maxQuantity) {
                    e.preventDefault();
                    alert('La quantité ne peut pas dépasser le stock disponible.');
                    return;
                }

                // Confirmation avant transfert
                if (!confirm(`Êtes-vous sûr de vouloir transférer ${quantity} unités de ce produit ?`)) {
                    e.preventDefault();
                }
            });
        }
    }

    // Fonctions pour gérer le modal de transfert
    function openTransferModal() {
        const modal = document.getElementById('transferModal');
        if (modal) {
            modal.style.display = 'block';
            // Initialiser le formulaire de transfert
            setTimeout(() => {
                initializeTransferForm();
            }, 100);
        }
    }

    function closeTransferModal() {
        const modal = document.getElementById('transferModal');
        if (modal) {
            modal.style.display = 'none';
            // Réinitialiser le formulaire
            resetTransferForm();
        }
    }

    function resetTransferForm() {
        const form = document.getElementById('transferForm');
        if (form) {
            form.reset();
            // Réinitialiser les états des éléments
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const submitBtn = document.getElementById('submit_btn');
            const productInfoDiv = document.getElementById('product_info');
            
            if (productSelect) productSelect.disabled = true;
            if (quantityInput) quantityInput.disabled = true;
            if (submitBtn) submitBtn.disabled = true;
            if (productInfoDiv) productInfoDiv.style.display = 'none';
        }
    }

    // Fermer le modal en cliquant à l'extérieur
    window.onclick = function(event) {
        const transferModal = document.getElementById('transferModal');
        const inventoryModal = document.getElementById('inventoryModal');
        
        if (event.target === transferModal) {
            closeTransferModal();
        }
        
        if (event.target === inventoryModal) {
            closeInventoryModal();
        }
    }

    // Fonctions pour gérer le modal d'inventaire
    function openInventoryModal() {
        // Créer le modal s'il n'existe pas
        let modal = document.getElementById('inventoryModal');
        if (!modal) {
            modal = createInventoryModal();
            document.body.appendChild(modal);
        }
        
        // Afficher le modal
        modal.style.display = 'block';
        
        // Charger les magasins
        loadMagasinsForInventory();
    }

    function closeInventoryModal() {
        const modal = document.getElementById('inventoryModal');
        if (modal) {
            modal.style.display = 'none';
            // Recharger la page courante après fermeture du modal
            window.location.reload();
        }
    }

    function openDebtorsModal() {
        // Créer le modal s'il n'existe pas
        let modal = document.getElementById('debtorsModal');
        if (!modal) {
            modal = createDebtorsModal();
        }
        
        // Afficher le modal
        modal.style.display = 'block';
        
        // Charger le contenu des débiteurs
        loadDebtorsContent();
    }

    function createDebtorsModal() {
        const modal = document.createElement('div');
        modal.id = 'debtorsModal';
        modal.style.cssText = `
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        `;
        
        modal.innerHTML = `
            <div style="
                background-color: #fefefe;
                margin: 2% auto;
                padding: 0;
                border: 1px solid #888;
                width: 95%;
                max-width: 1200px;
                height: 90%;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                display: flex;
                flex-direction: column;
            ">
                <div style="
                    background-color: #f8f9fa;
                    padding: 15px 20px;
                    border-bottom: 1px solid #dee2e6;
                    border-radius: 8px 8px 0 0;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                ">
                    <h4 style="margin: 0; color: #333; font-weight: 600;">
                        <i class="fas fa-users"></i> Proposition de paiement
                    </h4>
                    <button onclick="closeDebtorsModal()" style="
                        background: none;
                        border: none;
                        font-size: 24px;
                        color: #666;
                        cursor: pointer;
                        padding: 0;
                        width: 30px;
                        height: 30px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">&times;</button>
                </div>
                <div id="debtorsModalContent" style="
                    flex: 1;
                    overflow-y: auto;
                    padding: 0;
                ">
                    <div style="padding: 20px; text-align: center;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>
                        <p style="margin-top: 10px;">Chargement des débiteurs...</p>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        return modal;
    }

    function loadDebtorsContent() {
        fetch('/debtors')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur de chargement: ' + response.status);
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('debtorsModalContent').innerHTML = html;
                
                // Initialiser DataTables après le chargement du contenu
                setTimeout(() => {
                    initializeDataTables();
                }, 100);
            })
            .catch(error => {
                console.error('Erreur lors du chargement des débiteurs:', error);
                document.getElementById('debtorsModalContent').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger les débiteurs. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
            });
    }

    function closeDebtorsModal() {
        const modal = document.getElementById('debtorsModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    function createInventoryModal() {
        const modal = document.createElement('div');
        modal.id = 'inventoryModal';
        modal.style.cssText = `
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        `;
        
        modal.innerHTML = `
            <div style="
                background-color: white;
                margin: 5% auto;
                padding: 20px;
                border-radius: 8px;
                width: 90%;
                max-width: 800px;
                max-height: 90vh;
                overflow-y: auto;
                position: relative;
            ">
                <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 20px;
                    border-bottom: 1px solid #dee2e6;
                    padding-bottom: 15px;
                ">
                    <h3 style="margin: 0; color: #333;">Inventaire des Produits</h3>
                    <button onclick="closeInventoryModal()" style="
                        background: none;
                        border: none;
                        font-size: 24px;
                        cursor: pointer;
                        color: #999;
                    ">&times;</button>
                </div>
                
                <div id="inventoryContent">
                    <div style="text-align: center; padding: 40px;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>
                        <p style="margin-top: 10px;">Chargement de l'inventaire...</p>
                    </div>
                </div>
            </div>
        `;
        
        return modal;
    }

    function loadMagasinsForInventory() {
        fetch('/api/magasins')
            .then(response => response.json())
            .then(magasins => {
                const content = document.getElementById('inventoryContent');
                content.innerHTML = `
                    <div class="filter-section">
                        <h4>Filtres d'inventaire</h4>
                        <form id="inventoryForm" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                            <div style="display: flex; flex-direction: column; min-width: 200px;">
                                <label for="magasin_id" style="font-weight: 500; margin-bottom: 5px;">Magasin</label>
                                <select name="magasin_id" id="magasin_id" class="form-control">
                                    <option value="">Tous les magasins</option>
                                    ${magasins.map(magasin => 
                                        `<option value="${magasin.id}">${magasin.nom}</option>`
                                    ).join('')}
                                </select>
                            </div>
                            <div style="display: flex; gap: 10px;">
                                <button type="button" onclick="generateInventory()" class="btn">Générer l'inventaire</button>
                                <button type="button" onclick="printInventory()" class="btn btn-secondary">Imprimer</button>
                                <button type="button" onclick="closeInventoryModal()" class="btn btn-secondary">Fermer</button>
                            </div>
                        </form>
                    </div>
                    <div id="inventoryResult"></div>
                `;
            })
            .catch(error => {
                console.error('Erreur lors du chargement des magasins:', error);
                document.getElementById('inventoryContent').innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de chargement</h3>' +
                    '<p>Impossible de charger les magasins.</p>' +
                    '</div>';
            });
    }

    function generateInventory() {
        const magasinId = document.getElementById('magasin_id').value;
        const resultDiv = document.getElementById('inventoryResult');
        
        // Afficher un indicateur de chargement
        resultDiv.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>
                <p style="margin-top: 10px;">Génération de l'inventaire...</p>
            </div>
        `;
        
        // Construire l'URL avec les paramètres
        let url = '/inventory';
        if (magasinId) {
            url += `?magasin_id=${magasinId}`;
        }
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur de chargement: ' + response.status);
                }
                return response.text();
            })
            .then(html => {
                resultDiv.innerHTML = html;
            })
            .catch(error => {
                console.error('Erreur lors de la génération de l\'inventaire:', error);
                resultDiv.innerHTML = 
                    '<div style="padding: 20px; text-align: center; color: red;">' +
                    '<h3>Erreur de génération</h3>' +
                    '<p>Impossible de générer l\'inventaire. Vérifiez votre connexion.</p>' +
                    '<p>Erreur: ' + error.message + '</p>' +
                    '</div>';
            });
    }

    function printInventory() {
        const resultDiv = document.getElementById('inventoryResult');
        if (resultDiv && resultDiv.innerHTML.trim() !== '') {
            // Créer une nouvelle fenêtre pour l'impression
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Inventaire - EasyStock</title>
                    <style>
                        @page {
                            size: A4;
                            margin: 15mm;
                        }
                        
                        body {
                            font-family: 'Courier New', monospace;
                            font-size: 12px;
                            line-height: 1.2;
                            margin: 0;
                            padding: 0;
                            background-color: white;
                        }
                        
                        .inventory-container {
                            max-width: 210mm;
                            margin: 0 auto;
                            background-color: white;
                        }
                        
                        .header {
                            text-align: center;
                            margin-bottom: 20px;
                            border-bottom: 2px solid #000;
                            padding-bottom: 10px;
                        }
                        
                        .company-name {
                            font-size: 16px;
                            font-weight: bold;
                            margin-bottom: 5px;
                        }
                        
                        .inventory-title {
                            font-size: 18px;
                            font-weight: bold;
                            margin: 10px 0;
                        }
                        
                        .inventory-date {
                            font-size: 14px;
                            margin-bottom: 5px;
                        }
                        
                        .account-type {
                            font-size: 12px;
                            margin-bottom: 10px;
                        }
                        
                        .system-info {
                            font-size: 10px;
                            color: #666;
                            margin-bottom: 5px;
                        }
                        
                        .generation-info {
                            font-size: 10px;
                            color: #666;
                            margin-bottom: 5px;
                        }
                        
                        .page-info {
                            font-size: 10px;
                            color: #666;
                            text-align: right;
                        }
                        
                        .inventory-table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-top: 20px;
                        }
                        
                        .inventory-table th {
                            background-color: #f0f0f0;
                            border: 1px solid #000;
                            padding: 8px 4px;
                            text-align: center;
                            font-weight: bold;
                            font-size: 11px;
                        }
                        
                        .inventory-table td {
                            border: 1px solid #000;
                            padding: 6px 4px;
                            font-size: 11px;
                        }
                        
                        .reference-col {
                            width: 15%;
                            text-align: left;
                        }
                        
                        .designation-col {
                            width: 35%;
                            text-align: left;
                        }
                        
                        .quantity-col {
                            width: 12%;
                            text-align: center;
                        }
                        
                        .unit-price-col {
                            width: 15%;
                            text-align: right;
                        }
                        
                        .total-price-col {
                            width: 15%;
                            text-align: right;
                        }
                        
                        .category-col {
                            width: 8%;
                            text-align: center;
                        }
                        
                        .data-row td {
                            border-top: none;
                            border-bottom: none;
                            border-left: 1px solid #000;
                            border-right: 1px solid #000;
                        }
                        
                        .data-row:first-child td {
                            border-top: 1px solid #000;
                        }
                        
                        .data-row:last-child td {
                            border-bottom: 1px solid #000;
                        }
                        
                        .footer-row {
                            background-color: #f0f0f0;
                            font-weight: bold;
                            border: 1px solid #000;
                        }
                        
                        .footer-row td {
                            padding: 8px 4px;
                            text-align: center;
                        }
                        
                        .summary-row {
                            background-color: #e0e0e0;
                            font-weight: bold;
                            border: 1px solid #000;
                        }
                        
                        .summary-row td {
                            padding: 8px 4px;
                            text-align: center;
                        }
                        
                        .page-break {
                            page-break-before: always;
                        }
                    </style>
                </head>
                <body>
                    ${resultDiv.innerHTML}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
        } else {
            alert('Veuillez d\'abord générer un inventaire avant d\'imprimer.');
        }
    }

    // Exposer les fonctions globalement
    window.openTransferModal = openTransferModal;
    window.closeTransferModal = closeTransferModal;
    window.openInventoryModal = openInventoryModal;
    window.closeInventoryModal = closeInventoryModal;
    window.generateInventory = generateInventory;
    window.printInventory = printInventory;

    // Fonction pour initialiser la recherche automatique des factures dans credit-payment
    function initializeCreditPaymentSearch() {
        console.log('Initialisation de la recherche automatique des factures');
        
        // Attendre que le DOM soit prêt
        setTimeout(() => {
            const clientNameInput = document.getElementById('clientName');
            if (!clientNameInput) {
                console.log('Champ clientName non trouvé, réessai dans 500ms');
                setTimeout(initializeCreditPaymentSearch, 500);
                return;
            }

            let searchTimeout;
            let invoicesData = [];
            let currentInvoices = [];
            let selectedInvoice = null;

            // Recherche en temps réel
            clientNameInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const value = this.value.trim();
                
                if (value.length >= 2) {
                    searchTimeout = setTimeout(() => {
                        searchInvoices(value);
                    }, 300);
                } else {
                    hideInvoices();
                }
            });

            // Validation du formulaire
            const confirmCheckbox = document.getElementById('confirmPayment');
            if (confirmCheckbox) {
                confirmCheckbox.addEventListener('change', function() {
                    updateConfirmButton();
                });
            }

            function searchInvoices(clientName) {
                // Afficher un indicateur de chargement
                showLoading();

                // Rechercher les factures via l'API
                fetch(`/search-invoices-api?client=${encodeURIComponent(clientName)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.invoices && data.invoices.length > 0) {
                            // Convertir les données de l'API au format attendu
                            invoicesData = data.invoices.map(invoice => ({
                                id: invoice.id,
                                client: invoice.client,
                                date: invoice.created_at,
                                total: parseFloat(invoice.total),
                                paid: parseFloat(invoice.amount_paid),
                                remaining: parseFloat(invoice.remaining)
                            }));
                            
                            currentInvoices = invoicesData;
                            displayInvoices(currentInvoices);
                        } else {
                            showNoResults();
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors de la recherche:', error);
                        showError('Erreur lors de la recherche des factures.');
                    });
            }

            function showLoading() {
                const invoicesSection = document.getElementById('invoicesSection');
                const tableBody = document.getElementById('invoicesTableBody');
                
                if (invoicesSection && tableBody) {
                    invoicesSection.style.display = 'block';
                    tableBody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Recherche en cours...</td></tr>';
                }
            }

            function displayInvoices(invoices) {
                const invoicesSection = document.getElementById('invoicesSection');
                const tableBody = document.getElementById('invoicesTableBody');
                
                if (!invoicesSection || !tableBody) return;
                
                invoicesSection.style.display = 'block';
                
                let html = '';
                invoices.forEach(invoice => {
                    html += `
                        <tr onclick="selectInvoice(${invoice.id})" style="cursor: pointer;">
                            <td>#${invoice.id}</td>
                            <td>${invoice.date}</td>
                            <td>${formatNumber(invoice.total)} FCFA</td>
                            <td>${formatNumber(invoice.paid)} FCFA</td>
                            <td>${formatNumber(invoice.remaining)} FCFA</td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="event.stopPropagation(); selectInvoice(${invoice.id})">
                                    <i class="fas fa-credit-card"></i> Règler
                                </button>
                            </td>
                        </tr>
                    `;
                });

                tableBody.innerHTML = html;
            }

            function selectInvoice(invoiceId) {
                const invoice = currentInvoices.find(inv => inv.id == invoiceId);
                if (!invoice) return;

                selectedInvoice = invoice;

                // Remplir le formulaire
                document.getElementById('selectedInvoiceId').value = invoiceId;
                document.getElementById('invoiceNumber').value = `#${invoice.id}`;
                document.getElementById('clientInfo').value = invoice.client;
                document.getElementById('totalAmount').value = formatNumber(invoice.total) + ' FCFA';
                document.getElementById('remainingAmount').value = formatNumber(invoice.remaining) + ' FCFA';
                document.getElementById('paymentAmount').value = invoice.remaining;
                
                // Mettre à jour le token CSRF
                const csrfInput = document.querySelector('input[name="_token"]');
                if (csrfInput) {
                    csrfInput.value = getCsrfToken();
                }

                // Afficher le formulaire de paiement en haut
                const paymentSection = document.getElementById('paymentSection');
                paymentSection.style.display = 'block';
                paymentSection.style.order = '1'; // Mettre en premier
                
                // Masquer la section de recherche et le tableau
                const searchSection = document.querySelector('.search-section');
                const invoicesSection = document.getElementById('invoicesSection');
                if (searchSection) searchSection.style.display = 'none';
                if (invoicesSection) invoicesSection.style.display = 'none';
                
                // Scroll vers le formulaire avec un offset pour éviter la navbar
                setTimeout(() => {
                    const rect = paymentSection.getBoundingClientRect();
                    const offsetTop = window.pageYOffset + rect.top - 80; // 80px d'offset pour la navbar
                    window.scrollTo({
                        top: Math.max(0, offsetTop), // S'assurer qu'on ne va pas en négatif
                        behavior: 'smooth'
                    });
                }, 100);
            }

            function showNoResults() {
                const invoicesSection = document.getElementById('invoicesSection');
                const tableBody = document.getElementById('invoicesTableBody');
                
                if (invoicesSection && tableBody) {
                    invoicesSection.style.display = 'block';
                    tableBody.innerHTML = '<tr><td colspan="6" class="text-center">Aucune facture impayée trouvée pour ce client</td></tr>';
                }
            }

            function showError(message) {
                const invoicesSection = document.getElementById('invoicesSection');
                const tableBody = document.getElementById('invoicesTableBody');
                
                if (invoicesSection && tableBody) {
                    invoicesSection.style.display = 'block';
                    tableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger">${message}</td></tr>`;
                }
            }

            function hideInvoices() {
                const invoicesSection = document.getElementById('invoicesSection');
                const paymentSection = document.getElementById('paymentSection');
                
                if (invoicesSection) invoicesSection.style.display = 'none';
                if (paymentSection) paymentSection.style.display = 'none';
            }

            function updateConfirmButton() {
                const confirmCheckbox = document.getElementById('confirmPayment');
                const confirmBtn = document.getElementById('confirmPaymentBtn');
                
                if (confirmBtn) {
                    confirmBtn.disabled = !confirmCheckbox.checked;
                }
            }

            function formatNumber(number) {
                return new Intl.NumberFormat('fr-FR').format(number);
            }

            // Exposer les fonctions globalement pour les événements onclick
            window.selectInvoice = selectInvoice;
            window.resetForm = resetForm;

            function resetForm() {
                // Réinitialiser le formulaire
                const clientNameInput = document.getElementById('clientName');
                if (clientNameInput) clientNameInput.value = '';
                
                const selectedInvoiceId = document.getElementById('selectedInvoiceId');
                if (selectedInvoiceId) selectedInvoiceId.value = '';
                
                const invoiceNumber = document.getElementById('invoiceNumber');
                if (invoiceNumber) invoiceNumber.value = '';
                
                const clientInfo = document.getElementById('clientInfo');
                if (clientInfo) clientInfo.value = '';
                
                const totalAmount = document.getElementById('totalAmount');
                if (totalAmount) totalAmount.value = '';
                
                const remainingAmount = document.getElementById('remainingAmount');
                if (remainingAmount) remainingAmount.value = '';
                
                const paymentAmount = document.getElementById('paymentAmount');
                if (paymentAmount) paymentAmount.value = '';
                
                const confirmPayment = document.getElementById('confirmPayment');
                if (confirmPayment) confirmPayment.checked = false;
                
                // Masquer le formulaire de paiement
                const paymentSection = document.getElementById('paymentSection');
                if (paymentSection) {
                    paymentSection.style.display = 'none';
                    paymentSection.style.order = '1'; // Remettre l'ordre initial
                }
                
                // Afficher la section de recherche
                const searchSection = document.querySelector('.search-section');
                if (searchSection) {
                    searchSection.style.display = 'block';
                    searchSection.style.order = '2';
                }
                
                // Masquer le tableau des factures
                const invoicesSection = document.getElementById('invoicesSection');
                if (invoicesSection) {
                    invoicesSection.style.display = 'none';
                    invoicesSection.style.order = '3';
                }
                
                // Focus sur le champ de recherche
                if (clientNameInput) clientNameInput.focus();
            }

            // Gestionnaire pour le formulaire de paiement
            const creditPaymentForm = document.getElementById('creditPaymentForm');
            console.log('Credit payment form found:', creditPaymentForm);
            if (creditPaymentForm) {
                creditPaymentForm.addEventListener('submit', function(e) {
                    e.preventDefault(); // Empêcher la soumission normale
                    
                    // Mettre à jour le token CSRF avant l'envoi
                    const csrfInput = this.querySelector('input[name="_token"]');
                    const csrfToken = getCsrfToken();
                    console.log('CSRF Token retrieved:', csrfToken);
                    
                    if (csrfInput) {
                        csrfInput.value = csrfToken;
                        console.log('CSRF Token set in form:', csrfInput.value);
                    } else {
                        console.error('CSRF input not found in form');
                    }
                    
                    // Vérifier que tous les champs requis sont remplis
                    const paymentAmount = document.getElementById('paymentAmount').value;
                    const confirmPayment = document.getElementById('confirmPayment').checked;
                    
                    if (!paymentAmount || paymentAmount <= 0) {
                        alert('Veuillez saisir un montant valide');
                        return;
                    }
                    
                    if (!confirmPayment) {
                        alert('Veuillez confirmer les informations de règlement');
                        return;
                    }
                    
                    // Envoyer la requête AJAX
                    const formData = new FormData(this);
                    
                    fetch('/payment/credit', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        console.log('Response headers:', response.headers);
                        
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        
                        return response.text().then(text => {
                            console.log('Response text:', text);
                            console.log('Response text length:', text.length);
                            console.log('Response text type:', typeof text);
                            
                            try {
                                const data = JSON.parse(text);
                                console.log('Parsed JSON data:', data);
                                return data;
                            } catch (e) {
                                console.error('JSON parse error:', e);
                                console.error('Response text (first 500 chars):', text.substring(0, 500));
                                console.error('Response text (last 500 chars):', text.substring(Math.max(0, text.length - 500)));
                                
                                // Essayer de retourner un objet d'erreur au lieu de lancer une exception
                                return {
                                    success: false,
                                    message: 'Erreur de parsing JSON: ' + e.message,
                                    raw_response: text.substring(0, 200) + '...'
                                };
                            }
                        });
                    })
                    .then(data => {
                        console.log('Parsed data:', data);
                        if (data.success) {
                            console.log('Payment successful, showing modal...');
                            // Afficher le modal avec les données du paiement
                            showPaymentReceiptModal(data.payment_data);
                            
                            // Réinitialiser le formulaire
                            resetForm();
                            
                            // Afficher un message de succès
                            alert(data.message);
                        } else {
                            console.log('Payment failed:', data.message);
                            alert('Erreur: ' + (data.message || 'Erreur inconnue'));
                        }
                    })
                    .catch(error => {
                        console.error('Erreur détaillée:', error);
                        alert('Erreur lors du traitement du paiement: ' + error.message);
                    });
                    
                    console.log('Formulaire de paiement soumis avec token CSRF:', csrfInput ? csrfInput.value : 'non trouvé');
                });
            }

    // Fonctions pour le modal de reçu de paiement
    function ensurePaymentReceiptModal() {
        let modal = document.getElementById('paymentReceiptModal');
        let content = document.getElementById('paymentReceiptContent');

        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'paymentReceiptModal';
            modal.className = 'modal';
            modal.style.display = 'none';
            modal.innerHTML = `
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Reçu de Paiement</h2>
                        <span class="close" data-action="close">&times;</span>
                    </div>
                    <div class="modal-body" id="paymentReceiptContent"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-action="print">
                            <i class="fas fa-print"></i> Imprimer
                        </button>
                        <button type="button" class="btn btn-secondary" data-action="close">
                            <i class="fas fa-times"></i> Fermer
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);

            modal.addEventListener('click', function(event) {
                const action = event.target.closest('[data-action]');
                if (!action) {
                    if (event.target === modal) {
                        window.closePaymentReceiptModal();
                    }
                    return;
                }

                const actionType = action.getAttribute('data-action');
                if (actionType === 'close') {
                    window.closePaymentReceiptModal();
                }
                if (actionType === 'print') {
                    window.printPaymentReceipt();
                }
            });
        }

        if (!content) {
            content = document.createElement('div');
            content.id = 'paymentReceiptContent';
            const body = modal.querySelector('.modal-body');
            if (body) {
                body.appendChild(content);
            }
        }

        return { modal, content };
    }

    window.showPaymentReceiptModal = function(paymentData) {
        console.log('showPaymentReceiptModal called with:', paymentData);
        
        const ensured = ensurePaymentReceiptModal();
        const modal = ensured.modal;
        const content = ensured.content;
        
        console.log('Modal element:', modal);
        console.log('Content element:', content);
        
        if (!modal || !content) {
            console.error('Modal or content element not found!');
            return;
        }
        
        // Générer le contenu du reçu
        const receiptHTML = generatePaymentReceiptHTML(paymentData);
        console.log('Generated receipt HTML:', receiptHTML);
        
        content.innerHTML = receiptHTML;
        
        // Afficher le modal
        modal.style.display = 'flex';
        console.log('Modal should now be visible');
        
        // Ajuster la hauteur de la ligne d'espacement après affichage
        adjustSpacerRowHeight();
        
        // Ajuster aussi lors du redimensionnement de la fenêtre
        window.addEventListener('resize', adjustSpacerRowHeight);
    };

            window.closePaymentReceiptModal = function() {
                const modal = document.getElementById('paymentReceiptModal');
                if (modal) {
                    modal.style.display = 'none';
                }
            };

            window.printPaymentReceipt = function() {
        const ensured = ensurePaymentReceiptModal();
        const receiptContent = ensured.content;
                if (receiptContent) {
                    const printWindow = window.open('', '_blank');
                    printWindow.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>Reçu de Paiement</title>
                            <style>
                                body { margin: 0; padding: 0; font-family: Arial, sans-serif; }
                                .payment-receipt {
                                    width: 148mm;
                                    min-height: 210mm;
                                    margin: 0 auto;
                                    padding: 15mm;
                                    background: white;
                                    font-size: 12pt;
                                    line-height: 1.4;
                                    color: #000;
                                }
                                .payment-receipt h1 {
                                    text-align: center;
                                    color: #dc3545;
                                    font-size: 18pt;
                                    margin: 0 0 10pt 0;
                                    font-weight: bold;
                                }
                                .payment-receipt h2 {
                                    text-align: center;
                                    color: #666;
                                    font-size: 14pt;
                                    margin: 0 0 20pt 0;
                                    font-weight: normal;
                                }
                                .receipt-header {
                                    text-align: right;
                                    margin-bottom: 20pt;
                                    font-size: 10pt;
                                }
                                .receipt-info {
                                    display: flex;
                                    justify-content: space-between;
                                    margin: 20pt 0;
                                    padding: 10pt;
                                    background-color: #f8f9fa;
                                    border: 1px solid #dee2e6;
                                }
                                .receipt-info .left, .receipt-info .right {
                                    flex: 1;
                                }
                                .receipt-info .right {
                                    text-align: right;
                                }
                                .payment-details {
                                    margin: 20pt 0;
                                }
                                .payment-details h3 {
                                    color: #333;
                                    font-size: 14pt;
                                    margin-bottom: 10pt;
                                    border-bottom: 2px solid #dc3545;
                                    padding-bottom: 5pt;
                                }
                                .payment-table {
                                    width: 100%;
                                    border-collapse: collapse;
                                    margin: 10pt 0;
                                    font-size: 10pt;
                                }
                                .payment-table th,
                                .payment-table td {
                                    border: 1px solid #000;
                                    padding: 6pt 4pt;
                                    text-align: left;
                                }
                                .payment-table th {
                                    background-color: #f0f0f0;
                                    font-weight: bold;
                                    text-align: center;
                                }
                                .payment-table .text-center {
                                    text-align: center;
                                }
                                .payment-table .text-right {
                                    text-align: right;
                                }
                                .payment-summary {
                                    margin-top: 20pt;
                                    padding: 10pt;
                                    background-color: #f8f9fa;
                                    border: 1px solid #dee2e6;
                                }
                                .payment-summary h3 {
                                    color: #333;
                                    font-size: 14pt;
                                    margin-bottom: 10pt;
                                }
                                .summary-table {
                                    width: 100%;
                                    border-collapse: collapse;
                                    font-size: 10pt;
                                }
                                .summary-table td {
                                    padding: 4pt 8pt;
                                    border-bottom: 1px solid #ddd;
                                }
                                .summary-table .label {
                                    font-weight: bold;
                                    width: 60%;
                                }
                                .summary-table .amount {
                                    text-align: right;
                                    font-weight: bold;
                                    color: #dc3545;
                                }
                                .receipt-footer {
                                    margin-top: 30pt;
                                    text-align: center;
                                    padding: 15pt;
                                    border-top: 2px solid #dc3545;
                                }
                                .signature-section {
                                    margin-top: 40pt;
                                    display: flex;
                                    justify-content: space-between;
                                }
                                .signature-box {
                                    width: 45%;
                                    text-align: center;
                                    border-top: 1px solid #000;
                                    padding-top: 10pt;
                                }
                                @page {
                                    size: A5 portrait;
                                    margin: 10mm;
                                }
                            </style>
                        </head>
                        <body>
                            ${receiptContent.innerHTML}
                        </body>
                        </html>
                    `);
                    printWindow.document.close();
                    printWindow.print();
                }
            };

    // Fonction pour formater les nombres
    function formatNumber(number) {
        return new Intl.NumberFormat('fr-FR').format(number);
    }

    // Fonction pour convertir les nombres en mots (version simplifiée)
    function numberToWords(number) {
        const ones = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];
        const tens = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'];
        
        if (number === 0) return 'zéro';
        if (number < 10) return ones[number];
        if (number < 20) {
            if (number === 10) return 'dix';
            if (number === 11) return 'onze';
            if (number === 12) return 'douze';
            if (number === 13) return 'treize';
            if (number === 14) return 'quatorze';
            if (number === 15) return 'quinze';
            if (number === 16) return 'seize';
            return 'dix-' + ones[number - 10];
        }
        if (number < 100) {
            const ten = Math.floor(number / 10);
            const one = number % 10;
            if (ten === 7 || ten === 9) {
                return tens[ten] + '-' + (ten === 7 ? 'dix' : 'dix') + (one > 0 ? '-' + ones[one] : '');
            }
            return tens[ten] + (one > 0 ? '-' + ones[one] : '');
        }
        if (number < 1000) {
            const hundred = Math.floor(number / 100);
            const remainder = number % 100;
            return (hundred === 1 ? 'cent' : ones[hundred] + ' cent') + 
                   (remainder > 0 ? ' ' + numberToWords(remainder) : '');
        }
        return number.toString(); // Pour les nombres plus grands, on retourne juste le nombre
    }

    // Fonction pour ajuster dynamiquement la hauteur de la ligne d'espacement
    function adjustSpacerRowHeight() {
        setTimeout(() => {
            const receipt = document.querySelector('.payment-receipt');
            const table = document.querySelector('.payment-table');
            const spacerRow = document.querySelector('#dynamic-spacer-row');
            
            if (receipt && table && spacerRow) {
                // Hauteur A5 en pixels (210mm = ~794px à 96 DPI)
                const a5Height = 794;
                
                // Hauteur du conteneur de reçu
                const receiptHeight = receipt.offsetHeight;
                
                // Position du tableau dans le reçu
                const tableTop = table.offsetTop;
                
                // Hauteur estimée du footer (section BOUTIQUE + signature)
                const footerHeight = 120; // Estimation basée sur le contenu du footer
                
                // Calculer l'espace disponible pour le tableau
                const availableHeight = a5Height - tableTop - footerHeight;
                
                // Hauteur actuelle du tableau (sans la ligne d'espacement)
                const currentTableHeight = table.offsetHeight - spacerRow.offsetHeight;
                
                // Calculer la hauteur nécessaire pour la ligne d'espacement (moins 10px)
                const spacerHeight = Math.max(20, availableHeight - currentTableHeight - 70);
                
                // Appliquer la hauteur calculée
                spacerRow.style.height = spacerHeight + 'px';
                
                console.log('Ajustement de la ligne d\'espacement:', {
                    a5Height,
                    receiptHeight,
                    tableTop,
                    footerHeight,
                    availableHeight,
                    currentTableHeight,
                    spacerHeight
                });
            }
        }, 100);
    }

    function generatePaymentReceiptHTML(paymentData) {
        return `
            <div class="payment-receipt">
                <!-- Header avec date et lieu -->
                <div class="receipt-header">
                    <p>Ouaga, le ${paymentData.payment_date.split(' ')[0]}</p>
                    <p>${paymentData.payment_date.split(' ')[1]}</p>
                </div>

                <!-- Titre principal -->
                <h1>REÇU DE PAIEMENT N° ${paymentData.payment_reference}</h1>
                <h2>Paiement Facture Antérieure</h2>

                <!-- Informations client et vendeur -->
                <div class="receipt-info">
                    <p><strong>Client:</strong> ${paymentData.client}</p>
                    <p><strong>Facture originale:</strong> #${paymentData.invoice_number}</p>
                    <p><strong>Vendeur:</strong> DG</p>
                </div>
                
                <!-- Tableau des détails de paiement -->
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th style="width: 8%; text-align: center;">N°</th>
                            <th style="width: 45%;">Description</th>
                            <th style="width: 15%; text-align: right;">Montant Facture</th>
                            <th style="width: 16%; text-align: right;">Déjà Payé</th>
                            <th style="width: 16%; text-align: right;">Montant Payé</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="text-align: center;">1</td>
                            <td>Paiement partiel - Facture #${paymentData.invoice_number}</td>
                            <td style="text-align: right;">${formatNumber(paymentData.total_amount)} F</td>
                            <td style="text-align: right;">${formatNumber(paymentData.amount_paid_before)} F</td>
                            <td style="text-align: right;">${formatNumber(paymentData.payment_amount)} F</td>
                        </tr>
                        
                        <!-- Ligne d'espacement dynamique pour remplir la page A5 -->
                        <tr class="spacer-row" id="dynamic-spacer-row">
                            <td style="text-align: center;">&nbsp;</td>
                            <td>&nbsp;</td>
                            <td style="text-align: right;">&nbsp;</td>
                            <td style="text-align: right;">&nbsp;</td>
                            <td style="text-align: right;">&nbsp;</td>
                        </tr>
                    </tbody>
                </table>
                
                <!-- Section footer comme dans le bordereau -->
                <div style="margin-top: 15px;">
                    <!-- Section gauche avec BOUTIQUE -->
                    <div style="float: left; width: 50%;">
                        <p style="font-weight: bold; margin: 0; font-size: 0.9em;">BOUTIQUE</p>
                        <p style="margin: 3px 0; font-size: 0.8em;">Arrêtée la présente facture à la somme de:</p>
                        <p style="margin: 3px 0; font-size: 0.8em; font-weight: bold;">${numberToWords(paymentData.payment_amount)} francs CFA</p>
                    </div>
                    
                    <!-- Section droite avec le tableau de totaux encadré -->
                    <div style="float: right; width: 40%;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.8em; border: 1px solid #000;">
                            <tr>
                                <td style="text-align: left; padding: 4px; border: 1px solid #000;">Montant facture</td>
                                <td style="text-align: right; padding: 4px; border: 1px solid #000;">${formatNumber(paymentData.total_amount)} F</td>
                            </tr>
                            <tr>
                                <td style="text-align: left; padding: 4px; border: 1px solid #000;">Déjà payé</td>
                                <td style="text-align: right; padding: 4px; border: 1px solid #000;">${formatNumber(paymentData.amount_paid_before)} F</td>
                            </tr>
                            <tr>
                                <td style="text-align: left; padding: 4px; border: 1px solid #000;"><strong>Montant payé</strong></td>
                                <td style="text-align: right; padding: 4px; border: 1px solid #000;"><strong>${formatNumber(paymentData.payment_amount)} F</strong></td>
                            </tr>
                            <tr>
                                <td style="text-align: left; padding: 4px; border: 1px solid #000;"><strong>RESTE A PAYER</strong></td>
                                <td style="text-align: right; padding: 4px; border: 1px solid #000;"><strong>${formatNumber(paymentData.remaining_amount)} F</strong></td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Clear float -->
                    <div style="clear: both;"></div>
                </div>
            </div>
        `;
    }

            console.log('Recherche automatique des factures initialisée avec succès');
        }, 500);
    }

    // Fonctionnalités pour le retour de produits
    function initializeReturnFunctionality() {
        console.log('🔄 Initialisation des fonctionnalités de retour...');
        
        const clientSearch = document.getElementById('clientName');
        const invoicesSection = document.getElementById('invoicesSection');
        const returnSection = document.getElementById('returnSection');
        const invoicesList = document.getElementById('invoicesList');
        
        console.log('📋 Éléments trouvés:', {
            clientSearch: !!clientSearch,
            invoicesSection: !!invoicesSection,
            returnSection: !!returnSection,
            invoicesList: !!invoicesList
        });
        
        let selectedClient = null;
        let selectedInvoice = null;
        let returnProducts = [];

        // Recherche de client en temps réel (comme credit-payment)
        if (clientSearch) {
            console.log('✅ Écouteur de recherche ajouté');
            let searchTimeout;
            clientSearch.addEventListener('input', function() {
                console.log('🔍 Recherche de client:', this.value);
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                if (query.length < 2) {
                    console.log('❌ Requête trop courte (< 2 caractères)');
                    if (invoicesSection) {
                        invoicesSection.style.display = 'none';
                    }
                    if (returnSection) {
                        returnSection.style.display = 'none';
                    }
                    return;
                }
                
                searchTimeout = setTimeout(() => {
                    console.log('⏰ Recherche lancée pour:', query);
                    searchClientInvoices(query);
                }, 300);
            });
        } else {
            console.log('❌ clientSearch non trouvé');
        }

        // Fonction de recherche des factures d'un client
        function searchClientInvoices(clientName) {
            console.log('🌐 Appel API pour client:', clientName);
            fetch(`/api/client-invoices/${encodeURIComponent(clientName)}`)
                .then(response => {
                    console.log('📡 Réponse API reçue:', response.status, response.statusText);
                    return response.json();
                })
                .then(invoices => {
                    console.log('📋 Factures reçues:', invoices);
                    if (invoices.error) {
                        console.error('❌ Erreur API:', invoices.error);
                        return;
                    }
                    
                    selectedClient = clientName;
                    console.log('✅ Client sélectionné:', selectedClient);
                    displayInvoices(invoices);
                    if (invoicesSection) {
                        invoicesSection.style.display = 'block';
                        console.log('✅ Section factures affichée');
                    }
                    if (returnSection) {
                        returnSection.style.display = 'none';
                        console.log('❌ Section retour masquée');
                    }
                })
                .catch(error => {
                    console.error('❌ Erreur lors de la recherche des factures:', error);
                });
        }

        // Fonction formatNumber locale
        function formatNumber(number) {
            return new Intl.NumberFormat('fr-FR').format(parseFloat(number));
        }

        // Afficher les factures dans un tableau (comme credit-payment)
        function displayInvoices(invoices) {
            console.log('📊 Affichage des factures:', invoices.length);
            const tableBody = document.getElementById('invoicesTableBody');
            
            if (!tableBody) {
                console.error('❌ invoicesTableBody non trouvé');
                return;
            }
            
            if (invoices.length === 0) {
                console.log('❌ Aucune facture trouvée');
                tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: #666;">Aucune facture trouvée pour ce client</td></tr>';
                return;
            }
            
            console.log('✅ Affichage de', invoices.length, 'factures');

            tableBody.innerHTML = invoices.map(invoice => `
                <tr>
                    <td>#${invoice.id}</td>
                    <td>${invoice.created_at}</td>
                    <td>${formatNumber(invoice.total)} F</td>
                    <td>${formatNumber(invoice.amount_paid)} F</td>
                    <td>${formatNumber(invoice.remaining_amount)} F</td>
                    <td class="status-${invoice.status}">
                        ${invoice.status === 'paid' ? 'Payée' : invoice.status === 'partial' ? 'Partiellement payée' : 'Impayée'}
                    </td>
                    <td>
                        <button type="button" class="btn-sm btn-primary" onclick="selectInvoice(${invoice.id})">
                            <i class="fas fa-arrow-right"></i> Sélectionner
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Sélectionner une facture
        window.selectInvoice = function(invoiceId) {
            console.log('🎯 Sélection de la facture:', invoiceId);
            
            // Retirer la sélection précédente
            document.querySelectorAll('.invoices-table tbody tr').forEach(row => {
                row.style.backgroundColor = '';
            });
            
            // Sélectionner la nouvelle facture
            const selectedRow = document.querySelector(`button[onclick="selectInvoice(${invoiceId})"]`)?.closest('tr');
            if (selectedRow) {
                selectedRow.style.backgroundColor = '#e6f3ff';
                console.log('✅ Facture sélectionnée visuellement');
            } else {
                console.log('❌ Ligne de facture non trouvée');
            }
            
            // Charger les détails de la facture
            console.log('📋 Chargement des détails de la facture...');
            loadInvoiceDetails(invoiceId);
        };

        // Charger les détails d'une facture
        function loadInvoiceDetails(invoiceId) {
            console.log('🔍 Recherche de la facture dans le tableau:', invoiceId);
            // Utiliser les données déjà chargées au lieu de refaire un appel API
            const tableBody = document.getElementById('invoicesTableBody');
            const rows = tableBody.querySelectorAll('tr');
            
            console.log('📋 Nombre de lignes trouvées:', rows.length);
            
            for (let row of rows) {
                const button = row.querySelector(`button[onclick="selectInvoice(${invoiceId})"]`);
                if (button) {
                    console.log('✅ Bouton de facture trouvé');
                    // Extraire les données de la ligne du tableau
                    const cells = row.querySelectorAll('td');
                    if (cells.length >= 6) {
                        console.log('✅ Cellules de facture trouvées:', cells.length);
                        const invoice = {
                            id: parseInt(invoiceId),
                            client: selectedClient,
                            total: cells[2].textContent.replace(' F', '').replace(/\s/g, ''),
                            amount_paid: cells[3].textContent.replace(' F', '').replace(/\s/g, ''),
                            remaining_amount: cells[4].textContent.replace(' F', '').replace(/\s/g, ''),
                            created_at: cells[1].textContent,
                            status: cells[5].textContent.toLowerCase().includes('payée') ? 'paid' : 
                                   cells[5].textContent.toLowerCase().includes('partiellement') ? 'partial' : 'unpaid',
                            products: [] // On va charger les produits séparément
                        };
                        
                        console.log('📊 Facture extraite:', invoice);
                        selectedInvoice = invoice;
                        
                        // Afficher la section de retour
                        if (returnSection) {
                            returnSection.style.display = 'block';
                            console.log('✅ Section retour affichée');
                            // Configurer le bouton de traitement maintenant qu'il est visible
                            setTimeout(() => {
                                setupProcessReturnButton();
                            }, 100);
                        }
                        
                        // Charger les produits de la facture
                        console.log('🛍️ Chargement des produits de la facture...');
                        loadInvoiceProducts(invoiceId);
                        
                        return;
                    } else {
                        console.log('❌ Pas assez de cellules:', cells.length);
                    }
                }
            }
            
            console.error('❌ Facture non trouvée dans le tableau');
        }

        // Charger les produits d'une facture
        function loadInvoiceProducts(invoiceId) {
            console.log('🛍️ Chargement des produits pour la facture:', invoiceId, 'Client:', selectedClient);
            fetch(`/api/client-invoices/${encodeURIComponent(selectedClient)}`)
                .then(response => {
                    console.log('📡 Réponse API produits:', response.status);
                    return response.json();
                })
                .then(invoices => {
                    console.log('📋 Factures reçues pour produits:', invoices.length);
                    const invoice = invoices.find(inv => inv.id === invoiceId);
                    if (invoice && invoice.products) {
                        console.log('✅ Produits trouvés:', invoice.products.length);
                        selectedInvoice.products = invoice.products;
                        displayInvoiceDetails(selectedInvoice);
                        if (returnSection) {
                            returnSection.style.display = 'block';
                            console.log('✅ Section retour affichée après chargement des produits');
                            // Configurer le bouton de traitement maintenant qu'il est visible
                            setTimeout(() => {
                                setupProcessReturnButton();
                            }, 100);
                        }
                    } else {
                        console.error('❌ Produits de la facture non trouvés');
                    }
                })
                .catch(error => {
                    console.error('❌ Erreur lors du chargement des produits:', error);
                });
        }

        // Afficher les détails de la facture
        function displayInvoiceDetails(invoice) {
            document.getElementById('selectedInvoiceInfo').textContent = `#${invoice.id} - ${formatNumber(invoice.total)} F CFA`;
            document.getElementById('invoiceClient').textContent = invoice.client;
            document.getElementById('invoiceDate').textContent = invoice.created_at;
            document.getElementById('invoiceTotal').textContent = formatNumber(invoice.total);

            // Afficher les produits de la facture originale
            const originalProductsTable = document.getElementById('originalProductsTable');
            originalProductsTable.innerHTML = invoice.products.map((product, index) => `
                <tr>
                    <td>${product.name}</td>
                    <td>${product.quantity}</td>
                    <td>${formatNumber(product.price)} F</td>
                    <td>
                        <input type="number" class="form-control" id="returnQty_${index}" 
                               min="0" max="${product.quantity}" value="0" 
                               onchange="updateReturnProduct(${index}, ${product.id}, '${product.name}', ${product.price})">
                    </td>
                    <td>
                        <button type="button" class="btn btn-success btn-sm" 
                                onclick="addReturnProduct(${index}, ${product.id}, '${product.name}', ${product.price})">
                            Ajouter au retour
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Ajouter un produit au retour
        window.addReturnProduct = function(index, productId, productName, price) {
            const quantityInput = document.getElementById(`returnQty_${index}`);
            const quantity = parseInt(quantityInput.value) || 0;
            
            if (quantity <= 0) {
                alert('Veuillez saisir une quantité valide');
                return;
            }

            const existingProduct = returnProducts.find(p => p.product_id === productId);
            if (existingProduct) {
                existingProduct.quantity += quantity;
            } else {
                returnProducts.push({
                    product_id: productId,
                    name: productName,
                    quantity: quantity,
                    price: price,
                    type: 'return'
                });
            }

            updateReturnTable();
            // Remettre à 0 seulement après avoir ajouté au retour
            quantityInput.value = 0;
        };

        // Valider la quantité saisie (appelée sur onchange)
        window.updateReturnProduct = function(index, productId, productName, price) {
            const quantityInput = document.getElementById(`returnQty_${index}`);
            const quantity = parseInt(quantityInput.value) || 0;
            
            // Valider la quantité sans l'ajouter automatiquement
            if (quantity < 0) {
                alert('La quantité ne peut pas être négative');
                quantityInput.value = 0;
                return;
            }
            
            // La quantité est valide, on ne fait rien d'autre
            // L'utilisateur doit cliquer sur "Ajouter au retour" pour l'ajouter
        };

        // Mettre à jour le tableau de retour
        function updateReturnTable() {
            const tableBody = document.getElementById('returnProductsTable');
            const noProductsRow = document.getElementById('noProductsRow');
            
            if (returnProducts.length === 0) {
                if (noProductsRow) {
                    noProductsRow.style.display = '';
                }
                return;
            }
            
            if (noProductsRow) {
                noProductsRow.style.display = 'none';
            }
            
            if (tableBody) {
                tableBody.innerHTML = returnProducts.map((product, index) => `
                    <tr>
                        <td>${product.name}</td>
                        <td>${product.quantity}</td>
                        <td>${formatNumber(product.price)} F</td>
                        <td>${formatNumber(product.quantity * product.price)} F</td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="removeReturnProduct(${index})">
                                Supprimer
                            </button>
                        </td>
                    </tr>
                `).join('') + '<tr id="noProductsRow" style="display:none;"><td colspan="5" style="text-align:center; color:#666;">Aucun produit sélectionné pour le retour</td></tr>';
            }
            
            updateReturnSummary();
        }

        // Supprimer un produit du retour
        window.removeReturnProduct = function(index) {
            returnProducts.splice(index, 1);
            updateReturnTable();
        };

        // Mettre à jour le résumé du retour
        function updateReturnSummary() {
            const totalProducts = returnProducts.reduce((sum, product) => sum + product.quantity, 0);
            const grandTotal = returnProducts.reduce((sum, product) => sum + (product.quantity * product.price), 0);
            
            document.getElementById('totalProducts').textContent = totalProducts;
            document.getElementById('grandTotal').textContent = formatNumber(grandTotal);
        }

        // Gestion des nouveaux produits
        const productSelect = document.getElementById('productSelect');
        const quantityInput = document.getElementById('quantityInput');
        const salePriceInput = document.getElementById('salePriceInput');
        const totalInput = document.getElementById('totalInput');
        const addNewProductBtn = document.getElementById('addNewProduct');

        if (productSelect) {
            productSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    const price = parseFloat(selectedOption.dataset.price);
                    salePriceInput.value = price;
                    calculateTotal();
                }
            });
        }

        if (quantityInput && salePriceInput) {
            [quantityInput, salePriceInput].forEach(input => {
                input.addEventListener('input', calculateTotal);
            });
        }

        function calculateTotal() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(salePriceInput.value) || 0;
            const total = quantity * price;
            totalInput.value = formatNumber(total);
        }

        if (addNewProductBtn) {
            addNewProductBtn.addEventListener('click', function() {
                const productId = productSelect.value;
                const quantity = parseInt(quantityInput.value) || 0;
                const price = parseFloat(salePriceInput.value) || 0;
                
                if (!productId || quantity <= 0 || price <= 0) {
                    alert('Veuillez remplir tous les champs correctement');
                    return;
                }

                const productName = productSelect.options[productSelect.selectedIndex].text.split(' (Stock:')[0];
                
                returnProducts.push({
                    product_id: productId,
                    name: productName,
                    quantity: quantity,
                    price: price,
                    type: 'new'
                });

                updateReturnTable();
                
                // Réinitialiser les champs
                productSelect.value = '';
                quantityInput.value = '';
                salePriceInput.value = '';
                totalInput.value = '';
            });
        }

        // Traitement du retour - chercher le bouton dynamiquement
        function setupProcessReturnButton() {
            console.log('🔍 Recherche du bouton processReturn...');
            const processReturnBtn = document.getElementById('processReturn');
            console.log('🔍 Bouton trouvé:', processReturnBtn);
            
            if (processReturnBtn) {
                console.log('✅ Bouton "Traiter le Retour" trouvé');
                console.log('🔍 Bouton visible:', processReturnBtn.offsetParent !== null);
                console.log('🔍 Bouton disabled:', processReturnBtn.disabled);
                
                // Traitement du retour
                processReturnBtn.onclick = function() {
                    console.log('🚀 CLIC DÉTECTÉ sur "Traiter le Retour"');
                    console.log('📦 Produits de retour:', returnProducts.length);
                    console.log('📋 Facture sélectionnée:', selectedInvoice);
                    
                    if (returnProducts.length === 0) {
                        console.log('❌ Aucun produit de retour');
                        alert('Veuillez ajouter au moins un produit au retour');
                        return;
                    }

                    if (!selectedInvoice) {
                        console.log('❌ Aucune facture sélectionnée');
                        alert('Veuillez sélectionner une facture');
                        return;
                    }

                    console.log('✅ Validation OK, traitement du retour...');
                    
                    // Afficher le formulaire de traitement
                    const returnForm = document.getElementById('returnForm');
                    if (returnForm) {
                        console.log('✅ Formulaire de retour trouvé');
                        
                        // Remplir les champs cachés
                        document.getElementById('originalInvoiceId').value = selectedInvoice.id;
                        document.getElementById('clientId').value = selectedClient;
                        console.log('✅ Champs cachés remplis:', {
                            originalInvoiceId: selectedInvoice.id,
                            clientId: selectedClient
                        });
                        
                        // Ajouter les produits au formulaire
                        const productsInput = document.createElement('input');
                        productsInput.type = 'hidden';
                        productsInput.name = 'products';
                        productsInput.value = JSON.stringify(returnProducts);
                        returnForm.appendChild(productsInput);
                        console.log('✅ Produits ajoutés au formulaire:', returnProducts);
                        
                        // Afficher le formulaire
                        returnForm.style.display = 'block';
                        
                        // Masquer le bouton "Traiter le Retour"
                        processReturnBtn.style.display = 'none';
                        
                        console.log('🚀 Soumission du formulaire...');
                        // Soumettre automatiquement le formulaire
                        returnForm.submit();
                    } else {
                        console.log('❌ Formulaire de retour non trouvé');
                    }
                };
                
                console.log('✅ Bouton configuré avec succès');
            } else {
                console.log('❌ Bouton "Traiter le Retour" non trouvé');
            }
        }

        // Annuler le retour
        const cancelReturnBtn = document.getElementById('cancelReturn');
        if (cancelReturnBtn) {
            cancelReturnBtn.addEventListener('click', function() {
                returnSection.style.display = 'none';
                returnProducts = [];
                selectedInvoice = null;
            });
        }

        // Fonction pour réinitialiser le formulaire de retour
        window.resetReturnForm = function() {
            const returnForm = document.getElementById('returnForm');
            const processReturnBtn = document.getElementById('processReturn');
            
            if (returnForm) {
                returnForm.style.display = 'none';
            }
            
            if (processReturnBtn) {
                processReturnBtn.style.display = 'block';
            }
            
            // Réinitialiser les produits
            returnProducts = [];
            updateReturnTable();
        };

        console.log('🎉 Fonctionnalités de retour initialisées avec succès');
        console.log('📋 Éléments disponibles:', {
            clientSearch: !!clientSearch,
            invoicesSection: !!invoicesSection,
            returnSection: !!returnSection,
            returnForm: !!document.getElementById('returnForm')
        });
    }

    // Fonction pour initialiser les événements de recherche
    function initializeSearchEvents() {
        console.log('🚀 Initialisation des événements de recherche...');
        
        const clientSearch = document.getElementById('clientSearch');
        const dateSearch = document.getElementById('dateSearch');
        const invoiceNumberSearch = document.getElementById('invoiceNumberSearch');
        const searchBtn = document.getElementById('searchBtn');
        const clearBtn = document.getElementById('clearBtn');
        const resultsPanel = document.getElementById('resultsPanel');
        const searchResults = document.getElementById('searchResults');

        console.log('🔍 Éléments DOM trouvés:', {
            clientSearch: !!clientSearch,
            dateSearch: !!dateSearch,
            invoiceNumberSearch: !!invoiceNumberSearch,
            searchBtn: !!searchBtn,
            clearBtn: !!clearBtn,
            resultsPanel: !!resultsPanel,
            searchResults: !!searchResults
        });

        // Fonction de recherche
        function searchInvoices() {
            console.log('🔍 DÉBUT DE LA RECHERCHE');
            
            const client = clientSearch.value.trim();
            const date = dateSearch.value;
            const invoiceNumber = invoiceNumberSearch.value.trim();

            console.log('📋 Paramètres de recherche:', {
                client: client,
                date: date,
                invoiceNumber: invoiceNumber
            });

            if (!client && !date && !invoiceNumber) {
                console.log('❌ Aucun paramètre de recherche fourni');
                alert('Veuillez remplir au moins un champ de recherche');
                return;
            }

            console.log('✅ Paramètres valides, démarrage de la recherche...');

            // Afficher le loading
            searchResults.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:20px;">Recherche en cours...</td></tr>';
            resultsPanel.style.display = 'block';
            
            console.log('📊 Panel de résultats affiché');

            // Construire les paramètres de requête
            const params = new URLSearchParams();
            if (client) params.append('client', client);
            if (date) params.append('date', date);
            if (invoiceNumber) params.append('invoice_number', invoiceNumber);

            console.log('📡 Requête API vers /invoices/search-api avec params:', params.toString());

            // Faire une vraie requête au serveur
            fetch('/invoices/search-api?' + params.toString(), {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('📡 Réponse reçue:', response.status, response.statusText);
                if (!response.ok) {
                    throw new Error('Erreur de recherche: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('📦 Données reçues du serveur:', data);
                const invoices = data.invoices || data || [];
                console.log('📦 Nombre de factures trouvées:', invoices.length);

                if (invoices.length === 0) {
                    console.log('❌ Aucune facture trouvée');
                    searchResults.innerHTML = '<tr><td colspan="8" style="text-align:center; color:#666;">Aucune facture trouvée</td></tr>';
                    return;
                }

                console.log('✅ Affichage des résultats:', invoices.length, 'factures');

                // Afficher les résultats
                const htmlResults = invoices.map(invoice => {
                    // Formater la date si nécessaire
                    let invoiceDate = invoice.created_at;
                    if (invoiceDate) {
                        // Gérer différents formats de date
                        if (invoiceDate.includes('T')) {
                            // Format ISO avec timestamp (2025-11-16T23:33:15.000000Z)
                            const datePart = invoiceDate.split('T')[0];
                            const dateParts = datePart.split('-');
                            invoiceDate = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
                        } else if (invoiceDate.includes('-') && invoiceDate.length === 10) {
                            // Format ISO simple (2025-11-16)
                            const dateParts = invoiceDate.split('-');
                            invoiceDate = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
                        } else if (invoiceDate.includes(' ')) {
                            // Format avec espace (2025-11-16 23:33:15)
                            const datePart = invoiceDate.split(' ')[0];
                            const dateParts = datePart.split('-');
                            invoiceDate = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
                        }
                        // Si déjà au format DD/MM/YYYY, on le garde tel quel
                    }
                    
                    // Déterminer le statut
                    const remaining = parseFloat(invoice.remaining_amount || 0);
                    const paid = parseFloat(invoice.amount_paid || 0);
                    let status = 'unpaid';
                    let statusText = 'Impayée';
                    if (remaining <= 0) {
                        status = 'paid';
                        statusText = 'Payée';
                    } else if (paid > 0) {
                        status = 'partial';
                        statusText = 'Partiellement payée';
                    }

                    return '<tr>' +
                        '<td>#' + invoice.id + '</td>' +
                        '<td>' + (invoice.client || 'N/A') + '</td>' +
                        '<td>' + invoiceDate + '</td>' +
                        '<td>' + formatNumber(invoice.total || 0) + '</td>' +
                        '<td>' + formatNumber(paid) + '</td>' +
                        '<td>' + formatNumber(remaining) + '</td>' +
                        '<td><span class="vb-status-' + status + '">' + statusText + '</span></td>' +
                        '<td><button type="button" class="btn btn-primary btn-sm" onclick="editInvoice(' + invoice.id + ')"><i class="fas fa-edit"></i> Modifier</button></td>' +
                    '</tr>';
                }).join('');

                console.log('📄 HTML généré:', htmlResults.substring(0, 200) + '...');
                
                searchResults.innerHTML = htmlResults;
                console.log('✅ Résultats affichés dans le tableau');
            })
            .catch(error => {
                console.error('❌ Erreur lors de la recherche:', error);
                searchResults.innerHTML = '<tr><td colspan="8" style="text-align:center; color:red;">Erreur lors de la recherche: ' + error.message + '</td></tr>';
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

        // Événements
        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                console.log('🔘 Bouton Rechercher cliqué');
                searchInvoices();
            });
            console.log('✅ Événement click ajouté au bouton Rechercher');
        } else {
            console.log('❌ Bouton Rechercher non trouvé');
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                console.log('🔘 Bouton Effacer cliqué');
                clearSearch();
            });
            console.log('✅ Événement click ajouté au bouton Effacer');
        } else {
            console.log('❌ Bouton Effacer non trouvé');
        }

        // Recherche en temps réel sur le nom du client
        if (clientSearch) {
            clientSearch.addEventListener('input', function() {
                console.log('⌨️ Saisie dans le champ client:', this.value);
                if (this.value.length >= 2) {
                    console.log('🔍 Recherche automatique déclenchée (client)');
                    searchInvoices();
                }
            });
            console.log('✅ Événement input ajouté au champ client');
        } else {
            console.log('❌ Champ client non trouvé');
        }

        // Recherche automatique sur la date
        if (dateSearch) {
            dateSearch.addEventListener('change', function() {
                console.log('📅 Date sélectionnée:', this.value);
                if (this.value) {
                    console.log('🔍 Recherche automatique déclenchée (date)');
                    searchInvoices();
                }
            });
            console.log('✅ Événement change ajouté au champ date');
        } else {
            console.log('❌ Champ date non trouvé');
        }

        // Recherche automatique sur le numéro de facture
        if (invoiceNumberSearch) {
            invoiceNumberSearch.addEventListener('input', function() {
                console.log('🔢 Saisie dans le champ numéro:', this.value);
                if (this.value.length >= 1) {
                    console.log('🔍 Recherche automatique déclenchée (numéro)');
                    searchInvoices();
                }
            });
            console.log('✅ Événement input ajouté au champ numéro');
        } else {
            console.log('❌ Champ numéro non trouvé');
        }

        // Fonction pour éditer une facture
        window.editInvoice = function(invoiceId) {
            console.log('🔄 Édition de la facture #' + invoiceId);
            
            // Afficher un indicateur de chargement
            document.getElementById('main-content').innerHTML = 
                '<div style="padding: 40px; text-align: center;">' +
                '<i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #007bff;"></i>' +
                '<p style="margin-top: 15px;">Chargement des données de la facture...</p>' +
                '</div>';

            // Charger les données réelles de la facture
            fetch(`/invoices/${invoiceId}/edit-form`)
                .then(response => {
                    console.log('📡 Réponse reçue:', response.status, response.statusText);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.text();
                })
                .then(html => {
                    console.log('✅ Données de la facture chargées');
                    document.getElementById('main-content').innerHTML = html;
                    
                    // Réinitialiser les événements après chargement
                    setTimeout(() => {
                        if (typeof initializeInvoiceEdit === 'function') {
                            initializeInvoiceEdit();
                        }
                    }, 100);
                })
                .catch(error => {
                    console.error('❌ Erreur lors du chargement de la facture:', error);
                    
                    // Fallback avec données de démonstration
                    const editContent = '<div style="padding: 20px; background: #f0f0f0; border: 2px solid #ccc;">' +
                        '<h2 style="color: #000080; margin-bottom: 20px;">Modification de Facture #' + invoiceId + '</h2>' +
                        '<div style="background: #ffe6e6; padding: 15px; border: 1px solid #ff6b6b; margin-bottom: 15px;">' +
                            '<h3 style="color: #d63031;">⚠️ Erreur de chargement</h3>' +
                            '<p>Impossible de charger les données de la facture. Affichage des données de démonstration.</p>' +
                            '<p>Erreur: ' + error.message + '</p>' +
                        '</div>' +
                        '<div style="background: white; padding: 15px; border: 1px solid #999; margin-bottom: 15px;">' +
                            '<h3>Informations de la facture</h3>' +
                            '<div style="display: flex; gap: 15px; margin-bottom: 10px;">' +
                                '<div><label>Client:</label><br><input type="text" value="Client de la facture #' + invoiceId + '" style="padding: 5px; width: 200px;"></div>' +
                                '<div><label>Téléphone:</label><br><input type="text" value="65503039" style="padding: 5px; width: 150px;"></div>' +
                            '</div>' +
                        '</div>' +
                        '<div style="background: white; padding: 15px; border: 1px solid #999; margin-bottom: 15px;">' +
                            '<h3>Produits de la facture</h3>' +
                            '<table style="width: 100%; border-collapse: collapse; border: 1px solid #999;">' +
                                '<thead style="background: #e0e0e0;">' +
                                    '<tr><th style="border: 1px solid #999; padding: 8px;">Produit</th>' +
                                    '<th style="border: 1px solid #999; padding: 8px;">Quantité</th>' +
                                    '<th style="border: 1px solid #999; padding: 8px;">Prix unitaire</th>' +
                                    '<th style="border: 1px solid #999; padding: 8px;">Total</th>' +
                                    '<th style="border: 1px solid #999; padding: 8px;">Action</th></tr>' +
                                '</thead>' +
                                '<tbody>' +
                                    '<tr><td style="border: 1px solid #999; padding: 8px;">Produit A (Démo)</td>' +
                                    '<td style="border: 1px solid #999; padding: 8px;"><input type="number" value="2" style="width: 60px; padding: 3px;"></td>' +
                                    '<td style="border: 1px solid #999; padding: 8px;"><input type="number" value="5000" style="width: 80px; padding: 3px;"></td>' +
                                    '<td style="border: 1px solid #999; padding: 8px;">10,000 F</td>' +
                                    '<td style="border: 1px solid #999; padding: 8px;"><button onclick="this.parentElement.parentElement.remove()" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer;">Supprimer</button></td></tr>' +
                                '</tbody>' +
                            '</table>' +
                        '</div>' +
                        '<div style="text-align: center; margin-top: 20px;">' +
                            '<button onclick="goBackToSearch()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; cursor: pointer;">⬅️ Retour</button>' +
                        '</div>' +
                    '</div>';
                    
                    document.getElementById('main-content').innerHTML = editContent;
                });
        };

        // Fonctions utilitaires pour l'édition
        window.addProduct = function() {
            const name = document.getElementById('newProductName').value;
            const qty = document.getElementById('newProductQty').value;
            const price = document.getElementById('newProductPrice').value;
            
            if (!name || !qty || !price) {
                alert('Veuillez remplir tous les champs');
                return;
            }
            
            const table = document.querySelector('tbody');
            const row = table.insertRow();
            row.innerHTML = 
                '<td style="border: 1px solid #999; padding: 8px;">' + name + '</td>' +
                '<td style="border: 1px solid #999; padding: 8px;"><input type="number" value="' + qty + '" style="width: 60px; padding: 3px;"></td>' +
                '<td style="border: 1px solid #999; padding: 8px;"><input type="number" value="' + price + '" style="width: 80px; padding: 3px;"></td>' +
                '<td style="border: 1px solid #999; padding: 8px;">' + (qty * price).toLocaleString() + ' F</td>' +
                '<td style="border: 1px solid #999; padding: 8px;"><button onclick="this.parentElement.parentElement.remove()" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer;">Supprimer</button></td>';
            
            document.getElementById('newProductName').value = '';
            document.getElementById('newProductQty').value = '';
            document.getElementById('newProductPrice').value = '';
        };

        window.saveInvoice = function() {
            alert('Facture sauvegardée avec succès !');
            goBackToSearch();
        };

        window.goBackToSearch = function() {
            window.loadContent('invoice-search');
        };

        // Fonctions pour l'édition de factures
        window.removeProduct = function(button) {
            button.parentElement.parentElement.remove();
            updateSummary();
        };

        window.updateRowTotal = function(input) {
            const row = input.parentElement.parentElement;
            const quantity = parseFloat(row.querySelector('.product-quantity').value) || 0;
            const price = parseFloat(row.querySelector('.product-price').value) || 0;
            const total = quantity * price;
            row.querySelector('.product-total').textContent = total.toLocaleString() + ' F';
            updateSummary();
        };

        window.updateSummary = function() {
            let total = 0;
            const table = document.getElementById('invoiceProductsTable');
            if (table) {
                table.querySelectorAll('tr').forEach(row => {
                    const quantity = parseFloat(row.querySelector('.product-quantity')?.value) || 0;
                    const price = parseFloat(row.querySelector('.product-price')?.value) || 0;
                    total += quantity * price;
                });
            }
            
            const totalInput = document.getElementById('totalInvoice');
            const totalValueInput = document.getElementById('totalInvoiceValue');
            const amountPaidInput = document.getElementById('amountPaid');
            const remainingInput = document.getElementById('remainingAmount');
            const remainingValueInput = document.getElementById('remainingAmountValue');
            
            // Mettre à jour l'affichage
            if (totalInput) totalInput.value = total.toLocaleString() + ' F';
            if (totalValueInput) totalValueInput.value = total;
            
            const amountPaid = parseFloat(amountPaidInput?.value) || 0;
            const remaining = total - amountPaid;
            
            if (remainingInput) remainingInput.value = remaining.toLocaleString() + ' F';
            if (remainingValueInput) remainingValueInput.value = remaining;
        };

        // Fonctions pour la gestion des retours
        window.processReturn = function(button) {
            const row = button.parentElement.parentElement;
            const returnQty = parseInt(row.querySelector('.return-quantity').value) || 0;
            const productName = row.querySelector('td:first-child').textContent;
            
            if (returnQty <= 0) {
                alert('Veuillez entrer une quantité à retourner');
                return;
            }
            
            if (confirm(`Confirmer le retour de ${returnQty} unité(s) de "${productName}" ?`)) {
                // Marquer visuellement comme retourné
                row.style.backgroundColor = '#e8f5e8';
                row.querySelector('.return-quantity').style.backgroundColor = '#d4edda';
                button.textContent = '✅ Retourné';
                button.disabled = true;
                
                updateReturnsSummary();
                alert(`Retour de ${returnQty} unité(s) de "${productName}" traité avec succès !`);
            }
        };

        window.processAllReturns = function() {
            const returns = [];
            let totalReturnValue = 0;
            let totalReturnedProducts = 0;
            
            // Récupérer l'ID de la facture depuis l'URL ou le titre
            const invoiceId = document.querySelector('.invoice-header')?.textContent.match(/#(\d+)/)?.[1];
            if (!invoiceId) {
                alert('Impossible de déterminer l\'ID de la facture');
                return;
            }
            
            document.querySelectorAll('#invoiceProductsTable tr').forEach((row, index) => {
                const returnQty = parseInt(row.querySelector('.return-quantity')?.value) || 0;
                if (returnQty > 0) {
                    const productId = row.getAttribute('data-product-id');
                    const productName = row.querySelector('td:first-child').textContent;
                    const price = parseFloat(row.querySelector('.product-price')?.value) || 0;
                    const returnValue = returnQty * price;
                    
                    returns.push({
                        product_id: productId,
                        product_name: productName,
                        quantity: returnQty,
                        value: returnValue
                    });
                    
                    totalReturnValue += returnValue;
                    totalReturnedProducts += returnQty;
                }
            });
            
            if (returns.length === 0) {
                alert('Aucun produit à retourner');
                return;
            }
            
            if (confirm(`Confirmer le traitement de ${totalReturnedProducts} produit(s) pour une valeur totale de ${totalReturnValue.toLocaleString()} F ?`)) {
                // Envoyer les données au serveur
                fetch(`/invoices/${invoiceId}/process-returns`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    },
                    body: JSON.stringify({ returns: returns })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Tous les retours ont été traités avec succès !\n\n' + 
                              `Produits retournés: ${totalReturnedProducts}\n` +
                              `Valeur totale des retours: ${totalReturnValue.toLocaleString()} F\n` +
                              `Nouveau total de la facture: ${data.data.new_invoice_total.toLocaleString()} F`);
                        
                        // Recharger la page pour voir les changements
                        location.reload();
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors du traitement des retours: ' + error.message);
                });
            }
        };

        window.updateReturnsSummary = function() {
            let totalReturnValue = 0;
            let totalReturnedProducts = 0;
            
            document.querySelectorAll('#invoiceProductsTable tr').forEach(row => {
                const returnQty = parseInt(row.querySelector('.return-quantity')?.value) || 0;
                if (returnQty > 0) {
                    const price = parseFloat(row.querySelector('.product-price')?.value) || 0;
                    totalReturnValue += returnQty * price;
                    totalReturnedProducts += returnQty;
                }
            });
            
            const totalReturnsInput = document.getElementById('totalReturns');
            const returnedProductsInput = document.getElementById('returnedProducts');
            const newTotalInput = document.getElementById('newTotal');
            
            if (totalReturnsInput) totalReturnsInput.value = totalReturnValue.toLocaleString() + ' F';
            if (returnedProductsInput) returnedProductsInput.value = totalReturnedProducts;
            
            // Calculer le nouveau total de la facture
            const originalTotal = parseFloat(document.getElementById('totalInvoiceValue')?.value) || 0;
            const newTotal = originalTotal - totalReturnValue;
            if (newTotalInput) newTotalInput.value = newTotal.toLocaleString() + ' F';
        };

        console.log('🎉 Initialisation des événements de recherche terminée');
    }

    // Exposer les fonctions globalement
    window.initializeCreditPaymentSearch = initializeCreditPaymentSearch;
    window.initializeReturnFunctionality = initializeReturnFunctionality;
    window.initializeSearchEvents = initializeSearchEvents;

    // Les boutons dans debtors.blade.php ont déjà des onclick inline qui fonctionnent
    // Pas besoin de délégation d'événements pour ces boutons spécifiques