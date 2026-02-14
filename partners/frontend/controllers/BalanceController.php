<?php

namespace partners\frontend\controllers;

use common\models\partners\PaUserTransaction;
use partners\frontend\models\search\PaUserTransactionSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * Настройки
 */
class BalanceController extends Controller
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
        $this->view->title = 'Баланс';

        $searchModel = new PaUserTransactionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => new PaUserTransaction(),
        ]);
    }

    public function actionRequestWithdrawals()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new PaUserTransaction([
            'partner_id' => Yii::$app->user->identity->id,
            'type' => PaUserTransaction::TYPE_WITHDRAW,
            'status' => PaUserTransaction::STATUS_WAITING_CONFIRM,
        ]);

        $model->load(Yii::$app->request->post());

        if ($model->amount > $model->getBalance()) {
            return ['result' => 'Недостаточно средств'];
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех']);
            return ['result' => 'success'];
        }

        return ['result' => 'Введите верное значение'];
    }
}