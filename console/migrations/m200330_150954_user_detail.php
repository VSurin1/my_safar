<?php

use yii\db\Migration;

/**
 * Class m200330_150954_user_detail
 */
class m200330_150954_user_detail extends Migration
{
    private static $tableName = '{{%user_detail}}';
    private static $fkUserName = 'fk-user_detail-user';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->unique(),
            'full_name' => $this->string()->notNull(),
            'date_of_birth' => $this->date()->notNull(),
            'gender' => $this->smallInteger()->notNull(),
            'position' => $this->string(),
            'phone' => $this->string()->notNull(),
        ]);
        $this->addForeignKey(self::$fkUserName, self::$tableName, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkUserName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
