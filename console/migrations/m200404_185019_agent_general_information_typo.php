<?php

use yii\db\Migration;

/**
 * Class m200404_185019_agent_general_information_typo
 */
class m200404_185019_agent_general_information_typo extends Migration
{
    private static $generalTableName = '{{%agent_general_information}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameColumn(self::$generalTableName, 'iin', 'inn');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->renameColumn(self::$generalTableName, 'inn', 'iin');
    }

}
