<?php

namespace common\models;
use common\models\RoomTypePlacement;

/**
 * This is the model class for table "order_package".
 *
 * @property int $id
 * @property int $order_id
 * @property int $package_id
 * @property int $number_of_adults
 * @property int $number_of_children
 * @property int $number_of_baby
 * @property int $types_room
 *
 * @property Package $package
 * @property Order $order
 */
class OrderPackage extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_package';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['order_id', 'package_id', 'number_of_adults', 'number_of_children', 'number_of_baby', 'types_room'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['order_id', 'package_id', 'number_of_adults', 'number_of_children', 'number_of_baby', 'types_room'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'package' => 'Номер пакета',
            'number_of_adults' => 'Взрослых',
            'number_of_children' => 'Детей',
            'number_of_baby' => 'Младенцев',
            'types_room' => 'Размещение',
        ];
    }

    public function getPackage()
    {
        return $this->hasOne(Package::class, ['id' => 'package_id']);
    }

    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    public function getTypesRoomNameX()
    {
        return TourCoreTypeRooms::getRoomTypes()[$this->types_room] ?? null;
    }
}
