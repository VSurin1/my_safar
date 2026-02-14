<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%user_docs}}`.
 */
class m240222_173233_add_columns_to_user_docs_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user_docs}}', 'order_type', "ENUM('transfer', 'tour', 'hotel', 'visa', 'excursion') NOT NULL",);
        $this->addColumn('{{%user_docs}}', 'order_id', $this->integer()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%user_docs}}', 'order_type');
        $this->dropColumn('{{%user_docs}}', 'order_id');
    }
}
