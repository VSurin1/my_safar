<?php


namespace common\models;


use common\Interfaces\BasketItemInterface;
use common\models\Source;
use Exception;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\NotSupportedException;

/**
 * Class TourBasket
 *
 * @property-read string $id
 * @property-read string $title
 * @property-read string $fromCountry
 * @property-read string $toCountry
 * @property-read string $sourcePrice
 * @property-read string $startDate
 * @property-read string $startDateAsTimestamp
 * @property-read string $sourcePriceWithoutDiscount
 */
class SletatTourBasket extends BasketItem implements BasketItemInterface
{
    const TEMPLATE = 'sletat';

    public $quantity = 1;

    /**
     * @var Tour
     */
    private $_tourModel = null;
    private $_originalModel = null;
    private $_discount = false;

    private $_data = [];

    /**
     * @param $models [][]
     * @return self[]
     * @throws InvalidConfigException
     */
    public static function createFromModels($models, $ticketsIncludedOnly = false)
    {
        $sources = Source::getAll();
        $objects = [];
        foreach ($models as $model) {

            if ($ticketsIncludedOnly == true && $model['TicketsIncluded'] == 0) {
                continue;
            }

            $model = self::getModelWithFullPrices($model);

            $obj = new self();
            $obj->_tourModel = self::getOrderSletatModel($model, $sources);
            $obj->_originalModel = $model;

            $objects[] = $obj;
        }
        return $objects;
    }

    public static function getOrderSletatModel($model, $sources = null)
    {
        $tourModel = new OrderSletat();
        $tourModel->hotel_id = $model['HotelId'];
        $tourModel->tickets_included = $model['TicketsIncluded'] == 'Included' ? 1 : 0;
        $tourModel->check_in_date = $model['CheckInDate'];
        $tourModel->tour_name = $model['TourName'];
        $tourModel->hotel_name = $model['HotelName'];
        $tourModel->original_town_name = $model['OriginalTownName'];
        $tourModel->original_star_name = $model['OriginalStarName'];
        $tourModel->nights = $model['Nights'];
        $tourModel->original_meal_name = $model['OriginalMealName'];
        $tourModel->adults = $model['Adults'];
        $tourModel->offer_id = $model['OfferId'];
        $tourModel->tour_url = $model['TourUrl'];
        $tourModel->kids = $model['Kids'];
        $tourModel->price = $model['Price'];
        $tourModel->raw_price = $model['RawPrice'];
        $tourModel->source_id = $model['SourceId'];
        $tourModel->source_name = $model['SourceName'];
        $tourModel->hotel_image_url = array_key_exists('HotelTitleImageUrl', $model) ? $model['HotelTitleImageUrl'] : '';
        return $tourModel;
    }

    public static function getPriceWithComission($model, $sources = null)
    {
        $price = $model['RawPrice'];
        if ($sources == null) {
            $sources = Source::getAll();
        }

        if ($model['SourceId'] && array_key_exists($model['SourceId'], $sources)) {
            $comission = $sources[$model['SourceId']];
            $price += $price * $comission / 100;
        }
        return $price;
    }

    private static function getModelWithFullPrices($model, $sources = null)
    {
        if (!array_key_exists('RawPrice', $model)) {
            $model['RawPrice'] = $model['Price'];
        }

        $model['Price'] = self::getPriceWithComission($model, $sources);

        if ($model['PriceType'] == 1) {
            $touristCount = $model['Adults'] + $model['Kids'];

            $model['RawPrice'] = $model['RawPrice'] * $touristCount;
            $model['Price'] = $model['Price'] * $touristCount;
        }

        return $model;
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
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'data' => $this->_originalModel
        ];
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForOrder()
    {
        $arr = [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'price-without-discount' => $this->sourcePriceWithoutDiscount,
        ];


        return $arr;
    }

    /**
     * @inheritDoc
     */
    public static function loadFromBasket($config, $id)
    {
        $model = $config['data'];

        if (!array_key_exists('RawPrice', $model)) {
            $model['RawPrice'] = $model['Price'];
        }

        $model['Price'] = self::getPriceWithComission($model);
        $obj = new self();
        $obj->_tourModel = self::getOrderSletatModel($model);
        $obj->_originalModel = $model;
        $obj->quantity = $config['quantity'];
        $obj->type = self::TYPE_BASKET;
        $obj->_basketId = $id;
        return $obj;
    }

    /**
     * @inheritDoc
     */
    public static function loadFromOrder($config, $id)
    {
        $orderItem = OrderSletat::findOne($config['id']);

        if (!$orderItem) {
            return false;
        }

        $model = new self();
        $model->quantity = $config['quantity'];
        $model->_basketId = $id;
        $model->type = self::TYPE_ORDER;

        $model->_tourModel = $orderItem;

        $model->_data = $config;
        return $model;
    }

    /**
     * @inheritDoc
     */
    public function book($orderId)
    {
        try {
            $this->_tourModel->order_id = $orderId;
            return $this->_tourModel->save(false);

        } catch (Exception $e) {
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
        return ($this->_tourModel ? ($this->_tourModel->id ? $this->_tourModel->id : $this->_tourModel->offer_id) : $this->_data['id']);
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
        return ($this->_originalModel ? $this->_originalModel['Price'] : $this->_data['price-without-discount']);
    }

    /**
     * @return string
     */
    public function getStartDate()
    {
        return ($this->_tourModel ? $this->_tourModel->check_in_date : $this->_data['startDate']);
    }

    /**
     * @return string
     */
    public function getStartDateAsTimestamp()
    {
        return strtotime($this->startDate);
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

    public function getTourModel()
    {
        return $this->_tourModel;
    }

    public function getView()
    {
        return '_sletat_item';
    }
}