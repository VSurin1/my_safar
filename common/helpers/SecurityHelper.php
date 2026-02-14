<?php

namespace common\helpers;

use Yii;

class SecurityHelper
{
    /**
     * Закрыть сайт на технические работы
     *
     * @return void
     */
    public static function closeSiteForUser()
    {
        $userIp = $_SERVER['REMOTE_ADDR'];

        $preventionUsers = !empty(getenv('PREVENTION_USERS'))
            ? explode(', ', getenv('PREVENTION_USERS'))
            : [];

        $preventionUsersIp = !empty(getenv('PREVENTION_USERS_IP'))
            ? explode(', ', getenv('PREVENTION_USERS_IP'))
            : [];

        if (getenv('PREVENTION')
            && ($_SERVER['REQUEST_URI'] != '/site/prevention/')
            && (
                !in_array(Yii::$app->user->identity->id, $preventionUsers)
                && !in_array($userIp, $preventionUsersIp)
            )
        ) {
            $linkFront = Yii::$app->params['frontSite'] . '/site/prevention/';
            echo "<script>window.location = '" . $linkFront. "';</script>";
            die;
        }
    }
}