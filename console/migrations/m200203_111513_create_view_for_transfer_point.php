<?php

use yii\db\Migration;

/**
 * SELECT `id`, `title`, `city_id`, 'airport' as `type` FROM `airport` UNION SELECT `id`, `title`, `city_id`, 'hotel' as `type` FROM `hotel` UNION SELECT `id`, `title`, `city_id`, 'station' as `type` FROM `station`
 * Class m200203_111513_create_view_for_transfer_point
 *
 * @property mixed $pref
 */
class m200203_111513_create_view_for_transfer_point extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $sql = <<<SQL
            select `id`, `title`, `city_id`, '0' AS `type` from `{$this->pref}airport`
            union
            select `id`, `title`, `city_id`, '1' AS `type` from `{$this->pref}hotel`
            union
            select `id`, `title`, `city_id`, '2' AS `type` from `{$this->pref}station`
        SQL;

        $this->execute("CREATE ALGORITHM=UNDEFINED DEFINER=`" . getenv('DB_USER') . "`@`" . getenv('DB_HOST') . "` SQL SECURITY DEFINER VIEW `{$this->pref}transfer_station` AS $sql");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->execute("DROP VIEW `{$this->pref}transfer_station`");
    }

    public function getPref()
    {
        return $this->db->tablePrefix;
    }
}
