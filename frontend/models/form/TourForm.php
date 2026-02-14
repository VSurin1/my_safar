<?php

namespace frontend\models\form;

use common\helpers\tour\TourPriceHelper;
use common\models\guide\Guide;
use common\models\TourCore;
use common\models\widget\Widget;
use Yii;
use common\models\Country;
use common\models\Tour;
use common\models\SletatTourBasket;
use common\models\City;
use common\models\TourBasket;
use common\models\Hotel;
use common\models\RoomTypePlacement;
use common\models\tour\TourCoreCity;
use yii\base\Model;
use DateInterval;
use DateTime;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

class TourForm extends Model
{
    const SCENARIO_WITHOUT_FLIGHTS = 'without-flights';
    const SCENARIO_LAST_MINUTE = 'last-minute';

    public $from_country;
    public $from_city;
    public $to_city;
    public $form_tour_id;
    public $hotel;
    public $types_room = 1;
    public $transfer_type;
    public $country;
    public $number_of_nights;
    public $start_date;
    public $start_time;
    public $number_of_adults = 1;
    public $number_of_children = 0;
    public $number_of_baby = 0;
    public $age_of_children = [2, 2, 2];
    public $requestId;
    public $isProcessed = false;
    public $hasTours = false;
    public $cacheDuration = 600;
    public $has_guide = 1;
    public $type_tour;
    public $package;
    public $is_only_partners;
    public $is_flight = 1;
    public $has_food;
    public $has_visa;
    public $visa;
    public $food;
    public $guide;
    public $site;
    public $page;
    public $limitItems = 10;

    /**
     * @var Tour
     */
    private $tour;

    public function __construct()
    {
        if (Yii::$app->request->getHostName() === 'umrahconnect.online') {
            $this->visa = 3;
            $this->food = 3;
        }
    }

    public function scenarios()
    {
        return [
            self::SCENARIO_WITHOUT_FLIGHTS => ['from_country', 'country', 'from_city', 'to_city', 'form_tour_id', 'hotel', 'types_room', 'number_of_nights', 'number_of_adults', 'number_of_children', 'age_of_children', 'number_of_baby', 'start_date', 'start_time', 'has_guide', 'type_tour', 'is_only_partners', 'is_flight', 'has_food', 'food', 'has_visa', 'visa', 'guide', 'site', 'page'],
            self::SCENARIO_LAST_MINUTE => ['from_country', 'country', 'types_room', 'from_city', 'to_city', 'form_tour_id', 'number_of_nights', 'has_guide', 'type_tour', 'is_only_partners', 'is_flight', 'has_food', 'food', 'has_visa', 'visa', 'guide', 'site', 'page'],
            self::SCENARIO_DEFAULT => ['from_country', 'from_city', 'country', 'to_city', 'form_tour_id', 'hotel', 'types_room', 'number_of_nights', 'number_of_adults', 'number_of_children', 'age_of_children', 'number_of_baby', 'start_date', 'start_time', 'has_guide', 'type_tour', 'is_only_partners', 'is_flight', 'has_food', 'food', 'has_visa', 'visa', 'guide', 'site', 'page'],
        ];
    }

    public function rules()
    {
        return [
            [['number_of_adults', 'number_of_children', 'number_of_baby'], 'required', 'message' => 'Необходимо заполнить'],
            [['country', 'to_city', 'hotel', 'has_guide', 'type_tour', 'guide'], 'number'],
            ['types_room', 'validateTypesRoom'],
            [['start_date'], 'date', 'format' => 'php:d.m.Y', 'min' => date('d.m.Y')],
            [['start_time'], 'time', 'format' => 'php:H:i', 'min' => date('H:i')],
            ['country', 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country' => 'id']],
            ['from_country', 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country' => 'id']],
            [['number_of_adults', 'number_of_nights'], 'number', 'min' => 1, 'max' => 49],
            ['number_of_children', 'number', 'min' => 0],
            ['number_of_baby', 'number', 'min' => 0],
            ['is_only_partners', 'number', 'min' => 0, 'max' => 1],
            ['is_flight', 'number', 'min' => 0, 'max' => 1],
            ['has_food', 'number', 'min' => 0, 'max' => 1],
            ['has_visa', 'number', 'min' => 0, 'max' => 1],
            ['site', 'string', 'max' => 255],
            [['is_only_partners', 'is_flight', 'has_food', 'food', 'has_visa', 'visa'], 'safe'],
            [['page', 'number_of_nights', 'form_tour_id',], 'string']
        ];
    }

    public function validateTypesRoom(string $attribute): void
    {
        $value = $this->$attribute;

        if ($value === null || $value === '') {
            return;
        }

        if ($value === 'all') {
            return;
        }

        $queryValues = $this->getTypesRoomValuesFromQueryString();
        if (!is_array($value) && count($queryValues) > 1) {
            $parts = $this->splitTypesRoomParts($queryValues);
        } else {
            $parts = $this->splitTypesRoomParts($value);
        }

        foreach ($parts as $part) {
            $part = is_string($part) ? trim($part) : $part;
            if ($part === '' || $part === null) {
                continue;
            }

            if (is_int($part)) {
                continue;
            }

            if (is_string($part) && ctype_digit($part)) {
                continue;
            }

            $this->addError($attribute, 'Неверный формат. Используйте числа или список через запятую.');
            return;
        }
    }

    /**
     * @return array<int, int|string>
     */
    private function splitTypesRoomParts($value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (is_array($value)) {
            $values = array_values($value);
            $parts = [];
            foreach ($values as $item) {
                if ($item === null || $item === '') {
                    continue;
                }

                if (is_int($item)) {
                    $parts[] = $item;
                    continue;
                }

                $split = preg_split('/\s*,\s*/', (string)$item, -1, PREG_SPLIT_NO_EMPTY) ?: [];
                foreach ($split as $piece) {
                    $parts[] = $piece;
                }
            }

            return $parts;
        }

        return preg_split('/\s*,\s*/', (string)$value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    /**
     * @return string[]
     */
    private function getTypesRoomValuesFromQueryString(): array
    {
        try {
            if (!Yii::$app) {
                return [];
            }

            $request = Yii::$app->request ?? null;
            if (!$request) {
                return [];
            }

            $queryString = (string)($request->queryString ?? '');
            if ($queryString === '') {
                return [];
            }

            $values = [];
            foreach (explode('&', $queryString) as $pair) {
                if ($pair === '') {
                    continue;
                }

                [$rawKey, $rawValue] = array_pad(explode('=', $pair, 2), 2, '');
                $key = rawurldecode($rawKey);
                if (
                    $key === 'TourForm[types_room]'
                    || $key === 'TourForm[types_room][]'
                    || preg_match('/^TourForm\\[types_room\\]\\[\\d+\\]$/', $key)
                ) {
                    $values[] = rawurldecode($rawValue);
                }
            }

            return $values;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * @return int[] Selected `room_type_placement.id` values (0 and non-numeric values are ignored).
     */
    public function getSelectedTypesRoomIds(): array
    {
        $value = $this->types_room;
        if ($value === null || $value === '' || $value === 'all') {
            return [];
        }

        $queryValues = $this->getTypesRoomValuesFromQueryString();
        if (!is_array($value) && count($queryValues) > 1) {
            $parts = $this->splitTypesRoomParts($queryValues);
        } else {
            $parts = $this->splitTypesRoomParts($value);
        }

        $ids = [];
        foreach ($parts as $part) {
            $part = is_string($part) ? trim($part) : $part;
            if ($part === '' || $part === null) {
                continue;
            }

            if (is_int($part)) {
                $ids[] = $part;
                continue;
            }

            if (is_string($part) && ctype_digit($part)) {
                $ids[] = (int)$part;
                continue;
            }
        }

        $ids = array_values(array_unique(array_filter($ids, static fn($v) => (int)$v > 0)));
        
        return $ids;
    }

    public function getPrimaryTypesRoomId(): int
    {
        $ids = $this->getSelectedTypesRoomIds();
        return (int)($ids[0] ?? 0);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'types_room' => 'Тип размещения',
            'country' => 'Страна',
            'package' => 'Пакеты',
            'transfer_type' => 'Трансфер',
            'number_of_nights' => 'Ночей',
        ];
    }

    /**
     * @return TourBasket[]
     */
    public function find($isAllDays = false)
    {
        return $this->searchSiteTours($isAllDays);
    }

    /**
     * @return TourBasket[]
     */
    public function find2($isAllDays = false, $ignoreTypesRoomFilter = false)
    {
        return $this->searchSiteTours2($isAllDays, $ignoreTypesRoomFilter);
    }

    private function searchSiteToursFromCache($requestId)
    {

        $siteTours = Yii::$app->cache->get($this->getSiteToursCacheKey($requestId));

        if (!$siteTours) {
            $siteTours = $this->searchSiteTours();
            Yii::$app->cache->set($this->getSiteToursCacheKey($requestId), $siteTours, $this->cacheDuration);
        }

        return $siteTours;
    }

    private function searchSiteTours($isAllDays = false)
    {
        $modelWidget = false;
        if (!empty($this->site)) {
            $modelWidget = Widget::findOne(['type' => Widget::$type_tour, 'site' => $this->site]);
            if (!$modelWidget) {
                return [];
            }
        }

        $query = Tour::find()
            ->innerJoinWith('tourCore')
            ->innerJoinWith('tourCore.package')
            ->joinWith('tourFoods')
            ->joinWith('tourVisas')
            ->with([
                'tourCore', 'tourCore.tourCoreTransferRoutes', 'tourCore.package', 'tourFlightsDeparture', 'tourAirline',
                'tourFoods', 'tourVisas'
            ]);

        if (!empty($this->from_city)) {
            $query->innerJoinWith(['tourCore.tourCoreCity AS tccf' => function ($query) {
                $query->andFilterWhere([
                    'tccf.city_id' => $this->from_city,
                    'tccf.type' => TourCoreCity::TYPE_FROM,
                ]);
            }])->with('tourCore.tourCoreCity');
        }

        if (!$modelWidget) {
            $typesRoomIds = $this->getTypesRoomFilterIds();
            if ($typesRoomIds) {
                $query->innerJoinWith(['tourCore.tourCoreTypeRooms AS tct' => function ($query) use ($typesRoomIds) {
                    $query->andWhere(['in', 'tct.room_id', $typesRoomIds]);
                }])->with('tourCore.tourCoreTypeRooms');
            }
        }

        if (!empty($this->form_tour_id)) {
            $query->andFilterWhere(['tour_core.id' => $this->form_tour_id]);
        }

        if($this->number_of_nights !== 'all-nights') {
            $query->andFilterWhere(['tour_core.number_of_nights' => $this->number_of_nights]);
        }

        if ($isAllDays) {
            $query->andFilterWhere(['>=', 'tour.start_date', date('Y-m-d')]);
        } else {            
            $preStartDate = Yii::$app->request->get('TourForm')['pre_start_date'] ?? null;
            $preEndDate = Yii::$app->request->get('TourForm')['pre_end_date'] ?? null;
            
            if ($preStartDate && $preEndDate) {                
                $startTs = strtotime($preStartDate);
                $endTs = strtotime($preEndDate);
                if ($startTs && $endTs) {
                    $start = date('Y-m-d', $startTs);
                    $end = date('Y-m-d', $endTs);
                    $query->andFilterWhere(['between', 'tour.start_date', $start, $end]);
                }
            } else {                
                $startTs = strtotime($preStartDate);
                if ($startTs) {
                    $start = date('Y-m-d', $startTs);
                    $end = date('Y-m-d', strtotime($this->start_date . ' + 2 days'));
                    $query->andFilterWhere(['between', 'tour.start_date', $start, $end]);
                }
            }
        }

        $query->andFilterWhere(['=', 'tour.status', Tour::STATUS_ENABLED]);

        if ($modelWidget) {
            $query->andFilterWhere(['tour_core.partner_id' =>  $modelWidget->pa_user_id]);
        }

        if ($this->is_only_partners) {
            $query->andFilterWhere(['>', 'tour_core.partner_id', 0]);
        }

        $query->andFilterWhere(['tour_core.is_flight' => $this->is_flight]);
        $query->andFilterWhere(['is', 'package.is_deleted', new \yii\db\Expression('null')]);
        $query->andFilterWhere(['is', 'tour.is_deleted', new \yii\db\Expression('null')]);
        $query->andFilterWhere(['is', 'tour_core.is_deleted', new \yii\db\Expression('null')]);
        $query->andFilterWhere(['OR',
            ['tour_core.guide_id' => $this->guide],
            ['tour.guide_id' => $this->guide]
        ]);

        if (!$modelWidget) {
            $tourFormGet = Yii::$app->request->get('TourForm', []);
            $hasVisaParam = is_array($tourFormGet) && array_key_exists('visa', $tourFormGet);
            $hasFoodParam = is_array($tourFormGet) && array_key_exists('food', $tourFormGet);
            if ($hasVisaParam && (int)$tourFormGet['visa'] > 0) {
                $query->andFilterWhere(['tour_visa.visa_id' => (int)$tourFormGet['visa']]);
            }

            if ($hasFoodParam && (int)$tourFormGet['food'] > 0) {
                $query->andFilterWhere(['tour_food.food_id' => Yii::$app->request->get('TourForm')['food']]);
            }
        }

        $start_date = '';
        if ($this->start_date) {
            $start_date = date('Y-m-d', strtotime($this->start_date));
        }

        $query->orderBy([
            new Expression("CASE 
            WHEN DATE_FORMAT(tour.start_date, '%Y-%m-%d') = '{$start_date}' THEN 0
            ELSE 1
            END"),
            'tour.start_date' => SORT_ASC,
        ]);

        $requestResult = $query->all();

        if ($requestResult) {
            foreach ($requestResult as $key => $itemTour) {
                if ($itemTour && $itemTour->getIsOn() === Tour::STATUS_DISABLED) {
                    unset($requestResult[$key]);
                }

                if (!empty($itemTour->guide_id) && !empty($this->guide) && !in_array($itemTour->guide_id, $this->guide)) {
                    unset($requestResult[$key]);
                }
            }
        }

        $tourBaskets = TourBasket::createFromModels($requestResult);

        foreach ($tourBaskets as $key => $tourBasket) {
            if ($tourBasket->flights) {
                foreach ($tourBasket->flights->planeFlightRoutes as $planeFlightRoute) {
                    if ($planeFlightRoute->fewerAvailablePlaces < $tourBasket->flights->numberOfPassengers) {
                        unset($tourBaskets[$key]);
                    }
                }
            }
        }

        return $tourBaskets;
    }

    private function searchSiteTours2($isAllDays = false, $ignoreTypesRoomFilter = false)
    {
        $offset = $this->page * $this->limitItems;

        $query = Tour::find()
            ->innerJoinWith('tourCore')
            ->innerJoinWith('tourCore.package')
            ->joinWith('tourCore.tourCoreTransferRoutes.transfer')
            ->joinWith('tourFoods')
            ->joinWith('tourVisas')
            ->with([
                'tourCore', 'tourFoods', 'tourVisas',
                'tourCore.tourCoreTypeRooms',
            ])
            ->offset($offset)
            ->limit($this->limitItems);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $this->limitItems,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_ASC,
                ]
            ],
        ]);

        $this->load(Yii::$app->request->queryParams);

        $this->validate();

        if (!empty($this->from_city)) {
            $query->innerJoinWith(['tourCore.tourCoreCity AS tccf' => function ($query) {
                $query->andFilterWhere([
                    'tccf.city_id' => $this->from_city,
                    'tccf.type' => TourCoreCity::TYPE_FROM,
                ]);
            }])->with('tourCore.tourCoreCity');
        }

        if (!$ignoreTypesRoomFilter && $this->types_room !== 'all') {
            $typesRoomIds = $this->getTypesRoomFilterIds();
            if ($typesRoomIds) {
                $query->innerJoinWith(['tourCore.tourCoreTypeRooms AS tct' => function ($query) use ($typesRoomIds) {
                    $query->andWhere(['in', 'tct.room_id', $typesRoomIds]);
                }])->with('tourCore.tourCoreTypeRooms');
            }
        }

        if ($this->number_of_nights !== 'all-nights') {
            $query->andFilterWhere(['tour_core.number_of_nights' => $this->number_of_nights]);
        }

        if ($isAllDays || empty($this->start_date)) {
            $query->andFilterWhere(['>=', 'tour.start_date', date('Y-m-d')]);
        } else {
            // Check if we have pre_start_date and pre_end_date from the request
            $preStartDate = Yii::$app->request->get('TourForm')['pre_start_date'] ?? null;
            $preEndDate = Yii::$app->request->get('TourForm')['pre_end_date'] ?? null;
            
            if ($preStartDate && $preEndDate) {
                // Use the provided date range
                $startTs = strtotime($preStartDate);
                $endTs = strtotime($preEndDate);
                if ($startTs && $endTs) {
                    $start = date('Y-m-d', $startTs);
                    $end = date('Y-m-d', $endTs);
                    $query->andFilterWhere(['between', 'tour.start_date', $start, $end]);
                }
            } else {
                // Fallback to start_date + 2 days
                $startTs = strtotime($this->start_date);
                if ($startTs) {
                    $start = date('Y-m-d', $startTs);
                    $end = date('Y-m-d', strtotime($this->start_date . ' + 2 days'));
                    $query->andFilterWhere(['between', 'tour.start_date', $start, $end]);
                }
            }
        }

        $query->andFilterWhere(['=', 'tour.status', Tour::STATUS_ENABLED]);

        $query->andFilterWhere(['tour_core.is_flight' => $this->is_flight]);
        $query->andFilterWhere(['is', 'package.is_deleted', new \yii\db\Expression('null')]);
        $query->andFilterWhere(['is', 'tour.is_deleted', new \yii\db\Expression('null')]);
        $query->andFilterWhere(['is', 'tour_core.is_deleted', new \yii\db\Expression('null')]);
        $query->andFilterWhere(['OR',
            ['tour_core.guide_id' => $this->guide],
            ['tour.guide_id' => $this->guide]
        ]);

        if ($tourVisaId = Yii::$app->request->get('TourForm')['visa'] ?? 1) {
            $query->andFilterWhere(['tour_visa.visa_id' => $tourVisaId]);
        }

        if ($tourFoodId = Yii::$app->request->get('TourForm')['food'] ?? 1) {
            $query->andFilterWhere(['tour_food.food_id' => $tourFoodId]);
        }

        $query->orderBy([
            new Expression("
                CASE 
                    WHEN tour_core.id = '{$this->form_tour_id}' THEN 0                    
                    ELSE 1
                END
            "),
            'tour.start_date' => SORT_ASC,
            'tour.start_time' => SORT_ASC,
        ]);

        return $dataProvider;
    }

    /**
     * Returns IDs to use in `tour_core_type_rooms.room_id` filter.
     *
     * Some old rows may contain a "count" (1..4) instead of `room_type_placement.id`.
     *
     * @return int[]
     */
    private function getTypesRoomFilterIds(): array
    {
        $selectedIds = $this->getSelectedTypesRoomIds();
        if (!$selectedIds) {
            return [];
        }

        $ids = $selectedIds;

        $placements = RoomTypePlacement::find()
            ->select(['id', 'count'])
            ->where(['id' => $selectedIds])
            ->asArray()
            ->all();

        foreach ($placements as $placement) {
            if (!empty($placement['count'])) {
                $legacyCount = (int)$placement['count'];
                if ($legacyCount > 0) {
                    $ids[] = $legacyCount;
                }
            }
        }

        return array_values(array_unique(array_filter($ids, static fn($v) => (int)$v > 0)));
    }


    private function searchSletatTours()
    {
        $values = $this->getAttributes();
        $cityFrom = City::findOne($values['from_city']);
        $country = Country::findOne($values['country']);
        $to_city = array_key_exists('to_city', $values) ? City::findOne($values['to_city']) : null;
        $hotel = array_key_exists('hotel', $values) ? Hotel::findOne($values['hotel']) : null;
        $tours = [];

        $ageOfChildren = array_slice($values['age_of_children'], 0, $values['number_of_children']);

        if ($cityFrom && $country) {

            if (!$this->requestId) {
                $this->requestId = Yii::$app->sletat->xmlGate->CreateRequest(
                    $country->sletat_id,
                    $cityFrom->sletat_id,
                    $to_city ? $to_city->sletat_id : null,
                    null,
                    null,
                    $hotel ? $hotel->sletat_id : null,
                    $values['number_of_adults'],
                    $values['number_of_children'],
                    $ageOfChildren,
                    $values['number_of_nights'],
                    $values['number_of_nights'],
                    null,
                    null,
                    'USD',
                    $values['start_date'],
                    $values['start_date'],
                    false,
                    true,
                    $this->scenario == self::SCENARIO_DEFAULT);
            }

            $this->getRequestState($this->requestId);

            $this->saveRequestId($this->requestId);

            if ($this->hasTours) {
                $tours = $this->getRequestResult($this->requestId);
            }
        }

        return $tours;
    }

    public function findFromCache($requestId)
    {
        $this->requestId = $requestId;
        $toursResult = Yii::$app->cache->get($this->getRequestResultCacheKey($requestId));

        $this->handleRequestState($toursResult['OperatorLoadState']);

        $tourBaskets = SletatTourBasket::createFromModels(!empty($toursResult) ? $toursResult['Rows'] : []);

        $siteTours = $this->searchSiteToursFromCache($requestId);

        return array_merge($siteTours, $tourBaskets);
    }

    public function findByRequestId($requestId)
    {
        $toursResult = $this->getRequestResult($requestId);

        $tourBaskets = SletatTourBasket::createFromModels(!empty($toursResult) ? $toursResult['Rows'] : []);

        $siteTours = $this->searchSiteToursFromCache($requestId);

        return array_merge($siteTours, $tourBaskets);
    }

    public function getRequestState($requestId)
    {
        $requestState = Yii::$app->sletat->xmlGate->GetRequestState($requestId);

        Yii::$app->cache->set($this->getRequestStateCacheKey($requestId), $requestState, $this->cacheDuration);

        $this->handleRequestState($requestState);
    }

    public function handleRequestState($requestState)
    {
        $isProcessed = true;

        if (is_array($requestState)) {
            foreach ($requestState as $tourOperator) {
                if (!$tourOperator['IsProcessed']) {
                    $isProcessed = false;
                }

                if ($tourOperator['RowsCount'] > 0) {
                    $this->hasTours = true;
                }
            }
        }

        $this->isProcessed = $isProcessed;
    }

    public function getRequestResultFromCache($requestId)
    {
        return Yii::$app->cache->get($this->getRequestResultCacheKey($requestId));
    }

    public function getRequestResult($requestId)
    {

        $requestState = Yii::$app->cache->get($this->getRequestStateCacheKey($requestId));
        $this->handleRequestState($requestState);

        if ($this->isProcessed) {
            $requestResult = $this->getRequestResultFromCache($requestId);
        } else {
            $requestResult = Yii::$app->sletat->xmlGate->GetRequestResult($requestId);
            Yii::$app->cache->set($this->getRequestResultCacheKey($requestId), $requestResult, $this->cacheDuration);
        }

        $this->handleRequestState($requestResult['OperatorLoadState']);
        Yii::$app->cache->set($this->getRequestStateCacheKey($requestId), $requestResult['OperatorLoadState'], $this->cacheDuration);
        return $requestResult;
    }

    public function saveRequestId($requestId)
    {
        Yii::$app->cache->set($this->getRequestIdCacheKey(), $requestId, $this->cacheDuration);
    }

    public function getRequestId()
    {
        return Yii::$app->cache->get($this->getRequestIdCacheKey());
    }

    private function getRequestResultCacheKey($requestId)
    {
        return __FUNCTION__ . $requestId;
    }

    private function getRequestStateCacheKey($requestId)
    {
        return __FUNCTION__ . $requestId;
    }

    private function getSiteToursCacheKey($requestId)
    {
        return __FUNCTION__ . $requestId;
    }

    private function getRequestIdCacheKey()
    {

        $searchParameters =
            [
                'from_country' => $this->from_country,
                'from_city' => $this->from_city,
                'country' => $this->country,
                'to_city' => $this->to_city,
                'hotel' => $this->hotel,
                'types_room' => $this->types_room,
                'number_of_nights' => $this->number_of_nights,
                'start_date' => $this->start_date,
                'start_time' => $this->start_time,
                'number_of_adults' => $this->number_of_adults,
                'number_of_children' => $this->number_of_children,
                'age_of_children' => $this->age_of_children,
                'include_tickets' => $this->scenario == self::SCENARIO_DEFAULT,
                'package' => $this->package,
                'transfer_type' => $this->transfer_type,
                'is_flight' => $this->is_flight,
            ];

        return __FUNCTION__ . sha1(serialize($searchParameters));
    }

    private function searchSletatHotTours()
    {
        $values = $this->getAttributes();
        $cityFrom = City::findOne($values['from_city']);
        $country = Country::findOne($values['country']);
        $to_city = array_key_exists('to_city', $values) ? City::findOne($values['to_city']) : null;
        $tours = [];

        if ($cityFrom && $country) {

            $tours = Yii::$app->sletat->jsonGate->GetTours(
                $cityFrom->sletat_id,
                $country->sletat_id,
                true,
                $to_city ? $to_city->sletat_id : null,
                'USD',
                false,
                'so_price',
                null,
                0,
                0,
                null,
                1,
                1000,
                $values['number_of_nights'],
                $values['number_of_nights'],
                null,
                null
            );

        }

        return $tours;
    }

    public function getTypesRoomNameX()
    {
        $count = $this->number_of_adults + $this->number_of_children + $this->number_of_baby;
        return ($this->types_room + 1) . 'x' . ' - <span>' . $count . '</span>';
    }

    public function getPrice()
    {
        $modelTourPriceHelper = new TourPriceHelper($this->tour, [
            'countAdults' => $this->number_of_adults,
            'countChildren' => $this->number_of_children,
            'countBaby' => $this->number_of_baby,
            'idRoomTypePlacement' => $this->types_room,
            'visaId' => $this->visa ?? 1,
            'foodId' => $this->food ?? 1,
        ]);

        return $modelTourPriceHelper->calculateSalePrice()->getPrice();
    }

    public function getPriceFormat($tour = false)
    {
        if (!empty($tour)) {
            $this->tour = $tour;
        }

        $modelTourPriceHelper = new TourPriceHelper($this->tour, [
            'countAdults' => $this->number_of_adults,
            'countChildren' => $this->number_of_children,
            'countBaby' => $this->number_of_baby,
            'idRoomTypePlacement' => $this->types_room,
            'visaId' => $this->visa ?? 1,
            'foodId' => $this->food ?? 1,
        ]);

        return $modelTourPriceHelper->calculateSalePrice()->convert()->addSymbolCurrency()->getPrice();
    }

    public function getOriginPrice()
    {
        $modelTourPriceHelper = new TourPriceHelper($this->tour, [
            'countAdults' => $this->number_of_adults,
            'countChildren' => $this->number_of_children,
            'countBaby' => $this->number_of_baby,
            'idRoomTypePlacement' => $this->types_room,
            'visaId' => $this->visa ?? 1,
            'foodId' => $this->food ?? 1,
        ]);

        return $modelTourPriceHelper->calculatePrice()->getPrice();
    }

    public function getSalePriceFormat()
    {
        $modelTourPriceHelper = new TourPriceHelper($this->tour, [
            'countAdults' => $this->number_of_adults,
            'countChildren' => $this->number_of_children,
            'countBaby' => $this->number_of_baby,
            'idRoomTypePlacement' => $this->types_room,
            'visaId' => $this->visa ?? 1,
            'foodId' => $this->food ?? 1,
        ]);

        return $modelTourPriceHelper->calculateSalePrice()->convert()->addSymbolCurrency()->getPrice();
    }

    public function getSalePriceFormatForAgent()
    {
        $modelTourPriceHelper = new TourPriceHelper($this->tour, [
            'countAdults' => $this->number_of_adults,
            'countChildren' => $this->number_of_children,
            'countBaby' => $this->number_of_baby,
            'idRoomTypePlacement' => $this->types_room,
            'visaId' => $this->visa ?? 1,
            'foodId' => $this->food ?? 1,
        ]);

        return $modelTourPriceHelper->calculatePriceForAgent()->convert()->addSymbolCurrency()->getPrice();
    }

    public function getOriginPriceFormat()
    {
        $modelTourPriceHelper = new TourPriceHelper($this->tour, [
            'countAdults' => $this->number_of_adults,
            'countChildren' => $this->number_of_children,
            'countBaby' => $this->number_of_baby,
            'idRoomTypePlacement' => $this->types_room,
            'visaId' => $this->visa ?? 1,
            'foodId' => $this->food ?? 1,
        ]);

        return $modelTourPriceHelper->calculatePrice()->convert()->addSymbolCurrency()->getPrice();
    }

    public function setTour(Tour $tour)
    {
        $this->tour = $tour;
    }

    public function getTour()
    {
        return $this->tour;
    }

    public static function getMoreTours()
    {
        $currentUrl = \yii\helpers\Url::current();
        $queryParams = parse_url($currentUrl, PHP_URL_QUERY);
        parse_str($queryParams, $params);

        if (!isset($params['page_size'])) {
            $params['page_size'] = 10;
        } else {
            $page = Yii::$app->request->get('page_size') ?? 10;
            $params['page_size'] = $page + 10;
        }

        $newUrl = \yii\helpers\Url::to(array_merge([$currentUrl], $params));

        return $newUrl;
    }

    public function getGuides()
    {
        $tourCoreGuide = ArrayHelper::getColumn(
            Guide::find()
                ->select(['guides.leader_group', 'guides.id'])
                ->innerJoinWith('tourCore')
                ->where(['is', 'guides.is_deleted', new \yii\db\Expression('null')])
                ->indexBy('id')
                ->asArray()
                ->all(),
            'leader_group'
        );

        $tourGuide = ArrayHelper::getColumn(
            Guide::find()
                ->select(['guides.leader_group', 'guides.id'])
                ->innerJoinWith('tour')
                ->where(['is', 'guides.is_deleted', new \yii\db\Expression('null')])
                ->indexBy('id')
                ->asArray()
                ->all(),
            'leader_group'
        );

        return array_unique($tourCoreGuide + $tourGuide);
    }

}
