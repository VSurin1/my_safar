<?php

use yii\db\Migration;

/**
 * Class m230713_004238_add_column__leader_group_work_experience__tour_table
 */
class m230713_004238_add_column__leader_group_work_experience__tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour', 'leader_group_work_experience', $this->integer()->notNull()->after('leader_group'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour', 'leader_group_work_experience');
    }
}
