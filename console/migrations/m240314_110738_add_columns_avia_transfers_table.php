<?php

use yii\db\Migration;

/**
 * Class m240314_110738_add_columns_avia_transfers_table
 */
class m240314_110738_add_columns_avia_transfers_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%avia_transfers}}',
            'desc_avia_company',
            $this->string()->notNull()->after('name_avia_company')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_transfers}}', 'desc_avia_company');
    }
}
