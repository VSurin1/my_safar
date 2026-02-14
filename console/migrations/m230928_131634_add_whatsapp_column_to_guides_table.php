<?php

use yii\db\Migration;

/**
 * Class m230928_131634_add_whatsapp_column_to_guides_table
 */
class m230928_131634_add_whatsapp_column_to_guides_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%guides}}', 'whatsapp', $this->string(255)->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%guides}}', 'whatsapp');
    }
}
