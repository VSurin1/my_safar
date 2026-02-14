<?php

use yii\db\Migration;

/**
 * Handles the creation of table `additional_service_gallery`.
 */
class m240926_012344_create_additional_service_gallery_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('additional_service_gallery', [
            'id' => $this->primaryKey(),
            'additional_service_id' => $this->integer()->notNull(),
            'src' => $this->string()->notNull(),
        ]);

        $this->addForeignKey('fk_additional_service_gallery_additional_service_id', 'additional_service_gallery', 'additional_service_id', 'additional_service', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk_additional_service_gallery_additional_service_id',
            'additional_service_gallery'
        );

        $this->dropTable('additional_service_gallery');
    }
}
