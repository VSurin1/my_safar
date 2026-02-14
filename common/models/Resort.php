<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "resort".
 *
 * @property int $id
 * @property int $country_id
 * @property int $sletat_id
 * @property string $name
 *
 * @property Country $country
 */
class Resort extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resort';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_id', 'sletat_id', 'name'], 'required', 'message' => 'Значение не может быть пустым'],
            [['country_id', 'sletat_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['country'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country_id' => 'id']],
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotels()
    {
        return $this->hasMany(Hotel::class, ['resort_id' => 'id'])->inverseOf('resort');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
    }

    /**
     * @return array
     */
    public static function getResortForDropdown()
    {
        return ArrayHelper::map(self::find()->select(['{{%resort}}.id', '{{%resort}}.name', '{{%country}}.title as country'])->joinWith('country', false)->indexBy('id')->asArray()->all(), 'id', 'name', 'country');
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'country_id' => 'Страна',
            'sletat_id' => 'Sletat ID',
            'name' => 'Название',
        ];
    }
    /**
     * @param $countryId integer
     * @return array
     */
    public static function getArrayForDropdown($countryId)
    {
        return [0 => 'Не выбрано'] + ArrayHelper::getColumn(
            self::find()
                ->select(['name', 'id'])
                ->indexBy('id')
                ->where(['country_id' => $countryId])
                ->andWhere(['IS NOT', 'sletat_id', null])
                ->asArray()
                ->all(), 'name');
    }
}
