<?php

namespace frontend\widgets;

use Yii;
use yii\base\Widget;
use common\models\ExchangeRate;

class ExchangeRates extends Widget
{
    public function run()
    {
//        $currency = Yii::$app->geo->currencyTitle;
//        $exchangeRates = ExchangeRate::find()
//            ->where(['title' => $currency])
//            ->orWhere(['title' => 'USD'])
//            ->orWhere(['title' => 'EUR'])
//            ->asArray()
//            ->indexBy('title')
//            ->all();
//
//        $currencies = [
//            'EUR' => ($exchangeRates[$currency]['rate'] / $exchangeRates['EUR']['rate']),
//            'USD' => $exchangeRates[$currency]['rate'],
//        ];
//
//
//        return $this->render('exchange-rates', [
//            'currencies' => $currencies,
//            'currencyTitle' => $currency,
//        ]);
    }
}