<?php
namespace console\controllers;

use common\models\ExchangeRate;
use yii\console\Controller;

// 05 01 * * * /usr/bin/php /home/admin/web/site.ua/public_html/yii2/yii exchange-rate/index
class ExchangeRateController extends Controller
{
    public function actionIndex()
    {
        $rateToDay = $this->getRate('https://www.nbkr.kg/XML/daily.xml');
        $rateToWeekly = $this->getRate('https://www.nbkr.kg/XML/weekly.xml');

        $usdToRub = $rateToDay['USD'] / $rateToDay['RUB'];
        $usdToKzt = $rateToDay['USD'] / $rateToDay['KZT'];
        $usdToKgs = $rateToDay['USD'];
        $usdToUzs = $rateToDay['USD'] / $rateToWeekly['UZS'];

        if ($usdToKzt > 0) {
            $model = ExchangeRate::findOne(['slug' => 'kzt']);
            $model->rate = $usdToKzt;
            $model->save();
        }

        if ($usdToKgs > 0) {
            $model = ExchangeRate::findOne(['slug' => 'kgs']);
            $model->rate = $usdToKgs;
            $model->save();
        }

        if ($usdToUzs > 0) {
            $model = ExchangeRate::findOne(['slug' => 'uzs']);
            $model->rate = $usdToUzs;
            $model->save();
        }

        if ($usdToRub > 0) {
            $model = ExchangeRate::findOne(['slug' => 'rub']);
            $model->rate = $usdToRub;
            $model->save();
        }

        echo 'Валюта сохранена';
        return true;
    }

    private function getRate($link)
    {
        $rateContent = file_get_contents($link);
        $xmlRate = simplexml_load_string($rateContent);
        $jsonRate = json_decode(json_encode($xmlRate), true);

        $rate = array();
        foreach ($jsonRate['Currency'] as $currency) {
            $isoCode = $currency['@attributes']['ISOCode'];
            $value = floatval(str_replace(',', '.', $currency['Value']));
            $rate[$isoCode] = $value;
        }

        return $rate;
    }
}