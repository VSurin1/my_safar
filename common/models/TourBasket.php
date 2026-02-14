<?php


namespace common\models;


use common\Interfaces\BasketItemInterface;
use Exception;
use frontend\models\form\TourForm;
use common\models\City;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\NotSupportedException;
use yii\helpers\ArrayHelper;

/**
 * Class TourBasket
 *
 * @property-read string $id
 * @property-read string $title
 * @property-read integer $numberOfNights
 * @property-read integer $typesRoom
 * @property-read integer $transferType
 * @property-read string $fromCountry
 * @property-read string $toCountry
 * @property-read string $sourcePrice
 * @property-read string $startDate
 * @property-read string $startDateAsTimestamp
 * @property-read string $sourcePriceWithoutDiscount
 * @property integer $number_of_adults
 * @property integer $number_of_children
 * @property integer $number_of_baby
 * @property integer $from_city
 * @property integer $to_city
 * @property integer $has_food
 * @property integer $has_visa
 * @property Tour $modelTour
 * @property int $tour_visa_id
 * @property int $tour_food_id
 *
 *
 * @property-read HotelBasket[] $hotels
 * @property-read TransferRoute[] $transfers
 * @property-read PlaneFlightRouteSet $flights
 * @property-read array|Tour|null $tourModel
 * @property-read array|Tour|null $tours
 */
class TourBasket extends BasketItem implements BasketItemInterface
{
    const TEMPLATE = 'tour';

    public $quantity = 1;

    public $package;

    public $has_guide;

    public $type_tour;

    public $number_of_adults;

    public $number_of_children;

    public $number_of_baby;

    public $types_room;

    public $start_date;

    public $start_time;

    public $number_of_nights;

    public $transfer_type;

    public $from_city;

    public $to_city;

    public $modelTour;

    public $has_food;

    public $has_visa;

    public $tour_visa_id;

    public $tour_food_id;

    /**
     * @var Tour
     */
    private $_tourModel = null;
    private $tours = [];
    private $_discount = false;

    public $hotelBasketModels = [];
    private $_transferRouteModels = [];
    private $_planeFlightRouteSetModel = null;

    private $_data = [];

    /**
     * @param $models Tour[]
     * @return self[]
     * @throws InvalidConfigException
     */
    public static function createFromModels($models)
    {
        $objects = [];
        foreach ($models as $model) {
            $obj = new self();

            $obj->_tourModel = $model;
            $obj->tours[] = $model;
            $obj->hotelBasketModels = HotelBasket::createFromTourHotelModels($model->tourCore->tourHotels);

            $objects[] = $obj;
        }
        return $objects;
    }

    /**
     * @param $models Tour[]
     * @return self[]
     * @throws InvalidConfigException
     */
    public static function createFromModelsWithKey($models)
    {
        $objects = [];
        foreach ($models as $model) {
            $obj = new self();

            $obj->_tourModel = $model;
            $obj->tours[] = $model;
            $obj->hotelBasketModels = HotelBasket::createFromTourHotelModels($model->tourCore->tourHotels);

            $objects[$model->id] = $obj;
        }
        return $objects;
    }

    /**
     * @inheritDoc
     */
    public function getUid()
    {
        return 'tour: ' . $this->id;
    }

    /**
     * @inheritDoc
     */
    public function getPrice()
    {
        return $this->sourcePrice * $this->quantity;
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForBasket()
    {
        $tourFormModel = new TourForm();
        $tourFormModel->load(Yii::$app->request->get());

        $typesRoom = $this->types_room;
        if ($typesRoom === null) {
            $typesRoom = $tourFormModel->types_room;
        }

        $tourVisaId = $this->tour_visa_id;
        if ($tourVisaId === null) {
            $visaRaw = $tourFormModel->visa ?? null;
            $tourVisaId = is_array($visaRaw) ? ($visaRaw[0] ?? null) : $visaRaw;
        }
        $tourVisaId = (int)($tourVisaId ?? 1);
        if ($tourVisaId <= 0) {
            $tourVisaId = 1;
        }

        $tourFoodId = $this->tour_food_id;
        if ($tourFoodId === null) {
            $foodRaw = $tourFormModel->food ?? null;
            $tourFoodId = is_array($foodRaw) ? ($foodRaw[0] ?? null) : $foodRaw;
        }
        $tourFoodId = (int)($tourFoodId ?? 1);
        if ($tourFoodId <= 0) {
            $tourFoodId = 1;
        }

        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'has_guide' => $tourFormModel->has_guide,
            'type_tour' => $tourFormModel->type_tour,
            'number_of_adults' => $tourFormModel->number_of_adults,
            'number_of_children' => $tourFormModel->number_of_children,
            'number_of_baby' => $tourFormModel->number_of_baby,
            'types_room' => $typesRoom,
            'start_date'    => $tourFormModel->start_date,
            'start_time'    => $tourFormModel->start_time,
            'number_of_nights'    => $tourFormModel->number_of_nights,
            'from_city'    => $tourFormModel->from_city,
            'to_city'    => $tourFormModel->to_city,
            'has_food'    => $tourFormModel->has_food[0] ?? 0,
            'has_visa'    => $tourFormModel->has_visa[0] ?? 0,
            'tour_visa_id'    => $tourVisaId,
            'tour_food_id'    => $tourFoodId,
        ];
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForOrder()
    {
        $discount = $this->getDiscount();
        $arr = [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'price' => $this->sourcePrice,
            'startDate' => $this->startDate,
            'title' => $this->title,
            'number_of_nights' => $this->numberOfNights,
            'transfer_type' => $this->transferType,
            'types_room' => $this->typesRoom,
            'transfers' => ArrayHelper::getColumn($this->transfers, 'prepareDataForOrder'),
            'flights' => '', //$this->flights->prepareDataForOrder,
            'fromCountry' => $this->fromCountry,
            'toCountry' => $this->toCountry,
            'price-without-discount' => $this->sourcePriceWithoutDiscount,
            'has_guide' => $this->has_guide,
            'type_tour' => $this->type_tour,
            'tours' => $this->tours,
            'number_of_adults' => $this->number_of_adults,
            'number_of_children' => $this->number_of_children,
            'number_of_baby' => $this->number_of_baby,
            'from_city' => $this->from_city,
            'to_city' => $this->to_city,
            'has_food' => $this->has_food,
            'has_visa' => $this->has_visa,
            'modelTour' => $this->modelTour,
            'tour_visa_id' => $this->tour_visa_id,
            'tour_food_id' => $this->tour_food_id,
        ];

        if ($discount) {
            $arr['discount'] = ($discount->type == Discount::TYPE_PERCENTAGE ? $discount->discount_percent . '%' : $discount->discount_percent . ' USD');
        }

        return $arr;
    }

    /**
     * @inheritDoc
     */
    public static function loadFromBasket($config, $id)
    {
        $obj = new self();
        $model = Tour::findOne(['id' => $config['id']]);
        $startDate = date('d.m.Y', strtotime($model->start_date));
        $startTime = date('H:i', strtotime($model->start_time));
        $obj->_tourModel = $model;
        $obj->tours = $model;
        $obj->quantity = $config['quantity'];
        $obj->package = $config['package'] ?? null;
        $obj->number_of_adults = $config['number_of_adults'];
        $obj->number_of_children = $config['number_of_children'];
        $obj->number_of_baby = $config['number_of_baby'];
        $obj->has_guide = $config['has_guide'];
        $obj->type_tour = $config['type_tour'];
        $obj->types_room = $config['types_room'];
        $obj->start_date = $startDate;
        $obj->start_time = $startTime;
        $obj->number_of_nights = $config['number_of_nights'];
        $obj->from_city = $config['from_city'];
        $obj->to_city = $config['to_city'];
        $obj->has_food = $config['has_food'];
        $obj->has_visa = $config['has_visa'];
        $obj->transfer_type = $config['transfer_type'] ?? null;
        $obj->hotelBasketModels = HotelBasket::createFromTourHotelModels($model->tourCore->tourHotels);
        $obj->tour_visa_id = $config['tour_visa_id'];
        $obj->tour_food_id = $config['tour_food_id'];

        $obj->type = self::TYPE_BASKET;
        $obj->_basketId = $id;
        return $obj;
    }

    /**
     * @inheritDoc
     */
    public static function loadFromOrder($config, $id)
    {
        $model = new self();
        $model->quantity = $config['quantity'];
        $model->has_guide = $config['has_guide'];
        $model->type_tour = $config['type_tour'];
        $model->tours = $config['tours'];
        $model->modelTour = Tour::findOne(['id' => $config['id']]);
        $model->number_of_adults = $config['number_of_adults'];
        $model->number_of_children = $config['number_of_children'];
        $model->number_of_baby = $config['number_of_baby'];
        $model->from_city = $config['from_city'];
        $model->to_city = $config['to_city'];
        $model->has_food = $config['has_food'];
        $model->has_visa = $config['has_visa'];
        $model->_basketId = $id;
        $model->type = self::TYPE_ORDER;
        $model->tour_visa_id = $config['tour_visa_id'];
        $model->tour_food_id = $config['tour_food_id'];

        foreach ($config['transfers'] as $transfer) {
            $model->_transferRouteModels[] = TransferRoute::loadFromOrder($transfer, $id);
        }
        $model->_planeFlightRouteSetModel = PlaneFlightRouteSet::loadFromOrder($config['flights'], $id);
        unset($config['flights'], $config['hotels'], $config['transfers']);

        $model->_data = $config;
        return $model;
    }

    /**
     * @inheritDoc
     */
    public function book($orderId)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($this->hotels as $hotel) {
                if (!$hotel->book($orderId)) {
                    throw new Exception('not enough places');
                }
            }

            foreach ($this->transfers as $transfer) {
                if (!$transfer->book($orderId)) {
                    throw new Exception('not enough places');
                }
            }

            if (!$this->flights->book($orderId)) {
                throw new Exception('not enough places');
            }

            $transaction->commit();
            return true;

        } catch (Exception $e) {
            $transaction->rollBack();
            if ($e->getMessage() == 'not enough places') {
                return false;
            }
            throw $e;
        }
    }

    /**
     * @inheritDoc
     */
    public function unbook($orderId)
    {
        throw new NotSupportedException('TODO');
    }

    /**
     * @inheritDoc
     * @param $item self
     */
    public function merge($item)
    {
        $this->quantity += $item->quantity;
    }

    /**
     * @return string
     */
    public function getId()
    {
        return ($this->_tourModel ? $this->_tourModel->id : $this->_data['id']);
    }

    /**
     * @return string
     */
    public function getSourcePrice()
    {
        $discount = $this->getDiscount();
        if (!$discount) {
            return $this->sourcePriceWithoutDiscount;
        } else {
            return $this->getSourcePriceWithDiscount($discount);
        }
    }

    public function getSourcePriceWithoutDiscount()
    {
        return ($this->_tourModel ? $this->_tourModel->price : $this->_data['price-without-discount']);
    }

    /**
     * @return string
     */
    public function getStartDate()
    {
        return ($this->_tourModel ? $this->_tourModel->startDate : $this->_data['startDate']);
    }

    /**
     * @return string
     */
    public function getFromCountry()
    {
        return ($this->_tourModel ? $this->_tourModel->tourCore->from_country_id : $this->_data['fromCountry']);
    }

    /**
     * @return string
     */
    public function getToCountry()
    {
        return ($this->_tourModel ? $this->_tourModel->tourCore->country_id : $this->_data['toCountry']);
    }

    /**
     * @return string
     */
    public function getStartDateAsTimestamp()
    {
        return strtotime($this->startDate);
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return ($this->_tourModel ? $this->_tourModel->tourCore->title : $this->_data['title']);
    }

    /**
     * @return string
     */
    public function getNumberOfNights()
    {
        return ($this->_tourModel ? $this->_tourModel->tourCore->number_of_nights : $this->_data['number_of_nights']);
    }

    /**
     * @return string
     */
    public function getTypesRoom()
    {
        return ($this->_tourModel ? $this->types_room : $this->_data['types_room']);
    }

    /**
     * @return string
     */
    public function getTransferType()
    {
        return ($this->_tourModel ? $this->transfer_type : $this->_data['transfer_type']);
    }

    /**
     * @return array|Tour|null
     */
    public function getTourModel()
    {
        return ($this->_tourModel ? $this->_tourModel : $this->_data);
    }

    /**
     * @return HotelBasket[]
     */
    public function getHotels()
    {
        return $this->_hotelBasketModels;
    }

    /**
     * @return TransferRoute[]
     */
    public function getTransfers()
    {
        return $this->_transferRouteModels;
    }

    /**
     * @return PlaneFlightRouteSet
     */
    public function getFlights()
    {
        return $this->_planeFlightRouteSetModel;
    }

    public function getDiscount()
    {
        if ($this->_discount === false) {
            $this->_discount = Discount::getDiscountForBasketModel($this);
        }
        return $this->_discount;
    }

    public function getSourcePriceWithDiscount($discount)
    {
        if ($discount->type == Discount::TYPE_FIXED) {
            return ($this->sourcePriceWithoutDiscount - $discount->discount_sum);
        } else {
            return ($this->sourcePriceWithoutDiscount - ($this->sourcePriceWithoutDiscount / 100 * $discount->discount_percent));
        }
    }

    public function getView()
    {
        return '_site_item';
    }

    public function getTours()
    {
        return $this->tours;
    }

    public function getTourCore()
    {
        return TourCore::findOne($this->tours['tour_core_id']);
    }

    public function getToCityName()
    {
        return City::findOne($this->to_city);
    }
}
