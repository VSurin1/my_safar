<?php

namespace common\models\api;

use Yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\httpclient\Client;
use yii\httpclient\Exception;
use yii\web\HttpException;

class Token extends Model
{
    /**
     * @throws Exception
     * @throws HttpException
     * @throws InvalidConfigException
     */
    public static function createToken()
    {
        $session = Yii::$app->session;
        $apiWtsData = $session->get('api_wts_token_data');

        if ($apiWtsData !== null) {
            $apiWtsToken = $apiWtsData['token'];
            $apiWtsCreatedAt = $apiWtsData['created_at'];

            $expiryTime = 3600;
            if (time() - $apiWtsCreatedAt < $expiryTime) {
                return $apiWtsToken;
            } else {
                $session->remove('api_wts_token_data');
            }
        }

        $client = new Client();

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl('https://wts.online/api/v1/tokens/create')
            ->setHeaders(['Accept' => 'application/json'])
            ->setData(['email' => Yii::$app->user->identity->email])
            ->setFormat(Client::FORMAT_JSON)
            ->send();

        if ($response->isOk) {
            $token = $response->data;
            $session->set('api_wts_token', [
                'token' => $token,
                'created_at' => time(),
            ]);

            return $response->data;
        } else {
            Yii::error('Request failed: ' . $response->statusCode);
            throw new HttpException($response->statusCode, 'Request failed');
        }
    }
}