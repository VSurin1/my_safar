<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "country_type".
 *
 * @property int $id
 * @property int $country_id
 * @property int $type
 *
 * @property Country $country
 */
class CountryType extends \yii\db\ActiveRecord
{
    const TYPE_USER_AGENT = 3;
    const TYPE_TOUR = 4;
    const TYPE_TRANSFER = 5;
    const TYPE_VISA = 6;
    const TYPE_EXCURSION = 7;
    const TYPE_HOTEL = 8;
    const TYPE_AVIA = 9;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'country_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_id', 'type'], 'required', 'message' => 'Значение не может быть пустым'],
            [['country_id', 'type'], 'integer'],
            [['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'country_id' => 'Country ID',
            'type' => 'Type',
        ];
    }

    /**
     * Gets query for [[Country]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::className(), ['id' => 'country_id']);
    }

    public static function getAllType()
    {
        return [
            self::TYPE_USER_AGENT => 'Окно регистрации агента',
            self::TYPE_TOUR => 'Тур',
            self::TYPE_TRANSFER => 'Трансфер',
            self::TYPE_VISA => 'Виза',
            self::TYPE_EXCURSION => 'Экскурсии',
            self::TYPE_HOTEL => 'Отель',
            self::TYPE_AVIA => 'Авиобилеты',
        ];
    }

    public function getHotelCountries()
    {
        return self::find()->where(['type' => self::TYPE_HOTEL])->all();
    }
}
