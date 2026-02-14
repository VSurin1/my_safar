<?php

namespace common\models\avia;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "avia_direction_voucher_notes".
 *
 * @property int $id
 * @property int $avia_direction_id
 * @property string $note_text
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 *
 * @property AviaDirection $aviaDirection
 */
class AviaDirectionVoucherNote extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'avia_direction_voucher_notes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_direction_id'], 'required'],
            [['avia_direction_id'], 'integer'],
            [['note_text'], 'string'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['avia_direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaDirection::className(), 'targetAttribute' => ['avia_direction_id' => 'id']],
        ];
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
    public function attributeLabels(): array
    {
        return [
            'note_text' => 'Примечание',
        ];
    }

    /**
     * Gets query for [[AviaDirection]].
     *
     * @return ActiveQuery
     */
    public function getAviaDirection(): ActiveQuery
    {
        return $this->hasOne(AviaDirection::className(), ['id' => 'avia_direction_id']);
    }
}

