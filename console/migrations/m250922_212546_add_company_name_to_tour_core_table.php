<?php

use yii\db\Migration;

/**
 * Class m250922_212546_add_company_name_to_tour_core_table
 */
class m250922_212546_add_company_name_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'company_name', $this->string(255)->after('status'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'company_name');
    }

}
