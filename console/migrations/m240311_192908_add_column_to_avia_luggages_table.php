<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_luggages}}`.
 */
class m240311_192908_add_column_to_avia_luggages_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_luggages}}', 'avia_ticket_id', $this->integer()->after('id'));
        $this->addColumn(
            '{{%avia_luggages}}',
            'price',
            $this->decimal(15, 2)->defaultValue(0.00)->after('type')->notNull()
        );

        $this->addForeignKey(
            'fk-avia_luggages-avia_ticket_id',
            '{{%avia_luggages}}',
            'avia_ticket_id',
            '{{%avia_tickets}}',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            'idx-avia_luggages-avia_ticket_id-type',
            '{{%avia_luggages}}',
            ['avia_ticket_id', 'type'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-avia_luggages-avia_ticket_id', '{{%avia_luggages}}');
        $this->dropIndex('idx-avia_luggages-avia_ticket_id-type', '{{%avia_luggages}}');
        $this->dropColumn('{{%avia_luggages}}', 'avia_ticket_id');
        $this->dropColumn('{{%avia_luggages}}', 'price');
    }
}
