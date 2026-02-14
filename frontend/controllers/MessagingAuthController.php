<?php

namespace frontend\controllers;

use common\models\MessengerId;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\AccessControl;
use frontend\components\behaviors\BootstrapBehavior;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;

/**
 * Site controller
 *
 * @method BootstrapBehavior clearAssets
 */
class MessagingAuthController extends Controller
{
    /**
     * @throws ForbiddenHttpException
     * @throws BadRequestHttpException
     */
    public function beforeAction($action)
    {
        if ($action->id === 'accept-telegram' ) {
            $this->enableCsrfValidation = false;

            $this->checkToken();
        }

        return parent::beforeAction($action);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'accept-telegram' => ['post'],
                    'store-messenger-id' => ['post'],
                    'show-messenger-id' => ['post'],
                ],
            ],
            BootstrapBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ]
        ];
    }

    public function actionAcceptTelegram()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $rawBody = \Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        $result = false;

        if (!empty($data['number']) && !empty($data['chat_id'])) {
            $modelMessengerId = MessengerId::find()
                ->where(['phone_number' => $data['number']])
                //->andWhere(['>', 'created_at', new \yii\db\Expression('NOW() - INTERVAL 1 HOUR')])
                ->one();

            if ($modelMessengerId) {
                $modelMessengerId->messenger_id = (string)$data['chat_id'];
                $result = $modelMessengerId->save();
            }
        }

        return [
            'ok' => $result,
        ];
    }

    public function actionStoreMessengerId()
    {
        $model = new MessengerId();
        $model->load(Yii::$app->request->post(), '');

        if (!empty($model->phone_number)) {
            $model->phone_number = str_replace('+', '', $model->phone_number);
        }

        $model->save();
    }

    public function actionShowMessengerId()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        $post['number'] = str_replace('+', '', $post['number']);

        $result = MessengerId::find()
            ->where(['phone_number' => $post['number']])
            ->andWhere(['IS NOT', 'messenger_id', new \yii\db\Expression('null')])
            //->andWhere(['>', 'created_at', new \yii\db\Expression('NOW() - INTERVAL 1 HOUR')])
            ->exists();

        return [
            'status' => $result
        ];
    }

    /**
     * @throws ForbiddenHttpException
     */
    private function checkToken()
    {
        $authHeader = \Yii::$app->request->getHeaders()->get('Authorization');

        if (!$authHeader || !preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches)) {
            throw new ForbiddenHttpException('Missing or invalid Authorization header');
        }

        $token = $matches[1];

        if ($token !== getenv('SERVERAPISECRETKEY')) {
            throw new ForbiddenHttpException('Invalid token');
        }
    }

}
