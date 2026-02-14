<?php

use yii\db\Migration;

/**
 * Class m200320_023526_site_config
 */
class m200320_023526_site_config extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->settings->set('phone', '+996509061122', 'contact', 'string');
        Yii::$app->settings->set('email-label', 'umran.booking.com', 'contact', 'string');
        Yii::$app->settings->set('email', 'admin@umran.booking.com', 'contact', 'email');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        Yii::$app->settings->delete('phone', 'contact');
        Yii::$app->settings->delete('email-label', 'contact');
        Yii::$app->settings->delete('email', 'contact');
    }

}
