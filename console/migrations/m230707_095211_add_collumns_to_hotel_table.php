<?php

use yii\db\Migration;

/**
 * Class m230707_095211_add_collumns_to_hotel_table
 */
class m230707_095211_add_collumns_to_hotel_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%hotel}}', 'prepayment', $this->integer()->defaultValue(0));
        $this->addColumn('{{%hotel}}', 'slug', $this->string()->unique());
        $this->addColumn('{{%hotel}}', 'main_image', $this->string()->null());
        $this->addColumn('{{%hotel}}', 'main_features_title', $this->string()->null());
        $this->addColumn('{{%hotel}}', 'main_features_desc', $this->text()->null());
        $this->addColumn('{{%hotel}}', 'about_big_desc', $this->text());
        $this->addColumn('{{%hotel}}', 'address_string', $this->text()->null());
        $this->addColumn('{{%hotel}}', 'about_small_desc', $this->text());
        $this->addColumn('{{%hotel}}', 'about_small_image', $this->string());
        $this->addColumn('{{%hotel}}', 'about_big_image', $this->string());
        $this->addColumn('{{%hotel}}', 'created_at', $this->dateTime()->null());
        $this->addColumn('{{%hotel}}', 'updated_at', $this->dateTime()->null());
    }

    public function safeDown()
    {
        $this->dropColumn('{{%hotel}}', 'prepayment');
        $this->dropColumn('{{%hotel}}', 'main_image');
        $this->dropColumn('{{%hotel}}', 'main_features_title');
        $this->dropColumn('{{%hotel}}', 'main_features_desc');
        $this->dropColumn('{{%hotel}}', 'slug');
        $this->dropColumn('{{%hotel}}', 'address_string');
        $this->dropColumn('{{%hotel}}', 'about_big_desc');
        $this->dropColumn('{{%hotel}}', 'about_small_desc');
        $this->dropColumn('{{%hotel}}', 'about_small_image');
        $this->dropColumn('{{%hotel}}', 'about_big_image');
        $this->dropColumn('{{%hotel}}', 'created_at');
        $this->dropColumn('{{%hotel}}', 'updated_at');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230707_095211_add_collumns_to_hotel_table cannot be reverted.\n";

        return false;
    }
    */
}
