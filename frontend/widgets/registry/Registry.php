<?php

namespace frontend\widgets\registry;

use frontend\models\form\SignupAgentForm;
use frontend\models\form\SignupUserForm;
use yii\base\Widget;

class Registry extends Widget
{
    public function run()
    {
        $model = new SignupUserForm();
        $agentModel = new SignupAgentForm();

        return $this->render('registry', [
            'model' => $model,
            'agentModel' => $agentModel,
        ]);
    }
}