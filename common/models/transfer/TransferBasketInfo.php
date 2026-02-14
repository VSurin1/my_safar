<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

/**
 * This is the model class for table "transfer_basket_info".
 *
 * @property int $id
 * @property int $transfer_id
 * @property int $type
 * @property string $title
 */
class TransferBasketInfo extends \yii\db\ActiveRecord
{
    const TYPE_ADVANTAGES = 1;
    const TYPE_EXTRA = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_basket_info';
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
            [['transfer_id', 'type', 'title'], 'required'],
            [['transfer_id', 'type'], 'integer'],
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
            'transfer_id' => 'Transfer ID',
            'type' => 'Type',
            'title' => 'Title',
        ];
    }
}
