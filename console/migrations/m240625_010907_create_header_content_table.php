<?php

use yii\db\Migration;

/**
 * Handles the creation of table `header_content`.
 */
class m240625_010907_create_header_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('header_content', [
            'id' => $this->primaryKey(),
            'header_logo' => $this->string(),
            'mobile_header_logo' => $this->string(),
        ]);

        $this->insert('header_content', [
            'header_logo' => 'logo__96d6f2e7e1f705ab5e59c84a6dc009b2__1723553942.png',
            'mobile_header_logo' => 'short-logo__6ecbc28e30254351b1a135b18febeb27__1723553942.png',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('header_content');
    }
}
