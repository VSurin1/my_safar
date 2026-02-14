<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%favicon}}`.
 */
class m240627_123707_create_favicon_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('favicon', [
            'id' => $this->primaryKey(),
            'favicon_img' => $this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('favicon');
    }
}
