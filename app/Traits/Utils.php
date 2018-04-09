<?php
/**
 * Created by PhpStorm.
 * User: Jaime Correa
 * Date: 22/03/2018
 * Time: 12:56
 */

namespace App\Traits;


trait Utils
{
    /**
     * https://stackoverflow.com/questions/14994941/numbers-to-roman-numbers-with-php
     * Dec 7 '17 at 9:26
     * Alex
     *
     * @param $number
     * @return string
     */
    function numberToRomanRepresentation($number)
    {
        $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
        $returnValue = '';
        while ($number > 0) {
            foreach ($map as $roman => $int) {
                if ($number >= $int) {
                    $number -= $int;
                    $returnValue .= $roman;
                    break;
                }
            }
        }
        return $returnValue;
    }
}