<?php

use yii\db\Migration;

/**
 * Class m230829_104718_add_colum_user_id_to_excursion_requests_table
 */
class m230829_104718_add_colum_user_id_to_excursion_requests_table extends Migration
{
    private static $tableName = '{{%excursion_requests}}';
    private static $fkUser = 'fk-excursion_requests-user_id';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'user_id', $this->integer()->notNull()->after('excursion_id'));
        $this->update(self::$tableName, ['user_id' => 13]);

        $this->addForeignKey(self::$fkUser, self::$tableName, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'user_id');
    }

}
