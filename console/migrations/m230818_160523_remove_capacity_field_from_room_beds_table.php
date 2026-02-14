<?php

use yii\db\Migration;

/**
 * Class m230818_160523_remove_capacity_field_from_room_beds_table
 */
class m230818_160523_remove_capacity_field_from_room_beds_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%room_beds}}', 'capacity');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%room_beds}}', 'capacity', $this->integer()->notNull());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230818_160523_remove_capacity_field_from_room_beds_table cannot be reverted.\n";

        return false;
    }
    */
}
