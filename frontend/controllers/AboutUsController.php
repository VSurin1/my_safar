<?php

namespace frontend\controllers;

use backend\models\search\FaqSearch;
use common\models\AboutUsPageContent;
use common\models\SeoPages;
use Yii;
use yii\web\Controller;

class AboutUsController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new FaqSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $modelAboutUsPageContent = AboutUsPageContent::findOne(['id' => 1]);
        $modelSeoContentWithAboutUsPage = SeoPages::findOne(['page' => 'about-us']);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modelAboutUsPageContent' => $modelAboutUsPageContent,
            'modelSeoContentWithAboutUsPage' => $modelSeoContentWithAboutUsPage,
        ]);

    }
}
