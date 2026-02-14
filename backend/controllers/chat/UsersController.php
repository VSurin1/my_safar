<?php

namespace backend\controllers\chat;

use common\models\chat\ChatGuest;
use common\models\chat\ChatGuestMessage;
use common\models\RBAC;
use Yii;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use backend\models\search\chat\ChatSearch;
use backend\models\search\chat\ChatDepartmentSearch;
use common\models\chat\ChatDepartment;
use common\models\chat\Chat;
use common\models\chat\ChatMessage;
use common\models\UserTransaction;
use yii\web\NotFoundHttpException;

/**
 * UsersController implements the CRUD actions for Chat model.
 */
class UsersController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_CHATS]
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'send-message' => ['POST'],
                    'send-message-guest' => ['POST'],
                    'load-messages' => ['POST'],
                    'load-messages-guest' => ['POST'],
                    'ban' => ['POST'],
                    'unban' => ['POST'],
                    'chat-close' => ['POST'],
                    'chat-delete' => ['POST'],
                    'chat-guest-delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * List all users by chat models.
     *
     * @return mixed
     */
    public function actionIndex($chatDepartmentId = false)
    {
        $chatSearchModel = new ChatSearch();
        $chatDataProvider = $chatSearchModel->search($chatDepartmentId);

        $chatDepartmentSearchModel = new ChatDepartmentSearch();
        $chatDepartmentDataProvider = $chatDepartmentSearchModel->search();

        $chatDepartment = $this->findModelChatDepartment($chatDepartmentId);

        if (!$chatDataProvider->totalCount) {
            $dataPage404 = compact(
                'chatDepartmentDataProvider',
                'chatDepartmentId'
            );

            if (Yii::$app->request->isAjax) {
                return $this->renderAjax('_page_404', $dataPage404);
            }

            return $this->render('page_404', $dataPage404);
        }

        $data = compact(
            'chatDepartmentDataProvider',
            'chatDepartment',
            'chatDataProvider'
        );

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('_page_chat', $data);
        }

        return $this->render('index', $data);
    }

    public function actionView($chatId)
    {
        $modelChat = $this->findModelChat($chatId);
        $modelChatMessage = new ChatMessage([
            'creator_id' => Yii::$app->user->identity->id,
            'chat_id' => $chatId,
        ]);

        foreach ($modelChat->chatMessages as $chatMessage) {
            $newStatus = $chatMessage->status;
            if ($chatMessage->status == ChatMessage::STATUS_NEW) {
                $newStatus = ChatMessage::STATUS_READ;
            } elseif ($chatMessage->status == ChatMessage::STATUS_INIT_USER_MESSAGE) {
                $newStatus = ChatMessage::STATUS_INIT_USER_MESSAGE_READ;
            } else {
                continue;
            }

            $chatMessage->status = $newStatus;
            $chatMessage->save();
        }

        if (Yii::$app->request->isPost) {
            UserTransaction::balanceUp($modelChat->user->id);
        }

        return $this->render('view', [
            'modelChat' => $modelChat,
            'modelChatMessage' => $modelChatMessage,
        ]);
    }

    public function actionViewGuest($chatId)
    {
        $modelChat = $this->findModelChatGuest($chatId);
        $modelChatMessage = new ChatGuestMessage([
            'chat_guest_id' => $chatId,
        ]);

        foreach ($modelChat->chatMessages as $chatMessage) {
            if ($chatMessage->status === ChatGuestMessage::STATUS_NEW) {
                $chatMessage->status = ChatGuestMessage::STATUS_READ;
                $chatMessage->save();
            }
        }

        return $this->render('view-guest', [
            'modelChat' => $modelChat,
            'modelChatMessage' => $modelChatMessage,
        ]);
    }

    public function actionChatDelete($chatId)
    {
        $model = $this->findModelChat($chatId);
        $model->chat_department_id = ChatDepartment::FOLDER_TRASH_ID;

        if ($model->update()) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Чат удален']);
            return $this->redirect(['chat/users', 'chatDepartmentId' => ChatDepartment::FOLDER_TRASH_ID]);
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionChatGuestDelete($chatId)
    {
        $model = $this->findModelChatGuest($chatId);
        $model->chat_department_id = ChatDepartment::FOLDER_TRASH_ID;

        if ($model->update()) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Чат удален']);
            return $this->redirect(['chat/users', 'chatDepartmentId' => ChatDepartment::FOLDER_TRASH_ID]);
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Send message to user
     *
     * @return bool
     * @throws Exception
     */
    public function actionSendMessage()
    {
        $modelChatMessage = new ChatMessage;

        if ($modelChatMessage->load(Yii::$app->request->post()) && $modelChatMessage->save()) {
            return $this->renderPartial('_view-message', [
                'chatMessage' => $modelChatMessage,
                'right' => true,
            ]);
        }

        throw new Exception('Ошибка отправки сообщения');
    }

    /**
     * Send message to user guest
     *
     * @return bool
     * @throws Exception
     */
    public function actionSendMessageGuest()
    {
        $modelChatMessage = new ChatGuestMessage(['is_guest' => ChatGuestMessage::TYPE_USER_MANAGER]);

        if ($modelChatMessage->load(Yii::$app->request->post()) && $modelChatMessage->save()) {
            return $this->renderPartial('_view-guest-message', [
                'chatMessage' => $modelChatMessage,
                'right' => true,
            ]);
        }

        throw new Exception('Ошибка отправки сообщения');
    }

    /**
     * Load messages
     *
     * @return bool
     * @throws Exception
     */
    public function actionLoadMessages()
    {
        $chatId = Yii::$app->request->post('chatId');
        $modelChat = $this->findModelChat($chatId);

        return $this->renderPartial('_view-messages', [
            'modelChat' => $modelChat,
        ]);
    }

    /**
     * Load messages guest
     *
     * @return bool
     * @throws Exception
     */
    public function actionLoadMessagesGuest()
    {
        $chatId = Yii::$app->request->post('chatId');
        $modelChat = $this->findModelChatGuest($chatId);

        return $this->renderPartial('_view-guest-messages', [
            'modelChat' => $modelChat,
        ]);
    }

    /**
     * Finds the ChatDepartment model based on its primary key value.
     * If the model is not found, return false
     *
     * @param integer $id
     * @return ChatDepartment|bool the loaded model
     */
    protected function findModelChatDepartment($id)
    {
        if (($model = ChatDepartment::findOne($id)) !== null) {
            return $model;
        }

        return false;
    }

    /**
     * Finds the Chat model based on its primary key value.
     * If the model is not found, return false
     *
     * @param integer $userId
     * @return Chat|bool the loaded model
     */
    protected function findModelChat($chatId)
    {
        if (($model = Chat::findOne($chatId)) !== null) {
            return $model;
        }

        return false;
    }

    /**
     * Finds the Chat model based on its primary key value.
     * If the model is not found, return false
     *
     * @param integer $userId
     * @return ChatGuest|bool the loaded model
     */
    protected function findModelChatGuest($chatId)
    {
        if (($model = ChatGuest::findOne($chatId)) !== null) {
            return $model;
        }

        return false;
    }

    public function actionBan($id)
    {
        $this->findModelChat($id)->user->ban();
        Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Пользователь заблокирован']);
        return $this->redirect(['chat/users/view', 'chatId' => $id]);
    }

    public function actionUnban($id)
    {
        $this->findModelChat($id)->user->unban();
        Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Пользователь разблокирован']);
        return $this->redirect(['chat/users/view', 'chatId' => $id]);
    }

    /**
     * Chat close
     *
     * @param $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException
     */
    public function actionChatClose($id)
    {
        $model = $this->findModelChat($id);
        $model->status = $model::STATUS_CLOSED;

        if ($model->save()) {
            $modelChatMessage = new ChatMessage([
                'chat_id' => $id,
                'creator_id' => Yii::$app->user->identity->id,
                'message' => 'Менеджер завершил чат, если возникнут дополнительные вопросы обращайтесь',
            ]);
            $modelChatMessage->save();

            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Чат завершен']);
            return $this->redirect(['chat/users', 'chatDepartmentId' => $model->chatDepartment->id]);
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Chat Guest close
     *
     * @param $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException
     */
    public function actionChatGuestClose($id)
    {
        $model = $this->findModelChatGuest($id);
        $model->status = $model::STATUS_CLOSED;

        if ($model->save()) {
            $modelChatMessage = new ChatGuestMessage([
                'chat_guest_id' => $id,
                'message' => 'Менеджер завершил чат, если возникнут дополнительные вопросы обращайтесь',
            ]);
            $modelChatMessage->save();

            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Чат завершен']);
            return $this->redirect(['chat/users', 'chatDepartmentId' => $model->chatDepartment->id]);
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
