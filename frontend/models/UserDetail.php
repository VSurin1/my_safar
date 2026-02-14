<?php

namespace frontend\models;

use frontend\models\form\SignupAgentForm;
use frontend\models\form\SignupUserForm;
use backend\models\form\registry\RegistryAgentForm;
use backend\models\form\registry\RegistryUserForm;

class UserDetail extends \common\models\UserDetail
{
    /**
     * @param $signup SignupUserForm|SignupAgentForm
     * @return self
     */
    public static function createFromSignup($signup)
    {
        $userDetail = new UserDetail();

        $userDetail->full_name = $signup->full_name;
        if (!empty($signup->legal_name)) {
            $userDetail->full_name  = $signup->legal_name;
        }
        $fullNameInParts = explode(' ', $signup->full_name);
        $userDetail->first_name = $signup->first_name ?? $fullNameInParts[1];
        $userDetail->last_name = $signup->last_name ?? $fullNameInParts[0];
        if (empty($signup->full_name) && empty($signup->legal_name)) {
            $userDetail->middle_name = $signup->middle_name ?? ' ';
        } elseif (empty($signup->legal_name)) {
            $userDetail->middle_name = $fullNameInParts[2] ?? ' ';
        }
		$userDetail->city_id = $signup->city_id;
        $userDetail->date_of_birth = $signup->date_of_birth;
        $userDetail->gender = $signup->gender;
        $userDetail->phone = $signup->phone;
        $userDetail->img = $signup->img;
        $userDetail->phone_verification_code = rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        if (isset($signup->position)) {
            $userDetail->position = $signup->position;
        }

        return $userDetail;
    }

    /**
     * @param $registry RegistryUserForm|RegistryAgentForm
     * @return self
     */
    public static function createFromRegistryUser($registry)
    {
        $userDetail = new UserDetail();

        $userDetail->full_name = $registry->full_name;
        if (!empty($registry->legal_name)) {
            $userDetail->full_name  = $registry->legal_name;
        }
        $fullNameInParts = explode(' ', $registry->full_name);
        $userDetail->first_name = $registry->first_name ?? $fullNameInParts[1];
        $userDetail->last_name = $registry->last_name ?? $fullNameInParts[0];
        if (empty($registry->full_name) && empty($registry->legal_name)) {
            $userDetail->middle_name = $registry->middle_name ?? ' ';
        } elseif (empty($registry->legal_name)) {
            $userDetail->middle_name = $fullNameInParts[2] ?? ' ';
        }
        $userDetail->company_name = $registry->company_name;
        $userDetail->city_id = $registry->city_id;
        $userDetail->date_of_birth = $registry->date_of_birth;
        $userDetail->gender = $registry->gender;
        $userDetail->phone = $registry->phone;
        $userDetail->img = $registry->img;
        $userDetail->phone_verification_code = rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        if (isset($registry->position)) {
            $userDetail->position = $registry->position;
        }

        return $userDetail;
    }
}