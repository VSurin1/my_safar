<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "{{%airport}}".
 *
 * @property int $id
 * @property int $city_id
 * @property string $title
 *
 * @property City $city
 * @property Transfer[] $transfers
 * @property PlaneFlight[] $planeFlightsFrom
 * @property PlaneFlight[] $planeFlightsTo
 */
class Airport extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'airport';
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
            [
                ['city_id', 'title'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['city_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['title'], 'unique'],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'city_id' => 'Город',
            'title' => 'Название',
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::class, ['id' => 'city_id'])->inverseOf('airports');
    }

    /**
     * @return ActiveQuery
     */
    public function getTransfers()
    {
        return $this->hasMany(Transfer::class, ['airport_id' => 'id'])->inverseOf('airport');
    }

    /**
     * @return ActiveQuery
     */
    public function getPlaneFlightsFrom()
    {
        return $this->hasMany(PlaneFlight::class, ['from_airport_id' => 'id'])->inverseOf('fromAirport');
    }

    /**
     * @return ActiveQuery
     */
    public function getPlaneFlightsTo()
    {
        return $this->hasMany(PlaneFlight::class, ['to_airport_id' => 'id'])->inverseOf('toAirport');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }
}
