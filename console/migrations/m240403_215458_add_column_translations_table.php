<?php

use yii\db\Migration;

/**
 * Class m240403_215458_add_column_translations_table
 */
class m240403_215458_add_column_translations_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%translations}}', 'created_at', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%translations}}', 'created_at');
    }

}
