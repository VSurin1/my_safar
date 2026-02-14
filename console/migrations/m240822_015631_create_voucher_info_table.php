<?php

use yii\db\Migration;

/**
 * Handles the creation of table `voucher_info`.
 */
class m240822_015631_create_voucher_info_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('voucher_info', [
            'id' => $this->primaryKey(),
            'voucher_first_title' => $this->string(),
            'voucher_second_title' => $this->string(),
            'voucher_third_title' => $this->string(),
            'voucher_four_title' => $this->string(),
            'voucher_five_title' => $this->string(),
            'voucher_six_title' => $this->string(),
            'voucher_seven_title' => $this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('voucher_info');
    }
}
