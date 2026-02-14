<?php

use yii\db\Migration;

/**
 * Handles the creation of table `voucher_logo`.
 */
class m240822_021450_create_voucher_logo_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('voucher_logo', [
            'id' => $this->primaryKey(),
            'logo' => $this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('voucher_logo');
    }
}
