<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\guide\Guide;
use common\models\tour\TourBasketInfo;
use common\models\tour\TourBasketInfoFlight;
use common\models\tour\TourFood;
use common\models\tour\TourVisa;
use common\models\tour_flight\TourFlightArrival;
use common\models\tour_flight\TourFlightDeparture;
use common\models\tour\TourMadinah;
use common\models\tour\TourMakkah;
use common\models\tour\TourMadinahMakkah;
use common\models\tour\TourAirline;
use common\models\tour\TourBasketInfoAdditionally;
use common\models\tour\TourBasketInfoBenefit;
use common\models\tour\TourBasketInfoVoyage;
use Yii;
use yii\web\UploadedFile;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;


/**
 * This is the model class for table "{{%tour}}".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property string $start_date
 * @property string $startDate
 * @property string $start_time
 * @property int $status
 * @property float $price
 * @property int $price_percent
 * @property float $type_tour
 * @property int $number_of_seats
 * @property string|null $leader_group
 * @property int $leader_group_work_experience
 * @property string|null $name_operator
 * @property string|null $leader_group_img
 * @property string $leader_group_desc
 * @property string|null $logo_airline
 * @property integer|null $is_deleted
 * @property string $guide_name
 * @property string $second_guide_name
 * @property integer|null $insurance
 * @property string $small_desc
 *
 * @property TourCore $tourCore
 * @property TourFlight[] $tourFlights
 * @property TourFlightDeparture[] $tourFlightsDeparture
 * @property TourFlightArrival[] $tourFlightsArrival
 * @property TourAccommodation[] $tourAccommodation
 * @property TourTransport[] $tourTransport
 * @property TourMadinah[] $tourMadinah
 * @property TourMakkah[] $tourMakkah
 * @property TourMadinahMakkah[] $tourMadinahMakkah
 * @property TourHotel[] $tourHotels
 * @property TourTransfer[] $tourTransfers
 * @property TourAirline[] $tourAirline
 * @property TourBasketInfo[] $tourBasketInfo
 * @property TourBasketInfoAdditionally[] $tourBasketInfoAdditionally
 * @property TourBasketInfoBenefit[] $tourBasketInfoBenefit
 * @property TourBasketInfoFlight[] $tourBasketInfoFlight
 * @property TourBasketInfoVoyage[] $tourBasketInfoVoyage
 * @property TourCoreFlightRoute[] $tourCoreFlightRoute
 * @property Guide $guide
 * @property TourFood[] $tourFoods
 * @property int|null $days_mecca
 * @property int|null $days_medina
 */
class Tour extends ActiveRecord
{
    const STATUS_DISABLED = 0;
    const STATUS_ENABLED = 1;

    const TYPE_TOUR_PILGRIMAGE = 0;
    const TYPE_TOUR_INSIDE = 1;
    const ORDER_STATUS_DELETE_ALLOW = 1;
    const ORDER_STATUS_DELETE_FORBID = 0;

    const IS_DELETED = 1;

    const FOOD_TYPE_NOTING = 0;
    const FOOD_TYPE_RO = 1;
    const FOOD_TYPE_BB = 2;
    const FOOD_TYPE_HB = 3;

    const VISA_TYPE_NOTING = 0;
    const VISA_TYPE_PERSONAL = 1;
    const VISA_TYPE_UMRA = 2;
    const VISA_TYPE_TOURIST = 3;

    const TOUR_INSURANCE_NOT = 0;
    const TOUR_WITH_INSURANCE = 1;
    const TOUR_WITHOUT_INSURANCE = 2;

    /**
     * @var UploadedFile
     */
    public $imageLeaderGroup;

    /**
     * @var UploadedFile
     */
    public $imageLogoAirline;

    public $isOn;

    public $guidesIds = [];

    private $pathImageLeaderGroup = '../../frontend/web/uploads/tour';

    private $linkImageLeaderGroup = 'uploads/tour';

    private $pathImageTour = '../../frontend/web/uploads/tour';

    private $linkImageTour = 'uploads/tour';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'tour_core_id', 'start_date', 'start_time', 'number_of_seats'
                ],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['start_date'], 'date', 'format' => 'php:Y-m-d'],
            [['startDate'], 'date', 'format' => 'php:d.m.Y'],
            [
                [
                    'tour_core_id', 'status', 'type_tour', 'number_of_seats', 'price_percent', 'allow_deleting_order',
                    'leader_group_work_experience', 'guide_id', 'isOn', 'is_deleted', 'bus', 'insurance',
                ],
                'integer'
            ],
            [['price'], 'number'],
            [['tour_core_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::class, 'targetAttribute' => ['tour_core_id' => 'id']],
            [['leader_group', 'name_operator', 'baggage', 'leader_group_img', 'logo_airline', 'guide_name', 'second_guide_name'], 'string', 'max' => 255],
            ['isOn', 'safe'],
            ['small_desc', 'string', 'max' => 100, 'tooLong' => 'Текст слишком большой, напишите меньше.'],
            [['guidesIds'], 'each', 'rule' => ['integer']],
            [['days_mecca', 'days_medina'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_core_id' => 'Tour Core ID',
            'start_date' => 'Дата начала',
            'startDate' => 'Дата начала',
            'start_time' => 'Время начала',
            'status' => 'Статус',
            'price' => 'Цена',
            'type_tour' => 'Тип тура',
            'number_of_seats' => 'Количество мест',
            'price_percent' => 'Повышение или понижение стоимости на эту дату',
            'leader_group' => 'Туроператор группы',
            'leader_group_work_experience' => 'Стаж',
            'name_operator' => 'Название оператора',
            'baggage' => 'Багаж',
            'leader_group_desc' => 'Описание для туроператора',
            'leader_group_img' => 'Картинка для туроператора',
            'allow_deleting_order' => 'Удалять заказы на эту дату',
            'logo_airline' => 'Логотип авиакомпании',
            'guide_id' => 'Туроператор для этой даты',
            'guide_name' => 'Имя гида',
            'bus' => 'Проезд автобусом',
            'second_guide_name' => 'Имя второго гида',
            'insurance' => 'Страховка',
            'small_desc' => 'Дополнительная информация',
            'days_mecca' => 'Количество дней в Мекке',
            'days_medina' => 'Количество дней в Медине',
        ];
    }

    public function afterFind()
    {
        parent::afterFind();

        if (empty($this->tourBasketInfoAdditionally) && empty($this->tourCore->partner_id)) {
            $data = [
                ['title' => 'Поддержка'],
                ['title' => 'Сопровождение (Встречи и проводы)'],
                ['title' => 'Экскурсии'],
                ['title' => 'Страховка'],
                ['title' => 'Аксессуары в подарок'],
            ];

            foreach ($data as $item) {
                $model = new TourBasketInfoAdditionally([
                    'tour_id' => $this->id,
                    'title' => $item['title'],
                    'type' => TourBasketInfoAdditionally::TYPE_ADDITIONALLY
                ]);

                $model->save();

                $this->refresh();
            }
        }

        if (empty($this->tourBasketInfoBenefit) && empty($this->tourCore->partner_id)) {
            $data = [
                ['title' => 'Виза'],
                ['title' => 'Отель 5*'],
                ['title' => 'Авиабилет туда и обратно'],
            ];

            foreach ($data as $item) {
                $model = new TourBasketInfoBenefit([
                    'tour_id' => $this->id,
                    'title' => $item['title'],
                    'type' => TourBasketInfoBenefit::TYPE_BENEFIT
                ]);

                $model->save();

                $this->refresh();
            }
        }

        if (empty($this->tourBasketInfoFlight) && empty($this->tourCore->partner_id)) {
            $data = [
                ['title' => 'Перелёт - '],
            ];

            foreach ($data as $item) {
                $model = new TourBasketInfoFlight([
                    'tour_id' => $this->id,
                    'title' => $item['title'],
                    'type' => TourBasketInfoFlight::TYPE_FLIGHT
                ]);

                $model->save();

                $this->refresh();
            }
        }

        $this->isOn = $this->getIsOn();
    }


    public static function getStatuses()
    {
        return [
            self::STATUS_ENABLED => 'Активный',
            self::STATUS_DISABLED => 'Не активный',
        ];
    }

    public function status()
    {
        $currentDateTime = new \DateTime();
        $currentDateTime->add(new \DateInterval('PT8H'));
        $dateDeparture = date('Y-m-d', strtotime($this->startDate)) . ' ' . $this->start_time;

        if ($dateDeparture <= $currentDateTime->format('Y-m-d H:i:s')) {
            $this->status = Tour::STATUS_DISABLED;
        }

        return $this->status;
    }

    public function getIsOn()
    {
        $currentDateTime = new \DateTime();
        $currentDateTime->add(new \DateInterval('PT8H'));
        $dateDeparture = date('Y-m-d', strtotime($this->startDate)) . ' ' . $this->start_time;

        if ($dateDeparture <= $currentDateTime->format('Y-m-d H:i:s')) {
            return Tour::STATUS_DISABLED;
        }

        return Tour::STATUS_ENABLED;
    }

    public static function getTypeTour()
    {
        return [
            self::TYPE_TOUR_PILGRIMAGE => 'Поломнический',
            self::TYPE_TOUR_INSIDE => 'Внутренний',
        ];
    }

    public function getTourFoods()
    {
        return $this->hasMany(TourFood::class, ['tour_id' => 'id']);
    }

    public function getTourVisas()
    {
        return $this->hasMany(TourVisa::class, ['tour_id' => 'id']);
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_core_id'])->inverseOf('tours');
    }

    /**
     * Gets query for [[TourFlights]].
     *
     * @return ActiveQuery
     */
    public function getTourFlights()
    {
        return $this->hasMany(TourFlight::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourFlights]] by departure
     *
     * @return ActiveQuery
     */
    public function getTourFlightsDeparture()
    {
        return $this->hasMany(
            TourFlightDeparture::class,
            ['tour_id' => 'id']
        )->where(['tour_flight.type' => TourFlight::TYPE_DEPARTURE])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourFlights]] by arrival
     *
     * @return ActiveQuery
     */
    public function getTourFlightsArrival()
    {
        return $this->hasMany(
            TourFlightArrival::class,
            ['tour_id' => 'id']
        )->where(['type' => TourFlight::TYPE_ARRIVAL])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourAccommodation]]
     *
     * @return ActiveQuery
     */
    public function getTourAccommodation()
    {
        return $this->hasMany(TourAccommodation::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourTransport]]
     *
     * @return ActiveQuery
     */
    public function getTourTransport()
    {
        return $this->hasMany(TourTransport::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourMadinah]]
     *
     * @return ActiveQuery
     */
    public function getTourMadinah()
    {
        return $this->hasMany(TourMadinah::class, ['tour_id' => 'id'])
            ->where(['type' => TourMadinahMakkah::TYPE_MADINAH])
            ->inverseOf('tour');
    }

    /**
     * Gets query for [[TourMadinahMakkah]]
     *
     * @return ActiveQuery
     */
    public function getTourMadinahMakkah()
    {
        return $this->hasMany(TourMadinahMakkah::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourMakkah]]
     *
     * @return ActiveQuery
     */
    public function getTourMakkah()
    {
        return $this->hasMany(TourMakkah::class, ['tour_id' => 'id'])
            ->where(['type' => TourMadinahMakkah::TYPE_MAKKAH])
            ->inverseOf('tour');
    }

    /**
     * Gets query for [[TourHotels]].
     *
     * @return ActiveQuery
     */
    public function getTourHotels()
    {
        return $this->hasMany(TourHotel::class, ['id' => 'tour_core_id']);
    }

    /**
     * Gets query for [[TourTransfers]].
     *
     * @return ActiveQuery
     */
    public function getTourTransfers()
    {
        return $this->hasMany(TourTransfer::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * @return string
     */
    public function getStartDate()
    {
        return ($this->start_date ? date('d.m.Y', strtotime($this->start_date)) : '');
    }

    /**
     * @param string $startDate
     */
    public function setStartDate($startDate)
    {
        $this->start_date = date('Y-m-d', strtotime($startDate));
    }

    /**
     * Gets query for [[TourAirline]]
     *
     * @return ActiveQuery
     */
    public function getTourAirline()
    {
        return $this->hasMany(TourAirline::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourBasketInfoAdditionally]]
     *
     * @return ActiveQuery
     */
    public function getTourBasketInfoAdditionally()
    {
        return $this->hasMany(TourBasketInfoAdditionally::class, ['tour_id' => 'id'])
            ->where(['type' => TourBasketInfo::TYPE_ADDITIONALLY])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourBasketInfoBenefit]]
     *
     * @return ActiveQuery
     */
    public function getTourBasketInfoBenefit()
    {
        return $this->hasMany(TourBasketInfoBenefit::class, ['tour_id' => 'id'])
            ->where(['type' => TourBasketInfo::TYPE_BENEFIT])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourBasketInfoFlight]]
     *
     * @return ActiveQuery
     */
    public function getTourBasketInfoFlight()
    {
        return $this->hasMany(TourBasketInfoFlight::class, ['tour_id' => 'id'])
            ->where(['type' => TourBasketInfo::TYPE_FLIGHT])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourBasketInfoVoyage]]
     *
     * @return ActiveQuery
     */
    public function getTourBasketInfoVoyage()
    {
        return $this->hasMany(TourBasketInfoVoyage::class, ['tour_id' => 'id'])
            ->where(['type' => [TourBasketInfo::TYPE_VOYAGE, TourBasketInfo::TYPE_TIME]])->inverseOf('tour');
    }

    /**
     * Gets query for [[TourBasketInfo]]
     *
     * @return ActiveQuery
     */
    public function getTourBasketInfo()
    {
        return $this->hasMany(TourBasketInfoBenefit::class, ['tour_id' => 'id'])->inverseOf('tour');
    }

    public function uploadImageLeaderGroup()
    {
        $folder = $this->pathImageLeaderGroup . '/' . $this->id;
        if (!is_dir($folder)) {
            mkdir($folder);
        }

        $fileName = md5($this->imageLeaderGroup->baseName) . '__' . time() . '.' . $this->imageLeaderGroup->extension;
        $this->imageLeaderGroup->saveAs($folder . '/' . $fileName);
        $this->leader_group_img = $fileName;
    }

    public function getImageLeaderGroupPath()
    {
        return $this->pathImageLeaderGroup . '/' . $this->id . '/' . $this->leader_group_img;
    }

    public function getImageLeaderGroup()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkImageLeaderGroup . '/' . $this->id . '/' . $this->leader_group_img;
    }

    public static function getOrderStatusesDelete()
    {
        return [
            self::ORDER_STATUS_DELETE_ALLOW => 'Да',
            self::ORDER_STATUS_DELETE_FORBID => 'Нет',
        ];
    }

    public static function getNearestTour()
    {

        return Tour::find()
            //->select(['tour_core.from_city_id', 'tour.start_date'])
            ->joinWith(['tourCore', 'tourCore.tourCoreCity'])
            ->where(['tour.status' => '1'])
            ->orderBy(['tour.start_date' => SORT_DESC])
            ->one();
    }

    public function uploadImageLogoAirline()
    {
        $folder = $this->pathImageTour . '/' . $this->id;
        if (!is_dir($folder)) {
            mkdir($folder);
        }

        $fileName = md5($this->imageLogoAirline->baseName) . '__' . time() . '.' . $this->imageLogoAirline->extension;
        $this->imageLogoAirline->saveAs($folder . '/' . $fileName);
        $this->logo_airline = $fileName;
    }

    public function getImageLogoAirlinePath()
    {
        return $this->pathImageTour . '/' . $this->id . '/' . $this->logo_airline;
    }

    public function getImageLogoAirline()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkImageTour . '/' . $this->id . '/' . $this->logo_airline;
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
     * @param bool|int $type
     * @return string|string[]
     */
    public static function getFoodArrayForDropdown($type = false)
    {
        $result = [
            self::FOOD_TYPE_RO => 'RO: без питания',
            self::FOOD_TYPE_BB => 'BB: с завтраком',
            self::FOOD_TYPE_HB => 'HB: полупансион',
        ];

        if ($type === false) {
            return [0 => Yii::t('app', 'Все питания')] + $result;
        }

        return $result[$type] ?? '';
    }

    /**
     * @param bool|int $type
     * @return string|string[]
     */
    public static function getVisaArrayForDropdown($type = false)
    {
        $result = [
            self::VISA_TYPE_PERSONAL => Yii::t('app', 'Своя виза'),
            self::VISA_TYPE_UMRA => Yii::t('app', 'Умра виза'),
            self::VISA_TYPE_TOURIST => Yii::t('app', 'Туристическая виза'),
        ];

        if ($type === false) {
            return [0 => Yii::t('app', 'Все визы')] + $result;
        }

        return $result[$type] ?? '';
    }

    /**
     * @param bool|int $type
     * @return string|string[]
     */
    public static function getInsuranceArrayForDropdown($type = false)
    {
        $result = [
            self::TOUR_INSURANCE_NOT => Yii::t('app', 'Не выбрано'),
            self::TOUR_WITH_INSURANCE => Yii::t('app', 'Со страховкой'),
            self::TOUR_WITHOUT_INSURANCE => Yii::t('app', 'Без страховки'),
        ];

        return $type === false ? $result : $result[$type];
    }

    public static function getTourRooms($tourCoreId = null)
    {
        $roomTypes = TourCoreTypeRooms::getRoomTypes();
        
        if ($tourCoreId) {
            $rooms = TourCoreTypeRooms::find()
                ->where(['tour_id' => $tourCoreId])
                ->all();

            $result = [];
            foreach ($rooms as $room) {
                $name = $roomTypes[$room->room_id] ?? 'Неизвестно';
                $result[$room->room_id] = $name . ' (' . Yii::$app->formatter->asCurrency($room->price, 'USD') . ')';
            }

            return $result;
        } else {
            return [0 => Yii::t('app', 'Все размещения')] + $roomTypes;
        }
    }

    function getHourDeclension($hours)
    {
        $hours = abs($hours);
        $lastTwoDigits = $hours % 100;
        $lastDigit = $hours % 10;

        if ($lastTwoDigits >= 11 && $lastTwoDigits <= 14) {
            return 'часов';
        }

        switch ($lastDigit) {
            case 1:
                return 'час';
            case 2:
            case 3:
            case 4:
                return 'часа';
            default:
                return 'часов';
        }
    }

    public function getGuideIds()
    {
        return $this->guides ? json_decode($this->guides, true) : [];
    }

    public function getRangeDaysMedina(): ?string
    {
        if ($this->start_date && $this->days_medina) {
            $start = new \DateTime($this->start_date);
            $end = (clone $start)->modify('+' . ($this->days_medina - 1) . ' days');
            return $start->format('d.m.Y') . ' - ' . $end->format('d.m.Y');
        }
        return null;
    }

    public function setGuideIds(array $ids)
    {
        $this->guides = json_encode($ids);
    }

    public function getRangeDaysMecca(): ?string
    {
        if ($this->start_date && $this->days_medina && $this->days_mecca) {
            $start = (new \DateTime($this->start_date))
                ->modify('+' . $this->days_medina . ' days')
                ->modify('+1 day');

            $end = (clone $start)->modify('+' . ($this->days_mecca - 1) . ' days');

            return $start->format('d.m.Y') . ' - ' . $end->format('d.m.Y');
        }

        return null;
    }
}
