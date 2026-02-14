<?php
namespace frontend\models\form;

use common\models\voucher\VoucherLogo;
use Yii;
use yii\base\Exception;
use yii\base\Model;
use common\models\User;

/**
 * Password reset request form
 */
class PasswordResetRequestForm extends Model
{
    public $email;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'exist',
                'targetClass' => '\common\models\User',
                'filter' => ['status' => User::STATUS_ACTIVE],
                'message' => 'Пользователь с таким e-mail не найден.'
            ],
        ];
    }

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return bool whether the email was send
     */
    public function sendEmail()
    {
        /* @var $user User */
        $user = User::findOne([
            'status' => User::STATUS_ACTIVE,
            'email' => $this->email,
        ]);

        if (!$user) {
            return false;
        }
        
        if (!User::isPasswordResetTokenValid($user->password_reset_token)) {
            $user->generatePasswordResetToken();
            if (!$user->save()) {
                return false;
            }
        }

        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'passwordResetToken-html', 'text' => 'passwordResetToken-text'],
                    ['user' => $user, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->email)
                ->setSubject('Password reset for ' . Yii::$app->name)
                ->send();

            if (!$result) {
                throw new Exception( __FILE__ . ' ' . __LINE__ );
            }

            Yii::$app->session->setFlash('success', ['title' => Yii::t('app', 'Востановление пароля'), 'body' => Yii::t('app', 'Проверьте свою электронную почту для дальнейших инструкций.')]);
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', ['title' => Yii::t('app', 'Востановление пароля'), 'body' => Yii::t('app', 'К сожалению, мы не можем сбросить пароль для указанного адреса электронной почты.' . (YII_ENV == 'dev' ? '<hr>' . $e->getMessage() : '') )]);
        }

        return false;
    }
}
