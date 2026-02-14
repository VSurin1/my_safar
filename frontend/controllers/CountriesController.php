<?php


namespace frontend\controllers;


use frontend\models\form\CountryForm;
use Yii;
use yii\data\ArrayDataProvider;
use yii\web\Controller;

class CountriesController extends Controller
{
    public function actionIndex()
    {
        $model = new CountryForm();

        $dataProvider = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $dataProvider = new ArrayDataProvider([
                'allModels' => $model->find(),
                'pagination' => [
                    'pageSize' => 5,
                ],
            ]);
        }

        // TODO: move search res to separate file for ajax render
        /*if (Yii::$app->request->isAjax) {
            return $this->renderAjax('../basket/items/' . HotelBasket::TEMPLATE, [
                'dataProvider' => $dataProvider,
            ]);
        }*/

        return $this->render('index', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }
}
?>
