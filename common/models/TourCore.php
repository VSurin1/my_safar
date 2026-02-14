<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\guide\Guide;
use common\models\service\search\AdditionalServiceSearch;
use common\models\service\TourCoreAdditionalService;
use common\models\tour\TourCoreCity;
use common\models\tour\TourCoreCityFrom;
use common\models\tour\TourCoreCityTo;
use common\models\tour\TourCoreCountry;
use common\models\tour\TourNight;
use common\models\tour\TourCoreVoucherInfo;
use common\models\tour\TourCoreProgram;
use common\models\tour\TourCoreGallery;
use common\models\tour\TourCoreServices;
use common\models\tour\TourCoreMark;
use common\models\tour\TourCoreCountryFrom;
use common\models\tour\TourCoreCountryTo;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use yii\behaviors\TimestampBehavior;
use common\helpers\TextHelper;

/**
 * This is the model class for table "{{%tour_core}}".
 *
 * @property int $id
 * @property int $from_country_id
 * @property int $from_city_id
 * @property int $country_id
 * @property string $title
 * @property int $status
 * @property string|null $company_name
 * @property int $number_of_adults
 * @property int $number_of_children
 * @property int $number_of_nights
 * @property int $tour_nights_id
 * @property float $price
 * @property float $type_tour
 * @property string|null $call_center
 * @property string|null $baggage
 * @property string|null $incoming_company_name
 * @property string|null $hotline_number
 * @property string|null $support_phone
 * @property string|null $accommodation_voucher_img
 * @property string|null $meeting_sign_img
 * @property string|null $desc
 * @property string|null $condition
 * @property string|null $img
 * @property string|null $desc_with_main_page
 * @property string|null $flight
 * @property int|null $partner_id
 * @property string|null $desc_for_edit
 * @property-read int $totalNumberOfPassengers
 * @property float $price_food
 * @property float $price_visa
 * @property int $tour_with_free_placement
 * @property integer|null $is_deleted
 * @property integer $is_flight
 * @property string|null $order_desc
 * @property string|null $order_notation
 *
 * @property TourNight $tourNight
 * @property TourCoreFlightRoute[] $tourCoreFlightRoutes
 * @property TourCoreHotel[] $tourCoreHotels
 * @property TourHotel[] $tourHotels
 * @property TourCoreTransferRoute[] $tourCoreTransferRoutes
 * @property Tour[] $tours
 * @property Tour[] $activeTours
 * @property Country $country
 * @property Country $fromCountry
 * @property City $fromCity
 * @property TourCoreVoucherInfo[] $tourCoreVoucherInfo
 * @property TourCoreProgram[] $tourCoreProgram
 * @property TourCoreGallery[] $tourCoreGallery
 * @property TourCoreServices[] $tourCoreServices
 * @property TourCoreMark[] $tourCoreMark
 * @property Package $package
 * @property TransferType $transfer
 * @property TourCoreCountryFrom[] $tourCoreCountryFrom
 * @property TourCoreCountryTo[] $tourCoreCountryTo
 * @property TourCoreCountry[] $tourCoreCountry
 * @property TourCoreCityFrom[] $tourCoreCityFrom
 * @property TourCoreCityTo[] $tourCoreCityTo
 * @property TourCoreCity[] $tourCoreCity
 * @property string $departureCountriesAsString
 * @property string $departureCitiesAsString
 * @property string $arrivalCountriesAsString
 * @property string $arrivalCitiesAsString
 * @property Guide $guide
 * @property \partners\frontend\models\User $partner
 */
class TourCore extends ActiveRecord
{
    const STATUS_DISABLED = 0;
    const STATUS_ENABLED = 1;
    const STATUS_WAIT_ACCEPT = 2;
    const STATUS_PUBLISHED = 3;
    const STATUS_NEED_EDIT = 4;
    const STATUS_ADMIN_REJECT = 5;
    const STATUS_DELETED = 6;

    const TYPE_TOUR_PILGRIMAGE = 0;
    const TYPE_TOUR_INSIDE = 1;

    /**
     * is_flight
     */
    const IS_FLIGHT = 1;
    const NOT_FLIGHT = 0;

    const FOOD_HAS = 1;

    const FOOD_HAVE_NOT = 0;

    const FREE_PLACEMENT = 1;
    const NOT_FREE_PLACEMENT = 0;

    const IS_DELETED = 1;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    public $tourImageFile;

    /**
     * @var UploadedFile|string|null
     */
    public $tourLogo;

    /**
     * @var UploadedFile|string|null
     */
    public $tourEnLogo;

    /**
     * @var UploadedFile|string|null
     */
    public $accommodationVoucherImg;

    /**
     * @var UploadedFile|string|null
     */
    public $meetingSignImg;

    private $pathFile;

    private $linkFile = 'uploads/tour_core';

    public function __construct($config = [])
    {
        parent::__construct($config);

        $this->pathFile = Yii::getAlias('@frontend/web/uploads/tour_core');
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_core';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'title', 'status', 'number_of_nights', 'type_tour', 'transfer_id', 'package_id',
                    'tour_with_free_placement', 'types_room'
                ],
                'required',
                'message' => 'Значение не может быть пустым'
            ],
            [
                [
                    'status', 'number_of_children', 'type_tour', 'transfer_time',
                    'transfer_id', 'package_id', 'created_at', 'updated_at', 'is_deleted',
                    'visa',
                ],
                'integer'
            ],
            [['number_of_adults', 'number_of_nights', 'tour_nights_id'], 'integer', 'min' => 1],
            [['price', 'flight_deduction', 'price_food', 'price_visa', 'guide_id'], 'number'],
            [
                [
                    'title', 'flight', 'logo', 'en_logo', 'food', 'incoming_company_name', 'meeting_sign_img',
                    'accommodation_voucher_img', 'company_name',
                ],
                'string',
                'max' => 255
            ],
            [['call_center'], 'string', 'max' => 100],
            [['img', 'tour_img'], 'file'],
            [['baggage'], 'string', 'max' => 150],
            [['desc', 'condition', 'tour_description', 'main_tour_text', 'order_desc', 'order_notation', 'desc_with_main_page'], 'string'],
            [['number_of_children'], 'default', 'value' => 0],
            [['is_flight'], 'default', 'value' => 1],
            [['price_food', 'price_visa'], 'default', 'value' => 0],
            [['desc_for_edit'], 'trim'],
            [['desc_for_edit', 'support_phone', 'hotline_number'], 'string'],
            [['tourLogo', 'accommodationVoucherImg', 'meetingSignImg', 'tourEnLogo'], 'file', 'skipOnEmpty' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'status' => 'Статус',
            'number_of_adults' => 'Количество взрослых',
            'number_of_children' => 'Количество детей',
            'price' => 'Цена',
            'country_id' => 'Страна',
            'from_country_id' => 'Страна отправления (надо только для туров с перелетом)',
            'from_city_id' => 'Город отправления (надо только для туров с перелетом)',
            'number_of_nights' => 'Количество ночей',
            'type_tour' => 'Типа тура',
            'types_room' => 'Тип размещения',
            'call_center' => 'Колл-центр',
            'baggage' => 'Адрес',
            'incoming_company_name' => 'Принимающая сторона',
            'company_name' => 'Название компании',
            'hotline_number' => 'Описание принимающей стороны',
            'support_phone' => 'Контакты принимающей стороны',
            'accommodation_voucher_img' => 'Ваучер лого',
            'accommodationVoucherImg' => 'Ваучер лого',
            'meeting_sign_img' => 'Встреча с табличкой',
            'meetingSignImg' => 'Встреча с табличкой',
            'transfer_time' => 'Время пересадки',
            'flight_deduction' => 'Вичет за перелёт',
            'flight' => 'Перелёт',
            'desc' => 'Описание',
            'condition' => 'Условие',
            'transfer_id' => 'Трансфер',
            'package_id' => 'Пакет',
            'desc_for_edit' => 'Пакет',
            'is_flight' => 'Статус перелёта',
            'guide_id' => 'Туроператор группы',
            'food' => 'Питание',
            'price_food' => 'Цена за питание',
            'price_visa' => 'Стоимость визы',
            'tourLogo' => 'Фото тура',
            'tour_with_free_placement' => 'Тур с бесплатным размещением?',
            'main_tour_text' => 'Отельное описание',
            'order_desc' => 'Описание заказа',
            'order_notation' => 'Пометка',
            'visa' => 'Виза',
            'tourEnLogo' => 'Фото тура (EN)',
        ];
    }

    public function afterFind()
    {
        parent::afterFind();

        if (empty($this->call_center)) {
            $this->call_center = '+996 556 901 424';
            $this->save();
        }

        if (empty($this->baggage)) {
            $this->baggage = 'г. Бишкек ул. Ахунбаева 195';
            $this->save();
        }

        if (empty($this->tourCoreProgram)) {
            $model = new TourCoreProgram([
                'tour_core_id' => $this->id,
                'title' => 'День 1: День Прибытие',
                'desc' => '<span>Прибытие</span>',
                'img' => ''
            ]);

            $model->save();

            $this->refresh();
        }
    }

    /**
     * Gets query for [[TourCoreFlightRoutes]].
     *
     * @return ActiveQuery
     */
    public function getTourCoreFlightRoutes()
    {
        return $this->hasMany(TourCoreFlightRoute::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourCoreHotels]].
     *
     * @return ActiveQuery
     */
    public function getTourCoreHotels()
    {
        return $this->hasMany(TourCoreHotel::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourHotels]].
     *
     * @return ActiveQuery
     */
    public function getTourHotels()
    {
        return $this->hasMany(TourHotel::class, ['tour_core_id' => 'id'])->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreTransferRoutes]].
     *
     * @return ActiveQuery
     */
    public function getTourCoreTransferRoutes()
    {
        return $this->hasMany(TourCoreTransferRoute::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTours()
    {
        return $this->hasMany(Tour::class, ['tour_core_id' => 'id'])->inverseOf('tourCore');
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getToursNotDeleted()
    {
        return $this->hasMany(Tour::class, ['tour_core_id' => 'id'])
            ->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getActiveTours()
    {
        return $this->hasMany(Tour::class, ['tour_core_id' => 'id'])
            ->andFilterWhere(['>=', 'start_date', date('Y-m-d')])
            ->inverseOf('tourCore');
    }

    public static function getBasicStatuses()
    {
        return [
            self::STATUS_ENABLED => 'Активный',
            self::STATUS_DISABLED => 'Не активный',
        ];
    }

    public static function getStatuses(?int $statusId = null)
    {
        $statuses = [
            self::STATUS_ENABLED => 'Активный',
            self::STATUS_DISABLED => 'Не активный',
            self::STATUS_WAIT_ACCEPT => 'Ожидает подтверждения',
            self::STATUS_NEED_EDIT => 'Нужны корректировки',
            self::STATUS_PUBLISHED => 'Опубликован',
            self::STATUS_ADMIN_REJECT => 'Отменен администрацией',
        ];

        if ($statusId !== null && array_key_exists($statusId, $statuses)) {
            return $statuses[$statusId];
        }

        return $statuses;
    }

    public static function getTypetour()
    {
        return [
            self::TYPE_TOUR_PILGRIMAGE => 'Поломнический',
            self::TYPE_TOUR_INSIDE => 'Внутренний',
        ];
    }

    public static function getStatusTourFlight()
    {
        return [
            self::IS_FLIGHT => 'С перелетом',
            self::NOT_FLIGHT => 'Без перелета',
        ];
    }

    /**
     * Gets query for [[Country]].
     *
     * @return ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
    }

    /**
     * Gets query for [[Country]].
     *
     * @return ActiveQuery
     */
    public function getFromCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'from_country_id']);
    }

    /**
     * Gets query for [[City]].
     *
     * @return ActiveQuery
     */
    public function getFromCity()
    {
        return $this->hasOne(City::class, ['id' => 'from_city_id']);
    }

    /**
     * Gets query for [[TourCoreVoucherInfo]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreVoucherInfo()
    {
        return $this->hasMany(TourCoreVoucherInfo::class, ['tour_core_id' => 'id'])->inverseOf('tourCore');
    }

    /**
     * @return int
     */
    public function getTotalNumberOfPassengers()
    {
        return ($this->number_of_adults + ($this->number_of_children ? $this->number_of_children : 0));
    }

    /**
     * Gets query for [[TourCoreProgram]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreProgram()
    {
        return $this->hasMany(TourCoreProgram::class, ['tour_core_id' => 'id'])->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreGallery]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreGallery()
    {
        return $this->hasMany(TourCoreGallery::class, ['tour_core_id' => 'id'])->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreServices]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreServices()
    {
        return $this->hasMany(TourCoreServices::class, ['tour_core_id' => 'id'])->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreMark]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreMark()
    {
        return $this->hasMany(TourCoreMark::class, ['tour_core_id' => 'id'])->inverseOf('tourCore');
    }

    public function upload()
    {
        $folder = Yii::getAlias('@frontend/web/uploads/tour_core/' . $this->id);
        FileHelper::createDirectory($folder);

        $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($folder . '/' . $fileName);
        $this->img = $fileName;
    }

    public function uploadTourImage()
    {
        $folder = $this->pathFile . '/' . $this->id;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->tourImageFile->baseName) . '__' . time() . '.' . $this->tourImageFile->extension;
        $this->tourImageFile->saveAs($folder . '/' . $fileName);
        $this->tour_img = $fileName;
    }

    public function uploadTourLogo(): self
    {
        $this->tourLogo = UploadedFile::getInstance($this, 'tourLogo');

        if ($this->tourLogo && $this->validate()) {
            $path = $this->pathFile . '/' . $this->id;
            FileHelper::createDirectory($path);

            $this->logo = TextHelper::generateSlug($this->tourLogo->baseName) . '-' . time();
            $this->logo = $this->logo . '.' . $this->tourLogo->extension;
            $this->tourLogo->saveAs($path . '/' . $this->logo, false);
        }

        return $this;
    }

    public function uploadTourEnLogo(): self
    {
        $this->tourEnLogo = UploadedFile::getInstance($this, 'tourEnLogo');

        if ($this->tourEnLogo && $this->validate()) {
            $path = $this->pathFile . '/' . $this->id;
            FileHelper::createDirectory($path);

            $this->en_logo = TextHelper::generateSlug($this->tourEnLogo->baseName) . '-' . time();
            $this->en_logo = $this->en_logo . '.' . $this->tourEnLogo->extension;
            $this->tourEnLogo->saveAs($path . '/' . $this->en_logo, false);
        }

        return $this;
    }

    public function uploadAccommodationVoucherImg(): self
    {
        $this->accommodationVoucherImg = UploadedFile::getInstance($this, 'accommodationVoucherImg');

        if ($this->accommodationVoucherImg && $this->validate()) {
            $path = $this->pathFile . '/' . $this->id;
            FileHelper::createDirectory($path);

            $this->accommodation_voucher_img = TextHelper::generateSlug($this->accommodationVoucherImg->baseName) . '-' . time();
            $this->accommodation_voucher_img = $this->accommodation_voucher_img . '.' . $this->accommodationVoucherImg->extension;
            $this->accommodationVoucherImg->saveAs($path . '/' . $this->accommodation_voucher_img, false);
        }

        return $this;
    }

    public function uploadMeetingSignImg(): self
    {
        $this->meetingSignImg = UploadedFile::getInstance($this, 'meetingSignImg');

        if ($this->meetingSignImg && $this->validate()) {
            $path = $this->pathFile . '/' . $this->id;
            FileHelper::createDirectory($path);

            $this->meeting_sign_img = TextHelper::generateSlug($this->meetingSignImg->baseName) . '-' . time();
            $this->meeting_sign_img = $this->meeting_sign_img . '.' . $this->meetingSignImg->extension;
            $this->meetingSignImg->saveAs($path . '/' . $this->meeting_sign_img, false);
        }

        return $this;
    }

    /**
     * @return $this
     */
    public function createAdditionalService(): TourCore
    {
        $post = Yii::$app->request->post('TourCoreAdditionalService', []);
        $dataProvider = (new AdditionalServiceSearch())->searchForTour();
        $additionalServiceIds = array_column($dataProvider->getModels(), 'id');

        foreach ($additionalServiceIds as $item) {
            if (in_array($item, $post)) {
                continue;
            }

            $modelTourCoreAdditionalService = new TourCoreAdditionalService();
            $modelTourCoreAdditionalService->enabled = 0;
            $modelTourCoreAdditionalService->additional_service_id = $item;
            $modelTourCoreAdditionalService->tour_core_id = $this->id;
            $modelTourCoreAdditionalService->save();
        }

        return $this;
    }

    public function getImgLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->img;
    }

    public function getImgPath()
    {
        return $this->pathFile . '/' . $this->id . '/' . $this->img;
    }

    public function getTourImgLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->tour_img;
    }

    public function getTourImgPath()
    {
        return $this->pathFile . '/' . $this->id . '/' . $this->tour_img;
    }

    public function getTourLogoLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->logo;
    }

    public function getTourEnLogoLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->en_logo;
    }

    public function getAccommodationVoucherImgPath()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->accommodation_voucher_img;
    }

    public function getMeetingSignImgPath()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->meeting_sign_img;
    }

    public function getWidgetTourLogoLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->img;
    }

    public function getTourLogoPath()
    {
        return $this->pathFile . '/' . $this->id . '/' . $this->logo;
    }

    /**
     * Gets query for [[TransferType]].
     *
     * @return ActiveQuery
     */
    public function getTransfer()
    {
        return $this->hasOne(TransferType::class, ['id' => 'transfer_id']);
    }

    /**
     * Gets query for [[Package]].
     *
     * @return ActiveQuery
     */
    public function getPackage()
    {
        return $this->hasOne(Package::class, ['id' => 'package_id']);
    }

    /**
     * Gets query for [[TourCoreCountryFrom]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreCountryFrom()
    {
        return $this
            ->hasMany(TourCoreCountryFrom::class, ['tour_core_id' => 'id'])
            ->where(['type' => TourCoreCountry::TYPE_FROM])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreCountryTo]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreCountryTo()
    {
        return $this
            ->hasMany(TourCoreCountryTo::class, ['tour_core_id' => 'id'])
            ->where(['type' => TourCoreCountry::TYPE_TO])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreCityFrom]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreCityFrom()
    {
        return $this
            ->hasMany(TourCoreCityFrom::class, ['tour_core_id' => 'id'])
            ->where(['{{%tour_core_city}}.type' => TourCoreCity::TYPE_FROM])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreCityTo]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreCityTo()
    {
        return $this
            ->hasMany(TourCoreCityTo::class, ['tour_core_id' => 'id'])
            ->where(['type' => TourCoreCity::TYPE_TO])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreTypeRooms]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreTypeRooms()
    {
        return $this->hasMany(TourCoreTypeRooms::class, ['tour_id' => 'id']);
    }

    /**
     * Gets query for [[TourCoreCity]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreCity()
    {
        return $this
            ->hasMany(TourCoreCityFrom::class, ['tour_core_id' => 'id'])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreCountry]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreCountry()
    {
        return $this
            ->hasMany(TourCoreCountry::class, ['tour_core_id' => 'id'])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreCityFrom]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreOneCityFrom()
    {
        return $this
            ->hasOne(TourCoreCityFrom::class, ['tour_core_id' => 'id'])
            ->where(['{{%tour_core_city}}.type' => TourCoreCity::TYPE_FROM])
            ->inverseOf('tourCore');
    }

    /**
     * Gets query for [[TourCoreCityFrom]]
     *
     * @return ActiveQuery
     */
    public function getTourCoreOneCityTo()
    {
        return $this
            ->hasOne(TourCoreCityFrom::class, ['tour_core_id' => 'id'])
            ->where(['{{%tour_core_city}}.type' => TourCoreCity::TYPE_TO])
            ->inverseOf('tourCore');
    }

    public function getDepartureCountriesAsString()
    {
        return implode(', ', array_map(function ($item) {
            return $item->country->title;
        }, $this->tourCoreCountryFrom));
    }

    public function getDepartureCitiesAsString()
    {
        return implode(', ', array_map(function ($item) {
            return $item->city->title;
        }, $this->tourCoreCityFrom));
    }

    public function getArrivalCountriesAsString()
    {
        return implode(', ', array_map(function ($item) {
            return $item->country->title;
        }, $this->tourCoreCountryTo));
    }

    public function getArrivalCitiesAsString()
    {
        return implode(', ', array_map(function ($item) {
            return $item->city->title;
        }, $this->tourCoreCityTo));
    }

    /**
     * Gets query for [[TourNight]].
     *
     * @return ActiveQuery
     */
    public function getTourNight()
    {
        return $this->hasOne(TourNight::class, ['id' => 'tour_nights_id']);
    }

    public function setTourNight(TourNight $tourNight)
    {
        if ($tourNight && $tourNight->count !== null) {
            $this->tour_nights_id = $tourNight->id;
            $this->number_of_nights = $tourNight->count;
            $this->save(false, ['number_of_nights']);
        }
    }

    /**
     * Gets query for [[Guide]].
     *
     * @return ActiveQuery
     */
    public function getGuide()
    {
        return $this->hasOne(Guide::class, ['id' => 'guide_id']);
    }

    /**
     * Gets query for [[Partner]].
     *
     * @return ActiveQuery
     */
    public function getPartner()
    {
        return $this->hasOne(\partners\frontend\models\User::class, ['id' => 'partner_id']);
    }

    public function getVisa($visaId = false)
    {
        $result = [
            '0' => 'Без визы',
            '1' => 'Своя виза',
            '2' => 'Умра виза',
            '3' => 'Туристическая виза',
        ];

        return $visaId === false ? $result : $result[$visaId];
    }

    public static function getFoodArray(): array
    {
        return [
            'RO' => 'RO',
            'BB' => 'BB',
            'HB' => 'HB',
        ];
    }

    public function getOrderItemsCount(): ?int
    {
        return OrderItem::find()
            ->andWhere(new \yii\db\Expression(
                "JSON_EXTRACT(data, '$.tours.tour_core_id') = :tourCoreId",
                [':tourCoreId' => $this->id]
            ))->count();
    }

    public function getToursNumberOfSeats(): ?int
    {
        return $this->getTours()
            ->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['>=', 'tour.start_date', date('Y-m-d')])
            ->sum('number_of_seats');
    }

    public function getOrderFullNameBestAgent()
    {
        $user = User::find()
            ->select(['user.*', 'COUNT(o.id) AS orders_count'])
            ->join('INNER JOIN', 'auth_assignment aa', 'aa.user_id = user.id AND aa.item_name = "agent"')
            ->join('INNER JOIN', '`order` o', 'o.user_id = user.id')
            ->join('INNER JOIN', 'order_item oi', 'oi.order_id = o.id')
            ->andWhere(new \yii\db\Expression("JSON_EXTRACT(oi.data, '$.tours.tour_core_id') = :tourCoreId", [
                ':tourCoreId' => $this->id
            ]))
            ->groupBy('user.id')
            ->orderBy(['orders_count' => SORT_DESC])
            ->limit(1)
            ->one();

        return $user && $user->userDetail ? $user->userDetail->getFullName() : null;
    }

    public function getOrderCountByAgent()
    {
        return (new \yii\db\Query())
            ->from('`order` o')
            ->innerJoin('auth_assignment aa', 'aa.user_id = o.user_id AND aa.item_name = "agent"')
            ->innerJoin('order_item oi', 'oi.order_id = o.id')
            ->where(new \yii\db\Expression("JSON_EXTRACT(oi.data, '$.tours.tour_core_id') = :tourCoreId", [
                ':tourCoreId' => $this->id
            ]))
            ->count();
    }

    public function getOrderCountByUser()
    {
        return (new \yii\db\Query())
            ->from('`order` o')
            ->innerJoin('auth_assignment aa', 'aa.user_id = o.user_id AND aa.item_name = "user"')
            ->innerJoin('order_item oi', 'oi.order_id = o.id')
            ->where(new \yii\db\Expression("JSON_EXTRACT(oi.data, '$.tours.tour_core_id') = :tourCoreId", [
                ':tourCoreId' => $this->id
            ]))
            ->count();
    }

    public function getOrderItemsCountCancel()
    {
        return (new \yii\db\Query())
            ->from('`order` o')
            ->innerJoin('auth_assignment aa', 'aa.user_id = o.user_id AND aa.item_name = "agent"')
            ->innerJoin('order_item oi', 'oi.order_id = o.id')
            ->where([
                'o.status' => '0'
            ])
            ->andWhere(new \yii\db\Expression("JSON_EXTRACT(oi.data, '$.tours.tour_core_id') = :tourCoreId", [
                ':tourCoreId' => $this->id
            ]))
            ->count();
    }

    public function getPendingPaymentReviewStatus()
    {
        return (new \yii\db\Query())
            ->from(['oi' => 'order_invoices'])
            ->innerJoin(
                '(SELECT object_id, MAX(id) AS max_id FROM order_invoices GROUP BY object_id) last_invoice',
                'oi.object_id = last_invoice.object_id AND oi.id = last_invoice.max_id'
            )
            ->innerJoin(['o' => 'order'], 'o.id = oi.object_id')
            ->innerJoin(['oi2' => 'order_item'], 'oi2.order_id = o.id')
            ->where(['oi.type' => 'paid', 'oi.status' => 'not_confirmed'])
            ->andWhere(new \yii\db\Expression("JSON_EXTRACT(oi2.data, '$.tours.tour_core_id') = :tourCoreId", [
                ':tourCoreId' => $this->id
            ]))
            ->count();
    }

    public function getPendingPaymentStatus()
    {
        return (new \yii\db\Query())
            ->from('`order` o')
            ->innerJoin('order_item oi', 'oi.order_id = o.id')
            ->where([
                'o.status' => '6'
            ])
            ->andWhere(new \yii\db\Expression("JSON_EXTRACT(oi.data, '$.tours.tour_core_id') = :tourCoreId", [
                ':tourCoreId' => $this->id
            ]))
            ->count();
    }

    public function getPendingPaymentRemainderStatus()
    {
        return (new \yii\db\Query())
            ->from(['oi' => 'order_invoices'])
            ->innerJoin(
                '(SELECT object_id, MAX(id) AS max_id FROM order_invoices GROUP BY object_id) last_invoice',
                'oi.object_id = last_invoice.object_id AND oi.id = last_invoice.max_id'
            )
            ->innerJoin(['o' => 'order'], 'o.id = oi.object_id')
            ->innerJoin(['oi2' => 'order_item'], 'oi2.order_id = o.id')
            ->where(['oi.type' => 'for_pay', 'oi.status' => 'not_confirmed'])
            ->andWhere(new \yii\db\Expression("JSON_EXTRACT(oi2.data, '$.tours.tour_core_id') = :tourCoreId", [
                ':tourCoreId' => $this->id
            ]))
            ->count();
    }

    public function hasNewOrders(): bool
    {
        return OrderItem::find()
            ->innerJoin('`order` o', 'o.id = order_item.order_id')
            ->andWhere(['o.status' => 6])
            ->andWhere(new \yii\db\Expression(
                "JSON_EXTRACT(order_item.data, '$.tours.tour_core_id') = :tourCoreId",
                [':tourCoreId' => $this->id]
            ))
            ->exists();
    }
}