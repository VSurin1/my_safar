<?php

namespace managers\frontend\controllers;

use managers\frontend\models\PaUserTransaction;
use yii\filters\AccessControl;
use yii\web\Controller;

class BalanceController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['top-manager'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $this->view->title = 'Счет';

        return $this->render('index', [
            'commission' => PaUserTransaction::find()->sum('commission')
        ]);
    }
}