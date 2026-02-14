<?php

use yii\db\Migration;

/**
 * Class m210203_114540_order_sletat
 */
class m210203_114540_order_sletat extends Migration
{
    private static $tableName = '{{%order_sletat}}';
    private static $fkOrderName = 'fk-order_sletat-order';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'tickets_included' => $this->tinyInteger(1)->notNull(),
            'check_in_date' => $this->date()->notNull(),
            'tour_name' => $this->string()->notNull(),
            'hotel_name' => $this->string()->notNull(),
            'original_town_name' => $this->string()->notNull(),
            'original_star_name' => $this->string()->notNull(),
            'nights' => $this->smallInteger()->notNull(),
            'original_meal_name' => $this->string()->notNull(),
            'adults' => $this->smallInteger()->notNull(),
            'kids' => $this->smallInteger()->notNull(),
            'price' => $this->decimal(15,2)->notNull(),
            'raw_price' => $this->decimal(15,2)->notNull(),
            'offer_id' => $this->integer()->notNull(),
            'tour_url' => $this->string(1024)->notNull(),
        ],'ENGINE MyISAM');

        $this->addForeignKey(self::$fkOrderName, self::$tableName, 'order_id', '{{%order}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkOrderName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
