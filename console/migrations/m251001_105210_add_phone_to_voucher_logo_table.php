<?php

use yii\db\Migration;

/**
 * Class m251001_105210_add_phone_to_voucher_logo_table
 */
class m251001_105210_add_phone_to_voucher_logo_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%voucher_logo}}', 'phone', $this->string(20)->after('id')->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%voucher_logo}}', 'phone');
    }

}
