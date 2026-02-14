<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%pa_partner_team_members}}`.
 */
class m240227_212038_create_pa_partner_team_members_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%pa_partner_team_members}}', [
            'id' => $this->primaryKey(),
            'partner_id' => $this->integer()->notNull(),
            'member_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-pa_partner_team_members-partner_id',
            '{{%pa_partner_team_members}}',
            'partner_id',
            '{{%pa_user}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-pa_partner_team_members-member_id',
            '{{%pa_partner_team_members}}',
            'member_id',
            '{{%pa_user}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-pa_partner_team_members-partner_id', '{{%pa_partner_team_members}}');
        $this->dropForeignKey('fk-pa_partner_team_members-member_id', '{{%pa_partner_team_members}}');

        $this->dropTable('{{%pa_partner_team_members}}');
    }
}
