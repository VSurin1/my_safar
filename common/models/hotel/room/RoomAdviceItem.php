<?php
namespace common\models\hotel\room;


use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use yii\db\ActiveRecord;

class RoomAdviceItem extends ActiveRecord
{
    public static function tableName()
    {
        return 'room_advice_items';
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

    public function rules()
    {
        return [
            [['room_id', 'title'], 'required'],
            [['room_id'], 'integer'],
            [['title', 'icon'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'title' => 'Совет',
            'icon' => 'Иконка',
        ];
    }
}