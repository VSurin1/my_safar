<?php
namespace console\controllers;

use common\models\ExchangeRate;
use yii\console\Controller;

// 05 01 * * * /usr/bin/php /home/admin/web/site.ua/public_html/yii2/yii exchange-rate/index
class ExchangeRateController extends Controller
{
    public function actionIndex()
    {
        echo 1111;

        return true;
    }

    public function actionTest()
    {
        echo 1212;
        die;
    }
}