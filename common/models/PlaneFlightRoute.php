<?php


namespace common\models;


use yii\helpers\ArrayHelper;

/**
 * Class PlaneFlightRoute
 * @property-read  string $fromAirportTitle
 * @property-read  string $toAirportTitle
 * @property-read  integer $transferCount
 * @property-read  integer $departureTimeAsTimestamp
 * @property-read  integer $arrivalTimeAsTimestamp
 * @property-read  string $id
 * @property-read  array $ids
 * @property-read  float $price
 * @property-read  integer $travelTimeInSecond
 * @property-read  integer $fewerAvailablePlaces
 * @property-read  integer $titleFull
 * @property PlaneFlightBasket[] $planeFlightBasketModels
 */
class PlaneFlightRoute extends PlaneFlightRouteBase
{
    private $_id = null;
    private $_ids = null;

    /**
     * @var PlaneFlightBasket[]
     */
    private $_planeFlightBasketModels = [];

    public function rules()
    {
        return [
            ['planeFlightBasketModels', 'validateFlight', 'skipOnEmpty' => false, 'skipOnError' => false]
        ];
    }

    public function validateFlight($attribute)
    {
        foreach ($this->_planeFlightBasketModels as $model) {
            if (!$model->validate()) {
                foreach ($model->getErrorSummary(true) as $error) {
                    $this->addError($attribute, $error);
                }
            }
        }
    }

    /**
     * @param $models PlaneFlightPlace[]
     * @return PlaneFlightRoute
     * @throws \yii\base\InvalidConfigException
     */
    public static function createFromModels($models)
    {
        $obj = new self();
        foreach ($models as $model) {
            $obj->_planeFlightBasketModels[] = PlaneFlightBasket::createFromPlaneFlightPlaceModel($model);
        }
        return $obj;
    }

    /**
     * @param $config
     * @return PlaneFlightRoute
     */
    public static function createFromArray($config)
    {
        $obj = new self();
        foreach ($config as $planeFlightBasketConfig) {
            $obj->_planeFlightBasketModels[] = PlaneFlightBasket::createFromArray($planeFlightBasketConfig);
        }
        return $obj;
    }

    /**
     * @return integer
     */
    public function getTransferCount()
    {
        return (count($this->_planeFlightBasketModels) - 1);
    }

    /**
     * @return string
     */
    public function getFromAirportTitle()
    {
        return $this->_planeFlightBasketModels[0]->fromAirportTitle;
    }

    /**
     * @return string
     */
    public function getToAirportTitle()
    {
        return end($this->_planeFlightBasketModels)->toAirportTitle;
    }

    public function getDepartureTimeAsTimestamp()
    {
        return $this->_planeFlightBasketModels[0]->departureTimeAsTimestamp;
    }

    public function getArrivalTimeAsTimestamp()
    {
        return end($this->_planeFlightBasketModels)->arrivalTimeAsTimestamp;
    }

    /**
     * @return PlaneFlightBasket[]
     */
    public function getPlaneFlightBasketModels()
    {
        return $this->_planeFlightBasketModels;
    }

    /**
     * @return string
     */
    public function getId()
    {
        if ($this->_id === null) {
            $this->_id = implode('|', ArrayHelper::getColumn($this->_planeFlightBasketModels, 'id'));
        }
        return $this->_id;
    }

    /**
     * @return array
     */
    public function getIds()
    {
        if ($this->_ids === null) {
            $this->_ids = ArrayHelper::getColumn($this->_planeFlightBasketModels, 'id');
        }
        return $this->_ids;
    }

    /**
     * @return float
     */
    public function getPrice()
    {
        return array_sum(ArrayHelper::getColumn($this->_planeFlightBasketModels, 'price'));
    }

    /**
     * @return int
     */
    public function getTravelTimeInSecond()
    {
        return $this->arrivalTimeAsTimestamp - $this->departureTimeAsTimestamp;
    }

    /**
     * @return integer
     */
    public function getFewerAvailablePlaces()
    {
        return min(ArrayHelper::getColumn($this->_planeFlightBasketModels, 'numberOfFreePlaces'));
    }

    /**
     * @return string
     */
    public function getTitleFull()
    {
        $firstAirport = $this->planeFlightBasketModels[0]->fromAirportTitle;
        $toTitles = ArrayHelper::getColumn($this->planeFlightBasketModels, 'toAirportTitle');
        return $firstAirport . ' -> ' . implode(' -> ', $toTitles);
    }
}