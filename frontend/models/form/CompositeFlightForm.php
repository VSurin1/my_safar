<?php


namespace frontend\models\form;


use frontend\helpers\Time;
use Yii;
use yii\base\Model;
use yii\db\Exception;
use common\models\PlaceClass;
use common\models\PlaneFlightRoute;
use yii\base\InvalidConfigException;
use common\models\PlaneFlightRouteSet;

/**
 * Class CompositeFlightForm
 * @property-read integer[] $departureTimeRangeArray
 * @property-read integer[] $travelTimeRangeArray
 * @property-read integer $minTravelTimeInSecond
 * @property-read integer $maxTravelTimeInSecond
 */
class CompositeFlightForm extends Model
{
    public $numberOfPassengers = 1;
    public $flightClass;
    public $travelTimeRange;
    public $departureTimeRange;
    private $_minTravelTimeInSecond = null;
    private $_maxTravelTimeInSecond = null;


    public function rules()
    {
        return [
            [['travelTimeRange', 'departureTimeRange'], 'match', 'pattern' => '/^\d*;\d*$/'],
            [['numberOfPassengers'], 'required'],
            [['numberOfPassengers'], 'integer', 'min' => 1],
            [['flightClass'], 'exist', 'skipOnError' => true, 'targetClass' => PlaceClass::class, 'targetAttribute' => ['flightClass' => 'id']],
        ];
    }

    /**
     * @param $flightForms FlightForm[]
     * @return PlaneFlightRouteSet[]
     * @throws Exception
     * @throws InvalidConfigException
     */
    public function find($flightForms)
    {
        $data = [];

        foreach ($flightForms as $flightForm) {
            $temp = $flightForm->findIds($this->numberOfPassengers, $this->flightClass);
            if (count($temp) < 1) {
                return [];
            }
            $data[] = $temp;
        }

        /** @var $data integer[][][] */
        $data = $this->compilationOfSets(PlaneFlightRoute::loadModels($data));
        /** @var $data PlaneFlightRouteSet[] */

        $departureTimeRange = $this->departureTimeRangeArray;
        $travelTimeRange = $this->travelTimeRangeArray;

        $data = array_filter($data, function ($val) use ($flightForms, $departureTimeRange, $travelTimeRange) {
            /** @var $val PlaneFlightRouteSet */
            $valid = $val->count == count($flightForms);

            $travelTimeInSecond = 0;
            if ($valid) {
                $travelTimeInSecond = $val->travelTimeInSecond;

                if ($this->_minTravelTimeInSecond == null || $this->_minTravelTimeInSecond > $travelTimeInSecond) {
                    $this->_minTravelTimeInSecond = $travelTimeInSecond;
                }

                if ($this->_maxTravelTimeInSecond == null || $this->_maxTravelTimeInSecond < $travelTimeInSecond) {
                    $this->_maxTravelTimeInSecond = $travelTimeInSecond;
                }
            }

            if ($valid && $this->departureTimeRange) {
                $curr = Time::secondsFromTime(date('H:i:s', $val->planeFlightRoutes[0]->departureTimeAsTimestamp));
                $valid = $departureTimeRange[0] <= $curr && $departureTimeRange[1] >= $curr;
            }


            if ($valid && $this->travelTimeRange) {
                $valid = $travelTimeRange[0] <= $travelTimeInSecond && $travelTimeRange[1] >= $travelTimeInSecond;
            }

            return $valid;
        });

        return $data;
    }

    /**
     * @param $models PlaneFlightRoute[][]
     * @return PlaneFlightRouteSet[]
     * @throws InvalidConfigException
     */
    private function compilationOfSets($models)
    {
        /**
         * @var $sets PlaneFlightRouteSet[]
         */
        $sets = [];

        foreach ($models[0] as $planeFlightRoute) {
            $sets[] = PlaneFlightRouteSet::createFromModels($planeFlightRoute, $this->numberOfPassengers);
        }

        foreach ($models as $i => $planeFlightRoutes) {
            if ($i === 0) continue;
            foreach ($planeFlightRoutes as $planeFlightRoute) {
                foreach ($sets as &$set) {
                    $prevPlaneFlightRoute = $set->planeFlightRoutes[$i - 1];
                    if (
                        $planeFlightRoute->id != $set->getPlaneFlightRoute($i)->id &&
                        $planeFlightRoute->departureTimeAsTimestamp - $prevPlaneFlightRoute->arrivalTimeAsTimestamp > (Yii::$app->params['diffBFlights'] * 60)
                    ) {
                        if (!$set->exist($i)) {
                            $set->push($planeFlightRoute);
                        } else {
                            $sets[] = $set->copyWithReplaceLast($planeFlightRoute);
                        }
                    }
                }
            }
        }
        return $sets;
    }

    public function attributeLabels()
    {
        return [
            'travelTimeRange' => 'В пути',
            'departureTimeRange' => 'Вылет',
        ];
    }

    /**
     * @return integer[]
     */
    public function getDepartureTimeRangeArray()
    {
        return explode(';', $this->departureTimeRange);
    }

    /**
     * @return integer[]
     */
    public function getTravelTimeRangeArray()
    {
        return explode(';', $this->travelTimeRange);
    }

    /**
     * @return int
     */
    public function getMinTravelTimeInSecond()
    {
        return $this->_minTravelTimeInSecond;
    }

    /**
     * @return int
     */
    public function getMaxTravelTimeInSecond()
    {
        return $this->_maxTravelTimeInSecond;
    }


}