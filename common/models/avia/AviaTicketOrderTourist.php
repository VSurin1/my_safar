<?php

namespace common\models\avia;

use common\models\Country;
use yii\base\Exception;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use Yii;

/**
 * This is the model class for table "{{%avia_ticket_order_tourists}}".
 *
 * @property int $id
 * @property int $avia_ticket_order_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $date_of_birth
 * @property string $passport_scan
 * @property string $passport_series
 * @property string $passport_number
 * @property string $passport_validity_period
 * @property string $passport_date_issue
 * @property string $type_of_document
 * @property string $nationality
 * @property string $gender
 * @property string $photo
 * @property string $phone
 * @property string $person_category
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 *
 * @property AviaTicketOrder $aviaTicketOrder
 * @property Country $country
 * @property string|null $countryName
 */
class AviaTicketOrderTourist extends ActiveRecord
{

    /**
     * @var UploadedFile
     */
    public $passportFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%avia_ticket_order_tourists}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'avia_ticket_order_id', 'first_name', 'last_name', 'date_of_birth', 'passport_scan',
                    'passport_series', 'passport_number', 'passport_validity_period', 'passport_date_issue',
                    'type_of_document', 'nationality', 'gender', 'photo', 'phone', 'person_category'
                ],
                'required'
            ],
            [['email'], 'required', 'message' => Yii::t('app','Укажите почту')],
            [['email'], 'email', 'message' => Yii::t('app','Значение «E-mail» не является правильным email адресом.')],
            [['avia_ticket_order_id'], 'integer'],
            [['date_of_birth', 'passport_validity_period', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
            [
                [
                    'first_name', 'last_name', 'passport_scan', 'passport_series', 'passport_number',
                    'type_of_document', 'nationality', 'gender', 'photo', 'phone', 'person_category'
                ],
                'string',
                'max' => 255
            ],
            [['first_name', 'last_name'], 'match', 'pattern'=>'/^[\w\s,]+$/', 'message' => Yii::t('app', 'Введите на английском')],
            [
                ['avia_ticket_order_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaTicketOrder::className(),
                'targetAttribute' => ['avia_ticket_order_id' => 'id']
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'avia_ticket_order_id' => 'Avia Ticket Order ID',
            'first_name' => Yii::t('app', 'Имя'),
            'last_name' => Yii::t('app', 'Фамилия'),
            'email' => 'E-Mail',
            'date_of_birth' => Yii::t('app', 'Дата рождения'),
            'passport_scan' => Yii::t('app', 'Скан загран паспорта'),
            'passport_series' => Yii::t('app', 'Серия паспорта'),
            'passport_number' => Yii::t('app', 'Номер паспорта'),
            'passport_validity_period' => Yii::t('app', 'Срок окончания паспорта'),
            'passport_date_issue' => Yii::t('app', 'Дата выдачи паспорта'),
            'passportFile' => Yii::t('app', 'Скан загран паспорта'),
            'type_of_document' => Yii::t('app', 'Тип документа'),
            'nationality' => Yii::t('app', 'Гражданство'),
            'gender' => Yii::t('app', 'Пол'),
            'photo' => Yii::t('app', 'Фото'),
            'phone' => Yii::t('app', 'Телефон'),
            'person_category' => Yii::t('app', 'Категория человек'),
        ];
    }

    public function beforeSave($insert) {
        if ($this->date_of_birth) {
            $this->date_of_birth = Yii::$app->formatter->asDate(strtotime($this->date_of_birth), "php:Y-m-d");
        }

        if ($this->passport_validity_period) {
            $this->passport_validity_period = Yii::$app->formatter->asDate(strtotime($this->passport_validity_period), "php:Y-m-d");
        }

        if ($this->passport_date_issue) {
            $this->passport_date_issue = Yii::$app->formatter->asDate(strtotime($this->passport_date_issue), "php:Y-m-d");
        }

        foreach (['first_name', 'last_name', 'passport_number', 'passport_series'] as $field) {
            if ($this->$field) {
                $this->$field  = mb_strtoupper($this->$field);
            }
        }

        return parent::beforeSave($insert);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'nationality']);
    }

    public function getCountryName()
    {
        if ($this->country) {
            return mb_strtoupper($this->country->title);
        }
    }

    /**
     * Gets query for [[AviaTicketOrder]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicketOrder(): ActiveQuery
    {
        return $this->hasOne(AviaTicketOrder::className(), ['id' => 'avia_ticket_order_id']);
    }

    public function uploadPassport($key)
    {
        try {
            $this->passportFile = UploadedFile::getInstance($this, "[$key]passportFile");
            $folder = Yii::getAlias('@frontend') . '/web/uploads/avia/passports/' . $this->avia_ticket_order_id;

            if (!file_exists($folder)) {
                FileHelper::createDirectory($folder, 0775, true);
            }

            $fileName = $this->passportFile->baseName . '__' . time() . '.' . $this->passportFile->extension;
            $this->passportFile->saveAs($folder . '/' . $fileName);
            $this->passport_scan = $fileName;
        } catch (Exception $e) {

        }
    }
}

