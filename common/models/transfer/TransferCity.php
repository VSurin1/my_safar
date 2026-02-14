<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "transfer_city".
 *
 * @property int $id
 * @property int $country_id
 * @property string $title
 * @property TransferCountry $country
 */
class TransferCity extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_city';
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

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_id', 'title'], 'required'],
            [['country_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['title', 'country_id'], 'unique', 'targetAttribute' => ['title', 'country_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'country_id' => 'Страна',
            'title' => 'Город',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAirports()
    {
        return $this->hasMany(TransferAirport::class, ['city_id' => 'id'])->inverseOf('city');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(TransferCountry::class, ['id' => 'country_id'])->inverseOf('cities');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::map(self::find()
            ->select(['{{%transfer_city}}.id', '{{%transfer_city}}.title'])
            ->indexBy('id')
            ->asArray()
            ->all(), 'id', 'title');
    }
}
