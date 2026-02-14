<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_ticket_order_tourists}}`.
 */
class m240314_074640_add_column_to_avia_ticket_order_tourists_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_ticket_order_tourists}}', 'passport_date_issue', $this->date()->after('passport_validity_period'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%order_tourist}}', 'passport_date_issue');
    }
}
