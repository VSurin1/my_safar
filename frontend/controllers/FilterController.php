<?php

namespace frontend\controllers;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\City;
use common\models\CityType;
use common\models\Country;
use common\models\CountryType;
use common\models\RoomTypePlacement;
use common\models\TourCore;
use common\models\transfer\TransferRoute;
use common\models\transfer\Transfer;
use common\models\visa\VisaCountry;
use frontend\models\form\TourForm;
use Yii;
use yii\base\BaseObject;
use yii\data\ArrayDataProvider;
use yii\db\Query;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\helpers\Json;
use yii\web\Response;


class FilterController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add' => ['post'],
                    'delete' => ['post'],
                    'get-new-admin-message' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Фільтр по турах
     * @return Response
     */
    public function actionTourCoreForm()
    {
        $this->layout = false;
        $isFlight = Yii::$app->request->post('is_flight');
        $fromCitySearch = Yii::$app->request->post('from_city_search');
        $fromCityId = Yii::$app->request->post('from_city_id');
        $tourNameSearch = Yii::$app->request->post('form_tour_id_search');

        $formTourId = Yii::$app->request->post('form_tour_id');
        $tours = $this->getTours($fromCityId, Yii::$app->request->post(), $tourNameSearch);

        $from_cities = $this->getSearchCities($fromCitySearch);
        $days = [];
        $placementIds = [];
        $firstAvailableParamsWithTour = [];
        if (!empty($formTourId)) {
            $days = $this->getDays($fromCityId, $formTourId, $isFlight);
            $placementIds = $this->getTourPlacementIds($formTourId, $tours);
            $firstAvailableParamsWithTour = $this->getAvailableParamsWithTour($formTourId, $fromCityId);
        }

        return $this->asJson([
            'from_cities' => $from_cities,
            'tours' => $tours,
            'days' => $days,
            'placementIds' => $placementIds,
            'firstAvailableParamsWithTour' => $firstAvailableParamsWithTour
        ]);
    }

    /**
     * Фільтр по екскурсіях
     */
    public function actionExcursionCoreForm()
    {
        $this->layout = false;
        $city = Yii::$app->request->post('city');

        $cities = $this->getSearchCities($city);

        return $this->asJson([
            'cities' => $cities,
        ]);
    }

    /**
     * Фільтр по готелей
     * @return Response
     */
    public function actionHotelForm()
    {
        $this->layout = false;
        $city = Yii::$app->request->post('city');

        $cities = $this->getSearchCities($city);

        return $this->asJson([
            'cities' => $cities,
        ]);
    }

    /**
     * Фільтер по візах
     * @return Response
     */
    public function actionVisaCoreForm()
    {
        $this->layout = false;
        $country = Yii::$app->request->post('country');
        $country_id = Yii::$app->request->post('country_id');

        $countries = $this->getSearchVisaCounties($country, false);
        $types = $this->getSearchVisaTypes($country_id, false);

        return $this->asJson([
            'countries' => $countries,
            'types' => $types,
        ]);
    }

    /**
     * Фльтер по трансферах
     * @return Response
     */
    public function actionTransferForm()
    {
        $this->layout = false;

        $fromCities = $this->getTransferRouteCitiesHtml();
//        $fromCities = $this->getTransferCitiesHtml(CityType::TYPE_TRANSFER_FROM);
//        $toCities = $this->getTransferCitiesHtml(CityType::TYPE_TRANSFER_TO);

        $fromCityId = Yii::$app->request->post('from_city_id');

        $routes = $this->getTransferRoutes($fromCityId, Yii::$app->request->post());

        $routeID = Yii::$app->request->post('route');
        $transfers = $this->getTransfers($routeID, Yii::$app->request->post());

        return $this->asJson([
            'fromCities' => $fromCities,
            'routes' => $routes,
            'transfers' => $transfers
        ]);
    }

    /**
     * Фльтер по Турах на сторінці перегляду турів
     * @return Response
     */
    public function actionTourViewForm()
    {
        $this->layout = false;
        $is_flight = Yii::$app->request->post('is_flight');
        $fromCitySearch = Yii::$app->request->post('from_city_search');
        $fromCityId = Yii::$app->request->post('from_city_id');
        $tourNameSearch = Yii::$app->request->post('form_tour_id_search');

        $from_cities = $this->getSearchCities($fromCitySearch);
        $to_cities = $this->getToCities($fromCityId, $is_flight);
        $tours = $this->getTours($fromCityId, Yii::$app->request->post(), $tourNameSearch);

        return $this->asJson([
            'from_cities' => $from_cities,
            'to_cities' => $to_cities,
            'tours' => $tours,
        ]);
    }


    /**
     * Список країн
     * @param null $q
     * @return array
     */
    public function getTransferCountries($q = null)
    {
        $query = (new Query());
        $query->select('transfer_country.*');
        $query->from('transfer_country');

        if ($q) {
            $query->where(['like', 'transfer_country.title', $q]);
        }

        $countries = $query->all();

        return $countries;
    }

    public function getTransferCitiesHtml($type)
    {
        $query = (new Query());
        $query->select('city.*, city.id as city_id');
        $query->from('city');
        $query->leftJoin('city_type', 'city_type.city_id = city.id');

        if ($type == CityType::TYPE_TRANSFER_FROM) {
            $query->where(['city_type.type' => CityType::TYPE_TRANSFER_FROM]);
            $cities = $query->all();
            $html = $this->render('transfer_cities', ['cities' => $cities]);
        } elseif ($type == CityType::TYPE_TRANSFER_TO) {
            $query->where(['city_type.type' => CityType::TYPE_TRANSFER_TO]);
            $cities = $query->all();
            $html = $this->render('transfer_to_cities', ['cities' => $cities]);
        }

        return $html;
    }

    public function getTransferRouteCitiesHtml()
    {
        $query = (new Query());
        $query->select('city.*, city.id as city_id');
        $query->from('city');
        $query->innerJoin('transfer_route_city', 'transfer_route_city.city_id = city.id');
        $query->groupBy('city.id');
        $cities = $query->all();
        $html = $this->render('transfer_cities', ['cities' => $cities]);

        return $html;
    }

    /**
     * Пошук Міст
     * @param null $q
     * @return array
     */
    public function getSearchCities($q = null)
    {
        $query = (new Query());
        $query->select('tour_core_city.*, city.title');
        $query->from('tour_core_city');
        $query->leftJoin('city', 'city.id = tour_core_city.city_id');

        if ($q) {
            $query->where(['like', 'city.title', $q]);
        }

        $query->groupBy('city_id');

        $result = $query->all();
        return TranslateChatGtpBehavior::translateArray(
            $result,
            (new City()),
            'city_id',
            ['title'],
        );

        return $cities;
    }

    /**
     * Відображення to
     * @param $from_id
     * @return array
     */
    public function getToCities($from_id, $is_flight)
    {
        if ($from_id) {

            $ids = (new Query())
                ->select('tour_core_city.tour_core_id')
                ->from('tour_core_city')
                ->where(['city_id' => $from_id])
                ->andWhere(['type' => 1])
                ->column();

            $query = (new Query())
                ->select('city.*, city.id as city_id')
                ->from('tour_core')
                ->leftJoin('tour_core_city', 'tour_core_city.tour_core_id = tour_core.id')
                ->leftJoin('city', 'city.id = tour_core_city.city_id')
                ->where(['in', 'tour_core_city.tour_core_id', $ids])
                ->andWhere(['type' => 2])
                ->groupBy('tour_core_city.city_id');


        } else {
            $query = (new Query())
                ->select('tour_core_city.*, city.title')
                ->from('tour_core_city')
                ->leftJoin('city', 'city.id = tour_core_city.city_id')
                ->leftJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id')
                ->where(['tour_core.is_flight' => $is_flight])
                ->andWhere(['!=', 'tour_core_city.type', 1])
                ->groupBy('city_id');
        }
        $cities = $query->all();

        return $cities;
    }

    /**
     * Отримання кількості днів
     * @param $from_id
     * @param $form_tour_id
     * @param $isFlight
     * @return array
     */
    public function getDays($from_id, $form_tour_id, $isFlight)
    {
        $query = (new Query());
        $query->select('tour_core.id, tour_core.number_of_nights as days, tour_core.is_flight');
        $query->from('tour_core_city');
        $query->leftJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id');
        $query->leftJoin('tour', 'tour.tour_core_id = tour_core.id');

        if ($from_id && $form_tour_id) {
            $query->where(['and', ['tour_core_city.city_id' => $from_id]]);
            $query->andWhere(['and', ['=', 'tour_core.id', $form_tour_id]]);
        } else {
            if ($from_id) {
                $query->where(['and',
                    ['tour_core_city.city_id' => $from_id],
                ]);
            }

            if ($form_tour_id) {
                $query->andWhere(['and', ['=', 'tour_core.id', $form_tour_id]]);
            }
        }

        $query->andWhere(['tour_core.is_flight' => $isFlight]);
        $query->andWhere(['>=', 'tour.start_date', date('Y-m-d')]);

        $results = $query->all();

        return $results;
    }

    /**
     * Отримання id для розміщення з туру
     *
     * @param $tourId
     * @param $tours
     * @return array
     */
    public function getTourPlacementIds($tourId, $tours)
    {
        if ($tourId === 'all-tours') {
            return (new Query())
                ->select('id')
                ->from('room_type_placement')
                ->column();
        }

        $isTourIsset = array_filter($tours, function($item) use ($tourId) {
            return $item['id'] == $tourId;
        });

        if (empty($isTourIsset)) {
            return [];
        }

        $results = (new Query())
            ->select('tour_core_type_rooms.room_id')
            ->from('room_type_placement')
            ->innerJoin('tour_core_type_rooms', 'tour_core_type_rooms.room_id = room_type_placement.id')
            ->where(['tour_core_type_rooms.tour_id' => $tourId])
            ->column();

        return RoomTypePlacement::normalizeIds($results);
    }

    /**
     * Получаем первые доступные значения размещения, визы и питания для тура.
     *
     * @param $tourId
     * @return array
     */
    public function getAvailableParamsWithTour($tourId, $cityID)
    {
        if ($tourId !== 'all-tours') {
            $availableParams = (new Query())
                ->select([
                    'tour_core_type_rooms.room_id',
                    'tour_food.food_id as food',
                    'tour_visa.visa_id as visa'
                ])
                ->from('tour_core_type_rooms')
                ->leftJoin('tour', 'tour_core_type_rooms.tour_id = tour.tour_core_id')
                ->leftJoin('tour_food', 'tour_food.tour_id = tour.id')
                ->leftJoin('tour_visa', 'tour_visa.tour_id = tour.id')
                ->where(['tour_core_type_rooms.tour_id' => $tourId])
                ->andWhere(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
                ->andWhere(['>=', new \yii\db\Expression("CONCAT(tour.start_date, ' ', tour.start_time)"), new \yii\db\Expression("DATE_ADD(NOW(), INTERVAL 8 HOUR)")])
                ->limit(1)
                ->one();

            $placementIds = RoomTypePlacement::normalizeIds([(int)($availableParams['room_id'] ?? 0)]);
            $placementId = $placementIds ? (int)$placementIds[0] : (int)($availableParams['room_id'] ?? 0);

            return [
                'placement' => $placementId,
                'food' => $availableParams['food'],
                'visa' => $availableParams['visa']
            ];
        } else {
            if ($cityID !== '0') {
                $availableParamsWithAllTours = (new \yii\db\Query())
                    ->select([
                        'tour_food.food_id as food',
                        'tour_visa.visa_id as visa',
                        'tour_core_type_rooms.room_id'
                    ])
                    ->from('tour')
                    ->leftJoin('tour_food', 'tour_food.tour_id = tour.id')
                    ->leftJoin('tour_visa', 'tour_visa.tour_id = tour.id')
                    ->leftJoin('tour_core_type_rooms', 'tour.tour_core_id = tour_core_type_rooms.tour_id')
                    ->leftJoin('tour_core_city', 'tour.tour_core_id = tour_core_city.tour_core_id')
                    ->where(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
                    ->andWhere(['>=', new \yii\db\Expression("CONCAT(tour.start_date, ' ', tour.start_time)"), new \yii\db\Expression("DATE_ADD(NOW(), INTERVAL 8 HOUR)")])
                    ->andWhere(['tour_core_city.city_id' => $cityID])
                    ->andWhere(['tour_core_city.type' => 1])
                    ->orderBy('tour.start_date ASC')
                    ->limit(1)
                    ->one();
            } else {
                $availableParamsWithAllTours = (new \yii\db\Query())
                    ->select([
                        'tour_food.food_id as food',
                        'tour_visa.visa_id as visa',
                        'tour_core_type_rooms.room_id'
                    ])
                    ->from('tour')
                    ->leftJoin('tour_food', 'tour_food.tour_id = tour.id')
                    ->leftJoin('tour_visa', 'tour_visa.tour_id = tour.id')
                    ->leftJoin('tour_core_type_rooms', 'tour.tour_core_id = tour_core_type_rooms.tour_id')
                    ->leftJoin('tour_core', 'tour.tour_core_id = tour_core.id')
                    ->where(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
                    ->andWhere(['is', 'tour_core.is_deleted', new \yii\db\Expression('null')])
                    ->andWhere(['tour_core.is_flight' => 0])
                    ->andWhere(['>=', new \yii\db\Expression("CONCAT(tour.start_date, ' ', tour.start_time)"), new \yii\db\Expression("DATE_ADD(NOW(), INTERVAL 8 HOUR)")])
                    ->orderBy('tour.start_date ASC')
                    ->limit(1)
                    ->one();
            }

            $placementIds = RoomTypePlacement::normalizeIds([(int)($availableParamsWithAllTours['room_id'] ?? 0)]);
            $placementId = $placementIds ? (int)$placementIds[0] : (int)($availableParamsWithAllTours['room_id'] ?? 0);

            return [
                'placement' => $placementId,
                'food' => $availableParamsWithAllTours['food'],
                'visa' => $availableParamsWithAllTours['visa']
            ];
        }
    }

    /**
     * Пошку по Гражданин страны в Візах
     * @param string $country
     * @param bool $withDeleted
     * @return array
     */
    public function getSearchVisaCounties($country, $withDeleted = true)
    {
        $query = (new Query());
        $query->select('country.*');
        $query->from('country');

        if (!$withDeleted) {
            $query->where(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        if ($country) {
            $query->andWhere(['like', 'title', $country]);
        }

        $countries = $query->all();

        return $countries;
    }

    /**
     * Пошку по Типах віз
     * @param int $country_id
     * @param bool $withDeleted
     * @return array
     */
    public function getSearchVisaTypes($country_id, $withDeleted = true)
    {
        $query = (new Query());
        $query->select('visa_view_country.*');
        $query->from('visa_view_country');

        if (!$withDeleted) {
            $query->leftJoin('visa_view', 'visa_view.id = visa_view_country.visa_view_id');
            $query->where(['is', 'visa_view.is_deleted', new \yii\db\Expression('null')]);
        }

        if ($country_id) {
            $query->andWhere(['visa_country_id' => $country_id]);
        }

        return $query->all();
    }


    /**
     * Список туров
     *
     * @return array
     */
    public function getTours($fromCityId = false, $request = false, $name = false)
    {$query = (new Query())
        ->select('tc.id, tc.title')
        ->from('tour_core AS tc')
        ->innerJoin('tour AS t', 't.tour_core_id = tc.id')
        ->where([
            'or',
            ['>', 't.start_date', date('Y-m-d')],
            ['and',
                ['=', 't.start_date', date('Y-m-d')],
                ['>=', 't.start_time', new \yii\db\Expression("TIME(DATE_ADD(NOW(), INTERVAL 8 HOUR))")],
            ],
        ])
        ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
        ->andWhere(['is', 't.is_deleted', new \yii\db\Expression('null')])
        ->andWhere(['>=', 't.status', \common\models\Tour::STATUS_ENABLED])
        ->groupBy('tc.id');


        $isFlight = $request['is_flight'] ?? TourCore::IS_FLIGHT;
        $query->andWhere(['tc.is_flight' => $isFlight]);
        $query->andWhere(['is', 'tc.partner_id', new \yii\db\Expression('null')]);

        if ($fromCityId) {
            $query->innerJoin('tour_core_city AS tcc', 'tcc.tour_core_id = tc.id');
            $query->andWhere(['=', 'tcc.city_id', $fromCityId]);
        }

        if ($name) {
            $query->andWhere(['like', 'tc.title', $name]);
        }

        $result = $query->all();
        return TranslateChatGtpBehavior::translateArray(
            $result,
            (new TourCore()),
            'id',
            ['title'],
        );
    }

    /**
     * Список маршрутов
     *
     * @return array
     */
    public function getTransferRoutes($fromCityId = false, $request = false)
    {
        $query = (new Query())
            ->select('tr.id, tr.place_departure, tr.place_arrival')
            ->from('transfer_route AS tr')
            ->innerJoin('transfer_route_city', 'transfer_route_city.transfer_route_id = tr.id')
            ->andWhere(['=', 'transfer_route_city.city_id', $fromCityId])
            ->andWhere(['is', 'tr.is_deleted', new \yii\db\Expression('null')])
            ->groupBy('tr.id');

        $result = $query->all();

        return TranslateChatGtpBehavior::translateArray(
            $result,
            (new TransferRoute()),
            'id',
            ['place_departure', 'place_arrival'],
        );
    }

    /**
     * Список маршрутов
     *
     * @return array
     */
    public function getTransfers($routeID = false, $request = false)
    {
        $query = (new Query())
            ->select('trf.id, trf.title')
            ->from('transfer AS trf')
            ->innerJoin('transfer_route_type_transfer', 'transfer_route_type_transfer.transfer_id = trf.id')
            ->andWhere(['=', 'transfer_route_type_transfer.transfer_route_id', $routeID])
            ->andWhere(['is', 'trf.is_deleted', new \yii\db\Expression('null')])
            ->groupBy('trf.id');

        $result = $query->all();

        return TranslateChatGtpBehavior::translateArray(
            $result,
            (new Transfer()),
            'id',
            ['title'],
        );
    }


    /**
     * Получить данные по фильтру авиобилетов
     *
     * @return Response
     */
    public function actionAviaTicketsForm(): Response
    {
        $this->layout = false;

        return $this->asJson([
            'arrival_cities' => ['123', '234234', '345345'],
            'tours' => ['aaaaaaaaaaaaa', 'fffffffffffff'],
        ]);
    }
}
