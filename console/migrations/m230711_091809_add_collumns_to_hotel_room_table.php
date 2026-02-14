<?php

use yii\db\Migration;

/**
 * Class m230711_091809_add_collumns_to_hotel_room_table
 */
class m230711_091809_add_collumns_to_hotel_room_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%hotel_room}}', 'room_size', $this->string()->null());
        $this->addColumn('{{%hotel_room}}', 'main_photo', $this->string()->null());
        $this->addColumn('{{%hotel_room}}', 'slogan', $this->text()->null());
        $this->addColumn('{{%hotel_room}}', 'about_title', $this->string()->null());
        $this->addColumn('{{%hotel_room}}', 'about_description', $this->text()->null());
        $this->addColumn('{{%hotel_room}}', 'reviews_title', $this->string()->null());
        $this->addColumn('{{%hotel_room}}', 'reviews_description', $this->text()->null());
        $this->addColumn('{{%hotel_room}}', 'advice_title', $this->string()->null());
        $this->addColumn('{{%hotel_room}}', 'advice_description', $this->text()->null());
        $this->addColumn('{{%hotel_room}}', 'qa_title', $this->string()->null());
        $this->addColumn('{{%hotel_room}}', 'qa_description', $this->text()->null());

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%hotel}}', 'slug');
        $this->dropColumn('{{%hotel_room}}', 'main_photo');
        $this->dropColumn('{{%hotel_room}}', 'slogan');
        $this->dropColumn('{{%hotel_room}}', 'about_title');
        $this->dropColumn('{{%hotel_room}}', 'about_description');
        $this->dropColumn('{{%hotel_room}}', 'reviews_title');
        $this->dropColumn('{{%hotel_room}}', 'reviews_description');
        $this->dropColumn('{{%hotel_room}}', 'advice_title');
        $this->dropColumn('{{%hotel_room}}', 'advice_description');
        $this->dropColumn('{{%hotel_room}}', 'qa_title');
        $this->dropColumn('{{%hotel_room}}', 'qa_description');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230711_091809_add_collumns_to_hotel_room_table cannot be reverted.\n";

        return false;
    }
    */
}
