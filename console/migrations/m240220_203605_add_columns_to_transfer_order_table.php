<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%transfer_order}}`.
 */
class m240220_203605_add_columns_to_transfer_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%transfer_order}}', 'first_name', $this->string()->notNull()->after('user_id'));
        $this->addColumn('{{%transfer_order}}', 'last_name', $this->string()->notNull()->after('user_id'));
        $this->addColumn('{{%transfer_order}}', 'whatsapp', $this->string()->notNull()->after('phone'));
        $this->addColumn('{{%transfer_order}}', 'terminal_number', $this->string()->notNull()->after('flight_number'));
        $this->addColumn('{{%transfer_order}}', 'date_of_departure', $this->date()->after('date_arrival'));
        $this->addColumn('{{%transfer_order}}', 'time_of_departure', $this->time()->notNull()->after('date_arrival'));
        $this->addColumn('{{%transfer_order}}', 'flight_number_of_departure', $this->string()->notNull()->after('date_arrival'));
        $this->addColumn('{{%transfer_order}}', 'terminal_number_of_departure', $this->string()->notNull()->after('date_arrival'));
        $this->addColumn('{{%transfer_order}}', 'return_flight', $this->smallInteger()->notNull()->after('ticket'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transfer_order}}', 'first_name');
        $this->dropColumn('{{%transfer_order}}', 'last_name');
        $this->dropColumn('{{%transfer_order}}', 'whatsapp');
        $this->dropColumn('{{%transfer_order}}', 'terminal_number');
        $this->dropColumn('{{%transfer_order}}', 'date_of_departure');
        $this->dropColumn('{{%transfer_order}}', 'time_of_departure');
        $this->dropColumn('{{%transfer_order}}', 'flight_number_of_departure');
        $this->dropColumn('{{%transfer_order}}', 'terminal_number_of_departure');
        $this->dropColumn('{{%transfer_order}}', 'return_flight');
    }
}
