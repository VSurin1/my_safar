<?php

namespace backend\models;

use common\models\RBAC;
use common\models\User as CommonUser;
use Yii;

class User extends CommonUser
{
    /**
     * @inheritDoc
     */
    public static function findIdentity($id)
    {
        $user = parent::findIdentity($id);
        if (Yii::$app->authManager->checkAccess($id, RBAC::PERMISSION_BACKEND_LOGIN)) {
            return $user;
        }
        return null;
    }
}