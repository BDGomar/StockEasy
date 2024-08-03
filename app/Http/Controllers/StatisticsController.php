<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function showStatistics()
    {
        // Préparer les données pour le graphique circulaire
        $productData = History::select('product_name', DB::raw('SUM(quantity) as total_quantity'))
            ->where('type', 'sortie')
            ->groupBy('product_name')
            ->get();

        // Préparer les labels et les données
        $labels = $productData->pluck('product_name')->toArray();
        $data = $productData->pluck('total_quantity')->toArray();

        // Générer une palette de 100 couleurs aléatoires
        function generateRandomColors($numColors) {
            $colors = [];
            for ($i = 0; $i < $numColors; $i++) {
                $colors[] = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
            }
            return $colors;
        }

        $backgroundColors = generateRandomColors(100);

        // Créer l'URL de QuickChart
        $chartUrl = 'https://quickchart.io/chart?c=' . urlencode(json_encode([
            'type' => 'pie',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'data' => $data,
                        'backgroundColor' => $backgroundColors, // Couleurs générées
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'plugins' => [
                    'tooltip' => [
                        'callbacks' => [
                            'label' => 'function(tooltipItem) { return tooltipItem.label + ": " + tooltipItem.raw; }',
                        ],
                    ],
                    'legend' => [
                        'position' => 'top',
                    ],
                ],
            ],
        ]));

        return view('products.statistics', ['chartUrl' => $chartUrl]);
    }
}
