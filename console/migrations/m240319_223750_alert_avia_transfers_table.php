<?php

use yii\db\Migration;

/**
 * Class m240319_223750_alert_avia_transfers_table
 */
class m240319_223750_alert_avia_transfers_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%avia_transfers}}', 'name_avia_company');
        $this->addColumn('{{%avia_transfers}}', 'avia_airline_id', $this->integer()->after('city_departure_id'));

        $this->addForeignKey('fk-avia_transfers-avia_airline_id', '{{%avia_transfers}}', 'avia_airline_id', '{{%avia_airlines}}', 'id', 'SET NULL', 'CASCADE');

        $this->dropForeignKey('fk_avia_transfers_city_departure_id', '{{%avia_transfers}}');
        $this->alterColumn('{{%avia_transfers}}', 'city_departure_id', $this->integer()->null());
        $this->addForeignKey('fk_avia_transfers_city_departure_id', '{{%avia_transfers}}', 'city_departure_id', '{{%city}}', 'id', 'SET NULL', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-avia_transfers-avia_airline_id', '{{%avia_transfers}}');
        $this->dropColumn('{{%avia_transfers}}', 'avia_airline_id');
        $this->addColumn('{{%avia_transfers}}', 'name_avia_company', $this->string()->after('city_departure_id'));
    }

}
