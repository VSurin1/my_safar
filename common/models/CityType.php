<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "city_type".
 *
 * @property int $id
 * @property int $city_id
 * @property int $type
 */
class CityType extends \yii\db\ActiveRecord
{
    const TYPE_USER_AGENT = 3;
    const TYPE_TOUR = 4;
    const TYPE_TRANSFER_FROM = 5;
    const TYPE_TRANSFER_TO = 8;
    const TYPE_VISA = 6;
    const TYPE_EXCURSION = 7;
    const TYPE_AVIA = 9;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'city_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['city_id', 'type', 'id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'city_id' => 'City ID',
            'type' => 'Type',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::class, ['id' => 'city_id']);
    }

    public static function getAllType()
    {
        return [
            self::TYPE_USER_AGENT => 'Окно регистрации агента',
            self::TYPE_TOUR => 'Тур',
            self::TYPE_TRANSFER_FROM => 'Трансфер (город отправления)',
            self::TYPE_TRANSFER_TO => 'Трансфер (город прибытия)',
            self::TYPE_VISA => 'Виза',
            self::TYPE_EXCURSION => 'Экскурсии',
            self::TYPE_AVIA => 'Авиобилеты',
        ];
    }
}
