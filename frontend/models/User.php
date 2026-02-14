<?php


namespace frontend\models;


use common\models\MessengerId;
use frontend\models\form\SignupAgentForm;
use frontend\models\form\SignupUserForm;
use backend\models\form\registry\RegistryUserForm;
use backend\models\form\registry\RegistryAgentForm;

class User extends \common\models\User
{
    /**
     * @param $signup SignupUserForm|SignupAgentForm
     * @return self
     */
    public static function createFromSignup($signup)
    {
        $user = new User();
        $user->username = $signup->username;
        $user->email = $signup->email;
        $user->passport_id = trim($signup->passport_id ?? '') ?: NULL;
        $user->whats_app = trim($signup->whats_app ?? '') ?: NULL;
        $user->telegram = trim($signup->telegram ?? '') ?: NULL;
        $user->setPassword($signup->password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();
        $user->generateReferralLink();
        self::syncMessengerIds($user);

        return $user;
    }

    /**
     * @param $registry RegistryUserForm|RegistryAgentForm
     * @return self
     */
    public static function createFromRegistryUser($registry)
    {
        $user = new User();
        $user->username = $registry->username;
        $user->email = $registry->email;
        $user->passport_id = trim($registry->passport_id ?? '') ?: NULL;
        $user->whats_app = trim($registry->whats_app ?? '') ?: NULL;
        $user->telegram = trim($registry->telegram ?? '') ?: NULL;
        $user->setPassword($registry->password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();
        $user->generateReferralLink();

        self::syncMessengerIds($user);

        return $user;
    }

    private static function syncMessengerIds(&$user)
    {
        $telegramRecord = MessengerId::find()
            ->where(['messenger_type' => MessengerId::TYPE_TELEGRAM])
            //->andWhere(['>', 'created_at', new \yii\db\Expression('NOW() - INTERVAL 1 HOUR')])
            ->one();

        $user->telegram_id = $telegramRecord->messenger_id ?? $user->telegram_id;

        return $telegramRecord ? $telegramRecord->delete() : false;
    }
}