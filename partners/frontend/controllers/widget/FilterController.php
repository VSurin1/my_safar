<?php

namespace partners\frontend\controllers\widget;

use common\models\widget\Widget;
use Yii;
use yii\db\Query;
use yii\filters\VerbFilter;
use yii\web\Controller;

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
     * @return \yii\web\Response
     */
    public function actionTourCoreForm()
    {
        $this->layout = false;
        $isFlight = Yii::$app->request->post('is_flight');
        $fromCitySearch = Yii::$app->request->post('from_city_search');
        $fromCityId = Yii::$app->request->post('from_city_id');

        $formTourId = Yii::$app->request->post('form_tour_id');
        $tours = $this->getTours($fromCityId);

        $from_cities = $this->getSearchCities($fromCitySearch);
        $days = $this->getDays($fromCityId, $formTourId, $isFlight);

        return $this->asJson([
            'from_cities' => $from_cities,
            'tours' => $tours,
            'days' => $days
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
     * @return \yii\web\Response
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
     * @return \yii\web\Response
     */
    public function actionVisaCoreForm()
    {
        $this->layout = false;
        $country = Yii::$app->request->post('country');
        $country_id = Yii::$app->request->post('country_id');

        $countries = $this->getSearchVisaCounties($country);
        $types = $this->getSearchVisaTypes($country_id);

        return $this->asJson([
            'countries' => $countries,
            'types' => $types,
        ]);
    }

    /**
     * Фльтер по трансферах
     * @return \yii\web\Response
     */
    public function actionTransferForm()
    {
        $this->layout = false;
        $country = Yii::$app->request->post('country');
        $country_id = Yii::$app->request->post('country_id');
        $city_id = Yii::$app->request->post('city_id');

        $countries = $this->getTransferCountries($country);
        $cities = $this->getTransferCitiesHtml($country_id);
        $airports = $this->getTransferAirportsHtml($country_id, $city_id);

        return $this->asJson([
            'countries' => $countries,
            'cities' => $cities,
            'airports' => $airports['html'],
            'airports_count' => $airports['airports_count']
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

    public function getTransferCitiesHtml($country_id = null)
    {
        $query = (new Query());
        $query->select('transfer_city.*, city.id as city_id');
        $query->from('transfer_city');
        $query->leftJoin('city', 'city.title = transfer_city.title');

        if ($country_id) {
            $query->where(['transfer_city.country_id' => $country_id]);
        }

        $cities = $query->all();

        $html = $this->render('transfer_cities', ['cities' => $cities]);

        return $html;
    }

    public function getTransferAirportsHtml($country_id = null, $city_id = null)
    {
        $query = (new Query());
        $query->select('transfer_airport.*');
        $query->from('transfer_airport');

        if ($city_id) {
            $query->where(['city_id' => $city_id]);
        }

        $airports = $query->all();

        $html = $this->render('transfer_airports', ['airports' => $airports]);

        return [
            'html' => $html,
            'airports_count' => count($airports),
        ];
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

        $cities = $query->all();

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
     * Пошку по Гражданин страны в Візах
     * @param $country
     * @return array
     */
    public function getSearchVisaCounties($country)
    {
        $query = (new Query());
        $query->select('country.*');
        $query->from('country');

        if ($country) {
            $query->where(['like', 'title', $country]);
        }

        $countries = $query->all();

        return $countries;
    }

    /**
     * Пошку по Типах віз
     * @param $country_id
     * @return array
     */
    public function getSearchVisaTypes($country_id)
    {
        $query = (new Query());
        $query->select('visa_view_country.*');
        $query->from('visa_view_country');

        if ($country_id) {
            $query->where(['visa_country_id' => $country_id]);
        }

        $types = $query->all();

        return $types;
    }

    /**
     * Список туров
     *
     * @return array
     */
    public function getTours($fromCityId = false)
    {
        $modelWidget = false;
        if (!empty(Yii::$app->request->post('site'))) {
            $modelWidget = Widget::findOne(['type' => Widget::$type_tour, 'site' => Yii::$app->request->post('site')]);
            if (!$modelWidget) {
                return [];
            }
        }

        $query = (new Query())
            ->select('tc.id, tc.title')
            ->from('tour_core AS tc')
            ->innerJoin('tour AS t', 't.tour_core_id = tc.id')
            ->where(['>=', 't.start_date', date('Y-m-d')])
            ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['tc.partner_id' => $modelWidget->pa_user_id])
            ->andWhere(['is', 't.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['>=', 't.status', \common\models\Tour::STATUS_ENABLED])
            ->groupBy('tc.id');

        if ($fromCityId) {
            $query->innerJoin('tour_core_city AS tcc', 'tcc.tour_core_id = tc.id');
            $query->andWhere(['=', 'tcc.city_id', $fromCityId]);
        }

        return $query->all();
    }


}
