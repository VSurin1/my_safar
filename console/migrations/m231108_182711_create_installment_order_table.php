<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%installment_order}}`.
 */
class m231108_182711_create_installment_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%installment_order}}', [
            'id' => $this->primaryKey(),
            'first_name' => $this->string(),
            'last_name' => $this->string(),
            'phone' => $this->string(),
            'email' => $this->string(),
            'passport_photo' => $this->string(),
            'name_tour' => $this->string(255),
            'sum_installment' => $this->string(),
            'price_tour' => $this->string()->null(),
            'months_installment' => $this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%installment_order}}');
    }
}
