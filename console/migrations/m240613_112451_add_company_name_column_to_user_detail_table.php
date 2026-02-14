<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%user_detail}}`.
 */
class m240613_112451_add_company_name_column_to_user_detail_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user_detail', 'company_name', $this->string(255)->after('full_name'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('user_detail', 'company_name');
    }
}
