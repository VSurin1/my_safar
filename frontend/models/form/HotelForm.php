<?php

namespace frontend\models\form;


use Yii;
use yii\base\Model;
use common\models\City;
use common\models\Country;
use common\models\HotelRoom;
use common\models\HotelBasket;
use common\models\hotel\Param;
use Exception;
use DateTime;

class HotelForm extends Model
{
    const PLACEMENT_QUADRUPLE = 4;
    const PLACEMENT_TRIPLE = 3;
    const PLACEMENT_DOUBLE = 2;

    const SESSION_HOTEL_FORM = 'searchHotelForm';

    public $country;
    public $city;
    public $numberOfNights;
    public $place_count = 1;
    public $child_place_count = 0;
    public $check_in_date;
    public $placement;
    public $separateChildBad = false;
    public $start_date;
    public $end_date;

    public $filters = [];
    public $availableFilters = ['wifi', 'parking', 'pool', 'all-inclusive', 'breakfest', 'beach', 'sea-view', 'coastline'];

    public $sorting = 'top';

    public $daterange;

    public $newDaterange;

    public $sort;

    public $price;

    public $adults;

    public $childrens;

    public $babies;

    public $rooms;

    public $priceFilter;
    public $priceFilterArray = [
        1 => [0, 50],
        2 => [50, 100],
        3 => [100, 500],
        4 => [500, 1000],
        5 => [1000, 999999999],
    ];

    public function rules()
    {
        return [
            [['city', 'numberOfNights', 'place_count', 'child_place_count', 'check_in_date'], 'required'],
            [['country', 'city'], 'number'],
            [['check_in_date'], 'date', 'format' => 'php:d.m.Y', 'min' => date('d.m.Y')],
            ['country', 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country' => 'id']],
            ['city', 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city' => 'id']],
            ['placement', 'in', 'range' => [self::PLACEMENT_QUADRUPLE, self::PLACEMENT_TRIPLE, self::PLACEMENT_DOUBLE]],
            [['separateChildBad'], 'boolean'],
            [['place_count', 'numberOfNights'], 'number', 'min' => 1],
            ['child_place_count', 'number', 'min' => 0],
			[['date_start'], 'date', 'format' => 'php:Y-m-d'],
            [['date_end'], 'date', 'format' => 'php:Y-m-d'],
            [['daterange', 'sort', 'newDaterange'], 'string'],
            [['adults', 'childrens', 'babies', 'rooms'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'country' => 'Страна',
            'city' => 'Город',
            'numberOfNights' => 'Кол-во ночей',
            'place_count' => 'Кол-во взрослых',
            'child_place_count' => 'Кол-во детей',
            'check_in_date' => 'Дата заселения',
            'placement' => 'Размещение',
            'separateChildBad' => 'Дети отдельные кровати',
        ];
    }

    public static function getPlacements()
    {
        return [
            self::PLACEMENT_QUADRUPLE => '4-x местное',
            self::PLACEMENT_TRIPLE => '3-x местное',
            self::PLACEMENT_DOUBLE => '2-x местное',
        ];
    }

    /**
     * @return HotelBasket[]
     * @throws Exception
     */
    public function find()
    {
        $city = Yii::$app->request->get('city');
        $dates = Yii::$app->request->get('daterange');
        $adults = Yii::$app->request->get('adults');
        $childrens = Yii::$app->request->get('childrens');
        $babies = Yii::$app->request->get('babies');
        $rooms = Yii::$app->request->get('rooms');

        $query = HotelRoom::getQuery();

        if ($dates) {
            $dates = explode('-', $dates);
            $start = $this->convertDate($dates[0]);
            $end = $this->convertDate($dates[1]);

            if ($start) {
                $query->andFilterWhere(['>=', 'hotel_room.start_date', date('Y-m-d', strtotime($start))]);
            }

            if ($end) {
                $query->andFilterWhere(['<=', 'hotel_room.end_date', date('Y-m-d', strtotime($end))]);
            }
        }

        if ($city) {
            $query->andFilterWhere([
                'hotel.city_id' => $city,
            ]);
        }

        if ($adults) {
            $query->andFilterWhere(['>=', 'child_place_count', $adults]);
        }

        if ($childrens) {
            $query->andFilterWhere(['>=', 'place_count', $childrens]);
        }

        if ($babies) {
            $query->andFilterWhere(['>=', 'babies_place_count', $babies]);
        }

        $hotelBasket = HotelBasket::createFromModels($query->all(), $this);

        return $hotelBasket;
    }

    public function load($data, $formName = null)
    {
        parent::load($data, $formName);

        if ($this->daterange) {
            $dates = explode('-', $this->daterange);
            $this->check_in_date = $this->convertDate($dates[0]);
            $this->start_date = $this->convertDate($dates[0]);
            $this->end_date = $this->convertDate($dates[1]);

            $this->place_count = $this->adults + $this->childrens + $this->babies;
            $numberOfNights = (new DateTime($this->end_date))->diff(new DateTime($this->start_date))->days;
            $this->numberOfNights = $numberOfNights > 1 ? $numberOfNights : 1;
        }

        return true;
    }

    public function convertDate($inputDate)
    {
        $monthMap = [
            'янв.' => '01',
            'февр.' => '02',
            'март' => '03',
            'мар.' => '03',
            'апр.' => '04',
            'май' => '05',
            'мая' => '05',
            'июнь' => '06',
            'июня' => '06',
            'июля' => '07',
            'авг.' => '08',
            'сент.' => '09',
            'окт.' => '10',
            'нояб.' => '11',
            'дек.' => '12',
        ];

        $dateParts = explode(' ', $inputDate);
        $dateParts = array_filter($dateParts);
        $dateParts = array_values($dateParts);


        $day = (int)trim($dateParts[1]);
        $month = trim($dateParts[2]);
        $year = date('Y');

        if (isset($monthMap[$month])) {
            $month = $monthMap[$month];
        } else {
            return date('Y-m-d');
        }

        $formattedDate = date('Y-m-d', strtotime($year . '-' . $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));

        return $formattedDate;
    }    

    /**
     * @return HotelBasket[]
     * @throws Exception
     */
    public function find2()
    {
        $query = HotelRoom::getQuery();

        $adults = (int)Yii::$app->request->get('adults');
        $children = (int)Yii::$app->request->get('childrens');
        $rooms = (int)Yii::$app->request->get('rooms');
        $countPeople = $adults + $children;

        $withoutPrepayment = Yii::$app->request->get('without-prepayment');
        $dates = Yii::$app->request->get('daterange');
        $hotelName = Yii::$app->request->get('hotel_name');
        if ($dates) {
            $dates = explode('-', $dates);
            $start = $this->convertDate($dates[0]);
            $end = $this->convertDate($dates[1]);

            $subquery = (new \yii\db\Query())
                ->select('room_id')
                ->from('hotel_order')
                ->andWhere(['>=', 'date_to', $start])
                ->andWhere(['<=', 'date_from', $end]);

            $query->andWhere(['NOT IN', 'hotel_room.id', $subquery]);
            $query->having(['>=', 'sum_capacity_in_hotel', $countPeople]);
            $query->andHaving(['>=', 'sum_room_count', $rooms]);
        }

        if (!empty($this->filters)) {
            $query->leftJoin('room_about_params ap', 'ap.room_id = {{%hotel_room}}.id');
            $query->leftJoin('hotel h', 'h.id = {{%hotel_room}}.hotel_id');
            $query->leftJoin('hotel_params hp', 'hp.hotel_id = h.id');

            $andCondition = ['AND'];

            foreach ($this->filters as $filter) {
                $andCondition[] = ['OR',
                    ['ap.param_id' => $filter],
                    ['hp.param_id' => $filter],
                ];
            }

            $query->andWhere($andCondition);
        }

        $query->andFilterWhere([
            '{{%hotel}}.city_id' => $this->city,
            '`place_count`' => $this->placement,
        ]);

        switch ($this->sorting) {
            case 'top':
                $query->leftJoin('hotel_reviews hr', 'hr.hotel_id = {{%hotel}}.id');
                $query->orderBy(['hr.rate' => SORT_DESC]);
                break;
            case 'lowcost':
                $query->orderBy(['price' => SORT_ASC]);
                break;
            case 'new':
                $query->orderBy(['{{%hotel}}.created_at' => SORT_DESC]);
        }

        if ($this->priceFilter) {
            $query->andFilterWhere(['between', '{{%hotel_room}}.price', $this->priceFilterArray[$this->priceFilter][0],  $this->priceFilterArray[$this->priceFilter][1]]);
        }

        if ($withoutPrepayment){
            $query->andFilterWhere(['{{%hotel}}.prepayment' => 0]);
        }

        if ($hotelName) {
            $query->andFilterWhere(['like', 'hotel.title', $hotelName]);
        }

        $query->andWhere(['is', '{{%hotel}}.is_deleted', new \yii\db\Expression('null')]);

        return HotelBasket::createFromModels2($query->all(), $this);
    }

    /**
     * @return HotelBasket[]
     * @throws Exception
     */
//    public function find2()
//    {
//        $this->load(Yii::$app->request->get());
//
//        $query = Hotel::find()
//            ->select([
//                '{{%hotel}}.id',
//                '{{%hotel}}.title as title',
//                'GROUP_CONCAT({{%hotel_room}}.place_count SEPARATOR ", ") AS places_count',
//                'GROUP_CONCAT({{%hotel_room}}.room_count SEPARATOR ", ") AS rooms_count',
//                'SUM({{%hotel_room}}.room_count) AS sum_room_count',
//                'SUM({{%hotel_room}}.place_count) AS sum_place_count',
//                'MAX(CEIL(hotel_room.place_count * hotel_room.room_count)) AS max_capacity_per_room'
//            ])
//            ->leftJoin('{{%hotel_room}}', '{{%hotel}}.id = {{%hotel_room}}.hotel_id')
//            ->groupBy('{{%hotel}}.id');
//
//        echo '<pre>';
//        print_r($query->asArray()->all());
//        die;
//
//        return HotelBasket::createFromModels2($query->all(), $this);
//    }
    
    public function collectFilters($request)
    {
        foreach (Yii::$app->request->get() as $paramName => $paramValue) {
            // Check if the parameter is in the available filters
            if (in_array($paramName, $this->availableFilters)) {
                $this->filters[$paramName] = Param::find()->where(['key' => $paramName])->one()->id;
            }
        }

        if($request['sort']) {
            $this->sorting = $request['sort'];
        }
    }

    public function setFilterToSession($request)
    {
        $session = Yii::$app->session;
        $data = [
            'daterange' => (string)$request['daterange'],
            'hotelDate' => (string)$request['hotel-date'],
            'adults' => (int)$request['adults'],
            'childrens' => (int)$request['childrens'],
            'babies' => (int)$request['babies'],
            'rooms' => (int)$request['rooms'],
        ];
        $session->set('filter_hotel', $data);
    }

    public static function getFilterFromSession()
    {
        $session = Yii::$app->session;
        $result = $session->get('filter_hotel');
        if (empty($result)) {
            $result = [
                'daterange' => self::getDateToDay(),
                'hotelDate' => date('d.m.Y'),
                'adults' => 1,
                'childrens' => 0,
                'babies' => 0,
                'rooms' => 1,
            ];
        }

        return $result;
    }

    public static function getDateRange($dateValue = false)
    {
        $date = self::getFilterFromSession();
        if ($dateValue) {
            $date = $dateValue;
        }

        $defaultDate = date('m.d.Y');

        $hotelDate = !empty($date['hotelDate']) ? $date['hotelDate'] : null;

        if ($hotelDate) {
            list($startDate, $endDate) = array_map('trim', explode('-', $hotelDate));

            $startDate = !empty($startDate) ? $startDate : $defaultDate;
            $endDate = !empty($endDate) ? $endDate : $defaultDate;
        } else {
            $startDate = $endDate = $defaultDate;
        }

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }

    public static function getCountDay()
    {
        $date = self::getDateRange();
        $startDateTime = DateTime::createFromFormat('d.m.Y', $date['startDate']);
        $endDateTime = DateTime::createFromFormat('d.m.Y', $date['endDate']);

        $interval = $startDateTime->diff($endDateTime);
        $daysDifference = $interval->days;

        return $daysDifference;
    }

    private static function getDateToDay()
    {
        setlocale(LC_TIME, 'ru_RU.UTF-8', 'Russian_Russia.1251', 'rus', 'ru', 'ru_RU');

        $today = strtotime('today');
        $format = '%a %d %b.';
        $russianDate = strftime($format, $today);
        if (!mb_check_encoding($russianDate, 'UTF-8')) {
            $russianDate = iconv('Windows-1251', 'UTF-8', $russianDate);
        }

        return mb_strtolower($russianDate . ' - ' . $russianDate);
    }

}