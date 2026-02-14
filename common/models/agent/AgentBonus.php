<?php

namespace common\models\agent;

use common\models\User;
use Yii;

/**
 * This is the model class for table "agent_bonus".
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $type
 * @property int $agent_type_price
 * @property int|null $agent_percent_price
 * @property float|null $agent_fix_price
 * @property float|null $agent_price_business_one_way
 * @property float|null $agent_price_economy_one_way
 * @property float|null $agent_price_business_round_trip
 * @property float|null $agent_price_economy_round_trip
 *
 * @property User $user
 */
class AgentBonus extends \yii\db\ActiveRecord
{
    const TYPE_TOUR = 'tour';
    const TYPE_VISA = 'visa';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_AVIA = 'avia';

    const PRICE_TYPE_PERCENT = 0;
    const PRICE_TYPE_FIX = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agent_bonus';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id', 'agent_percent_price', 'agent_type_price'], 'integer'],
            [['type'], 'string'],
            [['agent_fix_price', 'agent_price_business_one_way', 'agent_price_economy_one_way', 'agent_price_business_round_trip', 'agent_price_economy_round_trip'], 'number'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'agent_percent_price' => 'Процент',
            'agent_fix_price' => 'Фиксированная стоимость',
            'agent_price_business_one_way' => 'Комиссия агента (бизнес)',
            'agent_price_economy_one_way' => 'Комиссия агента (эконом)',
            'agent_price_business_round_trip' => 'Комиссия агента (бизнес "туда обратно")',
            'agent_price_economy_round_trip' => 'Комиссия агента (эконом "туда обратно")',
        ];
    }

    /**
     * @inheritdoc
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->agent_type_price == self::PRICE_TYPE_PERCENT) {
                $this->agent_fix_price = null;
            } elseif ($this->agent_type_price == self::PRICE_TYPE_FIX) {
                $this->agent_percent_price = null;
            }

            return true;
        } else {
            return false;
        }
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public static function getTypes(): array
    {
        return [
            self::TYPE_TOUR,
            self::TYPE_AVIA,
            self::TYPE_TRANSFER,
            self::TYPE_VISA,
        ];
    }

    public function loadPost($name)
    {
        $this->load(\Yii::$app->request->post('AgentBonus'), $name);
    }

    public static function getAgentBonus($type, $userId = false)
    {
        if (!$userId) {
            $userId = Yii::$app->user->id;
        }

        return AgentBonus::find()->where(['user_id' => $userId, 'type' => $type])->one();
    }
}
