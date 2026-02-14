<?php

use yii\db\Migration;

/**
 * Class m240313_020002_add_column_enabled_in_avia_ticket_to_additional_service_table
 */
class m240313_020002_add_column_enabled_in_avia_ticket_to_additional_service_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%additional_service}}',
            'enabled_in_avia_ticket',
            $this->tinyInteger(1)->defaultValue(1)->after('enabled_in_hotel')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%additional_service}}', 'enabled_in_avia_ticket');
    }
}
