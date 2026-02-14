<?php

namespace common\models\avia;

use common\helpers\DateHelper;
use common\helpers\TextHelper;
use common\models\agent\AgentBonus;
use common\models\agent\AgentBonusForAviaCompany;
use common\models\City;
use Exception;
use Yii;
use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use DateTime;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "{{%avia_tickets}}".
 *
 * @property int $id
 * @property int $avia_direction_id
 * @property string $time_departure
 * @property string $time_arrival
 * @property string $travel_time
 * @property int $city_departure_id
 * @property int $city_arrival_id
 * @property int $avia_airline_id
 * @property string $short_name_avia_company
 * @property string $image_avia_company
 * @property string $flight_name
 * @property string $class
 * @property float $price_adult
 * @property float $price_adult_sale
 * @property float $price_child
 * @property float $price_child_sale
 * @property float $price_baby
 * @property float $price_baby_sale
 * @property float|null $agent_price_economy_one_way
 * @property float|null $agent_price_business_one_way
 * @property float|null $agent_price_economy_round_trip
 * @property float|null $agent_price_business_round_trip
 * @property int|null $departure_ticket_id
 * @property int|null $arrival_ticket_id
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 *
 * @property AviaDirection $aviaDirection
 * @property City $cityDeparture
 * @property City $cityArrival
 * @property AviaTransfer[] $aviaTransfers
 * @property string $title
 * @property float $priceWithSale
 * @property float $priceWithSaleWithoutLuggage
 * @property float $price
 * @property float $priceWithoutLuggage
 * @property float $priceForPerson
 * @property float $agentPriceWithSale
 * @property float $agentPrice
 * @property float $commissionAgentOneWay
 * @property float $commissionAgentRoundTrip
 * @property AviaAirline $aviaAirline
 * @property AviaTicketAgentPrices[] $aviaTicketAgentPrices
 * @property AviaTicket $bigTicket
 */
class AviaTicket extends ActiveRecord
{
    const CLASS_ECONOMY = 'economy';
    const CLASS_BUSINESS = 'business';

    const ADULT = 'adult';
    const CHILD = 'child';
    const BABY = 'baby';
    const TICKET_DEPARTURE = 'departure';
    const TICKET_ARRIVAl = 'arrival';

    public $fileImageAviaCompany;

    private $adult = 0;
    private $child = 0;
    private $baby = 0;


    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%avia_tickets}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_direction_id', 'time_departure', 'time_arrival', 'city_departure_id'], 'required'],
            [['city_arrival_id', 'avia_airline_id', 'short_name_avia_company', 'flight_name', 'class'], 'required'],
            [['avia_direction_id', 'city_departure_id', 'city_arrival_id', 'avia_airline_id'], 'integer'],
            [['departure_ticket_id', 'arrival_ticket_id'], 'integer'],
            [['time_departure', 'time_arrival', 'created_at', 'updated_at', 'deleted_at', 'travel_time'], 'safe'],
            [['flight_name', 'travel_time'], 'string', 'max' => 255],
            [['class'], 'string'],
            [
                ['avia_direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaDirection::className(),
                'targetAttribute' => ['avia_direction_id' => 'id']
            ],
            [
                ['city_departure_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(),
                'targetAttribute' => ['city_departure_id' => 'id']
            ],
            [
                ['city_arrival_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(),
                'targetAttribute' => ['city_arrival_id' => 'id']
            ],
            [
                [
                    'price_adult', 'price_adult_sale', 'price_child', 'price_child_sale', 'price_baby',
                    'price_baby_sale', 'agent_price_economy_one_way', 'agent_price_business_one_way',
                    'agent_price_economy_round_trip', 'agent_price_business_round_trip',
                ],
                'number'
            ],
            [['fileImageAviaCompany'], 'file', 'skipOnEmpty' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'time_departure' => 'Время отправления',
            'time_arrival' => 'Время прибытия',
            'city_departure_id' => 'Город отправления',
            'city_arrival_id' => 'Город прибытия',
            'avia_airline_id' => 'Название авиокомпании',
            'short_name_avia_company' => 'Короткое название авиокомпании',
            'fileImageAviaCompany' => 'Картинка авиокомпании',
            'flight_name' => 'Рейс',
            'class' => 'Класс',
            'price_adult' => 'Цена за взрослого',
            'price_adult_sale' => 'Цена за взрослого (акция)',
            'price_child' => 'Цена за ребенка',
            'price_child_sale' => 'Цена за ребенка (акция)',
            'price_baby' => 'Цена за младенца',
            'price_baby_sale' => 'Цена за младенца (акция)',
            'agent_price_business_round_trip' => 'Комиссия агента (бизнес "туда обратно")',
            'agent_price_economy_round_trip' => 'Комиссия агента (эконом "туда обратно")',
            'agent_price_business_one_way' => 'Комиссия агента (бизнес)',
            'agent_price_economy_one_way' => 'Комиссия агента (эконом)',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->time_arrival = DateHelper::convertFlightDateToDbDateTime($this->time_arrival);
            $this->time_departure = DateHelper::convertFlightDateToDbDateTime($this->time_departure);

            return true;
        }
        return false;
    }

    /**
     * Gets query for [[AviaDirection]].
     *
     * @return ActiveQuery
     */
    public function getAviaDirection(): ActiveQuery
    {
        return $this->hasOne(AviaDirection::className(), ['id' => 'avia_direction_id']);
    }

    /**
     * Gets query for [[CityDeparture]].
     *
     * @return ActiveQuery
     */
    public function getCityDeparture(): ActiveQuery
    {
        return $this->hasOne(City::className(), ['id' => 'city_departure_id']);
    }

    /**
     * Gets query for [[CityArrival]].
     *
     * @return ActiveQuery
     */
    public function getCityArrival(): ActiveQuery
    {
        return $this->hasOne(City::className(), ['id' => 'city_arrival_id']);
    }

    /**
     * Gets query for [[AviaAirline]].
     *
     * @return ActiveQuery
     */
    public function getAviaAirline(): ActiveQuery
    {
        return $this->hasOne(AviaAirline::className(), ['id' => 'avia_airline_id']);
    }

    /**
     * Gets query for [[AviaTransfer]].
     *
     * @return ActiveQuery
     */
    public function getAviaTransfers(): ActiveQuery
    {
        return $this->hasMany(AviaTransfer::class, ['avia_ticket_id' => 'id'])
            ->inverseOf('aviaTicket');
    }

    /**
     * @param $type
     * @return AviaLuggage|null
     */
    public function getAviaLuggageByType($type)
    {
        return AviaLuggage::findOne([
            'avia_ticket_id' => $this->id,
            'type' => $type,
        ]);
    }

    /**
     * Gets query for [[AviaLuggage]].
     *
     * @return ActiveQuery
     */
    public function getAviaLuggage(): ActiveQuery
    {
        return $this->hasMany(AviaLuggage::class, ['avia_ticket_id' => 'id']);
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->cityDeparture->title . ' - ' . $this->cityArrival->title;
    }

    /**
     * Возвращяет отформатированную строку времени
     *
     * @param $value
     * @param $format
     * @return string|null
     * @throws InvalidConfigException
     */
    public function getTimeFormat($value, $format = 'php:Y.m.d H:i'): ?string
    {
        Yii::$app->formatter->timeZone = 'UTC';
        return Yii::$app->formatter->asDatetime($value, $format);
    }

    public function getPriceWithSale()
    {
        $priceAdult = $this->price_adult_sale ?? $this->price_adult;
        $priceBaby = $this->price_baby_sale ?? $this->price_baby;
        $priceChild = $this->price_child_sale ?? $this->price_child;

        $result = $priceAdult * $this->adult;
        $result += $priceBaby * $this->baby;
        $result += $priceChild * $this->child;

        $result += $this->priceForLuggage();

        return $result;
    }

    /**
     * Цена со скидкой без багажа
     *
     * @return float|int
     */
    public function getPriceWithSaleWithoutLuggage()
    {
        return $this->priceWithSale - $this->priceForLuggage();
    }

    public function getPrice()
    {
        $result = $this->price_adult * $this->adult;
        $result += $this->price_child * $this->child;
        $result += $this->price_baby * $this->baby;

        $result += $this->priceForLuggage();

        return $result;
    }

    /**
     * Цена без багажа
     *
     * @return float|int
     */
    public function getPriceWithoutLuggage()
    {
        return $this->price - $this->priceForLuggage();
    }

    /**
     * Цена за туриста
     *
     * @return float|int
     */
    public function getPriceForPerson($type)
    {
        if ($type == self::ADULT) {
            return $this->price_adult_sale ?? $this->price_adult;
        } else if ($type == self::CHILD) {
            return $this->price_child_sale ?? $this->price_child;
        } else if ($type == self::BABY) {
            return $this->price_baby_sale ?? $this->price_baby;
        }

        return 0;
    }

    /**
     * Цена тура со скидкой для агента
     *
     * @param AviaTicket|bool $aviaTicketBack
     * @return float
     */
    public function getAgentPrice($aviaTicketBack, $userId = false): float
    {
        if ($userId == false) {
            $userId = Yii::$app->user->id;
        }

        $price = $this->priceWithSale - $this->getCommissionAgentOneWay($userId);
        if ($aviaTicketBack) {
            $price = ($this->priceWithSale + $aviaTicketBack->priceWithSale) - $this->commissionAgentRoundTrip;
        }

        $agentBonusForAviaCompany = AgentBonusForAviaCompany::find()
            ->where(['user_id' => $userId])->all();

        $agentBonusForAviaCompany = array_reduce($agentBonusForAviaCompany, function ($sum, $model) {
            return $model->avia_airline_id === $this->avia_airline_id ? $sum + $model->price : $sum;
        }, 0);

        $agentCommissionDirection = array_reduce($this->aviaDirection->aviaDirectionAgentPrices, function ($sum, $model) {
            return $model->avia_airline_id === $this->avia_airline_id ? $sum + $model->value : $sum;
        }, 0);

        $agentCommissionTicket = array_reduce($this->aviaTicketAgentPrices, function ($sum, $model) {
            return $model->avia_airline_id === $this->avia_airline_id ? $sum + $model->value : $sum;
        }, 0);

        if (!empty($agentBonusForAviaCompany) && $agentBonusForAviaCompany) {
            $price -= $agentBonusForAviaCompany;
        } elseif ($agentCommissionTicket > 0) {
            $price -= $agentCommissionTicket;
        } else {
            $price -= $agentCommissionDirection;
        }

        return $price;
    }

    /**
     * Цена тура со скидкой для клиента
     *
     * @param AviaTicket|bool $aviaTicketBack
     * @return float
     */
    public function getClientPriceWithSale($aviaTicketBack): float
    {
        $price = $this->priceWithSale;
        if ($aviaTicketBack) {
            $price = ($this->priceWithSale + $aviaTicketBack->priceWithSale);
        }

        return $price;
    }

    /**
     * Вычисляет комиссию агента за билет одном направлении
     *
     * @return float
     */
    public function getCommissionAgentOneWay($userId = false)
    {
        $modelAgentBonus = AgentBonus::getAgentBonus(AgentBonus::TYPE_AVIA, $userId);

        $profit = 0;
        if ($this->class === AviaTicket::CLASS_BUSINESS) {
            $profit = !empty($this->agent_price_business_one_way) && $this->agent_price_business_one_way > 0
                ? $this->agent_price_business_one_way
                : $this->aviaDirection->agent_price_business_one_way;

            $profit = !empty($modelAgentBonus['agent_price_business_one_way'])
                ? $modelAgentBonus['agent_price_business_one_way']
                : $profit;
        } elseif ($this->class === AviaTicket::CLASS_ECONOMY) {
            $profit = !empty($this->agent_price_economy_one_way) && $this->agent_price_economy_one_way > 0
                ? $this->agent_price_economy_one_way
                : $this->aviaDirection->agent_price_economy_one_way;

            $profit = !empty($modelAgentBonus['agent_price_economy_one_way'])
                ? $modelAgentBonus['agent_price_economy_one_way']
                : $profit;
        }

        return $profit;
    }

    /**
     * Вычисляет комиссию агента за билет туда и обратно
     *
     * @return float
     */
    public function getCommissionAgentRoundTrip()
    {
        $modelAgentBonus = AgentBonus::getAgentBonus(AgentBonus::TYPE_AVIA);

        $profit = 0;
        if ($this->class === AviaTicket::CLASS_BUSINESS) {
            $profit = !empty($this->agent_price_business_round_trip) && $this->agent_price_business_round_trip > 0
                ? $this->agent_price_business_round_trip
                : $this->aviaDirection->agent_price_business_round_trip;

            $profit = !empty($modelAgentBonus['agent_price_business_round_trip'])
                ? $modelAgentBonus['agent_price_business_round_trip']
                : $profit;
        } elseif ($this->class === AviaTicket::CLASS_ECONOMY) {
            $profit = !empty($this->agent_price_economy_round_trip) && $this->agent_price_economy_round_trip > 0
                ? $this->agent_price_economy_round_trip
                : $this->aviaDirection->agent_price_economy_round_trip;

            $profit = !empty($modelAgentBonus['agent_price_economy_round_trip'])
                ? $modelAgentBonus['agent_price_economy_round_trip']
                : $profit;
        }

        return $profit;
    }

    /**
     * @param bool|string $class
     * @return string|string[]
     */
    public function getClassArray($class = false, $translate = false)
    {
        $result = [
            self::CLASS_ECONOMY => Yii::t('app', 'Эконом'),
            self::CLASS_BUSINESS => Yii::t('app', 'Бизнес'),
        ];

        if ($translate) {
            return $class !== false ? Yii::t('app', $result[$class] ?? null) : array_map(function ($value) {
                return Yii::t('app', $value);
            }, $result);
        } else {
            return $class !== false ? ($result[$class] ?? null) : $result;
        }
    }

    /**
     * Возвращяет время в пути
     *
     * @return string
     * @throws Exception
     */
    public function calculateTimeDifference(): string
    {
        $time = new DateTime($this->travel_time);

        // Получаем разницу в днях, часах и минутах
        $days = 0;
        $hours = $time->format('H');
        $minutes = $time->format('i');

        // Формируем строки для дней, часов и минут в нужном склонении
        $daysString = $days > 0
            ?
                TextHelper::formatWordByCount(
                    $days,
                    Yii::t('app', 'день'),
                    Yii::t('app', 'дня'),
                    Yii::t('app', 'дней')
                ) . ' '
            :
                '';
        $hoursString = TextHelper::formatWordByCount(
            $hours,
            Yii::t('app', 'час'),
            Yii::t('app', 'часа'),
            Yii::t('app', 'часов')
        ) . ' ';
        $minutesString = TextHelper::formatWordByCount(
            $minutes,
            Yii::t('app', 'минута'),
            Yii::t('app', 'минуты'),
            Yii::t('app', 'минут')
        );

        // Собираем все строки в одну и возвращаем
        return $daysString . $hoursString . $minutesString;
    }

    /**
     * Цена за багаж
     *
     * @return float|int
     */
    private function priceForLuggage()
    {
        $aviaLuggageLuggage = $this->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE);
        $aviaLuggageHand = $this->getAviaLuggageByType(AviaLuggage::TYPE_HAND);
        $aviaLuggageOversize = $this->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE);


        $result = $aviaLuggageLuggage->price ?? 0;
        $result += $aviaLuggageHand->price ?? 0;
        $result += $aviaLuggageOversize->price ?? 0;

        return $result;
    }

    /**
     * Загрузка картинки авиакомпании
     *
     * @return bool
     * @throws \yii\base\Exception
     */
    public function uploadFileImageAviaCompany(): bool
    {
        if ($this->validate() && $this->fileImageAviaCompany) {
            $this->image_avia_company = $this->fileImageAviaCompany->baseName
                . '.'
                . $this->fileImageAviaCompany->extension;

            $path = Yii::getAlias('@frontend/web/uploads/avia/tickets/') . '/' . $this->id;
            FileHelper::createDirectory($path);

            $this->fileImageAviaCompany->saveAs($path . '/' . $this->image_avia_company);

            $this->save();

            return true;
        }

        return false;
    }

    /**
     * Возвращяет ссылку на картинку авиакомпании
     *
     * @return string
     */
    public function getLinkToImageAviaCompany(): string
    {
        return  Yii::$app->params['frontSite'] . '/uploads/avia/tickets/' . $this->id . '/' . $this->image_avia_company;
    }

    /**
     * Устанавливаем количество взрослых для расчета цены
     *
     * @param mixed $adult
     */
    public function setAdult(int $adult): void
    {
        $this->adult = $adult;
    }

    /**
     * Устанавливаем количество детей для расчета цены
     *
     * @param mixed $child
     */
    public function setChild(int $child): void
    {
        $this->child = $child;
    }

    /**
     * Устанавливаем количество младенцев для расчета цены
     *
     * @param mixed $baby
     */
    public function setBaby(int $baby): void
    {
        $this->baby = $baby;
    }

    /**
     * Устанавливаем количество туристов для расчета цены
     *
     * @param array $data
     */
    public function setCountTourists(array $data)
    {
        $this->setAdult((int)$data[self::ADULT]);
        $this->setChild((int)$data[self::CHILD]);
        $this->setBaby((int)$data[self::BABY]);
    }

    /**
     * Gets query for [[AviaTicketAgentPrices]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicketAgentPrices(): ActiveQuery
    {
        return $this->hasMany(AviaTicketAgentPrices::class, ['avia_ticket_id' => 'id'])
            ->inverseOf('aviaTicket');
    }

    /**
     * Возвращяет билет прибытия
     *
     * @return ActiveQuery
     */
    public function getBigTicket(): ActiveQuery
    {
        return $this->hasOne(AviaTicket::class, ['departure_ticket_id' => 'id']);
    }
}

