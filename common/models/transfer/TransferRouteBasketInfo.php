<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

/**
 * This is the model class for table "transfer_route_basket_info".
 *
 * @property int $id
 * @property int $transfer_route_id
 * @property string $title
 */
class TransferRouteBasketInfo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_route_basket_info';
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
            [['transfer_route_id', 'title'], 'required'],
            [['transfer_route_id'], 'integer'],
            [['title'], 'string', 'max' => 50],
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
            'title' => 'Title',
        ];
    }
}
