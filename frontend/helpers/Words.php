<?php

namespace frontend\helpers;

class Words
{
    /**
     * Склонение слов
     * 
     * @param $n // Число
     * @param $one // иначе если оканчивается на 1
     * @param $few // иначе если число оканчивается на 2,3,4
     * @param $many // если число принадлежит отрезку [11;19]
     *
     * @return mixed
     */
    static function trueWordForm($n, $one, $few, $many, $withCount = true)
    {
        $nOrigin = $n;
        $n = abs($n) % 100;
        $n_x = $n % 10;

        if ($n > 10 && $n < 20) //
            return $withCount ? $nOrigin . ' ' . $many : $many;
        if ($n_x > 1 && $n_x < 5)
            return $withCount ? $nOrigin . ' ' . $few : $few;
        if ($n_x == 1)
            return $withCount ? $nOrigin . ' ' . $one : $one;

        return $withCount ? $nOrigin . ' ' . $many : $many;
    }
}