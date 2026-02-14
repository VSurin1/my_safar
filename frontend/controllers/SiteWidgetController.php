<?php

namespace frontend\controllers;

use backend\models\search\FaqSearch;
use Yii;
use yii\web\Controller;

class SiteWidgetController extends Controller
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