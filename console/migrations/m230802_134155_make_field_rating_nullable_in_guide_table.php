<?php

use yii\db\Migration;

/**
 * Class m230802_134155_make_field_rating_nullable_in_guide_table
 */
class m230802_134155_make_field_rating_nullable_in_guide_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%guides}}', 'leader_group_rating', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%guides}}', 'leader_group_rating', $this->integer()->notNull());
    }

}
