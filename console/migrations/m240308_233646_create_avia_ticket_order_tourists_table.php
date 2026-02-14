<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_ticket_order_tourists}}`.
 */
class m240308_233646_create_avia_ticket_order_tourists_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_ticket_order_tourists}}', [
            'id' => $this->primaryKey(),
            'avia_ticket_order_id' => $this->integer()->notNull(),
            'first_name' => $this->string()->notNull(),
            'last_name' => $this->string()->notNull(),
            'email' => $this->string()->notNull(),
            'date_of_birth' => $this->date()->notNull(),
            'passport_scan' => $this->string()->notNull(),
            'passport_series' => $this->string()->notNull(),
            'passport_number' => $this->string()->notNull(),
            'passport_validity_period' => $this->date()->notNull(),
            'type_of_document' => $this->string()->notNull(),
            'nationality' => $this->string()->notNull(),
            'gender' => $this->string()->notNull(),
            'photo' => $this->string()->notNull(),
            'phone' => $this->string()->notNull(),
            'person_category' => $this->string()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);

        // Add foreign key
        $this->addForeignKey('fk_avia_ticket_order_tourists_order_id', '{{%avia_ticket_order_tourists}}', 'avia_ticket_order_id', '{{%avia_ticket_orders}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_ticket_order_tourists}}');
    }
}
