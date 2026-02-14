<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%top_offers}}`.
 */
class m230801_144411_create_top_offers_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%top_offers}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull()->comment('Заголовок'),
            'desc' => $this->text()->notNull()->comment('Описание'),
            'small_desc' => $this->text()->notNull()->comment('Краткое описание'),
            'image' => $this->string()->notNull()->comment('Изображение'),
            'type' => $this->integer()->notNull()->comment('Тип'),
            'created_at' => $this->dateTime()->null(),
            'updated_at' => $this->dateTime()->null(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%top_offers}}');
    }
}
