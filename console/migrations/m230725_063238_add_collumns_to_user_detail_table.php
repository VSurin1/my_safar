<?php

use yii\db\Migration;

/**
 * Class m230725_063238_add_collumns_to_user_detail_table
 */
class m230725_063238_add_collumns_to_user_detail_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user_detail', 'city_id', $this->integer());
        $this->addColumn('user_detail', 'first_name', $this->string());
        $this->addColumn('user_detail', 'last_name', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230725_063238_add_collumns_to_user_detail_table cannot be reverted.\n";

        return false;
    }


}
