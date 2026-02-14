<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\Response;
use common\models\chat\Chat;
use common\models\chat\ChatGuest;
use common\models\chat\ChatMessage;
use common\models\chat\ChatGuestMessage;

class MessengerController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add' => ['post'],
                    'delete' => ['post'],
                    'get-new-admin-message' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $departmentId = Yii::$app->request->post('department_id');
        $setStatusActive = Yii::$app->request->post('setStatusActive');

        $modelChat = $this->getModelChat($departmentId, $setStatusActive);

        Yii::$app->response->format = Response::FORMAT_JSON;

        return [
            'chatMessages' => $modelChat->userChatMessages,
            'manager_id' => $modelChat->chatDepartment->manager_id,
            'status' => $modelChat->status,
        ];
    }

    public function actionSendMessage()
    {
        $departmentId = Yii::$app->request->post('department_id');
        $ModelChat = $this->getModelChat($departmentId);

        if (Yii::$app->user->isGuest) {
            $modelChatMessage = new ChatGuestMessage([
                'chat_guest_id' => $ModelChat->id,
                'message' => Yii::$app->request->post('message')
            ]);
        } else {
            $modelChatMessage = new ChatMessage([
                'chat_id' => $ModelChat->id,
                'creator_id' => Yii::$app->user->identity->id,
                'message' => Yii::$app->request->post('message')
            ]);
        }

        if (!$modelChatMessage->save()) {
             throw new \Exception('Ошибка отправки сообщения');
        }
    }

    public function actionInitUserMessage()
    {
        $departmentId = Yii::$app->request->post('department_id');
        $ModelChat = $this->getModelChat($departmentId);

        if (Yii::$app->user->isGuest) {
            $modelChatMessage = new ChatGuestMessage([
                'chat_guest_id' => $ModelChat->id,
                'message' => 'Клиент написал в чат',
                'status' => ChatGuestMessage::STATUS_INIT_USER_MESSAGE,
            ]);

            $chatGuest = (new ChatGuest())->getGuest();

            if ($chatGuest) {
                foreach ($chatGuest->chatMessages as $chatMessage) {
                    if ($chatMessage->is_guest != ChatGuestMessage::TYPE_USER_MANAGER) {
                        continue;
                    }

                    $chatMessage->status = ChatGuestMessage::STATUS_READ;
                    $chatMessage->save();
                }
            }
        } else {
            $modelChatMessage = new ChatMessage([
                'chat_id' => $ModelChat->id,
                'creator_id' => Yii::$app->user->identity->id,
                'message' => 'Клиент написал в чат',
                'status' => ChatGuestMessage::STATUS_INIT_USER_MESSAGE,
            ]);

            $chats = Chat::find()
                ->where([
                    'user_id' => Yii::$app->user->identity->id,
                ])
                ->all();

            foreach ($chats as $chat) {
                foreach ($chat->chatMessages as $chatMessage) {
                    if ($chatMessage->creator_id == Yii::$app->user->identity->id) {
                        continue;
                    }

                    $chatMessage->status = ChatMessage::STATUS_READ;
                    $chatMessage->save();
                }
            }
        }

        if (!$modelChatMessage->save()) {
            throw new \Exception('Ошибка отправки сообщения');
        }
    }

    public function actionGetNewAdminMessage()
    {
        try {
            $count = 0;

            if (Yii::$app->user->isGuest) {
                $model = (new ChatGuest())->getGuest();
                $count = $model->countAdminNewChatMessages;
            } else {
                $model = Chat::find()->where([
                    'user_id' => Yii::$app->user->identity->id
                ])->one();

                $count = $model->countAdminNewChatMessages;
            }

            Yii::$app->response->format = Response::FORMAT_JSON;

            return [
                'count' => $count
            ];
        } catch (\Exception $exception) {

        }

    }

    /**
     * Finds the Chat model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param $departmentId
     * @return array|Chat|\yii\db\ActiveRecord
     */
    protected function getModelChat($departmentId, $setStatusActive = false)
    {
        if (Yii::$app->user->isGuest) {
            $model = (new ChatGuest())->getGuest();
            $model->chat_department_id = $departmentId;
            if ($setStatusActive === 'true') {
                $model->status = ChatGuest::STATUS_ACTIVE;
            }
        } else {
            $model = Chat::find()->where([
                'chat_department_id' => $departmentId,
                'user_id' => Yii::$app->user->identity->id
            ])->limit(1)->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])->one();
        }

        if (!empty($model) && $setStatusActive === 'true') {
            if (!Yii::$app->user->isGuest) {
                $model->status = Chat::STATUS_ACTIVE;
            }

            $model->update();
        }

        return $model ?? $this->createModelChat($departmentId);
    }

    protected function createModelChat($departmentId)
    {
        $modelChat = new Chat([
            'chat_department_id' => $departmentId,
            'user_id' => Yii::$app->user->identity->id,
        ]);

        if ($modelChat->save()) {
            return $modelChat;
        }

        throw new \Exception('Не удалось создать модель ModelChat');
    }

    public function actionCreateChatGuest()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->user->isGuest) {
            return [
                'success' => false,
            ];
        }

        $modelChatGuest = new ChatGuest();

        if ($modelChatGuest->getGuest()) {
            $modelChatGuest = $modelChatGuest->getGuest();
        } else {
            $modelChatGuest->load(Yii::$app->request->post());
            $modelChatGuest->status = ChatGuest::STATUS_CLOSED;
            $modelChatGuest->user_guest_session_id = ChatGuest::generateSessionId();

            if ($modelChatGuest->save()) {
                $session = Yii::$app->session;

                $session->set(ChatGuest::SESSION_GUEST_NAME, $modelChatGuest->guest_name);
                $session->set(ChatGuest::SESSION_GUEST_ID, $modelChatGuest->user_guest_session_id);
                $session->set(ChatGuest::SESSION_GUEST_PHONE, $modelChatGuest->guest_phone);
            }
        }

        return [
            'success' => (bool)$modelChatGuest,
        ];
    }
}