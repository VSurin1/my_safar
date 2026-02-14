<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%transfer_order_file}}`.
 */
class m240223_155549_add_desc_column_to_transfer_order_file_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%transfer_order_file}}', 'desc', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transfer_order_file}}', 'desc');
    }
}
