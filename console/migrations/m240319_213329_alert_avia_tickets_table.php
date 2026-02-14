<?php

use yii\db\Migration;

/**
 * Class m240319_213329_alert_avia_tickets_table
 */
class m240319_213329_alert_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%avia_tickets}}', 'name_avia_company');
        $this->addColumn('{{%avia_tickets}}', 'avia_airline_id', $this->integer()->after('city_arrival_id'));

        $this->addForeignKey('fk-avia_tickets-avia_airline_id', '{{%avia_tickets}}', 'avia_airline_id', '{{%avia_airlines}}', 'id', 'SET NULL', 'CASCADE');

        $this->dropForeignKey('fk_avia_tickets_city_arrival_id', '{{%avia_tickets}}');
        $this->alterColumn('{{%avia_tickets}}', 'city_arrival_id', $this->integer()->null());
        $this->addForeignKey('fk_avia_tickets_city_arrival_id', '{{%avia_tickets}}', 'city_arrival_id', '{{%city}}', 'id', 'SET NULL', 'CASCADE');

        $this->dropForeignKey('fk_avia_tickets_city_departure_id', '{{%avia_tickets}}');
        $this->alterColumn('{{%avia_tickets}}', 'city_departure_id', $this->integer()->null());
        $this->addForeignKey('fk_avia_tickets_city_departure_id', '{{%avia_tickets}}', 'city_departure_id', '{{%city}}', 'id', 'SET NULL', 'CASCADE');

        $this->dropForeignKey('fk_avia_tickets_direction_id', '{{%avia_tickets}}');
        $this->alterColumn('{{%avia_tickets}}', 'avia_direction_id', $this->integer()->null());
        $this->addForeignKey('fk_avia_tickets_direction_id', '{{%avia_tickets}}', 'avia_direction_id', '{{%avia_directions}}', 'id', 'SET NULL', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-avia_tickets-avia_airline_id', '{{%avia_tickets}}');

        $this->dropColumn('{{%avia_tickets}}', 'avia_airline_id');
        $this->addColumn('{{%avia_tickets}}', 'name_avia_company', $this->string()->notNull()->after('city_arrival_id'));
    }

}
