<?php

use yii\db\Migration;

/**
 * Class m200316_134359_add_settings_for_visa
 */
class m200316_134359_add_settings_for_visa extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->settings->set('price', '0.0', 'visa', 'float');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        Yii::$app->settings->delete('price', 'visa');
    }
}
