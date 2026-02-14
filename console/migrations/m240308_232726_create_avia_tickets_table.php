<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_tickets}}`.
 */
class m240308_232726_create_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_tickets}}', [
            'id' => $this->primaryKey(),
            'avia_direction_id' => $this->integer()->notNull(),
            'time_departure' => $this->dateTime()->notNull(),
            'time_arrival' => $this->dateTime()->notNull(),
            'city_departure_id' => $this->integer()->notNull(),
            'city_arrival_id' => $this->integer()->notNull(),
            'name_avia_company' => $this->string()->notNull(),
            'flight_name' => $this->string()->notNull(),
            'class' => "ENUM('Эконом', 'Стандарт') NOT NULL",
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);

        // Add foreign keys
        $this->addForeignKey('fk_avia_tickets_direction_id', '{{%avia_tickets}}', 'avia_direction_id', '{{%avia_directions}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_avia_tickets_city_departure_id', '{{%avia_tickets}}', 'city_departure_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_avia_tickets_city_arrival_id', '{{%avia_tickets}}', 'city_arrival_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_tickets}}');
    }
}
