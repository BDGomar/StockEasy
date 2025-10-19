<?php

// app/Http/Controllers/InvoiceController.php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // Afficher toutes les factures
    public function index()
    {
        $invoices = Invoice::orderBy('created_at', 'desc')->get(); // Tri décroissant
        return view('invoices.index', compact('invoices'));
    }

    // Afficher une facture spécifique
    public function show($id)
    {
        $invoice = Invoice::with('invoiceProducts.product')->findOrFail($id);
        
        // Convertir le montant en lettres
        $totalInWords = $this->numberToWords($invoice->total);
        
        return view('invoices.show', compact('invoice', 'totalInWords'));
    }

    /**
     * Convertit un nombre en lettres (français)
     */
    private function numberToWords($number)
    {
        $ones = [
            '', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf',
            'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'
        ];

        $tens = [
            '', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'
        ];

        $hundreds = [
            '', 'cent', 'deux cents', 'trois cents', 'quatre cents', 'cinq cents', 'six cents', 'sept cents', 'huit cents', 'neuf cents'
        ];

        $thousands = [
            '', 'mille', 'millions', 'milliards'
        ];

        if ($number == 0) {
            return 'zéro';
        }

        $result = '';
        $integerPart = (int)$number;
        $decimalPart = round(($number - $integerPart) * 100);

        // Gestion des millions
        if ($integerPart >= 1000000) {
            $millions = intval($integerPart / 1000000);
            $result .= $this->convertHundreds($millions, $ones, $tens, $hundreds) . ' millions ';
            $integerPart %= 1000000;
        }

        // Gestion des milliers
        if ($integerPart >= 1000) {
            $thousandsPart = intval($integerPart / 1000);
            if ($thousandsPart == 1) {
                $result .= 'mille ';
            } else {
                $result .= $this->convertHundreds($thousandsPart, $ones, $tens, $hundreds) . ' mille ';
            }
            $integerPart %= 1000;
        }

        // Gestion des centaines, dizaines et unités
        if ($integerPart > 0) {
            $result .= $this->convertHundreds($integerPart, $ones, $tens, $hundreds);
        }

        // Gestion des décimales (centimes)
        if ($decimalPart > 0) {
            $result .= ' virgule ' . $this->convertHundreds($decimalPart, $ones, $tens, $hundreds);
        }

        return trim($result);
    }

    private function convertHundreds($number, $ones, $tens, $hundreds)
    {
        $result = '';

        // Centaines
        if ($number >= 100) {
            $hundred = intval($number / 100);
            if ($hundred == 1) {
                $result .= 'cent';
            } else {
                $result .= $ones[$hundred] . ' cent';
            }
            $number %= 100;
            if ($number > 0) {
                $result .= ' ';
            }
        }

        // Dizaines et unités
        if ($number >= 20) {
            $ten = intval($number / 10);
            $unit = $number % 10;
            
            if ($ten == 7) {
                $result .= 'soixante-' . $ones[$unit + 10];
            } elseif ($ten == 9) {
                $result .= 'quatre-vingt-' . $ones[$unit + 10];
            } else {
                $result .= $tens[$ten];
                if ($unit > 0) {
                    $result .= '-' . $ones[$unit];
                }
            }
        } elseif ($number >= 1) {
            $result .= $ones[$number];
        }

        return $result;
    }
}

