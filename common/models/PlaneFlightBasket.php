<?php


namespace common\models;


use yii\base\Model;
use yii\base\Exception;
use yii\base\InvalidConfigException;

/**
 * Class PlaneFlightBasket
 * @property-read integer $id
 * @property-read string $fromAirportTitle
 * @property-read string $toAirportTitle
 * @property-read integer $departureTimeAsTimestamp
 * @property-read integer $arrivalTimeAsTimestamp
 * @property-read float $price
 * @property-read integer $travelTimeInSecond
 * @property-read string $classTitle
 * @property-read integer $numberOfFreePlaces
 */
class PlaneFlightBasket extends Model
{
    /**
     * @var PlaneFlightPlace
     */
    private $_planeFlightPlaceModel = null;
    private $_data = [];

    public function rules()
    {
        return [
            ['id', 'validateFlight', 'skipOnEmpty' => false, 'skipOnError' => false]
        ];
    }

    public function validateFlight($attribute)
    {
        if (!$this->_planeFlightPlaceModel->planeFlight->isAvailable()) {
            $this->addError($attribute, 'Рейс ' . $this->fromAirportTitle . ' - ' . $this->toAirportTitle . ' более не доступен.');
        }
    }

    /**
     * @param $model PlaneFlightPlace
     * @return PlaneFlightBasket
     * @throws InvalidConfigException
     */
    public static function createFromPlaneFlightPlaceModel($model)
    {
        if (!($model instanceof PlaneFlightPlace)) {
            throw new InvalidConfigException('model param must be ' . PlaneFlightPlace::class);
        }
        $obj = new self();
        $obj->_planeFlightPlaceModel = $model;
        return $obj;
    }

    /**
     * @param $config array
     * @return PlaneFlightBasket
     */
    public static function createFromArray($config)
    {
        $obj = new self();
        $obj->_data = $config;
        return $obj;
    }

    /**
     * @return int
     */
    public function getId()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->id : $this->_data['id']);
    }

    /**
     * @return string
     */
    public function getFromAirportTitle()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->planeFlight->fromAirport->title : $this->_data['fromAirportTitle']);
    }

    /**
     * @return string
     */
    public function getToAirportTitle()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->planeFlight->toAirport->title : $this->_data['toAirportTitle']);
    }

    /**
     * @return int
     */
    public function getDepartureTimeAsTimestamp()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->planeFlight->departureTimeAsTimestamp : $this->_data['departureTimeAsTimestamp']);
    }

    /**
     * @return int
     */
    public function getArrivalTimeAsTimestamp()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->planeFlight->arrivalTimeAsTimestamp : $this->_data['arrivalTimeAsTimestamp']);
    }

    /**
     * @return float
     */
    public function getPrice()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->price : $this->_data['price']);
    }

    /**
     * @return int
     */
    public function getTravelTimeInSecond()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->planeFlight->travelTimeInSecond : $this->_data['travelTimeInSecond']);
    }

    /**
     * @return string
     */
    public function getClassTitle()
    {
        return ($this->_planeFlightPlaceModel ? $this->_planeFlightPlaceModel->placeClass->title : $this->_data['classTitle']);
    }

    /**
     * @return int
     * @throws Exception
     */
    public function getNumberOfFreePlaces()
    {
        if (!$this->_planeFlightPlaceModel) {
            throw new Exception('PlainFlightPlace model not available.');
        }
        return $this->_planeFlightPlaceModel->numberOfFreePlaces;
    }

}