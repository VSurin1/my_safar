<?php

use yii\db\Migration;

/**
 * Class m240626_005555_alter_page_description_type_in_seo_pages_table
 */
class m240626_005555_alter_page_description_type_in_seo_pages_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('seo_pages', 'page_description', $this->text()->notNull());
    }
}
