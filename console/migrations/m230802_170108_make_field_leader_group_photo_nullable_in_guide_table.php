<?php

use yii\db\Migration;

/**
 * Class m230802_170108_make_field_leader_group_photo_nullable_in_guide_table
 */
class m230802_170108_make_field_leader_group_photo_nullable_in_guide_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%guides}}', 'leader_group_photo', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%guides}}', 'leader_group_photo', $this->string()->notNull());
    }


}
