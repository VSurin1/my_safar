<?php


namespace common\models;

use Yii;
use Exception;
use yii\helpers\ArrayHelper;
use common\Interfaces\BasketItemInterface;

/**
 * Class PlaneFlightRouteSet
 * @property-read PlaneFlightRoute[] $planeFlightRoutes
 * @property-read integer $count
 * @property-read integer $transferCount
 * @property-read integer $travelTimeInSecond
 * @property-read float $price
 */
class PlaneFlightRouteSet extends BasketItem implements BasketItemInterface
{
    const TEMPLATE = 'flight-set';

    /**
     * @var null|integer
     */
    public $numberOfPassengers = null;

    /**
     * @var PlaneFlightRoute[]
     */
    private $_planeFlightRouteModels = [];

    public function rules()
    {
        return [
            ['planeFlightRoutes', 'validateFlight', 'skipOnEmpty' => false, 'skipOnError' => false]
        ];
    }

    /**
     * @inheritDoc
     */
    public function getUid()
    {
        return 'flight:' . implode('-', ArrayHelper::getColumn($this->_planeFlightRouteModels, 'id'));
    }

    public function validateFlight($attribute)
    {
        foreach ($this->_planeFlightRouteModels as $model) {
            $fewerAvailablePlaces = $model->fewerAvailablePlaces;
            if ($fewerAvailablePlaces < $this->numberOfPassengers) {
                $this->addError($attribute, 'На маршруте ' . $model->fromAirportTitle . ' - ' . $model->toAirportTitle . ' недостаточно мест. (' . $fewerAvailablePlaces . ' доступно.)');
            }
            if (!$model->validate()) {
                foreach ($model->getErrorSummary(true) as $error) {
                    $this->addError($attribute, $error);
                }
            }
        }
    }

    /**
     * @param $planeFlightRoutes PlaneFlightRoute[]|PlaneFlightRoute
     * @param $numberOfPassengers integer
     * @return PlaneFlightRouteSet
     * @throws \yii\base\InvalidConfigException
     */
    public static function createFromModels($planeFlightRoutes, $numberOfPassengers)
    {
        $model = new self(['numberOfPassengers' => $numberOfPassengers]);
        $model->_planeFlightRouteModels = (is_array($planeFlightRoutes) ? $planeFlightRoutes : [$planeFlightRoutes]);
        return $model;
    }

    /**
     * @return PlaneFlightRoute[]
     */
    public function getPlaneFlightRoutes()
    {
        return $this->_planeFlightRouteModels;
    }

    /**
     * @param integer $pointNumber
     * @return PlaneFlightRoute
     */
    public function getPlaneFlightRoute($pointNumber)
    {
        return (isset($this->_planeFlightRouteModels[$pointNumber]) ? $this->_planeFlightRouteModels[$pointNumber] : null);
    }

    public function exist($pointNumber)
    {
        return isset($this->_planeFlightRouteModels[$pointNumber]);
    }

    /**
     * @param $planeFlightRoute
     */
    public function push($planeFlightRoute)
    {
        $this->_planeFlightRouteModels[] = $planeFlightRoute;
    }

    /**
     * Return new PlaneFlightRouteSet without last planeFlightRouteModel
     * @param $planeFlightRoute PlaneFlightRoute
     * @return PlaneFlightRouteSet
     * @throws \yii\base\InvalidConfigException
     */
    public function copyWithReplaceLast($planeFlightRoute)
    {
        $temp = $this->_planeFlightRouteModels;
        array_pop($temp);
        $temp[] = $planeFlightRoute;
        return self::createFromModels($temp, $this->numberOfPassengers);
    }

    public function getCount()
    {
        return count($this->_planeFlightRouteModels);
    }

    public function getPrice()
    {
        if ($this->numberOfPassengers === null) {
            throw new Exception(self::class . '::numberOfPassengers is required for count price');
        }
        return array_sum(ArrayHelper::getColumn($this->_planeFlightRouteModels, 'price')) * $this->numberOfPassengers;
    }

    /**
     * @return integer
     */
    public function getTransferCount()
    {
        return array_sum(ArrayHelper::getColumn($this->_planeFlightRouteModels, 'transferCount'));
    }

    /**
     * @return int
     */
    public function getTravelTimeInSecond()
    {
        return array_sum(ArrayHelper::getColumn($this->_planeFlightRouteModels, 'travelTimeInSecond'));
    }

    public function getPrepareDataForBasket()
    {
        return [
            'numberOfPassengers' => $this->numberOfPassengers,
            'data' => array_map(function ($planeFlightBasketModel) {
                return ArrayHelper::getColumn($planeFlightBasketModel, 'id');
            }, ArrayHelper::getColumn($this->_planeFlightRouteModels, 'planeFlightBasketModels')),
        ];
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForOrder()
    {
        return [
            'numberOfPassengers' => $this->numberOfPassengers,
            'data' => array_map(function ($planeFlightBasketModel) {
                return array_map(function (PlaneFlightBasket $planeFlightBasket) {
                    return ArrayHelper::toArray($planeFlightBasket, [
                        PlaneFlightBasket::class => [
                            'id',
                            'fromAirportTitle',
                            'toAirportTitle',
                            'departureTimeAsTimestamp',
                            'arrivalTimeAsTimestamp',
                            'price',
                            'travelTimeInSecond',
                            'classTitle',
                        ],
                    ]);

                }, $planeFlightBasketModel);
            }, ArrayHelper::getColumn($this->_planeFlightRouteModels, 'planeFlightBasketModels')),
        ];
    }

    /**
     * @inheritDoc
     * @throws \yii\base\InvalidConfigException
     */
    public static function loadFromBasket($config, $id)
    {
        $data = $config['data'];

        $models = PlaneFlightPlace::getModelsByIdsForBasket(array_merge(...$data));

        foreach ($data as &$planeFlightRoute) {
            foreach ($planeFlightRoute as &$placeId) {
                $placeId = $models[$placeId];
            }
            $planeFlightRoute = PlaneFlightRoute::createFromModels($planeFlightRoute);
        }

        $model = self::createFromModels($data, $config['numberOfPassengers']);
        $model->type = self::TYPE_BASKET;
        $model->_basketId = $id;
        return $model;
    }

    /**
     * @inheritDoc
     * @throws \yii\base\InvalidConfigException
     */
    public static function loadFromOrder($config, $id)
    {
        if (empty($config)) {
            unset($config);
        }
        
        $planeFlightRoute = [];
        if (!empty($config['data'])) {
            foreach ($config['data'] as $routeConfig) {
                $planeFlightRoute[] = PlaneFlightRoute::createFromArray($routeConfig);
            }
        }
        if (empty($config['numberOfPassengers'])) {
            $config['numberOfPassengers'] = 0;
        }
        $model = self::createFromModels($planeFlightRoute, (int)$config['numberOfPassengers']);

        $model->type = self::TYPE_ORDER;
        $model->_basketId = $id;
        return $model;
    }

    /**
     * @inheritDoc
     */
    public function book($orderId)
    {
        if (empty($this->_planeFlightRouteModels)) {
            return true;
        }

        $ids = array_merge(...ArrayHelper::getColumn($this->_planeFlightRouteModels, 'ids'));
        $data = [];
        foreach ($ids as $id) {
            $data[] = [
                'plane_flight_place_id' => $id,
                'place_count' => $this->numberOfPassengers,
                'order_id' => $orderId,
            ];
        }
        try {
            Yii::$app->db->createCommand()->batchInsert(OrderFlight::tableName(), ['plane_flight_place_id', 'place_count', 'order_id'], $data)->execute();
        } catch (yii\db\Exception $e) {
            if ($e->errorInfo[2] == 'not enough places') {
                Yii::$app->session->addFlash('error', ['title' => 'Ошибка', 'body' => 'Недостаточно мест на одном из рейсов.']);
                return false;
            }
            throw $e;
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function unbook($orderId)
    {
        return OrderFlight::deleteAll(['order_id' => $orderId]);
    }

    /**
     * @inheritDoc
     * @param $item self
     */
    public function merge($item)
    {
        $this->numberOfPassengers += $item->numberOfPassengers;
    }
}