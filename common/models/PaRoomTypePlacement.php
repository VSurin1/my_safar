<?php

namespace common\models;

use Yii;
use partners\frontend\models\User as PaUser;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "pa_room_type_placement".
 *
 * @property int $id
 * @property int $room_id
 * @property int $price
 * @property int $partner_id
 * @property integer|null $is_deleted
 *
 * @property RoomTypePlacement $room
 * @property PaUser $partner
 * @property RoomTypePlacement[] $allRooms
 */
class PaRoomTypePlacement extends \yii\db\ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pa_room_type_placement';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['room_id', 'price', 'partner_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['room_id', 'price', 'partner_id', 'is_deleted'], 'integer'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => RoomTypePlacement::className(), 'targetAttribute' => ['room_id' => 'id']],
            [['partner_id'], 'exist', 'skipOnError' => true, 'targetClass' => PaUser::className(), 'targetAttribute' => ['partner_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'room_id' => 'Room ID',
            'price' => 'Цена',
            'partner_id' => 'Partner ID',
        ];
    }

    /**
     * Gets query for [[Room]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoom()
    {
        return $this->hasOne(RoomTypePlacement::className(), ['id' => 'room_id']);
    }

    /**
     * Gets query for [[Partner]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPartner()
    {
        return $this->hasOne(PaUser::className(), ['id' => 'partner_id']);
    }

    public function getAllRooms()
    {
        return ArrayHelper::map(
            RoomTypePlacement::find()
                ->select(['name', 'id'])
                ->indexBy('id')
                ->createCommand()
                ->queryAll(),
            'id',
            'name'
        );
    }
}
