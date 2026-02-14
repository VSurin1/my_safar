<?php

namespace common\models\visa;

use common\models\Country;

/**
 * This is the model class for table "visa_view_country".
 *
 * @property int $id
 * @property int $visa_view_id
 * @property int $visa_country_id
 */
class VisaViewCountry extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visa_view_country';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['visa_view_id', 'visa_country_id'], 'required'],
            [['visa_view_id', 'visa_country_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'visa_view_id' => 'Вид визы',
            'visa_country_id' => 'Страна',
        ];
    }

    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'visa_country_id']);
    }

    public function getVisaView()
    {
        return $this->hasOne(VisaView::class, ['id' => 'visa_view_id']);
    }
}
