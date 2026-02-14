<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tour_food}}`.
 */
class m250821_115322_create_tour_food_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Создаём таблицу tour_food
        $this->createTable('{{%tour_food}}', [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'food_id' => $this->integer()->notNull(),
            'food_price' => $this->decimal(15, 2)->notNull()->defaultValue(0),
        ]);

        // Индексы
        $this->createIndex('idx-tour_food-tour_id', '{{%tour_food}}', 'tour_id');
        $this->createIndex('idx-tour_food-food_id', '{{%tour_food}}', 'food_id');

        // Внешний ключ только на tour
        $this->addForeignKey(
            'fk-tour_food-tour_id',
            '{{%tour_food}}',
            'tour_id',
            '{{%tour}}',
            'id',
            'CASCADE'
        );

        // Удаляем старые колонки из tour
        if ($this->db->getTableSchema('{{%tour}}')->getColumn('food')) {
            $this->dropColumn('{{%tour}}', 'food');
        }
        if ($this->db->getTableSchema('{{%tour}}')->getColumn('food_price')) {
            $this->dropColumn('{{%tour}}', 'food_price');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Восстанавливаем старые колонки tour
        if (!$this->db->getTableSchema('{{%tour}}')->getColumn('food')) {
            $this->addColumn('{{%tour}}', 'food', $this->integer());
        }
        if (!$this->db->getTableSchema('{{%tour}}')->getColumn('food_price')) {
            $this->addColumn('{{%tour}}', 'food_price', $this->decimal(15, 2)->defaultValue(0));
        }

        // Удаляем внешний ключ и таблицу tour_food
        $this->dropForeignKey('fk-tour_food-tour_id', '{{%tour_food}}');
        $this->dropIndex('idx-tour_food-tour_id', '{{%tour_food}}');
        $this->dropIndex('idx-tour_food-food_id', '{{%tour_food}}');
        $this->dropTable('{{%tour_food}}');
    }
}
