<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use common\models\User;

/**
 * This is the model class for table "reviews".
 *
 * @property int $id
 * @property int $user_id
 * @property int $rate
 * @property string $desc
 * @property User $user
 *
 * @property int $amountBonus
 */
class Reviews extends \yii\db\ActiveRecord
{
    const OPTION_NAME_BONUS_AMOUNT = 'review_bonus';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'reviews';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'rate', 'desc'], 'required', 'message' => 'Значение не может быть пустым'],
            [['user_id', 'rate'], 'integer'],
            [['desc'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Клиент',
            'rate' => 'Кол-во звезд',
            'desc' => 'Описание',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public function getAmountBonus()
    {
        $result = Options::findOne(['name' => self::OPTION_NAME_BONUS_AMOUNT]);
        return $result->value;
    }
}
