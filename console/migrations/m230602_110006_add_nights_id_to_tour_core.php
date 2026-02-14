<?php

use yii\db\Migration;

/**
 * Class m230602_110006_add_nights_id_to_tour_core
 */
class m230602_110006_add_nights_id_to_tour_core extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour_core', 'tour_nights_id', $this->integer());
        $this->addForeignKey('fk_tour_core_nights', 'tour_core', 'tour_nights_id', 'tour_nights', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour_core', 'tour_nights_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230602_110006_add_nights_id_to_tour_core cannot be reverted.\n";

        return false;
    }
    */
}
