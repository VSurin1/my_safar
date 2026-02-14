<?php

use yii\db\Migration;

/**
 * Class m230801_122356_make_fields_nullable_in_tour_table
 */
class m230801_122356_make_fields_nullable_in_tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Make the leader_group_work_experience and leader_group_desc fields nullable
        $this->alterColumn('{{%tour}}', 'leader_group_work_experience', $this->integer()->null());
        $this->alterColumn('{{%tour}}', 'leader_group_desc', $this->text()->null());

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Revert the changes (optional, if needed)
        $this->alterColumn('{{%tour}}', 'leader_group_work_experience', $this->integer()->notNull());
        $this->alterColumn('{{%tour}}', 'leader_group_desc', $this->text()->notNull());

    }


}
