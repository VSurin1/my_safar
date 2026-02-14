<?php

namespace common\models;

/**
 * This is the model class for table "user_transaction_currency".
 *
 * @property int $id
 * @property int $transaction_id
 * @property string $currency
 * @property float $amount
 *
 * @property UserTransaction $transaction
 */
class UserTransactionCurrency extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_transaction_currency';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['transaction_id', 'currency', 'amount'], 'required'],
            [['transaction_id'], 'integer'],
            [['amount'], 'number'],
            [['currency'], 'string', 'max' => 255],
            [['transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => UserTransaction::class, 'targetAttribute' => ['transaction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'transaction_id' => 'Transaction ID',
            'currency' => 'Currency',
            'amount' => 'Amount',
        ];
    }

    /**
     * Gets the related UserTransaction model.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransaction()
    {
        return $this->hasOne(UserTransaction::class, ['id' => 'transaction_id']);
    }
}