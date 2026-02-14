<?php

namespace frontend\widgets;

use Yii;
use common\models\chat\ChatDepartment;
use common\models\chat\ChatGuest;
use yii\base\Widget;

class Messenger extends Widget
{
    public function run()
    {
        $modelChatDepartment = $this->getChatDepartment();
        $modelChatGuest = new ChatGuest();
        if (Yii::$app->user->isGuest) {
            if ($modelChatGuest->getGuest()) {
                $modelChatGuest = $modelChatGuest->getGuest();
            }
        }

        return $this->render('messenger/messenger', [
            'modelChatDepartment' => $modelChatDepartment,
            'modelChatGuest' => $modelChatGuest,
        ]);
    }

    private function getChatDepartment()
    {
        return ChatDepartment::find()->where(['type' => ChatDepartment::TYPE_FOLDER])->all();
    }
}