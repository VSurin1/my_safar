<?php


namespace common\models\excursion;


use common\models\Excursion;
use yii\db\ActiveQuery;

class ExcursionDaysInfo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'excursion_days_info';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['excursion_id', 'date', 'price'], 'required'],
            [['excursion_id'], 'integer'],
            [['date', 'price'], 'string'],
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
            'date' => 'Дата',
            'price' => 'Цена',
        ];
    }

    /**
     * Gets query for [[Excursion]].
     *
     * @return ActiveQuery
     */
    public function getExcursions()
    {
        return $this->hasOne(Excursion::class, ['id' => 'excursion_id'])->inverseOf('excursionDaysInfo');
    }
}