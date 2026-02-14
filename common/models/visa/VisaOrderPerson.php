<?php

namespace common\models\visa;

use yii\web\UploadedFile;
use yii\base\Exception;
use Yii;

/**
 * This is the model class for table "visa_order_person".
 *
 * @property int $id
 * @property int $visa_order_id
 * @property int $first_name
 * @property int $last_name
 * @property int $middle_name
 * @property string $passport
 * @property string $tour_program
 * @property string $scan_photo
 */
class VisaOrderPerson extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $passportFile;

    /**
     * @var UploadedFile
     */
    public $tourProgramFile;

    /**
     * @var UploadedFile
     */
    public $photoFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visa_order_person';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name'], 'required', 'message' => Yii::t('app', 'Укажите имя')],
            [['last_name'], 'required', 'message' => Yii::t('app', 'Укажите фамилию')],
            [['middle_name'], 'required', 'message' => Yii::t('app', 'Укажите отчество')],
            [['phone'], 'required', 'message' => Yii::t('app', 'Укажите телефон')],
            [['passport'], 'required', 'message' => Yii::t('app', 'Добавьте паспорт')],
            [['visa_order_id'], 'required'],
            [['visa_order_id'], 'integer'],
            [['passport', 'scan_photo', 'tour_program', 'first_name', 'last_name', 'middle_name', 'phone'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'visa_order_id' => 'Visa Order ID',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'middle_name' => 'Отчество',
            'phone' => 'Телефон',
            'passport' => 'Паспорт',
            'tour_program' => 'Авиабилет',
            'scan_photo' => 'Фото',
        ];
    }

    public function uploadPassport($key)
    {
        try {
            $this->passportFile = UploadedFile::getInstance($this, "[$key]passport");
            if (!is_dir('uploads/visa/passports/' . $this->visa_order_id)) {
                mkdir('uploads/visa/passports/' . $this->visa_order_id);
            }

            $fileName = $this->passportFile->baseName . '__' . time() . '.' . $this->passportFile->extension;
            $this->passportFile->saveAs('uploads/visa/passports/' . $this->visa_order_id . '/' . $fileName);
            $this->passport = $fileName;
        } catch (Exception $e) {

        }
    }

    public function uploadTourProgram($key)
    {
        try {
            $this->tourProgramFile = UploadedFile::getInstance($this, "[$key]tour_program");
            if ($this->tourProgramFile !== null) {
                if (!is_dir('uploads/visa/tour_program/' . $this->visa_order_id)) {
                    mkdir('uploads/visa/tour_program/' . $this->visa_order_id);
                }

                $fileName = $this->tourProgramFile->baseName . '__' . time() . '.' . $this->tourProgramFile->extension;
                $this->tourProgramFile->saveAs('uploads/visa/tour_program/' . $this->visa_order_id . '/' . $fileName);
                $this->tour_program = $fileName;
            }
        } catch (Exception $e) {

        }
    }

    public function uploadScanPhoto($key)
    {
        try {
            $this->photoFile = UploadedFile::getInstance($this, "[$key]scan_photo");

            if (empty($this->photoFile)) {
                return false;
            }

            if (!is_dir('uploads/visa/photo/' . $this->visa_order_id)) {
                mkdir('uploads/visa/photo/' . $this->visa_order_id);
            }

            $fileName = $this->photoFile->baseName . '__' . time() . '.' . $this->photoFile->extension;
            $this->photoFile->saveAs('uploads/visa/photo/' . $this->visa_order_id . '/' . $fileName);
            $this->scan_photo = $fileName;
        } catch (Exception $e) {

        }
    }
}
