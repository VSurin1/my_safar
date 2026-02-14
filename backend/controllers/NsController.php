<?php

namespace backend\controllers;

use common\components\SubscriptionCheckBehavior;
use common\models\api\Token;
use common\models\RBAC;
use common\models\ns\NsForm;
use yii\filters\AccessControl;
use yii\httpclient\Client;
use yii\web\Controller;
use Yii;
use yii\web\Response;

class NsController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION, RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION, RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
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

        $modelNsForm = NsForm::find()->one();
        if (!$modelNsForm) {
            $modelNsForm = new NsForm();
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $domain = Yii::$app->request->post('NsForm')['domain'] ?? false;

            $responseCreateDomain = $client->createRequest()
                ->setMethod('GET')
                ->setUrl('https://wts.online/api/v1/domain/create/' . $domain)
                ->setHeaders([
                    'Authorization' => "Bearer " . $token['token'],
                    'Accept' => 'application/json'
                ])
                ->setFormat(Client::FORMAT_JSON)
                ->send();

            $ns = $responseCreateDomain->data['result']['name_servers'] ?? false;
            if (!$ns) {
                return ['status' => 'error', 'message' => 'Ошибка.'];
            }

            $modelNsForm->domain = $domain;
            $modelNsForm->ns1 = $ns[0];
            $modelNsForm->ns2 = $ns[1];

            if ($modelNsForm->save()) {
                return ['status' => 'success', 'message' => 'Сохранено.'];
            }
        }

        $modelNsProps = $this->getNs();
        $checkNs = $this->checkNs($modelNsForm->domain);

        return $this->render('index', [
            'data' => $response->data,
            'modelNsForm' => $modelNsForm,
            'modelNsProps' => $modelNsProps,
            'checkNs' => $checkNs,
        ]);
    }

    private function getNs()
    {
        $modelNsForm = NsForm::find()->one();
        return $modelNsForm
            ? [
                $modelNsForm->ns1 ?? null,
                $modelNsForm->ns2 ?? null,
            ]
            : [];
    }

    private function checkNs($domain)
    {
        $nsRecords = dns_get_record($domain, DNS_NS);
        $currentNs = $this->getNs();

        $nsServers = [];
        foreach ($nsRecords as $record) {
            if (isset($record['target'])) {
                $nsServers[] = $record['target'];
            }
        }

        $hasNs = empty($currentNs) ? false : true;
        foreach ($currentNs as $item) {
            if (!in_array($item, $nsServers)) {
                $hasNs = false;
            }
        }

        return $hasNs;
    }
}