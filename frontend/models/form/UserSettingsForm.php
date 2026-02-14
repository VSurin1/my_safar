<?php

namespace frontend\models\form;

use common\models\User;
use Exception;
use Yii;
use yii\base\Model;
use yii\db\Query;
use yii\web\UploadedFile;

class UserSettingsForm extends Model
{
    /* user */
    public $id;
    public $username;
    public $email;
    public $full_name;
    public $date_of_birth;
    public $gender;
    public $phone;
    public $password;
    public $img;
    public $city_id;
    public $first_name;
    public $middle_name;
    public $last_name;
    public $whats_app;
    public $telegram;
    public $passport_id;
    public $telegram_id;
    public $telegram_old;
    public $inn;
    public $bank;
    public $bik;
    public $checking_account;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @return array|array[]
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios['skip_messengers'] = $scenarios[self::SCENARIO_DEFAULT];

        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_of_birth'], 'required'],
            ['username', 'trim'],
            [
                ['username'],
                'unique',
                'targetClass' => User::class,
                'message' => 'Этот логин уже занят.',
                'filter' => function (Query $query) {
                    $query->andFilterWhere(['not', ['id' => Yii::$app->user->identity->id]]);
                }
            ],
            [
                [
                    'username', 'first_name', 'last_name', 'middle_name', 'full_name', 'img',
                ], 'string', 'min' => 2, 'max' => 255
            ],
            [['date_of_birth'], 'date', 'format' => 'php:Y-m-d'],

            ['password', 'string', 'min' => 6],
            ['city_id', 'integer'],
            [['imageFile'], 'safe'],

            [['telegram'], 'required',
                'when' => function ($model) {
                    return empty($model->whats_app);
                },
                'message' => 'Заполните хотя бы одно поле: Telegram или WhatsApp.',
                'whenClient' => "function (attribute, value) {                 
                    var whatsAppVal = $('#usersettingsform-whats_app').val();
                    return !whatsAppVal; 
                }",
                'on' => self::SCENARIO_DEFAULT
            ],

            [['whats_app'], 'required',
                'when' => function ($model) {
                    return empty($model->telegram);
                },
                'message' => 'Заполните хотя бы одно поле: Telegram или WhatsApp.',
                'whenClient' => "function (attribute, value) {
                    var telegramVal = $('#usersettingsform-telegram').val();
                    return !telegramVal;
                }",
                'on' => self::SCENARIO_DEFAULT
            ],

            ['passport_id', 'required', 'message' => 'ID паспорта'],
            [
                ['passport_id'],
                'unique',
                'targetClass' => User::class,
                'message' => 'Этот ID паспорта уже занят.',
                'filter' => function (Query $query) {
                    $query->andFilterWhere(['not', ['id' => Yii::$app->user->identity->id]]);
                }
            ],
            [['inn', 'bank', 'checking_account', 'bik'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Логин',
            'email' => 'E-mail',
            'full_name' => 'ФИО',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'middle_name' => 'Отчество',
            'date_of_birth' => 'Дата рождения',
            'gender' => 'Пол',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
            'img' => 'Аватар',
            'city_id' => 'Айди города'
        ];
    }


    public static function loadFromDB($id)
    {
        $user = User::findOne(['id' => $id]);
        $userDetail = $user->userDetail;

        $props = array_merge(
            $user->toArray(['id', 'username', 'email', 'passport_id', 'whats_app', 'telegram', 'telegram_id', 'telegram_old', 'inn', 'bank', 'bik', 'checking_account']),
            $userDetail->toArray(['first_name', 'last_name', 'middle_name', 'date_of_birth', 'gender', 'phone', 'img', 'city_id'])
        );

        return new UserSettingsForm($props);
    }

    public function save($runValidation = true)
    {
        if (!$runValidation || $this->validate()) {

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $user = User::findOne(['id' => $this->id]);
                $userDetail = $user->userDetail;
                $agentNameCompany = $userDetail->full_name;
                $props = $this->toArray();

                $user->setAttributes($props, false);
                if ($this->password) {
                    $user->password = $this->password;
                }

                if (isset($props['id'])) {
                    unset($props['id']);
                }

                $userDetail->setAttributes($props, false);
                if (empty($this->full_name)) {
                    if (empty($this->first_name && $this->last_name)) {
                        $userDetail->full_name = $agentNameCompany;
                    } else {
                        $userDetail->full_name = $props['last_name'] . ' ' . $props['first_name'] . ' ' . $props['middle_name'];
                    }
                }

                $success = $user->save() && $userDetail->save();
                if ($success) {
                    $transaction->commit();
                    return true;
                }

                $transaction->rollBack();
                return false;
            } catch (Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }
        return false;
    }

    public function upload()
    {
        $userDir = 'uploads/users/';
        $fillName = md5($this->imageFile->baseName) . time() . '_' . $this->imageFile->baseName . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($userDir . $fillName);
        $this->img = $fillName;
    }
}