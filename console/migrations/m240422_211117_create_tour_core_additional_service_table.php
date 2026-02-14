<?php

use yii\db\Migration;

/**
 * Handles the creation of table `tour_core_additional_service`.
 */
class m240422_211117_create_tour_core_additional_service_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('tour_core_additional_service', [
            'id' => $this->primaryKey(),
            'additional_service_id' => $this->integer()->notNull(),
            'tour_core_id' => $this->integer()->notNull(),
            'enabled' => $this->boolean()->defaultValue(true),
        ]);

        $this->addForeignKey(
            'fk-tour_core_additional_service-additional_service_id',
            'tour_core_additional_service',
            'additional_service_id',
            'additional_service',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-tour_core_additional_service-tour_core_id',
            'tour_core_additional_service',
            'tour_core_id',
            'tour_core',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex(
            'idx-unique-additional_service_id-tour_core_id',
            'tour_core_additional_service',
            ['additional_service_id', 'tour_core_id'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-tour_core_additional_service-additional_service_id',
            'tour_core_additional_service'
        );

        $this->dropForeignKey(
            'fk-tour_core_additional_service-tour_core_id',
            'tour_core_additional_service'
        );

        $this->dropIndex(
            'idx-unique-additional_service_id-tour_core_id',
            'tour_core_additional_service'
        );

        $this->dropTable('tour_core_additional_service');
    }
}
