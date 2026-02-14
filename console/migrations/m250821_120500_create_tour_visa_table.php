<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tour_visa}}`.
 */
class m250821_120500_create_tour_visa_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Создаём таблицу tour_visa
        $this->createTable('{{%tour_visa}}', [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'visa_id' => $this->integer()->notNull(),
            'visa_price' => $this->decimal(15, 2)->notNull()->defaultValue(0),
        ]);

        // Индекс для tour_id
        $this->createIndex('idx-tour_visa-tour_id', '{{%tour_visa}}', 'tour_id');

        // Индекс для visa_id
        $this->createIndex('idx-tour_visa-visa_id', '{{%tour_visa}}', 'visa_id');

        // Внешний ключ на tour
        $this->addForeignKey(
            'fk-tour_visa-tour_id',
            '{{%tour_visa}}',
            'tour_id',
            '{{%tour}}',
            'id',
            'CASCADE'
        );

        // Удаляем старые колонки из tour
        if ($this->db->getTableSchema('{{%tour}}')->getColumn('visa')) {
            $this->dropColumn('{{%tour}}', 'visa');
        }
        if ($this->db->getTableSchema('{{%tour}}')->getColumn('visa_price')) {
            $this->dropColumn('{{%tour}}', 'visa_price');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Восстанавливаем старые колонки tour
        if (!$this->db->getTableSchema('{{%tour}}')->getColumn('visa')) {
            $this->addColumn('{{%tour}}', 'visa', $this->integer());
        }
        if (!$this->db->getTableSchema('{{%tour}}')->getColumn('visa_price')) {
            $this->addColumn('{{%tour}}', 'visa_price', $this->decimal(15, 2)->defaultValue(0));
        }

        // Удаляем внешний ключ и таблицу tour_visa
        $this->dropForeignKey('fk-tour_visa-tour_id', '{{%tour_visa}}');
        $this->dropIndex('idx-tour_visa-tour_id', '{{%tour_visa}}');
        $this->dropIndex('idx-tour_visa-visa_id', '{{%tour_visa}}');
        $this->dropTable('{{%tour_visa}}');
    }
}
