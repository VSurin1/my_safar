<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\helpers\CurrencyHelper;
use common\models\agent\AgentBonus;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii;

/**
 * This is the model class for table "package".
 *
 * @property int $id
 * @property string $name
 * @property string $desc
 * @property string $ticket_desc
 * @property float $price_adult
 * @property float $price_adult_sale
 * @property float $price_child
 * @property float $price_child_sale
 * @property float $price_baby
 * @property float $price_baby_sale
 * @property int $agent_type_price
 * @property float $agent_fix_price
 * @property int $agent_percent_price
 * @property string $nutrition
 * @property int|null $partner_id
 * @property integer|null $is_deleted
 *
 * @property float $price
 * @property bool $isOrderByFlight
 * @property string $priceFormat
 * @property PackageCountry[] $packageCountry
 */
class Package extends \yii\db\ActiveRecord
{
    const TYPE_AGENT_PRICE_PERCENT = 0;
    const TYPE_AGENT_PRICE_FIX = 1;
    const IS_DELETED = 1;

    /**
     * @var int
     */
    private $number_of_adults;

    /**
     * @var int
     */
    private $number_of_children;

    /**
     * @var int
     */
    private $number_of_baby;

    /**
     * @var RoomTypePlacement
     */
    private $room_type_placement;

    /**
     * @var TransferType
     */
    private $transfer_type;

    /**
     * @var int
     */
    private $country_to_id;

    /**
     * @var Tour
     */
    private $tour;

    private $orderPackage;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'package';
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
            [
                [
                    'name', 'desc', 'price_adult', 'price_adult_sale', 'price_child', 'price_child_sale',
                    'price_baby', 'price_baby_sale', 'nutrition',
                ],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['desc', 'ticket_desc'], 'string'],
            [
                [
                    'price_adult', 'price_adult_sale', 'price_child', 'price_child_sale', 'price_baby',
                    'price_baby_sale', 'agent_fix_price'
                ],
                'number'
            ],
            [['agent_type_price', 'agent_percent_price', 'partner_id', 'is_deleted'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['nutrition'], 'string', 'max' => 150],
            [['agent_fix_price', 'agent_type_price'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'desc' => 'Описание',
            'ticket_desc' => 'Описание для билета',
            'price_adult' => 'Цена за взрослого',
            'price_adult_sale' => 'Цена за взрослого (акция)',
            'price_child' => 'Цена за ребенка',
            'price_child_sale' => 'Цена за ребенка (акция)',
            'price_baby' => 'Цена за младенца',
            'price_baby_sale' => 'Цена за младенца (акция)',
            'agent_type_price' => 'Тип выплат агенту',
            'agent_fix_price' => 'Фиксированая стоимость агенту',
            'agent_percent_price' => 'Процент агенту',
            'nutrition' => 'Питание',
            'flight' => 'Перелёт',
            'partner_id' => 'Партнер',
        ];
    }

    public function getPackage($id)
    {
        return self::find()->where(['id' => $id])->one();
    }

    /**
     * @return array
     */
    public static function getPackagesForDropdown()
    {
        return ArrayHelper::getColumn(
            self::find()
                ->select(['name', 'id'])
                ->indexBy('id')
                ->asArray()
                ->all(), 'name');
    }

    public function getPrice($rate = false, $withSale = true)
    {
        $priceAdult = (!empty($this->price_adult_sale) && $this->price_adult_sale != 0) ? $this->price_adult_sale : $this->price_adult;
        $priceChild = (!empty($this->price_child_sale) && $this->price_child_sale != 0) ? $this->price_child_sale : $this->price_child;
        $priceBaby = (!empty($this->price_baby_sale) && $this->price_baby_sale != 0) ? $this->price_baby_sale : $this->price_baby;

        $price = $this->number_of_adults * $priceAdult;
        $price += $this->number_of_children * $priceChild;
        $price += $this->number_of_baby * $priceBaby;

        $price += !empty($this->tour->tourCore->transfer) ? $this->tour->tourCore->transfer->price : 0;

        $countPerson = $this->number_of_adults + $this->number_of_children + $this->number_of_baby;
        $pricePlacement = 0;
        if (!empty($this->tour->tourCore->partner_id)) {
            $pricePlacement = $this->room_type_placement->getParentRoomTypePlacementPrice($this->tour->tourCore->partner_id);
        } elseif ($this->tour->tourCore->tour_with_free_placement === TourCore::NOT_FREE_PLACEMENT) {
            $tourCoreTypeRoom = TourCoreTypeRooms::findOne([
                'tour_id' => $this->tour->tourCore->id,
                'room_id' => $this->room_type_placement->id,
            ]);
            $pricePlacement = $tourCoreTypeRoom ? $tourCoreTypeRoom->price : 0;
        }

        $result = $price + ($pricePlacement * $countPerson);
        if ($rate) {
            $result = ($price + ($pricePlacement * $countPerson)) * $rate;
        }

        $modelPackageCountry = PackageCountry::findOne(['country_id' => $this->country_to_id]);
        if ($modelPackageCountry) {
            $result += $modelPackageCountry->price;
        }

        $request = Yii::$app->request;

        $this->calculatePriceWithFood($result);
        $this->calculatePriceWithVisa($result);
        if ($withSale) {
            $this->calculatePriceWithSale($result);
        }

        if (
            ( $request->cookies->getValue('flight_switch') == false && empty($this->orderPackage->order->orderItems) )
            || (!empty($this->orderPackage) && !empty($this->orderPackage->order->orderItems) && empty(current($this->orderPackage->order->orderItems)->model->from_city) )
        ) {
            $price = $result;
            $flightPrice = $this->tour->tourCore->flight_deduction;
            $result = round($price - $flightPrice, 2);
        }

        return $result;
    }

    public function getSaleForAgent()
    {
        $result = $this->getPrice();

        if (
            !Yii::$app->user->isGuest
            && ( Yii::$app->user->identity->isAgent() || Yii::$app->user->identity->isSubAgent() )
        ) {
            $sale = $this->getAgentEarn($result) * ($this->number_of_adults + $this->number_of_children + $this->number_of_baby);
            $result = $result - $sale;
        }

        return $result;
    }

    public function getOriginPrice()
    {
        $price = $this->number_of_adults * $this->price_adult;
        $price += $this->number_of_children * $this->price_child;
        $price += $this->number_of_baby * $this->price_baby;

        $countPerson = $this->number_of_adults + $this->number_of_children + $this->number_of_baby;
        $pricePlacement = 0;

        if (!empty($this->tour->tourCore->partner_id)) {
            $pricePlacement = $this->room_type_placement->getParentRoomTypePlacementPrice($this->tour->tourCore->partner_id);
        } elseif ($this->tour->tourCore->tour_with_free_placement === TourCore::NOT_FREE_PLACEMENT) {
            $tourCoreTypeRoom = TourCoreTypeRooms::findOne([
                'tour_id' => $this->tour->tourCore->id,
                'room_id' => $this->room_type_placement->id,
            ]);
            $pricePlacement = $tourCoreTypeRoom ? $tourCoreTypeRoom->price : 0;
        }

        if ($this->tour) {
            $price += !empty($this->tour->tourCore->transfer) ? $this->tour->tourCore->transfer->price : 0;
        }

        $result = $price + ($pricePlacement * $countPerson);

        $modelPackageCountry = PackageCountry::findOne(['country_id' => $this->country_to_id]);
        if ($modelPackageCountry) {
            $result += $modelPackageCountry->price;
        }

        $this->calculatePriceWithFood($result);
        $this->calculatePriceWithVisa($result);
        

        return $result;
    }

    public function getPriceFormat()
    {
        return CurrencyHelper::convertToCurrentCurrency($this->price);
    }

    public function getSalePriceFormat()
    {
        $result = $this->originPrice - $this->price;
        return Yii::$app->formatter->asCurrency($result, self::currentCurrencySymbol());
    }

    public function getSalePriceFormatForAgent()
    {
        $result = $this->saleForAgent;
        return CurrencyHelper::convertToCurrentCurrency($result);
    }

    public function getOriginPriceFormat()
    {
        $price = $this->originPrice;
        return CurrencyHelper::convertToCurrentCurrency($price);
    }

    public static function currentCurrencySymbol()
    {
        $symbol = 'USD';
        if (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'rub') {
            $symbol = 'RUB';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'kzt') {
            $symbol = 'KZT';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'kgs') {
            $symbol = 'COM';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'uzs') {
            $symbol = 'UZS';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') !== 'usd') {
            $symbol = Yii::$app->session->get('currency');
        }

        return $symbol;
    }

    /**
     * @param int $number_of_adults
     * @param int $number_of_children
     * @param int $number_of_baby
     * @param int $types_room
     *
     * @return $this
     *
     * @throws BadRequestHttpException
     */
    public function loadPackageOrder($obg)
    {
        $this->number_of_adults = $obg->number_of_adults;
        $this->number_of_children = $obg->number_of_children;
        $this->number_of_baby = $obg->number_of_baby;

        $isOrderPackage = false;

        if(method_exists($obg, 'className')) {
            $isOrderPackage = $obg::className() === 'common\models\OrderPackage';
        }

        if ($isOrderPackage) {
            $this->orderPackage = $obg;
            $toCity = current($obg->order->orderItems)->model->to_city;
            $countryTo = City::findOne($toCity);
            $this->country_to_id = $countryTo->country_id;
        } else {
            if ($obg->to_city) {
                $countryTo = City::findOne($obg->to_city);
                $this->country_to_id = $countryTo->country_id;
            }
        }

        $this->number_of_baby = $obg->number_of_baby;

        if (!empty($obg->tour)) {
            $this->setTour($obg->tour);
        }

        if (!empty($obg->transfer_type)) {
            $this->transfer_type = $obg->transfer_type;
        } elseif (!empty($obg->order->orderItems) && !empty(current($obg->order->orderItems)->model->prepareDataForOrder['tours']['tour_core_id'])) {
            $tourCore = TourCore::findOne(current($obg->order->orderItems)->model->prepareDataForOrder['tours']['tour_core_id']);
            $this->transfer_type = $tourCore->transfer;
        }

        $this->room_type_placement = RoomTypePlacement::find()->where(['id' => $obg->types_room])->one();

        if (!$this->room_type_placement) {
            throw new BadRequestHttpException('Ошибка, выбора типа размещения.');
        }
        return $this;
    }

    /**
     * @param float $price
     *
     * @return float|int
     */
    public function getAgentEarn(float $price)
    {
        $modelAgentBonus = AgentBonus::getAgentBonus(AgentBonus::TYPE_TOUR);
        $agentPercentPrice = $modelAgentBonus['agent_percent_price'] ?? $this->agent_percent_price;
        $agentFixPrice = $modelAgentBonus['agent_fix_price'] ?? $this->agent_fix_price;

        $this->agent_type_price = $modelAgentBonus['agent_type_price'] ?? $this->agent_type_price;

        $result = 0;
        if ($this->agent_type_price == Package::TYPE_AGENT_PRICE_PERCENT) {
            $agentAmountPercent = $price * ($agentPercentPrice / 100);
            $result += $agentAmountPercent;
        } elseif ($this->agent_type_price == Package::TYPE_AGENT_PRICE_FIX) {
            $result += $agentFixPrice;
        }

        return $result;
    }

    public function getAgentEarnFormat(float $price)
    {
        return Yii::$app->formatter->asCurrency($this->getAgentEarn($price), self::currentCurrencySymbol());
    }

    public function getIsOrderByFlight()
    {
        return ($this->id === 1);
    }

    public function setTour($tour)
    {
        $this->tour = $tour;
    }

    public function getTour()
    {
        return $this->tour;
    }

    public static function getArrayForDropdown($withDeleted = true)
    {
        $request = self::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->asArray();

        if ($withDeleted === false) {
            $request->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        return ArrayHelper::getColumn($request->all(), 'name');
    }

    /**
     * @param bool $withDeleted Default get all items
     * @return array
     */
    public static function getArrayForDropdownForPartner($withDeleted = true)
    {
        $request = self::find()
            ->select(['name', 'id'])
            ->where(['partner_id' => Yii::$app->user->id])
            ->indexBy('id')
            ->asArray();

        if ($withDeleted === false) {
            $request->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        return ArrayHelper::getColumn($request->all(), 'name');
    }

    /**
     * Gets query for [[TourHotels]].
     *
     * @return ActiveQuery
     */
    public function getPackageCountry()
    {
        return $this->hasMany(PackageCountry::class, ['package_id' => 'id'])->inverseOf('package');
    }

    public function calculatePriceWithFood(&$price)
    {
        $hasFoodPrice = 0;
        if (!empty(Yii::$app->request->get('food')) || !empty(Yii::$app->request->get('TourForm')['food'])) {
            $hasFoodPrice = 1;
        }

        if (empty(Yii::$app->request->get('TourForm')) && !empty(Yii::$app->basket))  {
            $items = ArrayHelper::getColumn(Yii::$app->basket->getFromAny(), 'data');

            if ($items && current($items)->has_food) {
                $hasFoodPrice = 1;
            }
        }

        if (
            !empty($this->orderPackage->order->orderItems)
            && !empty(current($this->orderPackage->order->orderItems)->model->food)
        ) {
            $hasFoodPrice = 1;
        }

        if (
            $hasFoodPrice
        ) {
            $price += $this->tour->food_price;
        }
    }

    public function calculatePriceWithVisa(&$price)
    {
        $hasVisaPrice = 0;
        if (!empty(Yii::$app->request->get('visa')) || !empty(Yii::$app->request->get('TourForm')['visa'])) {
            $hasVisaPrice = 1;
        }

        if (empty(Yii::$app->request->get('TourForm')) && !empty(Yii::$app->basket))  {
            $items = ArrayHelper::getColumn(Yii::$app->basket->getFromAny(), 'data');

            if ($items && !empty(current($items)->visa) && current($items)->visa) {
                $hasVisaPrice = 1;
            }
        }

        if (
            !empty($this->orderPackage->order->orderItems)
            && !empty(current($this->orderPackage->order->orderItems)->model->visa)
        ) {
            $hasVisaPrice = 1;
        }

        if ($hasVisaPrice) {
            $price += $this->tour->visa_price;
        }
    }

    private function calculatePriceWithSale(&$price)
    {
        $price = $price + $this->tour->price_percent;
    }
}
