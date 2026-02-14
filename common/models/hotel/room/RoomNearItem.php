<?php

namespace common\models\hotel\room;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveRecord;
use Yii;

/*
 * This is the model class for table "room_near_items".
 * @property int $id
 * @property int $room_near_id
 * @property string $title
 *
 */
class RoomNearItem extends ActiveRecord
{
    public static function tableName()
    {
        return 'room_near_items';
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
            [['room_near_id', 'title'], 'required'],
            [['room_near_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['room_near_id'], 'exist', 'skipOnError' => true, 'targetClass' => RoomNear::className(), 'targetAttribute' => ['room_near_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'room_near_id' => 'Room Near ID',
            'title' => 'Title',
        ];
    }

    public function getRoomNear()
    {
        return $this->hasOne(RoomNear::className(), ['id' => 'room_near_id']);
    }
}