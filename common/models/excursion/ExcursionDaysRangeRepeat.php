<?php


namespace common\models\excursion;


use common\models\Excursion;
use yii\db\ActiveQuery;

class ExcursionDaysRangeRepeat extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'excursion_days_range_repeat';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['excursion_id', 'date_from', 'date_to', 'price'], 'required'],
            [['excursion_id'], 'string'],
            [['date_from', 'date_to', 'price'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'excursion_id' => 'Id экскурсии',
            'date_from' => 'Дата от',
            'date_to' => 'Дата до',
            'price' => 'Цена',
            'created_at' => 'Создано'
        ];
    }

    /**
     * Gets query for [[Excursion]].
     *
     * @return ActiveQuery
     */
    public function getExcursions()
    {
        return $this->hasOne(Excursion::class, ['id' => 'excursion_id'])->inverseOf('excursionDaysRangeRepeat');
    }
}