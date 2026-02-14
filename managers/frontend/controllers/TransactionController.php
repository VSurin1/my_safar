<?php

namespace managers\frontend\controllers;

use common\models\partners\PaUserTransaction;
use managers\frontend\models\search\PaUserTransactionSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * Настройки
 */
class TransactionController extends Controller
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
        $this->view->title = 'Транзакции';

        $searchWaitingConfirmModel = new PaUserTransactionSearch();
        $searchWaitingConfirmDataProvider = $searchWaitingConfirmModel->searchWaitingConfirm(Yii::$app->request->queryParams);

        $searchModel = new PaUserTransactionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'searchWaitingConfirmModel' => $searchWaitingConfirmModel,
            'searchWaitingConfirmDataProvider' => $searchWaitingConfirmDataProvider,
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
            return ['result' => 'success'];
        }

        return ['result' => 'Введите верное значение'];
    }

    public function actionAccept($id)
    {
        $model = PaUserTransaction::findOne($id);
        $model->status = $model::STATUS_CONFIRM;

        $model->load(Yii::$app->request->post());
        $model->save();
        Yii::$app->session->addFlash('success', 'Успех');

        return $this->redirect(['index']);
    }

    public function actionDecline($id)
    {
        $model = PaUserTransaction::findOne($id);
        $model->status = $model::STATUS_CANCEL;

        $model->load(Yii::$app->request->post());
        $model->save();
        Yii::$app->session->addFlash('success', 'Успех');

        return $this->redirect(['index']);
    }


    public function actionPaid($id)
    {
        $model = PaUserTransaction::findOne($id);
        $model->status = $model::STATUS_PAID;

        $model->load(Yii::$app->request->post());
        $model->save();
        Yii::$app->session->addFlash('success', 'Успех');

        return $this->redirect(['index']);
    }
}