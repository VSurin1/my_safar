<?php

namespace backend\models\search\chat;

use common\models\chat\ChatGuest;
use Yii;
use yii\data\ArrayDataProvider;
use yii\data\ActiveDataProvider;
use common\models\chat\Chat;

/**
 * ChatSearch represents the model behind the search form of `common\models\chat\Chat`.
 */
class ChatSearch extends Chat
{
    /**
     * Creates data provider instance with search query applied
     *
     * @return ArrayDataProvider
     */
    public function search($chatDepartmentId)
    {
        $queryChat = Chat::find()
            ->joinWith(['chatDepartment cD'], false)
            ->innerJoinWith(['chatMessages'], false);

        $queryChat->filterWhere([
            'chat_department_id' => Yii::$app->request->get('chatDepartmentId'),
            '{{%chat}}.status' => self::STATUS_ACTIVE,
        ]);

        $dataProviderChat = new ActiveDataProvider([
            'query' => $queryChat,
        ]);

        $queryChatGuest = ChatGuest::find()
            ->joinWith(['chatDepartment cD'], false)
            ->innerJoinWith(['chatMessages'], false);

        $queryChatGuest->filterWhere([
            'chat_department_id' => Yii::$app->request->get('chatDepartmentId'),
            '{{%chat_guest}}.status' => self::STATUS_ACTIVE,
        ]);

        $dataProviderChatGuest = new ActiveDataProvider([
            'query' => $queryChatGuest,
        ]);

        $data = array_merge($dataProviderChat->getModels(), $dataProviderChatGuest->getModels());

        return new ArrayDataProvider([
            'allModels' => $data
        ]);
    }
}
