<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%ur_core}}`.
 */
class m240302_210205_add_columns_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'incoming_company_name', $this->string()->after('baggage'));
        $this->addColumn('{{%tour_core}}', 'hotline_number', $this->text()->after('incoming_company_name'));
        $this->addColumn('{{%tour_core}}', 'support_phone', $this->text()->after('hotline_number'));
        $this->addColumn('{{%tour_core}}', 'accommodation_voucher_img', $this->string()->after('support_phone'));
        $this->addColumn('{{%tour_core}}', 'meeting_sign_img', $this->string()->after('accommodation_voucher_img'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'incoming_company_name');
        $this->dropColumn('{{%tour_core}}', 'hotline_number');
        $this->dropColumn('{{%tour_core}}', 'support_phone');
        $this->dropColumn('{{%tour_core}}', 'accommodation_voucher_img');
        $this->dropColumn('{{%tour_core}}', 'meeting_sign_img');
    }
}
