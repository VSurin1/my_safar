<?php

use yii\db\Migration;

/**
 * Class m250619_150644_add_columt_desc_to_user_transaction_table
 */
class m250619_150644_add_columt_desc_to_user_transaction_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user_transaction', 'desc', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('user_transaction', 'desc');
    }

}
