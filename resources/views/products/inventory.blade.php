<style>
        @page {
            size: A4;
            margin: 8mm;
        }
        
        body {
            font-family: 'MS Sans Serif', 'Arial', sans-serif;
            font-size: 9px;
            line-height: 1.0;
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
            margin-bottom: 5px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            height: 1.5cm !important;
            overflow: hidden;
        }
        
        .company-name {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 1px;
        }
        
        .inventory-title {
            font-size: 12px;
            font-weight: bold;
            margin: 2px 0;
        }
        
        .inventory-date {
            font-size: 9px;
            margin-bottom: 1px;
        }
        
        .account-type {
            font-size: 8px;
            margin-bottom: 2px;
        }
        
        .system-info {
            font-size: 7px;
            color: #666;
            margin-bottom: 1px;
        }
        
        .generation-info {
            font-size: 7px;
            color: #666;
            margin-bottom: 1px;
        }
        
        .page-info {
            font-size: 7px;
            color: #666;
            text-align: right;
        }
        
        .inventory-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        
        .inventory-table th {
            background-color: #c0c0c0;
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            height: 2cm;
        }
        
        .inventory-table td {
            border: 1px solid #000;
            padding: 1px 3px;
            font-size: 10px;
            height: 1cm;
            vertical-align: middle;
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
            height: 0.35cm !important;
        }
        
        .data-row:first-child td {
            border-top: 1px solid #000;
        }
        
        .data-row:last-child td {
            border-bottom: 1px solid #000;
        }
        
        .footer-row {
            background-color: #c0c0c0;
            font-weight: bold;
            border: 1px solid #000;
        }
        
        .footer-row td {
            padding: 2px 3px;
            text-align: center;
            height: 0.4cm;
        }
        
        .summary-row {
            background-color: #a0a0a0;
            font-weight: bold;
            border: 1px solid #000;
        }
        
        .summary-row td {
            padding: 2px 3px;
            text-align: center;
            height: 0.4cm;
        }
        
        .report-row {
            background-color: #e0e0e0;
            font-weight: bold;
            border: 1px solid #000;
        }
        
        .report-row td {
            padding: 2px 3px;
            text-align: center;
            height: 0.4cm;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .no-print {
            display: block;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            body {
                font-size: 8px;
            }
            
            .inventory-container {
                max-width: none;
                margin: 0;
            }
        }
        
        .filter-section {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        
        .btn {
            padding: 8px 16px;
            border: 1px solid #007bff;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
        }
        
        .form-control {
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
    <div class="inventory-container">

        @if($products->count() > 0)
            @php
                $productsPerPage = 50;
                $totalPages = ceil($products->count() / $productsPerPage);
                $currentPage = 1;

            @endphp

            @for($page = 1; $page <= $totalPages; $page++)
                @php
                    $startIndex = ($page - 1) * $productsPerPage;
                    $endIndex = min($startIndex + $productsPerPage, $products->count());
                    $pageProducts = $products->slice($startIndex, $productsPerPage);
                    
                    // S'assurer qu'on a exactement 40 lignes de produits
                    $actualProductCount = $pageProducts->count();
                    $neededLines = 51;
                    $emptyLines = max(0, $neededLines - $actualProductCount);
                    
                    // Calculer les totaux cumulés jusqu'à cette page
                    $cumulativeProducts = $products->slice(0, $endIndex);
                    $cumulativeQuantity = $cumulativeProducts->sum('quantity');
                    $cumulativeTotalValue = $cumulativeProducts->sum(function($product) { return $product->quantity * $product->price; });
                    $cumulativeAveragePrice = $cumulativeProducts->avg('price');
                    
                    // Calculer les totaux de la page courante pour "A reporter" en fin de page
                    $pageQuantity = $pageProducts->sum('quantity');
                    $pageTotalValue = $pageProducts->sum(function($product) { return $product->quantity * $product->price; });
                    $pageAveragePrice = $pageProducts->avg('price');
                @endphp

                @if($page > 1)
                    <div class="page-break"></div>
                @endif

                <!-- En-tête de page -->
                <div class="header" style="border: 1px solid #000; height: 2cm !important;">
                    <div class="company-name">ENERGIE KOANDA</div>
                    <div class="inventory-title">Inventaire: {{ $magasinId ? $magasins->where('id', $magasinId)->first()->nom ?? 'Magasin sélectionné' : 'Tous les magasins' }}</div>
                    <div class="inventory-date">Au {{ now()->format('d/m/y') }}</div>
                    <div class="account-type">Tenue de compte : FCFA</div>
                    <div class="system-info">EasyStock by DigitGroup</div>
                    <div class="generation-info">Date de tirage {{ now()->format('d/m/y') }} à {{ now()->format('H:i:s') }}</div>
                    <div class="page-info">Page : {{ $page }}</div>
                </div>

                <!-- Tableau d'inventaire -->
                <table class="inventory-table">
                    <thead>
                        <tr>
                            <th class="reference-col">Référence<br>De L'article</th>
                            <th class="designation-col">Désignation</th>
                            <th class="quantity-col">Qtés<br>En Stock</th>
                            <th class="unit-price-col">P.R.<br>Unitaire</th>
                            <th class="total-price-col">P.R.<br>Global</th>
                            <th class="category-col">M</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($page > 1)
                            @php
                                // Récupérer les totaux cumulés de la page précédente
                                $previousPageEndIndex = ($page - 1) * $productsPerPage;
                                $previousCumulativeProducts = $products->slice(0, $previousPageEndIndex);
                                $previousCumulativeQuantity = $previousCumulativeProducts->sum('quantity');
                                $previousCumulativeTotalValue = $previousCumulativeProducts->sum(function($product) { return $product->quantity * $product->price; });
                                $previousCumulativeAveragePrice = $previousCumulativeProducts->avg('price');
                            @endphp
                            <!-- Ligne "A reporter" en début de page (sauf page 1) -->
                            <tr class="report-row">
                                <td class="reference-col">A reporter</td>
                                <td class="designation-col"></td>
                                <td class="quantity-col">{{ $previousCumulativeQuantity }}</td>
                                <td class="unit-price-col">{{ number_format($previousCumulativeAveragePrice, 0, ',', ' ') }}</td>
                                <td class="total-price-col">{{ number_format($previousCumulativeTotalValue, 0, ',', ' ') }}</td>
                                <td class="category-col"></td>
                            </tr>
                        @endif
                        @foreach($pageProducts as $product)
                            <tr class="data-row">
                                <td class="reference-col">{{ $product->reference ? $product->reference->reference : ($product->reference_id ? 'REF-' . $product->reference_id : 'N/A') }}</td>
                                <td class="designation-col">{{ $product->name }}</td>
                                <td class="quantity-col">{{ $product->quantity }}</td>
                                <td class="unit-price-col">{{ number_format($product->price, 0, ',', ' ') }}</td>
                                <td class="total-price-col">{{ number_format($product->quantity * $product->price, 0, ',', ' ') }}</td>
                                <td class="category-col">C</td>
                            </tr>
                        @endforeach
                        
                     
    
                        <!-- Ligne "A reporter" - TOUJOURS à la fin de chaque page -->
                        <tr class="footer-row">
                            <td class="reference-col">A reporter</td>
                            <td class="designation-col"></td>
                            <td class="quantity-col">{{ $cumulativeQuantity }}</td>
                            <td class="unit-price-col">{{ number_format($cumulativeAveragePrice, 0, ',', ' ') }}</td>
                            <td class="total-price-col">{{ number_format($cumulativeTotalValue, 0, ',', ' ') }}</td>
                            <td class="category-col"></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pied de page avec résumé - SEULEMENT sur la dernière page -->
                @if($page == $totalPages)
                    <table class="inventory-table" style="margin-top: 20px;">
                        <tbody>
                            <tr class="summary-row">
                                <td class="reference-col">qtité des {{ $totalProducts }} produits listés</td>
                                <td class="designation-col"></td>
                                <td class="quantity-col">{{ $products->sum('quantity') }}</td>
                                <td class="unit-price-col">{{ number_format($averagePrice, 0, ',', ' ') }}</td>
                                <td class="total-price-col">{{ number_format($totalValue, 0, ',', ' ') }}</td>
                                <td class="category-col"></td>
                            </tr>
                            
                        </tbody>
                    </table>
                @endif
            @endfor
        @else
            <div class="header">
                <div class="company-name">ENERGIE KOANDA</div>
                <div class="inventory-title">Inventaire: {{ $magasinId ? $magasins->where('id', $magasinId)->first()->nom ?? 'Magasin sélectionné' : 'Tous les magasins' }}</div>
                <div class="inventory-date">Au {{ now()->format('d/m/y') }}</div>
                <div class="account-type">Tenue de compte : FCFA</div>
                <div class="system-info">EasyStock by DigitGroup</div>
                <div class="generation-info">Date de tirage {{ now()->format('d/m/y') }} à {{ now()->format('H:i:s') }}</div>
            </div>
            
            <div style="text-align: center; padding: 50px; font-size: 16px;">
                Aucun produit trouvé pour ce magasin.
            </div>
        @endif
    </div>
