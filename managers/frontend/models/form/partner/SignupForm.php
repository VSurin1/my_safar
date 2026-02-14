<?php

namespace managers\frontend\models\form\partner;

use partners\frontend\models\User;

class SignupForm extends User
{
    public $name;
    public $lastname;
    public $email;
    public $country_id;
    public $site;
    public $password;
    public $password_repeat;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'lastname', 'phone', 'email', 'site'], 'trim'],
            [
                ['name', 'lastname', 'phone', 'email', 'password', 'country_id'],
                'required',
                'message' => '{attribute} не может быть пустым'
            ],
            [['name', 'lastname', 'phone', 'email', 'site'], 'string', 'max' => 255],
            ['email', 'email'],
            ['country_id', 'integer'],
            ['email', 'unique', 'targetClass' => '\partners\frontend\models\User', 'message' => 'This email address has already been taken.'],
            ['password', 'string', 'min' => 6],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Имя',
            'lastname' => 'Фамилия',
            'phone' => 'Телефон',
            'email' => 'E-Mail',
            'country_id' => 'Страна',
            'site' => 'Сайт',
            'password' => 'Пароль',
            'password_repeat' => 'Повторитe пароль',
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

        $user = new User();
        $user->name = $this->name;
        $user->lastname = $this->lastname;
        $user->phone = $this->phone;
        $user->email = $this->email;
        $user->country_id = $this->country_id;
        $user->site = $this->site;
        $user->status = $user::STATUS_ACTIVE;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();

        return $user->save();
    }
}