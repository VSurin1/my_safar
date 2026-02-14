<?php

namespace common\helpers;

class FlightsHelper
{
    public static function alternateMerge($array1, $array2) {
        $result = [];
        $count1 = count($array1);
        $count2 = count($array2);
        $maxCount = max($count1, $count2);
    
        for ($i = 0; $i < $maxCount; $i++) {
            if ($i < $count1) {
                $result[] = $array1[$i];
            }
            if ($i < $count2) {
                $result[] = $array2[$i];
            }
        }
    
        return $result;
    }
}