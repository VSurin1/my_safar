<?php

namespace common\models\filter;

use common\models\Hotel;
use common\models\tour\TourCoreCity;
use common\models\TourCore;
use common\models\visa\VisaView;
use common\models\widget\Widget;
use common\models\transfer\TransferRoute;
use yii\db\Query;
use common\models\City;
use yii\helpers\ArrayHelper;
use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

class Filter
{
    public static function getCities($withDeleted = true, $type = false)
    {
        $query = (new Query())
            ->select('tour_core_city.*, city.title, city.country_id')
            ->from('tour_core_city')
            ->innerJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id')
            ->leftJoin('city', 'city.id = tour_core_city.city_id')
            ->where(['is', 'city.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'tour_core.is_deleted', new \yii\db\Expression('null')])
            ->groupBy('city_id');

        if ($type == TourCoreCity::TYPE_FROM) {
            $query->andWhere(['tour_core_city.type' => $type]);
        } elseif ($type == TourCoreCity::TYPE_TO) {
            $query->andWhere(['tour_core_city.type' => $type]);
        }

        if (!$withDeleted) {
            $query->andWhere(['is', 'city.is_deleted', new \yii\db\Expression('null')]);
        }

        $result = $query->all();
        return TranslateChatGtpBehavior::translateArray(
            $result,
            (new City()),
            'city_id',
            ['title'],
        );
    }

    public static function getTours($fromCityId = false, $site = false, $request = false): array
    {
        $query = (new Query())
            ->select('tc.id, tc.title')
            ->from('tour_core AS tc')
            ->innerJoin('tour AS t', 't.tour_core_id = tc.id')
            ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 't.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['>=', 't.status', \common\models\Tour::STATUS_ENABLED])
            ->andwhere(['>=', 't.start_date', date('Y-m-d')])
            ->groupBy('tc.id');

        if (!empty($site)) {
            $modelWidget = Widget::findOne(['type' => Widget::$type_tour, 'site' => $site]);
            if (!$modelWidget) {
                return [];
            }

            $query->andWhere(['tc.partner_id' => $modelWidget->pa_user_id]);
        } else {
            $query->andWhere(['is', 'tc.partner_id', new \yii\db\Expression('null')]);
        }

        if ($fromCityId) {
            $query->innerJoin('tour_core_city AS tcc', 'tcc.tour_core_id = tc.id');
            $query->andWhere(['=', 'tcc.city_id', $fromCityId]);
        }

        $isFlight = $request['is_flight'] ?? TourCore::IS_FLIGHT;
        $query->andWhere(['tc.is_flight' => $isFlight]);

        $result = $query->all();
        return TranslateChatGtpBehavior::translateArray(
            $result,
            (new TourCore()),
            'id',
            ['title'],
            true
        );
    }

    public static function getTourCities($withDeleted = true, $type = false)
    {
        $query = (new Query())
            ->select('tour_core_city.*, city.title, city.country_id')
            ->from('tour_core_city')
            ->innerJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id')
            ->leftJoin('city', 'city.id = tour_core_city.city_id')
            ->where(['is', 'city.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'tour_core.is_deleted', new \yii\db\Expression('null')])
            ->groupBy('city_id');

        if (!$withDeleted) {
            $query->andWhere(['is', 'city.is_deleted', new \yii\db\Expression('null')]);
        }

        if ($type == TourCoreCity::TYPE_FROM) {
            $query->andWhere(['tour_core_city.type' => $type]);
        } elseif ($type == TourCoreCity::TYPE_TO) {
            $query->andWhere(['tour_core_city.type' => $type]);
        }

        return $query->all();
    }

    public static function getExcursionCities($withDeleted = true)
    {
        $query = (new Query())
            ->select('city.id as city_id, city.title, city.country_id')
            ->from('city')
            ->leftJoin('excursion', 'excursion.city_id = city.id')
            ->groupBy('excursion.city_id');

        if (!$withDeleted) {
            $query->where(['is', 'city.is_deleted', new \yii\db\Expression('null')]);
        }

        return $query->all();
    }

    /**
     * Список городов которые есть в отелях
     */
    public static function getHotelCities($withDeleted = true): array
    {
        $queryCity = (new Query())
            ->select('city.id as city_id, city.title')
            ->from('hotel')
            ->innerJoin('city', 'city.id = hotel.city_id')
            ->groupBy(['city.id']);

        if (!$withDeleted) {
            $queryCity->where(['is', 'city.is_deleted', new \yii\db\Expression('null')]);
            $queryCity->andWhere(['is', 'hotel.is_deleted', new \yii\db\Expression('null')]);
        }

        $result = $queryCity->all();
        return TranslateChatGtpBehavior::translateArray(
            $result,
            (new City()),
            'city_id',
            ['title'],
            true
        );
    }

    public static function getAirport()
    {
        $query = (new Query())
            ->select('airport.*')
            ->from('airport');

        $airport = $query->all();

        return $airport;
    }

    public static function getVisaTypes()
    {
        return VisaView::find()
            ->where(['is', 'visa_view.is_deleted', new \yii\db\Expression('null')])
            ->all();
    }

    public static function getTransferCountries()
    {
        $query = (new Query())
            ->select('transfer_country.*')
            ->from('transfer_country')
            ->groupBy('transfer_country.id');

        $countries = $query->all();

        return $countries;
    }

    public static function getTransferCities($type)
    {
        $query = City::find()
            ->select('city.*')
            ->from('city')
            ->leftJoin('city_type', 'city_type.city_id = city.id')
            ->where(['city_type.type' => $type])
            ->groupBy('city.id');

        return $query->all();
    }

    //Список городов которые используются в маршрутах трансферов
    public static function getTransferRouteCities()
    {
        $query = City::find()
            ->select('city.*')
            ->from('city')
            ->innerJoin('transfer_route_city', 'transfer_route_city.city_id = city.id')
            ->groupBy('city.id');

        return $query->all();
    }

    //Список маршрутов
    public static function getTransferRoutes()
    {
        $query = TransferRoute::find()
            ->select('transfer_route.*')
            ->from('transfer_route')
            ->andWhere(['is', 'transfer_route.is_deleted', new \yii\db\Expression('null')])
            ->groupBy('transfer_route.id');

        return $query->all();
    }

    /**
     * Відображення to
     * @param $from_id
     * @return array
     */
    public static function getToCities($from_id, $is_flight, $withDeleted = true)
    {
        $query = (new Query())
            ->select('tour_core_city.*, city.title')
            ->from('tour_core_city')
            ->leftJoin('city', 'city.id = tour_core_city.city_id')
            ->leftJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id')
            ->where(['tour_core.is_flight' => $is_flight])
            ->andWhere(['!=', 'tour_core_city.type', 1])
            ->groupBy('city_id');

        if (!$withDeleted) {
            $query->andWhere(['is', 'city.is_deleted', new \yii\db\Expression('null')]);
        }

        return $query->all();
    }
}