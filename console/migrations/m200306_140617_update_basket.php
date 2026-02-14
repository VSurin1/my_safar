<?php

use yii\db\Migration;

/**
 * Class m200306_140617_update_basket
 */
class m200306_140617_update_basket extends Migration
{
    private static $tableName = '{{%basket}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn(self::$tableName, 'type');
        $this->addColumn(self::$tableName, 'class', $this->string()->notNull()->after('user_id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'class');
        $this->addColumn(self::$tableName, 'type', $this->smallInteger()->notNull()->after('user_id'));
    }
}
