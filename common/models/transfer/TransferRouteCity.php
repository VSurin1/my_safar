<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\TransferRoute;
use common\models\City;
use Yii;

/**
 * This is the model class for table "transfer_route_city".
 *
 * @property int $id
 * @property int $transfer_route_id
 * @property int $city_id
 */
class TransferRouteCity extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_route_city';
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
            [['transfer_route_id', 'city_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['transfer_route_id', 'city_id'], 'integer'],
            [['transfer_route_id'], 'exist', 'skipOnError' => true, 'targetClass' => TransferRoute::className(), 'targetAttribute' => ['transfer_route_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'transfer_route_id' => 'Transfer Route ID',
            'city_id' => 'City ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::class, ['id' => 'city_id']);
    }
}
