<?php

namespace frontend\controllers;

use Yii;
use backend\models\search\FaqSearch;
use yii\web\Controller;

class FaqController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new FaqSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}