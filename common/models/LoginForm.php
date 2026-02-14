<?php

namespace common\models;

use Yii;
use yii\base\Model;

/**
 * Login form
 */
class LoginForm extends Model
{
    const SCENARIO_FRONTEND = self::SCENARIO_DEFAULT;
    const SCENARIO_BACKEND = 'backend';

    const ERROR_INCORRECT_PASSWORD = 'Неправильный логин или пароль';
    const ERROR_WAITED_ACTIVATION = 'Ваш акаунт на проверке';
    const ERROR_NOT_CONFIRM_EMAIL = 'Подтвердите email';

    public $username;
    public $phone;
    public $password;
    public $rememberMe = true;

    private $_user;

    public function scenarios()
    {
        return [
            self::SCENARIO_FRONTEND => ['username', 'phone', 'password', 'rememberMe'],
            self::SCENARIO_BACKEND => ['username', 'password'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['password'], 'required', 'message' => 'Значение не может быть пустым'],
            ['username', 'required', 'when' => function ($model) {
                return empty($model->phone);
            }, 'whenClient' => "function (attribute, value) {
                return $('#loginform-phone').val() === '';}
            ", 'message' => 'Значение не может быть пустым'],
            ['phone', 'required', 'when' => function ($model) {
                return empty($model->username);
            }, 'whenClient' => "function (attribute, value) {
                return $('#loginform-username').val() === '';}
            ", 'message' => 'Значение не может быть пустым'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
            ['password', 'validateEmail'],
            ['password', 'checkAccess', 'on' => self::SCENARIO_BACKEND],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, self::ERROR_INCORRECT_PASSWORD);
            } elseif ($user->status == $user::STATUS_DELETED) {
                $this->addError($attribute, self::ERROR_NOT_CONFIRM_EMAIL);
            } elseif ($user->status == $user::STATUS_WAITING_ACTIVATION) {
                $this->addError($attribute, self::ERROR_WAITED_ACTIVATION);
            }
        }
    }

    /**
     * Validates the email.
     * This method serves as the inline validation for email.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validateEmail($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if ($user->status == $user::STATUS_INACTIVE) {
                $this->addError($attribute, self::ERROR_NOT_CONFIRM_EMAIL);
            }
        }
    }

    /**
     * @param $attribute
     * @param $params
     */
    public function checkAccess($attribute, $params)
    {
        $user = $this->getUser();
        if (!$user || !Yii::$app->authManager->checkAccess($user->id, RBAC::PERMISSION_BACKEND_LOGIN)) {
            $this->addError($attribute, self::ERROR_INCORRECT_PASSWORD);
        }
    }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            $result = Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);

            $this->_user->autherization_at = strtotime(date('Ymd'));
            $this->_user->save();

            return $result;
        }

        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    protected function getUser()
    {
        if ($this->_user === null) {
            $this->_user = User::findByEmailALLUsers($this->username);
        }

        if ($this->_user === null) {
            $userDetail = UserDetail::findByPhoneALLUsers($this->phone);
            $this->_user = $userDetail->user;
        }

        return $this->_user;
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Ваш Логин',
            'password' => 'Пароль',
            'phone' => 'Телефон'
        ];
    }
}
