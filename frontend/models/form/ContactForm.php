<?php


namespace frontend\models\form;


use common\models\voucher\VoucherLogo;
use Yii;
use yii\base\Model;

class ContactForm extends Model
{
    const TYPE_SUGGEST = 1;
    const TYPE_THANKS = 2;
    const TYPE_COMPLAIN = 3;

    public $email;
    public $name;
    public $phone;
    public $message;
    public $type;

    /**
     * @inheritDoc
     */
    public function rules()
    {
        return [
            [['email', 'name', 'message', 'type'], 'required'],
            [['phone', 'name', 'message'], 'string'],
            ['email', 'trim'],
            ['email', 'email'],
            ['type', 'in', 'range' => [self::TYPE_COMPLAIN, self::TYPE_SUGGEST, self::TYPE_THANKS]],
        ];
    }

    public function send()
    {
        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'feedback-html', 'text' => 'feedback-text'],
                    ['contactForm' => $this, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([$this->email => Yii::$app->params['senderName']])
                ->setTo(Yii::$app->params['adminEmail'])
                ->setSubject('Обратная связь с ' . Yii::$app->name)
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }

        return false;
    }

    public function attributeLabels()
    {
        return [
            'email' => 'E-mail',
            'name' => 'Имя',
            'message' => 'Сообщение',
            'phone' => 'Телефон',
            'type' => 'Тип обращения',
        ];
    }

    public static function getTypes()
    {
        return [
            self::TYPE_SUGGEST => 'Предложить',
            self::TYPE_THANKS => 'Поблагодарить',
            self::TYPE_COMPLAIN => 'Пожаловаться',
        ];
    }
}