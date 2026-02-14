<?php

namespace common\models\avia;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\Country;
use common\models\City;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "{{%avia_directions}}".
 *
 * @property int $id
 * @property int $country_departure_id
 * @property int $city_departure_id
 * @property int $country_arrival_id
 * @property int $city_arrival_id
 * @property float|null $agent_price_economy_one_way
 * @property float|null $agent_price_business_one_way
 * @property float|null $agent_price_economy_round_trip
 * @property float|null $agent_price_business_round_trip
 * @property string|null $desc_for_order_page
 * @property string|null $note_for_order_page
 * @property string|null $voucher_call_center
 * @property string|null $voucher_address
 * @property string|null $voucher_policy
 * @property string|null $voucher_flight_rules
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 *
 * @property Country $countryDeparture
 * @property Country $countryArrival
 * @property City $cityDeparture
 * @property City $cityArrival
 * @property AviaDirectionMark[] $aviaDirectionMark
 * @property AviaDirectionService[] $aviaDirectionServices
 * @property AviaDirectionVoucherNote[] $aviaDirectionVoucherNote
 * @property string $title
 * @property AviaDirectionAgentPrices[] $aviaDirectionAgentPrices
 */
class AviaDirection extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'avia_directions';
    }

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
            [['country_departure_id', 'city_departure_id', 'country_arrival_id', 'city_arrival_id'], 'required'],
            [['country_departure_id', 'city_departure_id', 'country_arrival_id', 'city_arrival_id'], 'integer'],
            [['desc_for_order_page', 'note_for_order_page', 'voucher_policy', 'voucher_flight_rules'], 'string'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['voucher_call_center', 'voucher_address'], 'string', 'max' => 255],
            [['country_departure_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_departure_id' => 'id']],
            [['country_arrival_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_arrival_id' => 'id']],
            [['city_departure_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_departure_id' => 'id']],
            [['city_arrival_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_arrival_id' => 'id']],
            [
                [
                    'agent_price_economy_one_way', 'agent_price_business_one_way', 'agent_price_economy_round_trip',
                    'agent_price_business_round_trip',
                ]
                ,'number'
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'country_departure_id' => 'Страна отправления',
            'city_departure_id' => 'Город отправления',
            'country_arrival_id' => 'Страна прибытия',
            'city_arrival_id' => 'Город прибытия',
            'desc_for_order_page' => 'Описание',
            'note_for_order_page' => 'Пометка',
            'voucher_call_center' => 'Колл-центр',
            'voucher_address' => 'Адрес',
            'agent_price_business_round_trip' => 'Комиссия агента (бизнес "туда обратно")',
            'agent_price_economy_round_trip' => 'Комиссия агента (эконом "туда обратно")',
            'agent_price_business_one_way' => 'Комиссия агента (бизнес)',
            'agent_price_economy_one_way' => 'Комиссия агента (эконом)',
            'voucher_policy' => 'Правила возврата и обмена',
            'voucher_flight_rules' => 'Правила перелета',
        ];
    }

    /**
     * Gets query for [[CountryDeparture]].
     *
     * @return ActiveQuery
     */
    public function getCountryDeparture(): ActiveQuery
    {
        return $this->hasOne(Country::className(), ['id' => 'country_departure_id']);
    }

    /**
     * Gets query for [[CountryArrival]].
     *
     * @return ActiveQuery
     */
    public function getCountryArrival(): ActiveQuery
    {
        return $this->hasOne(Country::className(), ['id' => 'country_arrival_id']);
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
     * @return string
     */
    public function getTitle(): string
    {
        return $this->cityDeparture->title . ' - ' . $this->cityArrival->title;
    }

    /**
     * Gets query for [[AviaDirectionMark]]
     *
     * @return ActiveQuery
     */
    public function getAviaDirectionMark(): ActiveQuery
    {
        return $this->hasMany(AviaDirectionMark::class, ['avia_direction_id' => 'id'])
            ->inverseOf('aviaDirection');
    }

    /**
     * Gets query for [[AviaDirectionService]]
     *
     * @return ActiveQuery
     */
    public function getAviaDirectionServices(): ActiveQuery
    {
        return $this->hasMany(AviaDirectionService::class, ['avia_direction_id' => 'id'])
            ->inverseOf('aviaDirection');
    }

    /**
     * Gets query for [[AviaDirectionVoucherNote]]
     *
     * @return ActiveQuery
     */
    public function getAviaDirectionVoucherNote(): ActiveQuery
    {
        return $this->hasMany(AviaDirectionVoucherNote::class, ['avia_direction_id' => 'id'])
            ->inverseOf('aviaDirection');
    }

    /**
     * Gets query for [[AviaTicket]].
     *
     * @return ActiveQuery
     */
    public function getAviaTickets(): ActiveQuery
    {
        return $this->hasMany(AviaTicket::class, ['avia_direction_id' => 'id'])
            ->inverseOf('aviaDirection');
    }

    /**
     * Gets query for [[AviaDirectionAgentPrices]].
     *
     * @return ActiveQuery
     */
    public function getAviaDirectionAgentPrices(): ActiveQuery
    {
        return $this->hasMany(AviaDirectionAgentPrices::class, ['avia_direction_id' => 'id'])
            ->inverseOf('aviaDirection');
    }
}

