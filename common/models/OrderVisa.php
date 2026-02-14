<?php

namespace common\models;


use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * This is the model class for table "{{%order_visa}}".
 *
 * @property int $id
 * @property int $order_id
 * @property int $type
 * @property string $passport_scan
 * @property string $photo
 * @property int $gender
 * @property string $full_name
 * @property string $nationality
 * @property string $date_of_birth
 * @property string $phone
 * @property string $series_and_passport_number
 * @property string $issued_by
 * @property-read string $passportScanFullPath
 * @property-read string $photoFullPath
 * @property-read string $photoUrl
 * @property-read string $passportScanUrl
 * @property-read string $typeAsString
 * @property-read string $genderAsString
 *
 * @property Order $order
 */
class OrderVisa extends ActiveRecord
{
    const TYPE_TOURIST = 1;
    const TYPE_UMRU = 2;

    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;
    const UPLOAD_DIR = '/uploads/visa/';
    const SCAN_DIR = self::UPLOAD_DIR . 'scan/';
    const PHOTO_DIR = self::UPLOAD_DIR . 'photo/';

    /**
     * @var UploadedFile
     */
    public $passportScanFile;
    /**
     * @var UploadedFile
     */
    public $photoFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order_visa}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['type', 'gender', 'full_name', 'nationality', 'date_of_birth', 'phone', 'series_and_passport_number', 'issued_by'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['order_id', 'type', 'gender'], 'integer'],
            [['date_of_birth'], 'date', 'format' => 'Y-m-d'],
            [['phone', 'series_and_passport_number', 'issued_by', 'full_name', 'nationality'], 'string', 'max' => 255],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['passportScanFile', 'photoFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'type' => 'Type',
            'passport_scan' => 'Passport Scan',
            'photo' => 'Photo',
            'gender' => 'Gender',
            'full_name' => 'ФИО',
            'nationality' => 'Гражданин страны',
            'date_of_birth' => 'Дата рождения',
            'phone' => 'Телефон',
            'series_and_passport_number' => 'Серия и номер паспорта',
            'issued_by' => 'Кем выдан',
            'passportScanFile' => 'Загрузить скан паспорта',
            'photoFile' => 'Загрузить электронное фото',
        ];
    }

    /**
     * Gets query for [[Order]].
     *
     * @return ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    public static function getTypes()
    {
        return [
            self::TYPE_UMRU => 'Виза УМРА',
            self::TYPE_TOURIST => 'Туристическая виза',
        ];
    }

    public static function getGenders()
    {
        return [
            self::GENDER_MALE => 'Муж.',
            self::GENDER_FEMALE => 'Жен.',
        ];
    }

    /**
     * @return bool
     * @throws \yii\base\Exception
     */
    public function upload()
    {
        self::createDirIfNotExist();

        $name = Yii::$app->security->generateRandomString() . '_' . time();
        $this->passport_scan = $name . '.' . $this->passportScanFile->extension;;
        $this->photo = $name . '.' . $this->photoFile->extension;
        $success = $this->passportScanFile->saveAs($this->passportScanFullPath);
        $success = $this->photoFile->saveAs($this->photoFullPath) && $success;
        return $success;
    }

    /**
     * @return bool
     */
    public function deleteFiles()
    {
        $success = true;
        if (!empty($this->photo) && file_exists($this->photoFullPath)) {
            $success = FileHelper::unlink($this->photoFullPath);
        }
        if (!empty($this->passport_scan) && file_exists($this->passportScanFullPath)) {
            $success = FileHelper::unlink($this->passportScanFullPath) && $success;
        }
        return $success;
    }

    /**
     * @return string
     */
    public function getPassportScanFullPath()
    {
        return Yii::getAlias('@webroot' . self::SCAN_DIR . $this->passport_scan);
    }

    /**
     * @return string
     */
    public function getPhotoFullPath()
    {
        return Yii::getAlias('@webroot' . self::PHOTO_DIR . $this->photo);
    }

    /**
     * @return string
     */
    public function getTypeAsString()
    {
        return self::getTypes()[$this->type];
    }

    /**
     * @return string
     */
    public function getGenderAsString()
    {
        return self::getGenders()[$this->gender];
    }

    public static function createDirIfNotExist()
    {
        FileHelper::createDirectory(Yii::getAlias('@webroot' . self::SCAN_DIR));
        FileHelper::createDirectory(Yii::getAlias('@webroot' . self::PHOTO_DIR));
    }

    /**
     * @return string
     */
    public function getPhotoUrl()
    {
        return self::PHOTO_DIR . $this->photo;
    }

    /**
     * @return string
     */
    public function getPassportScanUrl(): string
    {
        return self::SCAN_DIR . $this->passport_scan;
    }
}
