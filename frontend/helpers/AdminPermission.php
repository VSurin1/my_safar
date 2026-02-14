<?php

namespace frontend\helpers;

use Yii;

class AdminPermission
{
    public static function adminHasAnyPermission(array $permissionNames)
    {
        $authManager = Yii::$app->authManager;
        $adminRole = $authManager->getRole('admin');
        if ($adminRole) {
            $permissions = $authManager->getPermissionsByRole($adminRole->name);
            foreach ($permissionNames as $permissionName) {
                if (isset($permissions[$permissionName])) {
                    return true;
                }
            }
        }
        return false;
    }
}