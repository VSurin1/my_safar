<?php

use yii\db\Expression;
use yii\db\Migration;

/**
 * Class m200205_154951_add_duration_to_flight
 */
class m200205_154951_add_duration_to_flight extends Migration
{
    private static $tableName = '{{%plane_flight}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'duration', $this->time()->notNull());
        $this->renameColumn(self::$tableName, 'date', 'date_time');
        $this->alterColumn(self::$tableName, 'date_time', $this->dateTime()->notNull());
        $this->update(self::$tableName, [
            'date_time' => new Expression('ADDTIME(date_time, time)')
        ]);
        $this->dropColumn(self::$tableName, 'time');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn(self::$tableName, 'time', $this->time()->notNull()->after('date_time'));
        $this->update(self::$tableName, [
            'time' => new Expression('DATE_FORMAT(date_time,\'%H:%i:%s\')')
        ]);

        $this->alterColumn(self::$tableName, 'date_time', $this->date()->notNull());
        $this->renameColumn(self::$tableName, 'date_time', 'date');
        $this->dropColumn(self::$tableName, 'duration');
    }
}
