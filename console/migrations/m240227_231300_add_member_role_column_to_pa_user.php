<?php

use yii\db\Migration;

/**
 * Class m240227_231300_add_member_role_column_to_pa_user
 */
class m240227_231300_add_member_role_column_to_pa_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%pa_user}}',
            'memberRole',
            "ENUM('agent', 'manager') DEFAULT NULL AFTER `status`"
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%pa_user}}', 'memberRole');
    }

}
