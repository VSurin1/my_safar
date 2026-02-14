<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_tickets}}`.
 */
class m240314_110326_add_columns_to_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%avia_tickets}}',
            'short_name_avia_company',
            $this->string()->notNull()->after('name_avia_company')
        );

        $this->addColumn(
            '{{%avia_tickets}}',
            'image_avia_company',
            $this->string()->after('short_name_avia_company')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_tickets}}', 'short_name_avia_company');
        $this->dropColumn('{{%avia_tickets}}', 'image_avia_company');
    }
}
