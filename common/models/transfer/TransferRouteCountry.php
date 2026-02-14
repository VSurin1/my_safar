<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\Country;
use common\models\TransferRoute;
use Yii;

/**
 * This is the model class for table "transfer_route_country".
 *
 * @property int $id
 * @property int $transfer_route_id
 * @property int $country_id
 */
class TransferRouteCountry extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_route_country';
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
            [['transfer_route_id', 'country_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['transfer_route_id', 'country_id'], 'integer'],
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
            'country_id' => 'Country ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
    }
}
