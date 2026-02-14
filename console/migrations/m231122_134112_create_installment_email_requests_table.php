<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%installment_email_requests}}`.
 */
class m231122_134112_create_installment_email_requests_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%installment_email_requests}}', [
            'id' => $this->primaryKey(),
            'email' => $this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%installment_email_requests}}');
    }
}
