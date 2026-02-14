<?php


namespace common\models;


use common\helpers\DateHelper;
use common\models\excursion\ExcursionDaysRange;
use common\models\excursion\ExcursionDaysRangeRepeat;
use common\models\excursion\ExcursionGallery;
use common\models\excursion\ExcursionDaysInfo;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * This is the model class for table "{{%excursion}}".
 *
 * @property float $discount
 * @property integer|null $is_deleted
 *
 * @property ExcursionGallery[] $excursionGallery
 * @property ExcursionDaysInfo[] $excursionDaysInfo
 * @property ExcursionDaysRange[] $excursionDaysRange
 * @property ExcursionDaysRangeRepeat[] $excursionDaysRangeRepeat
 */

class Excursion extends ActiveRecord
{
    /**
     * Category
     */
    const INDIVIDUAL = 1;
    const GROUP = 2;
    const IS_DELETED = 1;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    private $pathFile = '../../frontend/web/uploads/excursion';
    private $linkFile = 'uploads/excursion';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%excursion}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['category', 'title', 'description', 'guide_name', 'country_id', 'city_id'],
                'required',
                'message' => 'Значение не может быть пустым'
            ],
            [['category'], 'integer', 'min' => 1],
            [['category', 'setting_title', 'action', 'setting_sub_title', 'guide_name', 'guide_title', 'guide_description', 'child'], 'string', 'max' => 255],
            [['title', 'sub_title'], 'string'],
            [['short_description', 'description', 'organizational_details', 'meeting_place'], 'string'],
            [['discount', 'time', 'price'], 'number'],
            [['image', 'guide_avatar', 'ExcursionGallery'], 'file'],
            [['country_id', 'city_id', 'is_deleted'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category' => 'Категория',
            'discount' => 'Скидка',
            'image' => 'Изображение',
            'title' => 'Заголовок',
            'sub_title' => 'Под заголовок',
            'short_description' => 'Краткое описание',
            'description' => 'Описание',
            'organizational_details' => 'Организационные детали',
            'meeting_place' => 'Место встречи',
            'setting_title' => 'Заголовок критерии',
            'setting_sub_title' => 'Подзаголовок критерии',
            'time' => 'Длительность',
            'child' => 'Дети',
            'action' => 'Как происходит',
            'price' => 'Цена',
            'type' => 'Тип',
            'guide_avatar' => 'Аватар туроператора',
            'guide_name' => "Название туроператора",
            'guide_title' => "Заголовок туроператора",
            'guide_description' => "Описание туроператора",
            'country_id' => 'Страна',
            'city_id' => 'Город'
        ];
    }

    /**
     * Gets query for [[ExcursionGallery]]
     */
    public function getExcursionGallery()
    {
        return $this->hasMany(ExcursionGallery::class, ['excursion_id' => 'id'])->inverseOf('excursion');
    }

    /**
     * Gets query for [[ExcursionDaysInfo]]
     *
     * @return ActiveQuery
     */
    public function getExcursionDaysInfo()
    {
        return $this->hasMany(ExcursionDaysInfo::class, ['excursion_id' => 'id']);
    }

    /**
     * Gets query for [[ExcursionDaysRange]]
     *
     * @return ActiveQuery
     */
    public function getExcursionDaysRange()
    {
        return $this->hasMany(ExcursionDaysRange::class, ['excursion_id' => 'id']);
    }

    /**
     * Gets query for [[ExcursionDaysRange]]
     *
     * @return ActiveQuery
     */
    public function getExcursionDaysRangeRepeat()
    {
        return $this->hasMany(ExcursionDaysRangeRepeat::class, ['excursion_id' => 'id']);
    }


    public static function getCategories(?int $statusId = null)
    {
        $statuses = [
            self::INDIVIDUAL => 'Индивидуальная',
            self::GROUP => 'Группа',
        ];

        if ($statusId !== null && array_key_exists($statusId, $statuses)) {
            return $statuses[$statusId];
        }

        return $statuses;
    }

    public function uploadImage()
    {
        $folder = __DIR__ . '/' . $this->pathFile . '/' . $this->id;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->image->baseName) . '__' . time() . '.' . $this->image->extension;
        $this->image->saveAs($folder . '/' . $fileName);
        $this->image = $fileName;

    }

    public function uploadGuideAvatar()
    {
        $folder = __DIR__ . '/' . $this->pathFile . '/' . $this->id;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->guide_avatar->baseName) . '__' . time() . '.' . $this->guide_avatar->extension;
        $this->guide_avatar->saveAs($folder . '/' . $fileName);
        $this->guide_avatar = $fileName;

    }

    public function getImageLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->image;
    }

    public function getGuideAvatarLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->guide_avatar;
    }

    public function getCountry()
    {
        $country = Country::findOne($this->country_id);

        $title = '';
        if ($country->title) {
            $title = $country->title;
        }

        return $title;
    }

    public function getCity()
    {
        $city = City::findOne($this->city_id);

        $title = '';
        if ($city->title) {
            $title = $city->title;
        }

        return $title;
    }

    public static function getOtherExcursions($excursion_id)
    {
        $excursions = Excursion::find()
            ->where(['not', ['id' => $excursion_id]])
            ->limit(3)
            ->all();

        return $excursions;
    }

    /**
     * @param $fullDate string
     * @param $excursion Excursion
     * @return mixed
     */
    public static function checkExcursionPrice(string $fullDate, Excursion $excursion, $withSale = true)
    {
        $price = $excursion->price;
        if ($withSale) {
            $price = round($excursion->getPriceWithDiscount());
        }

        $daysInfo = $excursion->excursionDaysInfo;
        $daysRange = $excursion->excursionDaysRange;
        $daysRangeRepeat = $excursion->excursionDaysRangeRepeat;

        $date1 = date('d.m.Y', strtotime($fullDate));
        $today = date('Y-m-d');


        foreach ($daysRangeRepeat as $item) {
            $checkDate = date('Y-m-d', strtotime($fullDate));
            $createdDate = date('Y-m-d', strtotime($item->created_at));
            $dateFrom = date('Y-m-d', strtotime($item->date_from));
            $dateTo = date('Y-m-d', strtotime($item->date_to));


            $shift = DateHelper::getDiffBetweenDates($createdDate, $dateFrom);
            $shiftTo = DateHelper::getDiffBetweenDates($createdDate, $dateTo);

            $shiftedDateFrom = DateHelper::shiftDate($today, $shift);
            $shiftedDateTo = DateHelper::shiftDate($today, $shiftTo);


            if ($checkDate >= $shiftedDateFrom && $checkDate <= $shiftedDateTo) {
                $price = $item['price'];
            }
        }

        foreach ($daysRange as $item) {
            $dateFrom = date('d.m.Y', strtotime($item->date_from));
            $dateTo = date('d.m.Y', strtotime($item->date_to));

            if ($date1 >= $dateFrom && $date1 <= $dateTo) {
                $price = $item['price'];
            }
        }

        foreach ($daysInfo as $item) {

            $date2 = date('d.m.Y', strtotime($item->date));

            if ($date1 == $date2) {
                $price = $item['price'];
            }
        }

        return $price;
    }

    public function getPriceByDate($date, $withSale = true)
    {
        return self::checkExcursionPrice($date, $this, $withSale);
    }

    /**
     * @param bool $isCurrencySymbol
     * @return float|string|null
     */
    public function getDiscount(bool $isCurrencySymbol = false)
    {
        return !$isCurrencySymbol
            ? $this->discount
            : $this->discount . '%';
    }

    /**
     * Получить сумму скидки
     *
     * @return float
     */
    public function getPriceDiscount(): float
    {
        return ($this->discount > 1)
            ? $this->price * $this->discount / 100
            : 0;
    }

    /**
     * Сумма со скидкой
     *
     * @return float
     */
    public function getPriceWithDiscount(): float
    {
        return $this->price - $this->getPriceDiscount();
    }

}