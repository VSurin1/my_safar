<?php

namespace frontend\models\form\partner;

use partners\frontend\models\User;
use Yii;

class SignupForm extends User
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'lastname', 'phone', 'email', 'address'], 'required', 'message' => 'Поле обязательное'],
            [['post_code'], 'string', 'max' => 50],
            [['auth_key'], 'string', 'max' => 32],
            [['company_name'], 'string', 'max' => 255],
            [['desc'], 'string'],
            ['email', 'unique', 'message' => 'E-Mail уже зарегистрирован'],
        ];
    }

    /**
     * Signs partner up.
     *
     * @return bool|Int whether the creating new account was successful and email was sent
     */
    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $password = Yii::$app->security->generateRandomString(6);
        $user = new User();
        $user->name = $this->name;
        $user->lastname = $this->lastname;
        $user->phone = $this->phone;
        $user->company_name = $this->company_name;
        $user->desc = $this->desc;
        $user->email = $this->email;
        $user->country_id = $this->country_id;
        $user->site = $this->site;
        $user->status = $user::STATUS_WAITING_PARTNER_REQUEST;
        $user->setPassword($password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();

        return $user->save();
    }
}