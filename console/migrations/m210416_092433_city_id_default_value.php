<?php

use yii\db\Migration;

/**
 * Class m210416_092433_city_id_default_value
 */
class m210416_092433_city_id_default_value extends Migration
{
    private static $tableName = '{{%hotel}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn(self::$tableName, 'city_id', $this->integer()->null()->defaultValue(null));
        $this->alterColumn(self::$tableName, 'has_links', $this->tinyInteger(1)->notNull()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn(self::$tableName, 'city_id', $this->integer()->notNull());
    }

}
