<?php

use yii\db\Migration;

/**
 * Handles the creation of table `footer_content`.
 */
class m240625_004825_create_footer_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('footer_content', [
            'id' => $this->primaryKey(),
            'footer_phone_number' => $this->string()->notNull(),
            'footer_email' => $this->string()->notNull(),
            'footer_whatsapp_number' => $this->string()->notNull(),
            'footer_logo' => $this->string(),
            'footer_facebook' => $this->string()->notNull(),
            'footer_instagram' => $this->string()->notNull(),
            'footer_whatsapp' => $this->string()->notNull(),
        ]);

        $this->insert('footer_content', [
            'footer_phone_number' => '+123456789',
            'footer_email' => 'your-email@example.com',
            'footer_whatsapp_number' => '+12345678910',
            'footer_logo' => 'logo__96d6f2e7e1f705ab5e59c84a6dc009b2__1723554002.png',
            'footer_facebook' => 'https://your-link-facebook.com',
            'footer_instagram' => 'https://your-link-instagram.com',
            'footer_whatsapp' => 'https://your-link-whatsapp.com',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('footer_content');
    }
}
