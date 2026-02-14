<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\User;
use common\models\UserDetail;
use common\models\AuthAssignment;

class UserController extends Controller
{
    public function actionCreate($username, $fullName, $email, $password, $company_name)
    {
        $role = 'admin';

        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->status = User::STATUS_ACTIVE;
        $user->setPassword($password);
        $user->generateAuthKey();

        if ($user->save()) {
            echo "User $username created successfully." . PHP_EOL;

            $authAssignment = new AuthAssignment();
            $authAssignment->user_id = (string)$user->id;
            $authAssignment->item_name = $role;

            if ($authAssignment->save()) {
                echo "Role $role assigned to user $username." . PHP_EOL;

                $userDetail = new UserDetail();
                $userDetail->user_id = $user->id;
                $userDetail->full_name = $fullName;
                $userDetail->phone = '-';
                $userDetail->company_name = $company_name;
                if ($userDetail->save()) {
                    echo 'Add user detail';
                } else {
                    echo "Can't add user detail";
                }
            } else {
                echo "Failed to assign role $role to user $username: " . PHP_EOL;
                print_r($authAssignment->errors);
            }
        } else {
            echo "Failed to create user $username: " . PHP_EOL;
            print_r($user->errors);
        }
    }
}