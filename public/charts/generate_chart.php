<?php
require_once '/Users/omar/Desktop/Projet_Laravel/CHU/libraries/phplot/phplot.php';


$data = [
    ['Label1', 10],
    ['Label2', 20],
    ['Label3', 30],
];

$plot = new PHPlot(800, 600);
$plot->SetDataType('text-data');
$plot->SetDataValues($data);
$plot->SetPlotType('pie');
$plot->SetTitle('Example Pie Chart');
$plot->SetOutputFile('chart.png');
$plot->DrawGraph();

header('Content-Type: image/png');
readfile('chart.png');
?>
