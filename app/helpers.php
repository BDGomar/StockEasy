<?php

if (!function_exists('numberToWords')) {
    /**
     * Convertit un nombre en lettres (français)
     */
    function numberToWords($number)
    {
        return \App\Helpers\NumberToWordsHelper::convert($number);
    }
}
