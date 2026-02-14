<?php

use yii\db\Migration;

/**
 * Class m230816_124158_make_field_nullable_in_hote_room_table
 */
class m230816_124158_make_field_nullable_in_hote_room_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%hotel_room}}', 'room_count', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%hotel_room}}', 'room_count', $this->integer()->notNull());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230816_124158_make_field_nullable_in_hote_room_table cannot be reverted.\n";

        return false;
    }
    */
}
