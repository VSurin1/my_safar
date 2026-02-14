<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Adds `count` to room_type_placement and drops legacy `price`.
 */
class m260205_150000_update_room_type_placement_count_and_drop_price extends Migration
{
    private static $tableName = '{{%room_type_placement}}';

    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'count', $this->integer()->notNull()->defaultValue(1));

        $rows = (new Query())
            ->select(['id', 'name'])
            ->from(self::$tableName)
            ->all();

        foreach ($rows as $row) {
            $count = 1;
            if (!empty($row['name']) && preg_match('/\d+/', (string)$row['name'], $m)) {
                $count = (int)$m[0];
            }

            if ($count < 1) {
                $count = 1;
            }

            $this->update(self::$tableName, ['count' => $count], ['id' => $row['id']]);
        }

        $this->dropColumn(self::$tableName, 'price');
    }

    public function safeDown()
    {
        $this->addColumn(self::$tableName, 'price', $this->decimal(10, 2)->notNull()->defaultValue(0));
        $this->dropColumn(self::$tableName, 'count');
    }
}

