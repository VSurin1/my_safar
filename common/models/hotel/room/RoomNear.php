<?php

namespace common\models\hotel\room;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveRecord;
use Yii;

/*
 * This is the model class for table "room_near".
 * @property int $id
 * @property int $room_id
 * @property string $title
 *
 */
class RoomNear extends ActiveRecord
{
    public static function tableName()
    {
        return 'room_near';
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
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'room_id' => 'Room ID',
            'near_id' => 'Near ID',
            'title' => 'Заголовок',
        ];
    }

    public function getItems()
    {
        return $this->hasMany(RoomNearItem::class, ['room_near_id' => 'id']);
    }
}