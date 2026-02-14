<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%order_file}}`.
 */
class m240223_155216_add_desc_column_to_order_file_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%order_file}}', 'desc', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%order_file}}', 'desc');
    }
}
