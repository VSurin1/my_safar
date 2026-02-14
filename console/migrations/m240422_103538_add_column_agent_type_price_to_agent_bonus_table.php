<?php

use yii\db\Migration;

/**
 * Class m240422_103538_add_column_agent_type_price_to_agent_bonus_table
 */
class m240422_103538_add_column_agent_type_price_to_agent_bonus_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('agent_bonus', 'agent_type_price', $this->tinyInteger()
            ->defaultValue(0)->notNull()->after('type'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('agent_bonus', 'agent_type_price');
    }

}
