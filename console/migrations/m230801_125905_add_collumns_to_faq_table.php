<?php

use yii\db\Migration;

/**
 * Class m230801_125905_add_collumns_to_faq_table
 */
class m230801_125905_add_collumns_to_faq_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%faq}}', 'type', $this->integer()->null());
        $this->addColumn('{{%faq}}', 'category', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%faq}}', 'type');
        $this->dropColumn('{{%faq}}', 'category');
    }


}
