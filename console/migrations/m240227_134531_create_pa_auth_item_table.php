<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%pa_auth_item}}`.
 */
class m240227_134531_create_pa_auth_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%pa_auth_item}}', [
            'name' => $this->string(64)->notNull(),
            'type' => $this->integer()->notNull(),
            'description' => $this->text(),
            'rule_name' => $this->string(64),
            'data' => $this->binary(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'PRIMARY KEY(name)',
        ]);

        $this->batchInsert('{{%pa_auth_item}}', [
            'name', 'type', 'description', 'rule_name', 'data', 'created_at', 'updated_at'
        ], [
            ['guest', 1, 'Гость', null, null, time(), time()],
            ['user', 1, 'Пользователь', null, null, time(), time()],
            ['agent', 1, 'Агент', null, null, time(), time()],
            ['manager', 1, 'Менеджер', null, null, time(), time()],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%pa_auth_item}}');
    }
}
