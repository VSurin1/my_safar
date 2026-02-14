<?php

use yii\db\Migration;

/**
 * Class m230830_094129_add_colum_middle_name_to_user_detail_table
 */
class m230830_094129_add_colum_middle_name_to_user_detail_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user_detail}}', 'middle_name', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%user_detail}}', 'middle_name');
    }

}
