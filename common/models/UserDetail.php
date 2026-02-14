<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use Sendpulse\RestApi\Storage\FileStorage;
use Sendpulse\RestApi\ApiClient;
use yii\helpers\Html;

/**
 * This is the model class for table "{{%user_detail}}".
 *
 * @property int $id
 * @property int $user_id
 * @property string $full_name
 * @property string $company_name
 * @property string $date_of_birth
 * @property int $gender
 * @property string|null $position
 * @property string $phone
 * @property int $phone_is_confirm
 * @property int $phone_verification_code
 * @property string $img
 * @property string $first_name
 * @property string $last_name
 * @property string $middle_name
 *
 * @property User $user
 */
class UserDetail extends ActiveRecord
{
    const SCENARIO_REGISTER_SUB_AGENT = 'register_sub_agent';

    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;

    const PHONE_STATUS_NOT_CONFIRM = 0;
    const PHONE_STATUS_CONFIRM = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_detail}}';
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_REGISTER_SUB_AGENT] = ['phone', 'first_name', 'last_name', 'middle_name', 'city_id'];

        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone'], 'required', 'message' => Yii::t('app', 'Укажите номер телефона')],
            [['full_name'], 'required', 'message' => Yii::t('app', 'Укажите ФИО')],
            [['gender', 'phone_is_confirm', 'phone_verification_code'], 'integer'],
            [['full_name', 'position', 'phone', 'first_name', 'last_name', 'middle_name', 'company_name'], 'string', 'max' => 255],
            [['date_of_birth'], 'date', 'format' => 'php:Y-m-d'],
            [['gender'], 'in', 'range' => [self::GENDER_FEMALE, self::GENDER_MALE]],
            [['img'], 'string', 'max' => 255],
            [['city_id'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'full_name' => 'ФИО',
            'date_of_birth' => 'Дата рождения',
            'gender' => 'Пол',
            'position' => 'Должность',
            'phone' => 'Телефон',
            'phone_is_confirm' => 'Подверждет телефон?',
            'phone_verification_code' => 'Код подтверждения телефона',
            'img' => 'Фото',
            'company_name' => 'Название компании', 
        ];
    }

    public static function getGenders()
    {
        return [
            self::GENDER_MALE => 'Муж.',
            self::GENDER_FEMALE => 'Жен.',
        ];
    }

    public static function getGendersImages()
    {
        return [
            self::GENDER_MALE => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"><path d="M16 0a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3zm-4.5 7C9.57 7 8 8.57 8 10.5V17a1.5 1.5 0 0 0 3 0v-6.5a.5.5 0 0 1 .5-.5h.5v20.484a1.5 1.5 0 0 0 3 0V23h2v7.486a1.5 1.5 0 0 0 3 0V10h.5a.5.5 0 0 1 .5.5V17a1.5 1.5 0 0 0 3 0v-6.5C24 8.57 22.43 7 20.5 7h-9z"/></svg>',
            self::GENDER_FEMALE => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" baseProfile="tiny" overflow="inherit" version="1.2" viewBox="0 0 50 50"><circle cx="22.875" cy="4.625" r="4.125"/><path d="M32.913 32l-5.909-16.237-.034-.167c0-.237.199-.429.447-.429.211 0 .388.141.435.329L31.869 26c.267.601 1.365 1 2.087 1 .965 0 1.065-1.895 1.044-2l-4.017-10.357C30.634 12.322 28.29 10 25.615 10H20.38c-2.675 0-5.193 2.322-5.542 4.643L11.001 25c-.087.199 0 2 1.043 2 .811 0 1.89-.283 2.087-1l3.875-10.549a.447.447 0 0 1 .421-.284c.247 0 .446.192.446.428l-.028.153L13.088 32c-.011.048 0 .951 0 1 0 .346.835 1 1.198 1H18v13.095c0 1.04.916 1.905 2 1.905s2-.866 2-1.905V33.991c0-.283 2-.274 2 .009v13c0 1.04.917 2 2 2 1.086 0 2-.961 2-2V34h3.869c.362 0 1.044-.654 1.044-1 0-.08.029-.931 0-1z"/></svg>',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id'])->inverseOf('userDetail');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['full_name', 'id'])
            ->indexBy('id')->asArray()->all(), 'full_name');
    }

    public function sendSmsVerificationCode()
    {
        return true;
        if (!$this->phone) {
            return false;
        }

        $SPApiClient = new ApiClient(
            Yii::$app->params['sendpulse.api.user_id'],
            Yii::$app->params['sendpulse.api.secret'],
            new FileStorage()
        );

        $phones = [$this->phone];
        $params = [
            'sender' => 'Jazeera travel',
            'body' => "Код подтверждения телефон " . $this->phone_verification_code,
        ];

        $additionalParams = [
            'transliterate' => 1
        ];

        try {
            $SPApiClient->sendSmsByList($phones, $params, $additionalParams);
        } catch (Exception $e) {

        }
    }

    /**
     * Получить ссылку на аватарку юзера
     *
     * @return array
     */
    public function getAvatar(): array
    {
        $imagePath = Yii::getAlias('@frontend') . '/web/uploads/users/' . $this->img;
        $imageLink = '/img/site/users/avatars/no-photo.png';
        $isDefaultImage = true;

        if ($this->img && file_exists($imagePath)) {
            $imageLink = '/uploads/users/' . $this->img;
            $isDefaultImage = false;
        }

        return [
            'src' => $imageLink,
            'isDefaultImage' => $isDefaultImage,
        ];
    }

    public function getFullName(): ?string
    {
        $result = $this->last_name . ' ' . $this->first_name;
        return !empty(trim($result)) ? $result : $this->full_name;
    }

    public function getFullNameWithMiddleName(): ?string
    {
        $result = $this->last_name . ' ' . $this->first_name . ' ' . $this->middle_name;
        return !empty(trim($result)) ? $result : $this->full_name;
    }

    public function getCompanyName(): ?string
    {
        $result = $this->company_name;
        return !empty(trim($result)) ? $result : '';
    }


    /**
     * Finds user by phone all users
     *
     * @param string $phone
     * @return static|null
     */
    public static function findByPhoneALLUsers($phone)
    {
        return static::findOne(['phone' => $phone]);
    }
}
