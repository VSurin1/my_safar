<?php

use yii\db\Migration;

/**
 * Class m210416_095107_alter_transfer_station
 */
class m210416_095107_alter_transfer_station extends Migration
{
    public function safeUp()
    {
        $sql = <<<SQL
            select `id`, `title`, `city_id`, '0' AS `type` from `{$this->pref}airport`
            union
            select `id`, `title`, `resort_id` as city_id, '1' AS `type` from `{$this->pref}hotel`
            union
            select `id`, `title`, `city_id`, '2' AS `type` from `{$this->pref}station`
        SQL;

        $this->execute("ALTER ALGORITHM=UNDEFINED DEFINER=`" . getenv('DB_USER') . "`@`" . getenv('DB_HOST') . "` SQL SECURITY DEFINER VIEW `{$this->pref}transfer_station` AS $sql");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $sql = <<<SQL
            select `id`, `title`, `city_id`, '0' AS `type` from `{$this->pref}airport`
            union
            select `id`, `title`, `city_id`, '1' AS `type` from `{$this->pref}hotel`
            union
            select `id`, `title`, `city_id`, '2' AS `type` from `{$this->pref}station`
        SQL;

        $this->execute("ALTER ALGORITHM=UNDEFINED DEFINER=`" . getenv('DB_USER') . "`@`" . getenv('DB_HOST') . "` SQL SECURITY DEFINER VIEW `{$this->pref}transfer_station` AS $sql");
    }

    public function getPref()
    {
        return $this->db->tablePrefix;
    }

}
