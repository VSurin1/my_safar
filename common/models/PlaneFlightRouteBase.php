<?php


namespace common\models;


use PDO;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\db\Exception;
use yii\db\Query;

class PlaneFlightRouteBase extends Model
{
    private const ALIAS_TEMPLATE_PLANE_FLIGHT = 'plane_flight_';
    private const ALIAS_TEMPLATE_PLANE_FLIGHT_PLACE = 'plane_flight_place_';

    /**
     * @param $fromAirportId int
     * @param $toAirportId int
     * @param $date string 'd.m.Y'
     * @param $numberOfPassengers int
     * @param $flightClass int common\models\PlaceClass::id
     * @return integer[][] array of arrays with plane_flight_place.id
     * @throws Exception
     */
    public static function findIds($fromAirportId, $toAirportId, $date, $numberOfPassengers = 0, $flightClass = null)
    {
        $flights = array_merge(
            self::findIdsWithTransfer($fromAirportId, $toAirportId, $date, $numberOfPassengers, $flightClass, 0),
            self::findIdsWithTransfer($fromAirportId, $toAirportId, $date, $numberOfPassengers, $flightClass, 1),
        );
        if (count($flights) < 1) {
            $flights = array_merge(
                self::findIdsWithTransfer($fromAirportId, $toAirportId, $date, $numberOfPassengers, $flightClass, 2),
                self::findIdsWithTransfer($fromAirportId, $toAirportId, $date, $numberOfPassengers, $flightClass, 3),
            );
        }

        return $flights;
    }

    /**
     * @param $fromAirportId int
     * @param $toAirportId int
     * @param $date string 'd.m.Y'
     * @param $numberOfPassengers int
     * @param $flightClass int common\models\PlaceClass::id
     * @param $transferCount integer count plane flight transfer
     * @return integer[][] array of arrays with plane_flight_place.id
     * @throws Exception
     */
    private static function findIdsWithTransfer($fromAirportId, $toAirportId, $date, $numberOfPassengers, $flightClass, $transferCount)
    {
        $firstFlightAlias = self::ALIAS_TEMPLATE_PLANE_FLIGHT . 0;
        $lastFlightAlias = null;
        $prevFlightAlias = null;

        $query = self::getQuery($firstFlightAlias);
        $select = [];

        for ($i = 0; $i <= $transferCount; $i++) {

            $flightAlias = self::ALIAS_TEMPLATE_PLANE_FLIGHT . $i;
            $placeAlias = self::ALIAS_TEMPLATE_PLANE_FLIGHT_PLACE . $i;
            $lastFlightAlias = $flightAlias;


            $select[] = $placeAlias . '.id';

            // Join transfer
            if ($i > 0) {
                self::joinNextFlight($query, $prevFlightAlias, $flightAlias);
            }


            self::joinPlace($query, $flightAlias, $placeAlias, $numberOfPassengers);
            self::filterByPlaceClass($query, $placeAlias, $flightClass);
            $prevFlightAlias = $flightAlias;
        }

        $query->select($select);

        self::filterByFromToStatus($query, $firstFlightAlias, $lastFlightAlias, $fromAirportId, $toAirportId);
        self::filterByDate($query, $date, $firstFlightAlias);

        return $query->createCommand()->queryAll(PDO::FETCH_NUM);
    }

    /**
     * Join next flight
     * @param Query $query
     * @param $prevFlightAlias string
     * @param $flightAlias string
     */
    private static function joinNextFlight(Query $query, $prevFlightAlias, $flightAlias)
    {
        $statusActive = PlaneFlight::STATUS_ACTIVE;
        $minDiffBTransferFlight = Yii::$app->params['minDiffBTransferFlight'];
        $maxDiffBTransferFlight = Yii::$app->params['maxDiffBTransferFlight'];
        $sqlJoinNextFlight = <<<SQL
                    {$prevFlightAlias}.to_airport_id = {$flightAlias}.from_airport_id
                    AND
                    {$flightAlias}.status = {$statusActive}
                    AND
                    TIMESTAMPDIFF(MINUTE, ADDTIME({$prevFlightAlias}.date_time, {$prevFlightAlias}.duration), {$flightAlias}.date_time) BETWEEN {$minDiffBTransferFlight} AND {$maxDiffBTransferFlight}
                SQL;
        $query->join('LEFT JOIN', [$flightAlias => PlaneFlight::tableName()], $sqlJoinNextFlight);
    }

    /**
     * @param Query $query
     * @param $flightAlias string
     * @param $placeAlias string
     * @param $numberOfPassengers integer
     */
    private static function joinPlace(Query $query, $flightAlias, $placeAlias, $numberOfPassengers)
    {
        $orderFlightTable = OrderFlight::tableName();

        $sqlJoinPlace = <<<SQL
                {$flightAlias}.id = {$placeAlias}.plane_flight_id
                AND
                ({$placeAlias}.place_count - IFNULL((SELECT SUM(`place_count`) FROM {$orderFlightTable} WHERE `plane_flight_place_id` = {$placeAlias}.id), 0) >= {$numberOfPassengers}) 
            SQL;
        $query->join('CROSS JOIN', [$placeAlias => PlaneFlightPlace::tableName()], $sqlJoinPlace);
    }

    /**
     * @param $firstFlightAlias string
     * @return Query
     */
    private static function getQuery($firstFlightAlias)
    {
        return (new Query())->from([$firstFlightAlias => PlaneFlight::tableName()]);
    }

    /**
     * @param Query $query
     * @param $placeAlias string
     * @param $flightClass integer|null
     */
    private static function filterByPlaceClass(Query $query, $placeAlias, $flightClass)
    {
        if ($flightClass) {
            $query->andWhere($placeAlias . '.place_class_id=' . $flightClass);
        }
    }

    /**
     * @param Query $query
     * @param $date string d.m.Y
     * @param $firstFlightAlias string
     */
    private static function filterByDate(Query $query, $date, $firstFlightAlias)
    {
        $query->andWhere(['like', $firstFlightAlias . '.date_time', date("Y-m-d", strtotime($date))]);
    }

    /**
     * @param Query $query
     * @param $firstFlightAlias string
     * @param $lastFlightAlias string
     * @param $from integer
     * @param $to integer
     */
    private static function filterByFromToStatus(Query $query, $firstFlightAlias, $lastFlightAlias, $from, $to)
    {
        $query->andWhere([
            $firstFlightAlias . '.from_airport_id' => $from,
            $lastFlightAlias . '.to_airport_id' => $to,
            $firstFlightAlias . '.status' => PlaneFlight::STATUS_ACTIVE,
        ]);
    }

    /**
     * @param $data integer[][][]
     * @return PlaneFlightRoute[][]
     * @throws InvalidConfigException
     */
    public static function loadModels($data)
    {
        $models = PlaneFlightPlace::getModelsByIdsForBasket(self::extractIds($data));
        foreach ($data as &$variants) {
            foreach ($variants as &$variant) {
                foreach ($variant as &$planeFlightPlace) {
                    $planeFlightPlace = $models[$planeFlightPlace];
                }
                /* @var $variant PlaneFlightPlace[] */
                $variant = PlaneFlightRoute::createFromModels($variant);
            }
        }
        /* @var $data PlaneFlightRoute[][] */
        return $data;
    }

    /**
     * @param $routes
     * @return integer[]
     */
    private static function extractIds($routes)
    {
        $ids = [];
        foreach ($routes as $variants) {
            foreach ($variants as $variant) {
                array_push($ids, ...$variant);
            }
        }
        $ids = array_unique($ids, SORT_NUMERIC);
        return $ids;
    }
}