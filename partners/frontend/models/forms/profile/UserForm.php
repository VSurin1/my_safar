<?php

namespace partners\frontend\models\forms\profile;

use partners\frontend\models\User;
use common\models\Country;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class UserForm extends User
{
    public $imgInstance;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'lastname', 'phone'], 'trim'],
            [
                ['name', 'lastname', 'phone'],
                'required',
                'on' => 'profile',
                'message' => '{attribute} не может быть пустым'
            ],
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
            $this->imgInstance->saveAs($this->getFullPathImg() . '/' . $imgFileName, false);
            $this->img = $imgFileName;

            return true;
        }

        return false;
    }
}