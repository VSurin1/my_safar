<?php

namespace backend\widgets;

use yii\base\Widget;
use common\models\api\Token;
use yii\httpclient\Client;
use Yii;

class ApiData extends Widget
{
    public $apiData;

    public function init()
    {
        parent::init();

        if (Yii::$app->user->identity->isAdmin()) {
            $session = Yii::$app->session;

            $apiWtsData = $session->get('api_wts_api_data');
            if ($apiWtsData !== null) {
                $apiWtsCreatedAt = $apiWtsData['created_at'];
                $apiWtsData = $apiWtsData['data'];

                $expiryTime = 3600;
                if (time() - $apiWtsCreatedAt < $expiryTime) {
                    $this->apiData = $apiWtsData;
                    return true;
                } else {
                    $session->remove('api_wts_api_data');
                }
            }

            $token = Token::createToken();
            $client = new Client();

            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl('https://wts.online/api/v1/subscription/get-current')
                ->setHeaders([
                    'Authorization' => "Bearer " . $token['token'],
                    'Accept' => 'application/json'
                ])
                ->setFormat(Client::FORMAT_JSON)
                ->send();

            if (!$response->isOk) {
                Yii::error('Request failed: ' . $response->statusCode);
                throw new \yii\web\HttpException($response->statusCode, 'Request failed');
            }

            $this->apiData = $response->data;
            $session->set('api_wts_api_data', [
                'data' => $response->data,
                'created_at' => time(),
            ]);
        }
    }
}