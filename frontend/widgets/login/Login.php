<?php

namespace frontend\widgets\login;

use yii\base\Widget;
use \common\models\LoginForm;

class Login extends Widget
{
    public function run()
    {
        $model = new LoginForm();
        return $this->render('login', ['model' => $model]);
    }
}