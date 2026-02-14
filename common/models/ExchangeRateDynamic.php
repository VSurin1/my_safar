<?php

namespace common\models;

use yii\base\ErrorException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%exchange_rate_dynamic}}".
 *
 * @property int $id
 * @property string $exchange_rate_id
 * @property float $rate
 * @property integer $created_at
 *
 * @property ExchangeRate $exchangeRate
 */
class ExchangeRateDynamic extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%exchange_rate_dynamic}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'exchange_rate_id' => 'Exchange Rate ID',
            'rate' => 'Rate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExchangeRate()
    {
        return $this->hasOne(ExchangeRate::class, ['id' => 'exchange_rate_id'])->inverseOf('exchangeRateDynamics');
    }

    /**
     * @param $model ExchangeRate
     * @param $oldAttributes array
     * @param $insert boolean
     * @throws ErrorException
     */
    public static function log(ExchangeRate $model, $oldAttributes, $insert)
    {
        if ($insert || isset($oldAttributes['rate'])) {
            $log = new self();
            $log->exchange_rate_id = $model->id;
            $log->rate = $model->rate;
            if (!$log->save(false)) {
                throw new ErrorException('Неизвестная ошибка, не удалось записать изменение курса.');
            }
        }
    }
}
