<?php

namespace common\helpers;

class GuestPluralization
{
    public static function handle($count)
    {
        $forms = array(
            \Yii::t('app', 'гость'),
            \Yii::t('app', 'гостя'),
            \Yii::t('app', 'гостей')
        );

        $count = abs($count);
        $lastDigit = $count % 10;
        $secondLastDigit = ($count / 10) % 10;

        if ($lastDigit === 1 && $secondLastDigit !== 1) {
            return $forms[0];  // Форма для одного
        } elseif ($lastDigit >= 2 && $lastDigit <= 4 && ($secondLastDigit !== 1 || $secondLastDigit === 0)) {
            return $forms[1];  // Форма для 2-4
        } else {
            return $forms[2];  // Форма для 5 і більше
        }
    }
}