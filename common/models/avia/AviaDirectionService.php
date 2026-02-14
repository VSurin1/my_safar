<?php

namespace common\models\avia;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "avia_direction_services".
 *
 * @property int $id
 * @property int $avia_direction_id
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 *
 * @property AviaDirection $aviaDirection
 */
class AviaDirectionService extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'avia_direction_services';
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
            [['avia_direction_id', 'name'], 'required'],
            [['avia_direction_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['avia_direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaDirection::className(), 'targetAttribute' => ['avia_direction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Атрибут',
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

