<?php

namespace common\components;

class PercentageHelper
{
    /**
     * Вычисляет процент от суммы.
     *
     * @param float $amount Сумма, от которой нужно вычислить процент.
     * @param float $percent Процент для вычисления.
     *
     * @return float Вычисленный процент.
     */
    public static function calculate(float $amount, float $percent)
    {
        $result = $amount;

        return ($result * $percent) / 100;
    }
}
