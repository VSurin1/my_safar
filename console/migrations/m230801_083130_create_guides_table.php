<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%guides}}`.
 */
class m230801_083130_create_guides_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%guides}}', [
            'id' => $this->primaryKey(),
            'leader_group' => $this->string()->notNull(),
            'leader_group_photo' => $this->string()->notNull(),
            'leader_group_work_experience' => $this->integer()->notNull(),
            'leader_group_rating' => $this->integer()->notNull(),
            'leader_group_desc' => $this->text()->notNull(),
            'status' => $this->smallInteger()->unsigned()->null(),
            'verified' => $this->smallInteger()->unsigned()->notNull()->defaultValue(0),

            'social_facebook_link' => $this->string()->notNull(),
            'social_instagram_link' => $this->string()->notNull(),
            'social_x_link' => $this->string()->notNull(),
            'social_linkedin_link' => $this->string()->notNull(),
            'social_dribbble_link' => $this->string()->notNull(),


        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%guides}}');
    }
}
