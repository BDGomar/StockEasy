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
.btn-danger { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.btn-warning { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.btn-export { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; color:#000; background:#c0c0c0; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; padding:4px 10px; }
.search-box { font-family: Tahoma, Arial, sans-serif; font-size:12px; padding:6px 8px; border:2px solid #fff; border-right-color:#404040; border-bottom-color:#404040; background:#fff; }
.alert-success { background:#e6ffe6; border:1px solid #4caf50; padding:8px; margin-bottom:12px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; }

/* Tableau Visual Basic */
.vb-table-container { background:#fff; border:2px solid #808080; border-top-color:#fff; border-left-color:#fff; margin-bottom:12px; }
.vb-table { width:100%; border-collapse:collapse; font-family: Tahoma, Arial, sans-serif; font-size:12px; }
.vb-table thead { background:#000080; color:#fff; }
.vb-table th { padding:8px 12px; text-align:left; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size:12px; font-weight:bold; border:1px solid #404040; }
.vb-table td { padding:6px 12px; border:1px solid #808080; font-family: Tahoma, Arial, sans-serif; font-size:12px; }
.vb-table tbody tr:nth-child(even) { background:#f0f0f0; }
.vb-table tbody tr:hover { background:#e6f3ff; }
.vb-table .low-stock { background:#ffe6e6; color:#6b0000; }

/* Contrôles */
.table-controls { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
.export-buttons { display:flex; gap:8px; }
</style>
<div class="vb-window">
    <div class="vb-titlebar">Gestion des Produits</div>

    <div class="vb-panel">
        <div class="vb-field-row">
            <div class="vb-field">
                <button onclick="loadContent('entry')" class="btn-primary">
                    <i class="fas fa-plus"></i> Ajouter un produit
                </button>
            </div>
            <div class="vb-field">
                <button onclick="openTransferModal()" class="btn-primary">
                    <i class="fas fa-exchange-alt"></i> Transfert de stock
                </button>
            </div>
            <div class="vb-field">
                <button class="btn-export print" onclick="window.printTable()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
            </div>
        </div>
    </div>


    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tableau des produits -->
    <div class="vb-table-container">
        <table class="vb-table" id="productsTable">
               <thead>
                   <tr>
                        <th style="width: 15%;">
                           <i class="fas fa-barcode"></i> Désignation
                       </th>
                       <th style="width: 20%;">
                           <i class="fas fa-box"></i> Référence 
                       </th>
                       
                       <th style="width: 12%;">
                           <i class="fas fa-layer-group"></i> Quantité
                       </th>
                       <th style="width: 12%;">
                           <i class="fas fa-dollar-sign"></i> Pr.Unit
                       </th>
                       <th style="width: 12%;">
                           <i class="fas fa-dollar-sign"></i> Pr.Total
                       </th>
                       {{-- @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock')
                       <th style="width: 26%;">
                           <i class="fas fa-cogs"></i> Actions
                       </th>
                       @endif --}}
                   </tr>
               </thead>
               <tbody>
                   @forelse ($products as $product)
                       <tr class="{{ $product->quantity <= 20 ? 'low-stock' : '' }}">
                           <td>
                               <strong>{{ $product->name }}</strong>
                           </td>
                           <td>
                               <span style="font-family: 'Courier New', monospace; font-weight: bold; color: #495057; font-size: 13px;" title="Debug: {{ $product->reference_name ?? 'NULL' }}">
                                   {{ $product->reference_name ?? 'N/A' }}
                               </span>
                           </td>
                        
                           <td>
                               <span style="font-weight: bold; color: {{ $product->quantity <= 20 ? '#d32f2f' : '#1976d2' }};">
                                   {{ $product->quantity }}
                               </span>
                               @if($product->quantity <= 20)
                                   <i class="fas fa-exclamation-triangle" style="color: #d32f2f; margin-left: 5px;" title="Stock faible"></i>
                               @endif
                           </td>
                           
                           <td>
                               <strong>{{ number_format($product->price, 0) }} F CFA</strong>
                           </td>
                           <td>
                               <strong>{{ number_format($product->price * $product->quantity, 0) }} CFA</strong>

                           </td>
                           {{-- @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Gestionnaire de Stock')
                           <td>
                               <div style="display: flex; gap: 8px; align-items: center; flex-wrap: nowrap;">
                                   <a href="{{ route('products.edit', $product->id) }}" 
                                      class="btn-warning" 
                                      title="Modifier">
                                       <i class="fas fa-edit"></i> Modifier
                                   </a>
                                   <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline-block; margin: 0;">
                                       @csrf
                                       @method('DELETE')
                                       <button type="submit" 
                                               class="btn-danger" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')"
                                               title="Supprimer">
                                           <i class="fas fa-trash"></i> Supprimer
                                       </button>
                                   </form>
                               </div>
                           </td>
                           @endif --}}
                       </tr>
                   @empty
                       <tr>
                           <td colspan="5" class="text-center">
                               Aucun produit trouvé
                           </td>
                       </tr>
                   @endforelse
               </tbody>
           </table>
       </div>

    </div>

    <!-- Scripts simples -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    <script>
        function goBack() {
            window.history.back();
        }

        // Fonction de recherche simple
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

        // Fonction d'impression avec style Visual Basic
        function printTable() {
            // Créer une version imprimable
            const printWindow = window.open('', '_blank');
            const table = document.querySelector('.vb-table');
            if (!table) {
                alert('Aucun tableau à imprimer trouvé');
                return;
            }
            
            const tableClone = table.cloneNode(true);

            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Liste des Produits</title>
                    <style>
                        body { 
                            font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; 
                            margin: 10px; 
                            color: #000;
                            font-size: 10px;
                            background: #c0c0c0;
                        }
                        h1 { 
                            text-align: center; 
                            color: #fff; 
                            background: #000080;
                            margin: -10px -10px 15px -10px;
                            padding: 8px;
                            font-size: 14px;
                            font-weight: bold;
                        }
                        table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin-top: 10px; 
                            background: #fff;
                            border: 2px solid #808080;
                            border-top-color: #fff;
                            border-left-color: #fff;
                            font-size: 10px;
                        }
                        th, td { 
                            border: 1px solid #808080; 
                            padding: 4px 6px; 
                            text-align: left; 
                            font-size: 10px;
                            font-family: Tahoma, Arial, sans-serif;
                        }
                        th { 
                            background-color: #000080; 
                            color: white; 
                            font-weight: bold; 
                            font-family: "MS Sans Serif", Tahoma, Arial, sans-serif;
                            font-size: 10px;
                        }
                        tr:nth-child(even) { 
                            background-color: #f0f0f0; 
                        }
                        .low-stock { 
                            background-color: #ffe6e6 !important; 
                            color: #6b0000 !important; 
                        }
                        .print-info {
                            text-align: center;
                            margin-bottom: 10px;
                            color: #404040;
                            font-size: 9px;
                            font-family: "MS Sans Serif", Tahoma, Arial, sans-serif;
                        }
                        @media print {
                            body { 
                                margin: 0; 
                                font-size: 9px;
                                background: white;
                            }
                            h1 { 
                                font-size: 12px; 
                                margin-bottom: 10px;
                            }
                            table { 
                                font-size: 9px;
                                margin-top: 8px;
                            }
                            th, td { 
                                padding: 3px 4px; 
                                font-size: 9px;
                            }
                            th { 
                                font-size: 9px;
                            }
                            .print-info { 
                                display: none; 
                            }
                        }
                    </style>
                </head>
                <body>
                    <h1>Liste des Produits</h1>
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

        // Rendre la fonction accessible globalement
        window.printTable = printTable;

        // Fonction d'export PDF
        function exportToPDF() {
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
            
            // Préparer les données du tableau
            const tableData = [];
            const tableColumns = ['Nom', 'Référence', 'Qté', 'Pr.unit'];
            
            $('#productsTable tbody tr:visible').each(function() {
                const row = $(this);
                const cells = row.find('td');
                s
                if (cells.length > 0) {
                    const name = cells.eq(0).text().trim();
                    const reference = cells.eq(1).text().trim();
                    const category = cells.eq(2).text().trim();
                    const quantity = cells.eq(3).text().trim();
                    const price = cells.eq(4).text().trim();
                    
                    tableData.push([name, reference, category, quantity, price]);
                }
            });
            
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

        // Rendre la fonction accessible globalement
        window.exportToPDF = exportToPDF;

        // Initialisation
        $(document).ready(function() {
            // Recherche en temps réel
            $('#searchInput').on('keyup', searchProducts);
            
            // Animation pour les boutons
            $('.btn-warning, .btn-danger').on('mouseenter', function() {
                $(this).css('transform', 'translateY(-2px)');
            }).on('mouseleave', function() {
                $(this).css('transform', 'translateY(0)');
            });

            // Les boutons utilisent maintenant onclick directement
        });
    </script>

   <!-- <div class="vb-actions" style="display:flex; gap:8px; justify-content:center; margin-top:12px;">
        <button class="btn-primary" onclick="goBack()">Retour</button>
    </div>-->
</div>

<!-- Modal pour le transfert de stock -->
<div id="transferModal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2><i class="fas fa-exchange-alt"></i> Transfert de Stock entre Magasins</h2>
            <span class="close" onclick="closeTransferModal()">&times;</span>
        </div>
        <div class="modal-body">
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

            <form action="{{ route('products.transfer') }}" method="POST" id="transferForm">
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
                    <select name="to_magasin_id" id="to_magasin_id" class="vb-input" required>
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

                <div class="vb-actions" style="display:flex; gap:8px; justify-content:flex-end; margin-top:15px;">
                    <button type="button" onclick="closeTransferModal()">Annuler</button>
                    <button type="submit" id="submit_btn" disabled>Effectuer le transfert</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="application/json" id="products-data">
@json($productsForTransfer)
</script>

<style>
/* Styles pour le modal */
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    backdrop-filter: blur(2px);
}

.modal-content {
    background-color: #c0c0c0;
    margin: 5% auto;
    padding: 0;
    border: 2px solid #fff;
    border-right-color: #404040;
    border-bottom-color: #404040;
    width: 90%;
    max-width: 600px;
    box-shadow: 4px 4px 8px rgba(0,0,0,0.3);
}

.modal-header {
    background: linear-gradient(#000080, #0000a0);
    color: #fff;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #000;
}

.modal-header h2 {
    margin: 0;
    font-family: "MS Sans Serif", Tahoma, Arial, sans-serif;
    font-size: 16px;
}

.close {
    color: #fff;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    line-height: 1;
}

.close:hover {
    color: #ccc;
}

.modal-body {
    padding: 20px;
}

/* Styles VB pour les éléments du modal */
.vb-field { margin-bottom: 15px; }
.vb-label { display: block; margin-bottom: 5px; font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size: 12px; font-weight: bold; }
.vb-input { width: 100%; padding: 8px; border: 2px solid #fff; border-right-color: #404040; border-bottom-color: #404040; background: #fff; font-family: Tahoma, Arial, sans-serif; box-sizing: border-box; }
.vb-help { color: #404040; font-size: 11px; margin-top: 3px; }
.vb-info { background: #e6f3ff; color: #0066cc; border: 1px solid #0066cc; padding: 10px; margin-bottom: 10px; }
.vb-success { background: #e6ffe6; color: #006b00; border: 1px solid #00a000; padding: 8px; margin-bottom: 10px; }
.vb-errors { background: #ffe6e6; color: #6b0000; border: 1px solid #a00000; padding: 8px; margin-bottom: 10px; }
.vb-actions button { font-family: "MS Sans Serif", Tahoma, Arial, sans-serif; font-size: 12px; color: #000; background: #c0c0c0; border: 2px solid #fff; border-right-color: #404040; border-bottom-color: #404040; padding: 6px 12px; cursor: pointer; }
.vb-actions button:hover { filter: brightness(0.95); }
.vb-actions button:disabled { background: #a0a0a0; color: #666; cursor: not-allowed; }
</style>
