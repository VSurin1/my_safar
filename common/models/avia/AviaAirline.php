<?php

namespace common\models\avia;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "avia_airlines".
 *
 * @property int $id
 * @property string $name
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 */
class AviaAirline extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'avia_airlines';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 255],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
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
    public function attributeLabels()
    {
        return [
            'name' => 'Название',
        ];
    }

    /**
     * Возвращяет масив авиакоманий
     *
     * @return array
     */
    public static function getArrayAviaAirlineForDropdown(): array
    {
        return ArrayHelper::getColumn(
            self::find()
                ->select(['name', 'id'])
                ->indexBy('id')
                ->asArray()
                ->all(), 'name');
    }
}
