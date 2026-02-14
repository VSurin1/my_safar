<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_directions}}`.
 */
class m240319_143805_add_columns_to_avia_directions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_directions}}', 'voucher_policy', $this->text()->after('voucher_address'));
        $this->addColumn('{{%avia_directions}}', 'voucher_flight_rules', $this->text()->after('voucher_policy'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_directions}}', 'voucher_policy');
        $this->dropColumn('{{%avia_directions}}', 'voucher_flight_rules');
    }
}
