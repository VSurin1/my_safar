<?php

namespace frontend\controllers;

use common\models\PlaneFlightRouteSet;
use Yii;
use yii\base\Model;
use yii\db\Exception;
use yii\web\Controller;
use yii\data\ArrayDataProvider;
use common\models\DynamicFormModel;
use yii\base\InvalidConfigException;
use frontend\models\form\FlightForm;
use frontend\models\form\CompositeFlightForm;

/**
 * PlaneFlight controller
 */
class PlaneFlightController extends Controller
{
    /**
     * @return mixed
     * @throws Exception
     * @throws InvalidConfigException
     */
    public function actionIndex()
    {
        $model = new CompositeFlightForm();

        $flightModels = [new FlightForm()];

        $dataProvider = null;

        if ($model->load(Yii::$app->request->get())) {
            $flightModels = DynamicFormModel::createMultiple(FlightForm::class, $flightModels);
            Model::loadMultiple($flightModels, Yii::$app->request->get());
            $valid = Model::validateMultiple($flightModels) && $model->validate();
            if ($valid) {
                $dataProvider = new ArrayDataProvider([
                    'allModels' => $model->find($flightModels),
                    'pagination' => [
                        'pageSize' => 5,
                    ],
                    'sort' => [
                        'attributes' => [
                            'price' => ['label' => 'Цена'],
                            'transferCount' => ['label' => 'Количество пересадок'],
                            'travelTimeInSecond' => ['label' => 'Длительность полета'],
                        ],
                    ]
                ]);
            }
        }

        // TODO: move search res to separate file for ajax render
        /*if (Yii::$app->request->isAjax) {
            return $this->renderAjax('index', [
                'dataProvider' => $dataProvider,
            ]);
        }*/

        return $this->render('index', [
            'model' => $model,
            'flightModels' => $flightModels,
            'dataProvider' => $dataProvider,
        ]);
    }
}
