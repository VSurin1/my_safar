<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\City;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use common\models\Order;
use Yii;

/**
 * This is the model class for table "{{%transfer_airport}}".
 *
 * @property int $id
 * @property int $city_id
 * @property string $title
 * @property integer|null $is_deleted
 *
 * @property TransferCity $city
 */
class TransferAirport extends ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_airport';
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
            [['city_id', 'title'], 'required'],
            [['city_id', 'is_deleted'], 'integer'],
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
        return $this->hasOne(City::class, ['id' => 'city_id'])
            ->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->inverseOf('airports');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        $model = self::find()
            ->select(['title', 'id'])
            ->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->indexBy('id')
            ->asArray()
            ->all();

        return ArrayHelper::getColumn($model, 'title');
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasOne(Order::class, ['transfer_airport_id' => 'id'])->inverseOf('user');
    }
}
