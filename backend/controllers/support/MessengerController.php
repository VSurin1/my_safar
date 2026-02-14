<?php

namespace backend\controllers\support;

use common\models\api\Token;
use Yii;
use yii\web\Controller;
use yii\httpclient\Client;
use yii\web\HttpException;
use yii\web\Response;
use common\components\SubscriptionCheckBehavior;

class MessengerController extends Controller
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
        $token = Token::createToken();

        $client = new Client();

        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl('https://wts.online/api/v1/messenger')
            ->setHeaders([
                'Authorization' => "Bearer " . $token['token'],
                'Accept' => 'application/json'
            ])
            ->setFormat(Client::FORMAT_JSON)
            ->send();

        if (!$response->isOk) {
            throw new HttpException($response->statusCode, 'Error fetching data from API');
        }

        $messages = $response->data;

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return [
                'view' => $this->renderAjax('_list-message', ['messages' => $messages]),
            ];
        }

        return $this->render('index', ['messages' => $messages]);
    }

    public function actionSendMessage()
    {
        $token = Token::createToken();

        $client = new Client();

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl('https://wts.online/api/v1/messenger/send-message')
            ->setHeaders([
                'Authorization' => "Bearer " . $token['token'],
                'Accept' => 'application/json'
            ])
            ->setData(['message' => Yii::$app->request->post('message')])
            ->setFormat(Client::FORMAT_JSON)
            ->send();

        if (!$response->isOk) {
            throw new HttpException($response->statusCode, 'Error fetching data from API');
        }

        return json_encode($response->data);
    }

}