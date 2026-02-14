<?php

use yii\db\Migration;

/**
 * Class m200329_211739_agent_detail
 */
class m200329_211739_agent_general_information extends Migration
{
    private static $generalTableName = '{{%agent_general_information}}';
    private static $contactTableName = '{{%agent_contact}}';
    private static $fkUserNameForGeneralInf = 'fk-agent_general_information-user';
    private static $fkUserNameForContact = 'fk-agent_contact-user';
    private static $fkCityName = 'fk-agent_contact-city';


    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->createTable(self::$contactTableName, [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->unique(),
            'city_id' => $this->integer(),
            'actual_address' => $this->string(),
            'postcode' => $this->string()->notNull(),
            'accountant_full_name' => $this->string()->notNull(),
            'accountant_email' => $this->string()->notNull(),
            'accountant_phone' => $this->string()->notNull(),
            'contact_person' => $this->string()->notNull(),
            'emergency_phone' => $this->string()->notNull(),
        ]);
        $this->addForeignKey(self::$fkCityName, self::$contactTableName, 'city_id', '{{%city}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey(self::$fkUserNameForContact, self::$contactTableName, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');

        $this->createTable(self::$generalTableName, [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->unique(),
            'iin' => $this->string()->notNull(),
            'name' => $this->string()->notNull()->unique(),
            'legal_name' => $this->string()->notNull()->unique(),
            'full_name_head' => $this->string()->notNull(),
            'legal_address' => $this->string()->notNull(),
            'economic_activities_code' => $this->string()->notNull(),
            'site' => $this->string(),
            'ogrn' => $this->string()->notNull(),
            'registry_number' => $this->string()->notNull(),
            'agent_percentage' => $this->smallInteger()->notNull()->defaultValue(0),
        ]);
        $this->addForeignKey(self::$fkUserNameForGeneralInf, self::$generalTableName, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkUserNameForGeneralInf, self::$generalTableName);
        $this->dropForeignKey(self::$fkCityName, self::$contactTableName);
        $this->dropForeignKey(self::$fkUserNameForContact, self::$contactTableName);

        $this->dropTable(self::$contactTableName);
        $this->dropTable(self::$generalTableName);
    }
}
