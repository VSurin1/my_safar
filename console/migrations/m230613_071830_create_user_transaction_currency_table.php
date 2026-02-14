<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_transaction_currency}}`.
 */
class m230613_071830_create_user_transaction_currency_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user_transaction_currency}}', [
            'id' => $this->primaryKey(),
            'transaction_id' => $this->integer(),
            'currency' => $this->string(),
            'amount' => $this->decimal(15, 2),
            'rate' => $this->integer()
        ]);
        $this->addForeignKey(
            'fk-user_transaction_currency-transaction_id',
            '{{%user_transaction_currency}}',
            'transaction_id',
            '{{%user_transaction}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user_transaction_currency}}');
    }
}
