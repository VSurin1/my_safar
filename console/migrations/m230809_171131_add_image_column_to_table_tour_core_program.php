<?php

use yii\db\Migration;

/**
 * Class m230809_171131_add_image_column_to_table_tour_core_program
 */
class m230809_171131_add_image_column_to_table_tour_core_program extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core_program}}', 'img', $this->string(255));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core_program}}', 'img');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230809_171131_add_image_column_to_table_tour_core_program cannot be reverted.\n";

        return false;
    }
    */
}
