<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `voucher_info`.
 */
class m241002_114920_add_voucher_four_title_bus_column_to_voucher_info_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('voucher_info', 'voucher_four_title_bus', $this->string()->after('voucher_four_title'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('voucher_info', 'voucher_four_title_bus');
    }
}
