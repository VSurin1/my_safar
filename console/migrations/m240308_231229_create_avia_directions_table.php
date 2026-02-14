<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_directions}}`.
 */
class m240308_231229_create_avia_directions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_directions}}', [
            'id' => $this->primaryKey(),
            'country_departure_id' => $this->integer()->notNull(),
            'city_departure_id' => $this->integer()->notNull(),
            'country_arrival_id' => $this->integer()->notNull(),
            'city_arrival_id' => $this->integer()->notNull(),
            'desc_for_order_page' => $this->text(),
            'note_for_order_page' => $this->text(),
            'voucher_call_center' => $this->string(),
            'voucher_address' => $this->string(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);

        // Add foreign keys
        $this->addForeignKey('fk_country_departure_id', '{{%avia_directions}}', 'country_departure_id', '{{%country}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_country_arrival_id', '{{%avia_directions}}', 'country_arrival_id', '{{%country}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_city_departure_id', '{{%avia_directions}}', 'city_departure_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_city_arrival_id', '{{%avia_directions}}', 'city_arrival_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_directions}}');
    }
}
