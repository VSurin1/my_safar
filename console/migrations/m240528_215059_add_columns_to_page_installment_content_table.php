<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%page_installment_content}}`.
 */
class m240528_215059_add_columns_to_page_installment_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('page_installment_content', 'first_block_image', $this->string(255));
        $this->addColumn('page_installment_content', 'second_block_image', $this->string(255));
        $this->addColumn('page_installment_content', 'first_block_link_near_microphone', $this->string(255)->notNull()->after('number_consultation'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('page_installment_content', 'first_block_image');
        $this->dropColumn('page_installment_content', 'second_block_image');
        $this->dropColumn('page_installment_content', 'first_block_link_near_microphone');
    }
}
