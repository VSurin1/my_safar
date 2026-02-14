<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%page}}`.
 */
class m250712_012959_add_columns_to_page_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('page', 'pdf_content', $this->string(255)->null()->after('content'));
        $this->addColumn('page', 'is_pdf_content', $this->boolean()->defaultValue(0)->after('pdf_content'));
        $this->alterColumn('page', 'content', $this->text()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('page', 'pdf_content');
        $this->dropColumn('page', 'is_pdf_content');
    }
}
