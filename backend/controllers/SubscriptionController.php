<?php

namespace backend\controllers;

use common\models\api\Token;
use common\models\LoginForm;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\base\InvalidConfigException;
use yii\httpclient\Client;
use yii\httpclient\Exception;
use yii\web\Controller;
use yii\web\HttpException;
use common\components\SubscriptionCheckBehavior;

class SubscriptionController extends Controller
{
    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);

        $this->enableCsrfValidation = false;
    }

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
                        'actions' => ['install-successfully'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['index', 'download', 'subscribe', 'expired', 'install-successfully'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actionIndex()
    {
        $session = Yii::$app->session;
        $apiWtsData = $session->get('api_wts_api_data');

        if ($apiWtsData !== null) {
            return $this->render('index', ['data' => $apiWtsData['data']]);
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

        return $this->render('index', ['data' => $response->data]);
    }

    /**
     * @throws InvalidConfigException
     * @throws Exception
     * @throws HttpException
     */
    public function actionSubscribe()
    {
        $token = Token::createToken();
        $client = new Client();

        $fileData = UploadedFile::getInstanceByName('file');

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl('https://wts.online/api/v1/subscription/subscribe')
            ->setHeaders([
                'Authorization' => "Bearer " . $token['token'],
                'Accept' => 'application/json',
            ])
            ->addFile('file', $fileData->tempName)
            ->setData([
                'fileName' => $fileData->name,
                Yii::$app->request->post(),
            ])
            ->setFormat(Client::FORMAT_JSON)
            ->send();

        if (!$response->isOk) {
            Yii::error('Request failed: ' . $response->statusCode);
            throw new \yii\web\HttpException($response->statusCode, 'Request failed');
        }

        Yii::$app->session->setFlash('success_submit', 'Файл успешно отправлен.');

        return $this->redirect('/subscription/index');
    }

    public function actionDownload()
    {
        $token = Token::createToken();
        $client = new Client();

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl('https://wts.online/api/v1/subscription/download-invoice')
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

        Yii::$app->response->sendContentAsFile($response->content, 'invoice.jpg', [
            'mimeType' => 'image/jpeg',
        ]);
    }

    public function actionInstallSuccessfully()
    {
        $post = Yii::$app->request->post();

        if (empty($post['email']) || empty($post['password']) || empty($post['hash'])) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        $model = new LoginForm(['scenario' => LoginForm::SCENARIO_BACKEND]);
        $model->username = $post['email'];
        $model->password = $post['password'];

        if (!$model->login()) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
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

        return $this->render('install-successful', ['data' => $response->data]);
    }

    public function actionExpired()
    {
        return $this->render('expired');
    }
}