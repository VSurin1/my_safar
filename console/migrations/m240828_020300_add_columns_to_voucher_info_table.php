<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `voucher_info`.
 */
class m240828_020300_add_columns_to_voucher_info_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('voucher_info', 'transfer_first_title', $this->string(255));
        $this->addColumn('voucher_info', 'transfer_second_title', $this->string(255));
        $this->addColumn('voucher_info', 'visa_first_title', $this->string(255));
        $this->addColumn('voucher_info', 'visa_second_title', $this->string(255));
        $this->addColumn('voucher_info', 'visa_third_title', $this->string(255));
        $this->addColumn('voucher_info', 'hotel_first_title', $this->string(255));
        $this->addColumn('voucher_info', 'hotel_second_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_first_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_second_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_third_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_four_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_five_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_six_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_seven_title', $this->string(255));
        $this->addColumn('voucher_info', 'avia_ticket_message', $this->string(255));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('voucher_info', 'transfer_first_title');
        $this->dropColumn('voucher_info', 'transfer_second_title');
        $this->dropColumn('voucher_info', 'visa_first_title');
        $this->dropColumn('voucher_info', 'visa_second_title');
        $this->dropColumn('voucher_info', 'visa_third_title');
        $this->dropColumn('voucher_info', 'hotel_first_title');
        $this->dropColumn('voucher_info', 'hotel_second_title');
        $this->dropColumn('voucher_info', 'avia_first_title');
        $this->dropColumn('voucher_info', 'avia_second_title');
        $this->dropColumn('voucher_info', 'avia_third_title');
        $this->dropColumn('voucher_info', 'avia_four_title');
        $this->dropColumn('voucher_info', 'avia_five_title');
        $this->dropColumn('voucher_info', 'avia_six_title');
        $this->dropColumn('voucher_info', 'avia_seven_title');
        $this->dropColumn('voucher_info', 'avia_ticket_message');
    }
}
