<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "{{%nutrition}}".
 *
 * @property int $id
 * @property string $abbr
 * @property string $desc
 *
 * @property HotelRoom[] $hotelRooms
 */
class Nutrition extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'nutrition';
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
                ['abbr', 'desc'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['abbr', 'desc'], 'string', 'max' => 255],
            [['abbr'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'abbr' => 'Аббревиатура',
            'desc' => 'Описание',
        ];
    }

    /**
     * Gets query for [[HotelRooms]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHotelRooms()
    {
        return $this->hasMany(HotelRoom::class, ['nutrition_id' => 'id'])->inverseOf('nutrition');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['abbr', 'id'])->indexBy('id')->asArray()->all(), 'abbr');
    }
}
