<?php

namespace managers\frontend\models\form\profile;

use managers\frontend\models\User;
use common\models\Country;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class UserForm extends User
{
    public $imgInstance;
    public $img = null;
    public $name = null;
    public $lastname = null;
    public $phone = null;
    public $address = null;
    public $country_id = null;
    public $card_number = null;
    public $bank_name = null;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'lastname', 'phone'], 'trim'],
            [['name', 'lastname', 'phone'], 'required', 'on' => 'profile', 'message' => '{attribute} не может быть пустым'],
            [['name', 'lastname', 'phone', 'address', 'img'], 'string', 'max' => 255],
            [['card_number'], 'string', 'max' => 20],
            [['bank_name'], 'string', 'max' => 100],
            [['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country_id' => 'id']],
            ['email', 'email'],
            ['email', 'unique',
                'targetClass' => '\partners\frontend\models\User',
                'message' => 'Такой Email уже существует',
                'when' => function($model) {
                    return $model->email != Yii::$app->user->identity->email;
                }
            ],
            [['imgInstance'], 'file', 'skipOnEmpty' => true],
        ];
    }

    public function uploadImg()
    {
        $this->imgInstance = UploadedFile::getInstance($this, 'imgInstance');
        if (empty($this->imgInstance)) {
            return true;
        }

        if ($this->validate(['imgInstance'])) {
            FileHelper::createDirectory($this->getFullPathImg());

            $imgFileName = Yii::$app->security->generateRandomString() . '.' . $this->imgInstance->extension;
            $this->imgInstance->saveAs($this->getFullPathImg() . '/' . $imgFileName);
            $this->userDetail->img = $imgFileName;
            $this->userDetail->save();

            return true;
        }

        return false;
    }
}