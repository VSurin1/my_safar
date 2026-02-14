<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%visa_order_file}}`.
 */
class m240223_155523_add_desc_column_to_visa_order_file_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%visa_order_file}}', 'desc', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%visa_order_file}}', 'desc');
    }
}
