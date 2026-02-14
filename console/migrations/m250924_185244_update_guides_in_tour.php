<?php

use yii\db\Migration;

/**
 * Class m250924_185244_add_guides_json_to_tour
 */
class m250924_185244_update_guides_in_tour extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour', 'guides', $this->text()->null()->comment('JSON список гидов'));
        $this->alterColumn('tour', 'guide_name', $this->string(255)->null()->comment('Имя гида'));
        $this->alterColumn('tour', 'second_guide_name', $this->string(255)->null()->comment('Имя второго гида'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour', 'guides');
        $this->alterColumn('tour', 'guide_name', $this->string(255)->notNull()->comment('Имя гида'));
        $this->alterColumn('tour', 'second_guide_name', $this->string(255)->notNull()->comment('Имя второго гида'));
    }

}
