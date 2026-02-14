<?php
namespace frontend\models\form;

use yii\base\Model;
use common\models\UserDetail;
use yii\db\Query;

/**
 * Verify Phone
 */
class VerifyPhoneForm extends Model
{
    public $phone;
    public $phone_verification_code;
    public $phone_is_confirm;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone_verification_code', 'phone'], 'trim'],
            [['phone_verification_code', 'phone'], 'required'],
            [['phone_verification_code'], 'exist',
                'targetClass' => UserDetail::class,
                'filter' => function (Query $query) {
                    $query->andFilterWhere(['phone_verification_code' => $this->phone_verification_code]);
                    $query->andFilterWhere(['phone' => $this->phone]);
                },
                'message' => 'Не верный код подтвержения'
            ],
            [['phone'], 'exist',
                'targetClass' => UserDetail::class,
                'filter' => function (Query $query) {
                    $query->andFilterWhere(['phone' => $this->phone]);
                },
                'message' => 'Телефон не найден'
            ],
        ];
    }

    /**
     * Sends a sms with a code, for resetting the confirm code.
     *
     * @return bool whether the sms was sent
     */
    public static function sendSms($phone)
    {

    }

    /**
     * Confirm a phone
     */
    public function confirmPhone()
    {
        $userDetail = UserDetail::findOne([
            'phone' => $this->phone,
            'phone_verification_code' => $this->phone_verification_code,
        ]);

        if (!$userDetail) {
            return false;
        }

        $userDetail->phone_is_confirm = UserDetail::PHONE_STATUS_CONFIRM;

        return $userDetail->save();
    }
}
