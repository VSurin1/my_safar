<?php

namespace backend\controllers;

use backend\models\form\registry\RegistryAgentForm;
use backend\models\form\registry\RegistryUserForm;
use common\components\SubscriptionCheckBehavior;
use common\models\api\Token;
use Yii;
use yii\httpclient\Client;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;

class RegistryUserController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionRenderRegistryForm($role)
    {
        $model = new RegistryUserForm();
        $agentModel = new RegistryAgentForm();

        switch ($role) {
            case 'agent':
                return $this->renderAjax('_agent-form', ['agentModel' => $agentModel, 'role' => 'agent']);
                break;
            case 'accountant':
                return $this->renderAjax('_user-form', ['model' => $model, 'role' => 'accountant']);
                break;
            case 'admin':
                return $this->renderAjax('_user-form', ['model' => $model, 'role' => 'admin']);
                break;
            case 'manager':
                return $this->renderAjax('_user-form', ['model' => $model, 'role' => 'manager']);
                break;
            default:
                return '';
        }
    }

    public function actionRegistryUser()
    {
        $model = new RegistryUserForm();
        $agentModel = new RegistryAgentForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            $token = Token::createToken();
            $client = new Client();

            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl('https://wts.online/api/v1/user-email/create')
                ->setHeaders([
                    'Authorization' => "Bearer " . $token['token'],
                    'Accept' => 'application/json'
                ])
                ->setFormat(Client::FORMAT_JSON)
                ->setData([
                    'email' => $model->email,
                ])
                ->send();

            if (!$response->isOk) {
                Yii::error('Request failed: ' . $response->statusCode);
                throw new \yii\web\HttpException($response->statusCode, 'Request failed');
            }

            Yii::$app->session->setFlash('success', 'Пользователь успешно зарегистрирован. Данные отосланы на почту.');
            return $this->goHome();
        }

        return $this->render('index', [
            'model' => $model,
            'agentModel' => $agentModel,
            'action' => 'user',
        ]);
    }

    public function actionRegistryAgent()
    {
        $model = new RegistryUserForm();
        $agentModel = new RegistryAgentForm();

        if (Yii::$app->request->isAjax && $agentModel->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($agentModel);
        }

        if ($agentModel->load(Yii::$app->request->post()) && $agentModel->signup()) {
            Yii::$app->session->setFlash('success', 'Агент успешно зарегистрирован');
            return $this->goHome();
        }

        return $this->render('index', [
            'model' => $model,
            'agentModel' => $agentModel,
            'action' => 'agent',
        ]);
    }
}