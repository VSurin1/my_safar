<?php

namespace common\models\hotel;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

class ParamCategory extends \yii\db\ActiveRecord
{
    const HOTEL_PARAM = 1;
    const ROOM_PARAM = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'params_categories';
    }

    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    public function getParams()
    {
        return $this->hasMany(Param::className(), ['param_id' => 'id']);
    }

    public static function getArrayForDropdown($type = ParamCategory::HOTEL_PARAM)
    {
        $params = ParamCategory::find()
            ->where(['type' => $type])
            ->all();

        $array = [];
        foreach ($params as $param) {
            $array[$param->id] = $param->title;
        }
        return $array;
    }
}