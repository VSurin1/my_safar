<?php

namespace partners\frontend\controllers;

use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Управление турами
 */
class TourInstanceController extends Controller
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

    public function actionCreate()
    {
        return $this->render('create');
    }

    public function actionUpdate()
    {
        return $this->renderAjax('update');
    }
}