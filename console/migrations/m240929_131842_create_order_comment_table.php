<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order_comment}}`.
 */
class m240929_131842_create_order_comment_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('order_comment', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull()->comment('ID заявки'),
            'type' => "ENUM('tour', 'avia', 'transfer', 'hotel', 'visa') NOT NULL COMMENT 'Тип заявки'",
            'comment' => $this->text()->notNull()->comment('Текст комментария'),
            'created_at' => $this->integer()->comment('Дата создания'),
            'updated_at' => $this->integer()->comment('Дата редактирования'),
            'deleted_at' => $this->integer()->null()->comment('Дата удаления'),
        ]);

        $this->createIndex(
            'idx-comments-order_id',
            'order_comment',
            'order_id'
        );

        $this->createIndex(
            'uniq-comments-order-order_type',
            'order_comment',
            ['order_id', 'type'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-comments-order_id', 'order_comment');

        $this->dropTable('order_comment');
    }
}
