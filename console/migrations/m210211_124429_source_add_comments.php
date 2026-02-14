<?php

use yii\db\Migration;

/**
 * Class m210211_124429_source_add_comments
 */
class m210211_124429_source_add_comments extends Migration
{
    private static $tableName = '{{%source}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addCommentOnColumn(self::$tableName,'sletat_id','Sletat.ru ID');
        $this->addCommentOnColumn(self::$tableName,'name','Name');
        $this->addCommentOnColumn(self::$tableName,'comission','Comission, %');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropCommentFromColumn(self::$tableName,'sletat_id');
        $this->dropCommentFromColumn(self::$tableName,'name');
        $this->dropCommentFromColumn(self::$tableName,'comission');
    }
}
