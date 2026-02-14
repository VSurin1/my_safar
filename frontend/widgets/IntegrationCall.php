<?php

namespace frontend\widgets;

use Yii;
use yii\base\Widget;

class IntegrationCall extends Widget
{

    public function run()
    {
        return $this->render('integration-call/integration-call');
    }

}