<?php

namespace frontend\widgets\recoverPassword;

use frontend\models\form\PasswordResetRequestForm;
use yii\base\Widget;

class RecoverPassword extends Widget
{
    public function run()
    {
        $model = new PasswordResetRequestForm();

        return $this->render('recover-password', ['model' => $model]);
    }
}