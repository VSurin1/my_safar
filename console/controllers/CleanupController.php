<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;

class CleanupController extends Controller
{
    public function actionMessengerLinks()
    {
        $deleted = Yii::$app->db->createCommand()->delete(
            '{{%messenger_ids}}',
            ['<', 'created_at', new \yii\db\Expression('NOW() - INTERVAL 1 HOUR')]
        )->execute();

        echo "Deleted $deleted old messenger link(s).\n";
    }
}