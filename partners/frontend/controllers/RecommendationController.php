<?php

namespace partners\frontend\controllers;

use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Настройки
 */
class RecommendationController extends Controller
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

    public function actionIndex()
    {
        $this->view->title = 'Рекомендации';

        return $this->render('index');
    }
}