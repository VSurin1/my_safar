<?php

namespace managers\frontend\controllers;

use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use managers\frontend\models\PaUserTransaction;

/**
 * Статистика
 */
class StatisticController extends Controller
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
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionIndex(): string
    {
        $this->view->title = 'Статистика';

        $model = $this->findModel();

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    protected function findModel(): PaUserTransaction
    {
        return new PaUserTransaction();
    }
}