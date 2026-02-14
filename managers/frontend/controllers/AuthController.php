<?php

namespace managers\frontend\controllers;

use managers\frontend\models\User;
use Yii;
use yii\web\Controller;

/**
 * Site controller
 */
class AuthController extends Controller
{
    public function actionLogin($token = '')
    {
        $this->view->title = 'Счет';

        $user = User::findOne(['auth_key' => $token]);

        if ($user) {
            Yii::$app->user->login($user);
           return $this->redirect(['/']);
        }

        header('HTTP/1.0 403 Forbidden');

        return 'You are forbidden!';
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->redirect(Yii::$app->params['adminSite']);
    }
}
