<?php

namespace frontend\controllers;

use common\services\telegram\TelegramNotificationService;
use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\httpclient\Exception;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use common\models\order_conversation\OrderConversation;

class OrderConversationsController extends Controller
{
    const VIEW_PATH = '@frontend/views/order-conversations';

    public function actionGetChat($orderId, $type)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $post = Yii::$app->request->post();
        $models = OrderConversation::find()->where(['order_id' => $orderId, 'order_type' => $type])->all();
        $isAdmin = $post['current_url'] != Yii::$app->params['frontSite'];

        return [
            'view' => $this->renderAjax(self::VIEW_PATH . '/user/user-chat', [
                'models' => $models,
                'orderId' => $orderId,
                'orderType' => $type,
                'isAdmin' => $isAdmin,
                'userId' => Yii::$app->user->identity->id,
            ]),
        ];
    }

    public function actionMarkAsRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $messageId = Yii::$app->request->post('id');

        $message = OrderConversation::findOne($messageId);

        if ($message === null) {
            throw new NotFoundHttpException('Сообщение не найдено.');
        }

        $message->status = OrderConversation::STATUS_READ;

        if ($message->save()) {
            return [
                'success' => true,
                'count' =>  OrderConversation::countAdminMessages($message->order_id, $message->order_type)
            ];
        } else {
            return ['success' => false];
        }
    }

    public function actionGetAdminChat($orderId, $type)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $post = Yii::$app->request->post();
        $models = OrderConversation::find()->where(['order_id' => $orderId, 'order_type' => $type])->all();
        $isAdmin = $post['current_url'] != Yii::$app->params['frontSite'];

        $this->checkReadMessages($models);

        return [
            'view' => $this->renderAjax(self::VIEW_PATH . '/user/admin-chat', [
                'models' => $models,
                'orderId' => $orderId,
                'orderType' => $type,
                'isAdmin' => $isAdmin,
                'userId' => Yii::$app->user->identity->id,
            ]),
        ];
    }

    public function actionSendMessage()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $this->enableCsrfValidation = false;

        if (!Yii::$app->user->identity->id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $currentUrl = preg_replace('/^https?:\/\//', '', $_SERVER['HTTP_ORIGIN']);
        $configUrl = preg_replace('/^https?:\/\//', '', Yii::$app->params['frontSite']);

        $post = Yii::$app->request->post();
        $isAdmin = $currentUrl != $configUrl;

        $model = new OrderConversation([
            'order_id' => $post['order_id'],
            'order_type' => $post['order_type'],
            'user_id' => Yii::$app->user->identity->id,
            'is_admin' => (int)$isAdmin,
            'message' => $post['message'],
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        $view = $isAdmin ? self::VIEW_PATH . '/user/chat-admin-item' : self::VIEW_PATH . '/user/chat-user-item';

        $userDetail = Yii::$app->user->identity->userDetail;
        $userAvatar = !empty($userDetail) ? Yii::$app->user->identity->userDetail->getAvatar() : '';
        $userImg = !empty($userAvatar['src']) ? $userAvatar['src'] : '/img/site/users/avatars/no-photo.png';
        $userImg = Yii::$app->params['frontSite'] . '/' . $userImg;

        if ($model->save()) {
            $this->sendTelegramNotification($model);

            return [
                'view' => $this->renderAjax($view, [
                    'userImg' => $userImg,
                    'model' => $model,
                ]),
            ];
        }

        throw new NotFoundHttpException('Error save.' . print_r($model->getErrors(), 1));
    }

    /**
     * @throws Exception
     * @throws InvalidConfigException
     */
    private function sendTelegramNotification(OrderConversation $orderConversation): void
    {
        $order = $orderConversation->order;
        $telegramId = $order->user->telegram_id ?? null;

        if (!$telegramId) {
            return;
        }

        $telegramNotificationService = new TelegramNotificationService();

        if ($orderConversation->is_admin) {
            $telegramNotificationService->sendMessage([
                "type" => "telegram",
                "chatId" => $telegramId,
                "title" => "У вас новое сообщение",
                "description" => "Вам поступило новое сообщение, вы можете просмотреть в личном кабинете",
            ]);
        } else {
            $telegramNotificationService->sendMessageToManagers([
                "title" => "Получено новое сообщение",
                "description" => "Для просмотра перейдите в админ панель",
            ]);
        }

    }

    public function actionChangeStatus(int $status)
    {
        $messageIds = Yii::$app->request->post('messageIds');
        OrderConversation::updateAll(['status' => $status], ['id' => $messageIds]);
    }

    private function checkReadMessages($models)
    {
        $userConversationIds = array_map(function ($model) {
            return $model->is_admin === 0 ? $model->id : null;
        }, $models);

        $userConversationIds = array_filter($userConversationIds);

        if (!empty($userConversationIds)) {
            OrderConversation::updateAll(['status' => OrderConversation::STATUS_READ], ['id' => $userConversationIds]);
        }
    }
}