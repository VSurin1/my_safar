<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 *
 */

class InstallmentOrder extends ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $passportPhoto;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%installment_order}}';
    }

    public function rules()
    {
        return [
            [
                [
                    [['full_name'], function ($attribute, $params) {
                        if (empty($this->first_name) && empty($this->last_name)) {
                            $this->addRule([$attribute], 'required');
                        } else {
                            $this->addRule([$attribute], 'safe');
                        }
                    }],
                    [['first_name', 'last_name'], function ($attribute, $params) {
                        if (empty($this->full_name)) {
                            $this->addRule([$attribute], 'required');
                        } else {
                            $this->addRule([$attribute], 'safe');
                        }
                    }],
                    'phone',
                    'email',
                    'name_tour',
                    'price_tour',
                    'passport_photo',
                ],
                'required',
                'message' => 'Значение не может быть пустым'
            ],
            [['sum_installment', 'months_installment', 'full_name', 'first_name', 'last_name', 'email', 'phone', 'passport_photo', 'name_tour', 'price_tour'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'Название компании',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'phone' => 'Телефон',
            'email' => 'E-mail',
            'name_tour' => 'Название тура',
            'sum_installment' => 'Сумма рассрочки',
            'price_tour' => 'Цена тура',
            'months_installment' => 'Месяцев рассрочки',
            'passport_photo' => 'Фотография паспорта'
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (empty($this->full_name)) {
                $this->full_name = null;
            }

            if (empty($this->first_name)) {
                $this->first_name = null;
            }

            if (empty($this->last_name)) {
                $this->last_name = null;
            }

            return true;
        }
        return false;
    }

    public function upload() {
        $passportPhoto = UploadedFile::getInstanceByName('passportPhoto');

        if ($passportPhoto) {
            $basePath = 'uploads/installment/';

            if (!file_exists($basePath)) {
                FileHelper::createDirectory($basePath, 0775, true);
            }

            $baseName = md5(uniqid($passportPhoto->baseName, true));
            $extension = $passportPhoto->extension;
            $uniqueName = $baseName . '.' . $extension;
            
            $filePath = $basePath . $this->id . '/' . $uniqueName;
            
            if (!file_exists(dirname($filePath))) {
                FileHelper::createDirectory(dirname($filePath), 0775, true);
            }

            $passportPhoto->saveAs($filePath);

            $installmentId = $this->id;
            $db = Yii::$app->db;
            $db->createCommand()->update('installment_order', ['passport_photo' => $uniqueName], ['id' => $installmentId])->execute();
            
            return true;
        }
    }

}