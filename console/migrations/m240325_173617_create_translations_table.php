<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%translations}}`.
 */
class m240325_173617_create_translations_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%translations}}', [
            'id' => $this->primaryKey(),
            'lang_id' => $this->integer()->notNull(),
            'object_id' => $this->integer()->notNull(),
            'table' => $this->string()->notNull(),
            'column' => $this->string()->notNull(),
            'value' => $this->text()->notNull(),
        ]);

        $this->execute('ALTER TABLE {{%language}} ENGINE=InnoDB');

        $this->addForeignKey('fk-translations-lang_id-language-id', '{{%translations}}', 'lang_id', '{{%language}}', 'id', 'CASCADE');

        $this->createIndex('idx-translations-lang_id', '{{%translations}}', 'lang_id');
        $this->createIndex('idx-translations-object_id', '{{%translations}}', 'object_id');
        $this->createIndex('idx-translations-table', '{{%translations}}', 'table');
        $this->createIndex('idx-translations-column', '{{%translations}}', 'column');

        $this->createIndex('idx-translations-lang_id-object_id-table-column', '{{%translations}}', ['lang_id', 'object_id', 'table', 'column'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-translations-lang_id-language-id', '{{%translations}}');

        $this->dropIndex('idx-translations-lang_id-object_id-table-column', '{{%translations}}');
        $this->dropIndex('idx-translations-lang_id', '{{%translations}}');
        $this->dropIndex('idx-translations-object_id', '{{%translations}}');
        $this->dropIndex('idx-translations-table', '{{%translations}}');
        $this->dropIndex('idx-translations-column', '{{%translations}}');

        $this->dropTable('{{%translations}}');

        $this->execute('ALTER TABLE {{%language}} ENGINE=MyISAM');
    }
}
