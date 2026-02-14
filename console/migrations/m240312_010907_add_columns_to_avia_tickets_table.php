<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_tickets}}`.
 */
class m240312_010907_add_columns_to_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_tickets}}', 'price_adult',
            $this->decimal(15, 2)->defaultValue(0.00)->after('class')->notNull()
        );

        $this->addColumn('{{%avia_tickets}}', 'price_adult_sale',
            $this->decimal(15, 2)->defaultValue(0.00)->after('class')->notNull()
        );

        $this->addColumn('{{%avia_tickets}}', 'price_child',
            $this->decimal(15, 2)->defaultValue(0.00)->after('class')->notNull()
        );

        $this->addColumn('{{%avia_tickets}}', 'price_child_sale',
            $this->decimal(15, 2)->defaultValue(0.00)->after('class')->notNull()
        );

        $this->addColumn('{{%avia_tickets}}', 'price_baby',
            $this->decimal(15, 2)->defaultValue(0.00)->after('class')->notNull()
        );

        $this->addColumn('{{%avia_tickets}}', 'price_baby_sale',
            $this->decimal(15, 2)->defaultValue(0.00)->after('class')->notNull()
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_tickets}}', 'price_adult');
        $this->dropColumn('{{%avia_tickets}}', 'price_adult_sale');
        $this->dropColumn('{{%avia_tickets}}', 'price_child');
        $this->dropColumn('{{%avia_tickets}}', 'price_child_sale');
        $this->dropColumn('{{%avia_tickets}}', 'price_baby');
        $this->dropColumn('{{%avia_tickets}}', 'price_baby_sale');
    }
}
