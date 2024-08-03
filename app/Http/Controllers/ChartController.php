<?php

namespace App\Http\Controllers;

use PHPlot;
use Illuminate\Http\Request;
use App\Models\History;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function showPieChart()
    {
        // Préparer les données pour le graphique circulaire
        $productData = History::select('product_name', DB::raw('SUM(quantity) as total_quantity'))
            ->where('type', 'sortie')
            ->groupBy('product_name')
            ->get();

        // Préparer les données pour PHPlot
        $data = [];
        foreach ($productData as $item) {
            $data[] = [$item->product_name, $item->total_quantity];
        }

        // Chemins des fichiers
        $dataFile = storage_path('app/public/data.csv');
        $imageFile = public_path('charts/pie_chart.png');

        // Créer les répertoires si nécessaire
        if (!is_dir(public_path('charts'))) {
            mkdir(public_path('charts'), 0755, true);
        }

        // Enregistrer les données dans un fichier CSV
        $handle = fopen($dataFile, 'w');
        foreach ($data as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);

        // Générer le graphique
        $this->generateChart($dataFile, $imageFile);

        // Vérifiez si le fichier image a été créé
        if (!file_exists($imageFile)) {
            abort(404, 'Image not found.');
        }

        // Afficher la vue avec le graphique
        return view('charts.pie_chart');
    }

    private function generateChart($dataFile, $imageFile)
    {
        require_once public_path('libraries/phplot/phplot.php');

        $plot = new PHPlot(800, 600);
        $plot->SetDataType('text-data');
        $plot->SetDataValues(array_map('str_getcsv', file($dataFile)));
        $plot->SetPlotType('pie');
        $plot->SetTitle('Diagramme Circulaire des Sorties de Produits');

        // Sauvegarder le graphique comme image
        $plot->SetFileFormat('png');
        $plot->SetOutputFile($imageFile);
        $plot->DrawGraph();
    }
}
