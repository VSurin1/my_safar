<?php


namespace common\models;


use yii\db\ActiveRecord;

class TourCoreTypeRooms extends ActiveRecord
{
    /**
     * Fallback storage for `price` when the DB column doesn't exist (migration not applied yet).
     *
     * @var mixed
     */
    private $_price;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tour_core_type_rooms}}';
    }

    public function getPrice()
    {
        if ($this->hasAttribute('price')) {
            return $this->getAttribute('price');
        }

        return $this->_price;
    }

    public function setPrice($value)
    {
        if ($this->hasAttribute('price')) {
            $this->setAttribute('price', $value);
            return;
        }

        $this->_price = $value;
    }

    public function rules()
    {
        return [
            [['tour_id', 'room_id'], 'integer'],
            [['price'], 'number'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => RoomTypePlacement::class, 'targetAttribute' => ['room_id' => 'id']],
            [['tour_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::class, 'targetAttribute' => ['tour_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Тур',
            'room_id' => 'Тип размещения',
            'price' => 'Цена',
        ];
    }

    /**
     * @return array
     */
    public static function getRoomTypes()
    {
        try {
            $fromDb = RoomTypePlacement::find()
                ->select(['name', 'id'])
                ->indexBy('id')
                ->column();

            if (!empty($fromDb)) {
                return $fromDb;
            }
        } catch (\Throwable $e) {
            // 
        }

        return [
            1 => '1 местное',
            2 => '2 местное',
            3 => '3 местное',
            4 => '4 местное',
        ];
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown(array $type = [])
    {
        return self::getRoomTypes();
    }

    public static function updateTypeRooms($tourCoreId, $typeRooms)
    {
        TourCoreTypeRooms::deleteAll(['tour_id' => $tourCoreId]);
        foreach ($typeRooms as $item) {
            (new TourCoreTypeRooms(['tour_id' => $tourCoreId, 'room_id' => $item]))->save();
        }
    }
}
