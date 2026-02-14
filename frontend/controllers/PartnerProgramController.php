<?php

namespace frontend\controllers;

use backend\models\search\FaqSearch;
use common\models\RBAC;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class PartnerProgramController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [RBAC::ROLE_ADMIN],
                    ]
                ],
                'denyCallback' => function () {
                    return Yii::$app->controller->goHome();
                }
            ],
        ];
    }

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