<?php

namespace common\components;

use common\models\api\Token;
use Yii;
use yii\base\Behavior;
use yii\web\Controller;
use yii\httpclient\Client;

class SubscriptionCheckBehavior extends Behavior
{
    public function events()
    {
        if (!Yii::$app->user->identity) {
            return [];
        }

        return [
            Controller::EVENT_BEFORE_ACTION => 'checkSubscription',
        ];
    }

    public function checkSubscription($event)
    {
        $excludedPaths = [
            'subscription/expired',
            'subscription/index',
            'tour-core/get-new-orders',
            'subscription/download',
            'subscription/subscribe',
        ];

        $currentPath = Yii::$app->request->pathInfo;

        if (!in_array($currentPath, $excludedPaths)) {
            $daysLeft = $this->getSubscriptionDaysLeftFromApi();
            $daysLeft = 365;

            if ($daysLeft <= 0) {
                Yii::$app->controller->redirect(['/subscription/expired'])->send();
                Yii::$app->end();
            }
        }
    }

    private function getSubscriptionDaysLeftFromApi()
    {
        $session = Yii::$app->session;
        $days = $session->get('api_wts_subscription_days');

        if ($days !== null) {
            return $days;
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

        $days = 0;
        if ($response->isOk) {
            $data = $response->data;
            $days = $data['subscriptionPlan']['days'];

            $session->set('api_wts_subscription_days', $days);

            return $data['subscriptionPlan']['days'];
        }

        $session->set('api_wts_subscription_days', $days);
        return $days;
    }
}