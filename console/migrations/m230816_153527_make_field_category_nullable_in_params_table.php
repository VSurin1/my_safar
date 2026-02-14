<?php

use yii\db\Migration;

/**
 * Class m230816_153527_make_field_category_nullable_in_params_table
 */
class m230816_153527_make_field_category_nullable_in_params_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%params}}', 'param_category_id', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%params}}', 'param_category_id', $this->integer()->notNull());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230816_153527_make_field_category_nullable_in_params_table cannot be reverted.\n";

        return false;
    }
    */
}
