<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * This is the model class for table "{{%order_tourist}}".
 *
 * @property int $id
 * @property int $order_id
 * @property string $first_name
 * @property string $last_name
 * @property string $passport_number
 * @property string $date_of_birth
 * @property string $passport_validity_period
 * @property int $nationality
 * @property int $gender
 * @property string $passport_scan
 * @property string $photo
 * @property string|null $comment
 * @property string $passport_date_issue
 * @property string $passport_series
 * @property string $person_category
 * @property int $type_of_document
 * @property int $tourist_count
 * @property int $not_document
 *
 * @property Country $country
 * @property string|null $countryName
 */
class OrderTourist extends ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @var UploadedFile
     */
    public $passportFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order_tourist}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name'], 'required', 'message' => Yii::t('app', 'Укажите имя')],
            [['last_name'], 'required', 'message' => Yii::t('app','Укажите фамилию')],
            [['phone'], 'required', 'message' => Yii::t('app','Укажите телефон')],
            [['email'], 'required', 'message' => Yii::t('app','Укажите почту')],
            [['email'], 'email', 'message' => Yii::t('app','Значение «E-mail» не является правильным email адресом.')],
            [['date_of_birth'], 'required', 'message' => Yii::t('app','Укажите дату рождения')],
            [['passport_number'], 'required', 'message' => Yii::t('app','Укажите серию и номер паспорта')],
            [['passport_validity_period'], 'required', 'message' => Yii::t('app','Срок окончания паспорта')],
            [['nationality'], 'required', 'message' => Yii::t('app','Укажите гражданство')],
            [['gender'], 'required', 'message' => Yii::t('app','Укажите пол')],
            [['person_category'], 'required', 'message' => Yii::t('app','Поле обязательное')],
            [['type_of_document'], 'required', 'message' => Yii::t('app','Укажите тип документа')],
            [
                ['order_id', 'passport_scan', 'photo'],
                'required',
                'message' => Yii::t('app', 'Значение не может быть пустым'),
            ],
            [['order_id', 'nationality', 'gender', 'type_of_document', 'tourist_count', 'not_document'], 'integer'],
            [['date_of_birth', 'passport_validity_period', 'passport_date_issue'], 'safe'],
            [['comment'], 'string'],
            [['first_name', 'last_name', 'email', 'passport_number', 'passport_scan', 'photo', 'phone', 'person_category', 'passport_series'], 'string', 'max' => 255],
            [['first_name', 'last_name'], 'match', 'pattern'=>'/^[\w\s,]+$/', 'message' => Yii::t('app', 'Введите на английском')],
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
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'email' => 'E-Mail',
            'passport_number' => 'Серия и номер паспорта',
            'date_of_birth' => 'Дата рождения',
            'passport_validity_period' => 'Срок окончания паспорта',
            'nationality' => 'Гражданство',
            'gender' => 'Пол',
            'imageFile' => 'Фото',
            'passportFile' => 'Скан загран паспорта',
            'passport_scan' => 'Скан загран паспорта',
            'photo' => 'Фото',
            'comment' => 'Комментарий',
            'phone' => 'Телефон',
            'person_category' => 'Категория человека',
            'passport_series' => 'Серия паспорта',
            'type_of_document' => 'Тип документа',
            'passport_date_issue' => 'Дата выдачи паспорта',
            'tourist_count' => 'Количество туристов',
            'not_document' => 'Наличие паспорта',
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
            $this->passport_date_issue = null;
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
        return $this->hasOne(Country::class, ['id' => 'nationality'])->inverseOf('cities');
    }

    public function getCountryName()
    {
        if ($this->country) {
            return mb_strtoupper($this->country->title);
        }
    }

    public function upload(Order $model)
    {
        if (!is_dir(Yii::getAlias('@frontend') . '/web/uploads/passports/' . $model->id)) {
            mkdir(Yii::getAlias('@frontend') . '/web/uploads/passports/' . $model->id);
        }

        $fileName = $this->imageFile->baseName . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs(Yii::getAlias('@frontend') . '/web/uploads/passports/' . $model->id . '/' . $fileName);
        $this->photo = $fileName;
    }
    
    public function uploadPassport(Order $model)
    {
        if (!is_dir(Yii::getAlias('@frontend') . '/web/uploads/passports/' . $model->id)) {
            mkdir(Yii::getAlias('@frontend') . '/web/uploads/passports/' . $model->id);
        }

        $fileName2 = $this->passportFile->baseName . '__' . time() . '.' . $this->passportFile->extension;
        if ($fileName2) {
            $this->passportFile->saveAs(Yii::getAlias('@frontend') . '/web/uploads/passports/' . $model->id . '/' . $fileName2);
            $this->passport_scan = $fileName2;
        } else {
            $this->passport_scan = $this->passport_scan ?? '';
        }
    }

    public static function getPersonCategoryList(): array
    {
        return ['MR' => 'MR', 'MRS' => 'MRS', 'CHD' => 'CHD', 'INF' => 'INF'];
    }
}