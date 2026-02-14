<?php

namespace console\controllers;

use Yii;

class StubsController extends \bazilio\stubsgenerator\StubsController
{
    public $outputFile = null;

    public function actionIndex()
    {
        $this->outputFile = Yii::getAlias('@root') . '/Yii.php';
        parent::actionIndex();
    }
}