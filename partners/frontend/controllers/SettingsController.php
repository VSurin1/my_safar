<?php

namespace partners\frontend\controllers;

use partners\frontend\models\AgentPaymentSettings;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Настройки
 */
class SettingsController extends Controller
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

    public function actionAgentPayment()
    {
        $this->view->title = 'Настройки';

        $model = $this->findAgentPaymentSettingsModel();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех']);
            return $this->redirect(['agent-payment']);
        }

        return $this->render('agent-payment', ['model' => $model]);
    }

    /**
     * Finds the AgentPaymentSettings model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @return AgentPaymentSettings the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findAgentPaymentSettingsModel()
    {
        if (($model = AgentPaymentSettings::findOne(['partner_id' => Yii::$app->user->identity->id])) !== null) {
            return $model;
        } elseif (!empty(Yii::$app->user->identity->id)) {
            return new AgentPaymentSettings(['partner_id' => Yii::$app->user->identity->id]);
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}