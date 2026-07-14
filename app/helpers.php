<?php

if (!function_exists('convertNumberToWords')) {
function convertNumberToWords($number)
{
    $no = floor($number);
    $point = round($number - $no, 2) * 100;
    $hundred = null;
    $digits_1 = strlen($no);
    $i = 0;
    $str = array();
    $words = array(
        '0' => '', '1' => 'One', '2' => 'Two',
        '3' => 'Three', '4' => 'Four', '5' => 'Five',
        '6' => 'Six', '7' => 'Seven', '8' => 'Eight',
        '9' => 'Nine', '10' => 'Ten', '11' => 'Eleven',
        '12' => 'Twelve', '13' => 'Thirteen', '14' => 'Fourteen',
        '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
        '18' => 'Eighteen', '19' => 'Nineteen', '20' => 'Twenty',
        '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
        '60' => 'Sixty', '70' => 'Seventy', '80' => 'Eighty',
        '90' => 'Ninety'
    );

    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');

    while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number_part = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;

        if ($number_part) {
            $plural = '';
            $hundred = (($i == 3 && $str) ? ' and ' : '');

            if ($number_part < 21) {
                $str[] = $words[$number_part] . ' ' . $digits[count($str)] . $plural . ' ' . $hundred;
            } else {
                $str[] =
                    $words[floor($number_part / 10) * 10] . ' ' .
                    $words[$number_part % 10] . ' ' .
                    $digits[count($str)] .
                    $plural . ' ' . $hundred;
            }
        }
    }

    $result = implode('', array_reverse($str));
    $rupees = trim($result) . " Rupees";

    if ($point > 0) {
        return $rupees . " and " . ($point) . " Paise Only";
    } else {
        return $rupees . " Only";
    }
}
}
