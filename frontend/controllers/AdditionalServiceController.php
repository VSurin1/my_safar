<?php

namespace frontend\controllers;

use common\helpers\CurrencyHelper;
use Yii;
use yii\web\Controller;

/**
 * Additional Service controller
 */
class AdditionalServiceController extends Controller
{
    public function actionConvertPrice()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $price = Yii::$app->request->post('price');

        return [
            'result' => CurrencyHelper::convertToCurrentCurrency($price),
        ];
    }
}