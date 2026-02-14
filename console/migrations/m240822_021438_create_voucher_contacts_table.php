<?php

use yii\db\Migration;

/**
 * Handles the creation of table `voucher_contacts`.
 */
class m240822_021438_create_voucher_contacts_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('voucher_contacts', [
            'id' => $this->primaryKey(),
            'contacts_info' => $this->text(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('voucher_contacts');
    }
}
