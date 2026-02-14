<?php

namespace frontend\controllers;

use common\models\guide\Guide;
use common\helpers\CurrencyHelper;
use common\models\modules\ModulesState;
use common\models\RoomTypePlacement;
use common\models\Tour;
use common\models\TourBasket;
use common\models\TourCore;
use common\models\ExchangeRate;
use Yii;
use common\models\Resort;
use frontend\models\form\TourForm;
use common\models\modules\ModuleSettings;
use yii\data\ArrayDataProvider;
use yii\db\Query;
use yii\web\Controller;
use common\models\City;
use common\models\Hotel;
use yii\helpers\Json;
use backend\models\search\TransferType;
use yii\helpers\ArrayHelper;
use frontend\components\behaviors\BootstrapBehavior;
use yii\web\NotFoundHttpException;
use DateInterval;
use DateTime;
use yii\web\Response;
use kartik\mpdf\Pdf;

/**
 * TourController
 *
 * @method BootstrapBehavior clearAssets
 */
class TourController extends Controller
{
    private $pageSize = 5;

    public function behaviors()
    {
        return [
            BootstrapBehavior::class,
        ];
    }

    public function actionIndex()
    {
        $this->clearAssets();
        Yii::$app->basket->flushAll();
        Yii::$app->basket->deleteBasketTourist();
        $this->view->params['headerName'] = '_header-toru-search';
        $this->layout = 'template_first/main';

        $modelTourForm = new TourForm();

        return $this->renderTours($modelTourForm);
    }

    public function actionView($id)
    {
        $this->clearAssets();
        $this->layout = 'template_first/main';
        $model = Tour::findOne($id);
        $modelTourCore = $this->getModelTourCore($model->tourCore->id);

        $tourBaskets = TourBasket::createFromModels([$model]);

        foreach ($tourBaskets as $key => $tourBasket) {
            if ($tourBasket->flights) {
                foreach ($tourBasket->flights->planeFlightRoutes as $planeFlightRoute) {
                    if ($planeFlightRoute->fewerAvailablePlaces < $tourBasket->flights->numberOfPassengers) {
                        unset($tourBaskets[$key]);
                    }
                }
            }
        }

        return $this->render('view', ['modelTourCore' => $modelTourCore, 'tourBaskets' => $tourBaskets]);
    }

    public function actionUpdateTourResults()
    {
        $model = new TourForm();
        $scenario = Yii::$app->request->get('scenario', $model::SCENARIO_DEFAULT);
        $requestId = Yii::$app->request->get('requestId', false);
        $count = Yii::$app->request->get('count', -1);

        if (intval($count) < $this->pageSize) {
            $count = $this->pageSize;
        }

        if (!$requestId) {
            return;
        }

        $data = $model->findByRequestId($requestId);

        $dataProvider = new ArrayDataProvider([
            'allModels' => $data,
            'pagination' => [
                'pageSize' => $count,
            ],
        ]);

        $count = $data ? count($data) : 0;

        return $this->renderPartial('update-tour-results', [
            'scenario' => $scenario,
            'isProcessed' => $model->isProcessed,
            'dataProvider' => $dataProvider,
            'pageCount' => ceil($count / $this->pageSize),
            'resultsCount' => $count
        ]);
    }

    public function actionWithoutFlight()
    {
        $model = new TourForm();
        $model->scenario = TourForm::SCENARIO_WITHOUT_FLIGHTS;
        return $this->renderTours($model);
    }

    public function actionLastMinute()
    {
        $model = new TourForm();
        $model->scenario = TourForm::SCENARIO_LAST_MINUTE;

        $allModels = [];

        $dataProvider = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {

            $allModels = $model->find();

            $dataProvider = new ArrayDataProvider([
                'allModels' => $allModels,
                'pagination' => [
                    'pageSize' => 5,
                ],
            ]);
        }

        // TODO: move search res to separate file for ajax render
        /*if (Yii::$app->request->isAjax) {
            return $this->renderAjax('../basket/items/' . HotelBasket::TEMPLATE, [
                'dataProvider' => $dataProvider,
            ]);
        }*/

        $count = $allModels ? count($allModels) : 0;

        return $this->render('index', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'pageCount' => ceil($count / $this->pageSize),
            'resultsCount' => $count
        ]);
    }

    public function actionGetCities()
    {
        $countryId = Yii::$app->request->get('id', false);
        $cities = City::getArrayDeparturesForDropdown($countryId);
        return Json::encode($cities);
    }

    public function actionGetHotelInformation()
    {
        $hotelId = Yii::$app->request->get('id', false);
        $info = Yii::$app->sletat->xmlGate->GetHotelInformation($hotelId);
        return $this->renderPartial('hotel', [
            'model' => $info,
            'tourId' => Yii::$app->request->get('tourId', '')
        ]);
    }

    public function actionGetResorts()
    {
        $countryId = Yii::$app->request->get('id', false);
        $resorts = [];

        if ($countryId > 0) {
            $resorts = Resort::getArrayForDropdown($countryId);
        }
        return Json::encode($resorts);
    }

    public function actionGetArrivalCities()
    {
        $countryId = Yii::$app->request->get('id', false);
        $cities = City::getArrayArrivalsForDropdown($countryId);
        return Json::encode($cities);
    }

    public function actionGetHotels()
    {
        $resortId = Yii::$app->request->get('id', false);
        $hotels = [];

        if ($resortId > 0) {
            $hotels = Hotel::getArrayForDropdownForResort($resortId);
        }
        return Json::encode($hotels);
    }

    public function actionGetTransferType()
    {
        $hotelId = Yii::$app->request->get('id', false);
        $transferTypes = [];

        if ($hotelId > 0) {
            $transferTypes = [0 => 'Не выбрано'] + ArrayHelper::getColumn(
                    TransferType::find()
                        ->select(['title', 'id'])
                        ->indexBy('id')
                        ->asArray()
                        ->all(),
                    'title'
                );
        }

        return Json::encode($transferTypes);
    }

    public function actionGetDateTours()
    {
        $model = new TourForm();
        $model->load(Yii::$app->request->get());
        $model->start_date = null;
        $model->start_time = null;
        $siteTours = $model->find();
        $result = [];
        foreach ($siteTours as $tour) {
            $result[] = date('j.n.Y', strtotime($tour->startDate));
            $result[] = date('H:i', strtotime($tour->start_time));
        }

        return Json::encode($result);
    }

    private function renderTours(TourForm $modelTourForm)
    {
        $dataProvider = null;

        if ($modelTourForm->load(Yii::$app->request->get())) {
            if (empty($modelTourForm->food)) {
                $modelTourForm->food = 1;
            }
            $modelTourForm->getRequestId();
            $dataProvider = $modelTourForm->find2();
        }


        $tourNights = $this->getDays($modelTourForm->from_city, $modelTourForm->to_city, $modelTourForm->is_flight);
        $modelCurrency = ExchangeRate::find()->all();
        $tourPlacement = $modelTourForm->getPrimaryTypesRoomId();
        $tourModels = $dataProvider ? $dataProvider->getModels() : [];

        $keysForModule = [
            'installment_fix_price', 'first_financing_period', 'first_percentage',
            'second_financing_period', 'second_percentage', 'third_financing_period', 'third_percentage'
        ];

        $data = [
            'modelTourForm' => $modelTourForm,
            'dataProvider' => $dataProvider,
            'tourNights' => $tourNights,
            'roomTypePlacement' => RoomTypePlacement::getPackagesForDropdown(),
            'modelCurrency' => $modelCurrency,
            'graphicDate' => $this->getGraphicDate($dataProvider, $modelTourForm),
            'tourPlacement' => $tourPlacement,
            'tourBaskets' => TourBasket::createFromModelsWithKey($tourModels),
            'moduleStateInstallment' => ModulesState::getState(1),
            'valuesWithKeysForModule' => ModuleSettings::getValuesByKeys(1, $keysForModule),
        ];

        $this->view->params['tourHeaderFilter'] = $this->renderAjax('_tour_header-filter', $data);

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($dataProvider && $dataProvider->getCount()) {
                return [
                    'view' => $this->renderAjax('items/search-tour-items', $data),
                    'neighborDate' => $this->renderAjax('_price-neighbor-date-list', $data),
                    'graphics' => $this->renderAjax('_graphics', array_merge($data, ['loadJs' => true])),
                    'placement' => $this->renderAjax('_search-sidebar', $data),
                    'pageCount' => $dataProvider->getCount(),
                ];
            } else if ($modelTourForm->page > 1 && !$dataProvider->getCount()) {
                return [
                    'view' => '',
                ];
            }

            return [
                'view' => $this->renderAjax('_tour_404'),
                'neighborDate' => '',
                'graphics' => $this->renderAjax('_graphics', $data),
            ];
        }

        return $this->render('index', $data);
    }

    public function getTourFormNights($from_id, $to_id, $isFlight)
    {
        $query = (new Query())
            ->select(['tour_core.number_of_nights as days'])
            ->from('tour_core_city')
            ->leftJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id')
            ->leftJoin('tour', 'tour.tour_core_id = tour_core.id');

        if ($from_id && $to_id) {
            $cityIds = [$from_id, $to_id];
            $query->where(['and', ['in', 'city_id', $cityIds]]);
        } else {
            if ($from_id) {
                $cityIds = [$from_id];
                $query->where(['and',
                    ['in', 'city_id', $cityIds],
                    ['tour_core.from_city_id' => $from_id],
                ]);
            }

            if ($to_id) {
                $cityIds = [$to_id];
                $query->where(['and',
                    ['in', 'city_id', $cityIds],
                ]);
            }
        }

        if ($isFlight) {
            $query->andWhere(['tour_core.is_flight' => $isFlight]);
        }

        $query->andWhere(['>=', 'tour.start_date', date('Y-m-d')]);
        $query->groupBy('number_of_nights');

        $results = $query->all();

        $numberOfNightsArray = array_column($results, 'days');

        return $numberOfNightsArray;
    }

    /**
     * @param $id
     * @return TourCore
     * @throws NotFoundHttpException
     */
    protected function getModelTourCore($id)
    {
        $model = TourCore::findOne($id);

        if ($model) {
            return $model;
        }

        throw new NotFoundHttpException('Страница не найдена.');
    }

    private function getNearestDate($dataProvider, $modelTourForm)
    {
        if (!$dataProvider) {
            return '';
        }

        $tour = $dataProvider->getModels()[0];

        $tourCoreId = $tour->tour_core_id;
        $modelTour = Tour::find()
            ->joinWith(['tourCore AS tc'])
            ->where(['tour_core_id' => $tourCoreId])
            ->andWhere(['>=', 'tour.start_date', date('Y-m-d')])
            ->andWhere(['>=', 'tour.status', Tour::STATUS_ENABLED])
            ->andWhere(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->with(['tourCore', 'tourFlightsDeparture']);

        $dates = [];
        foreach ($modelTour->each() as $key => $tour) {
            $valid = true;

            foreach ($tour->tourFlightsDeparture as $itemTourFlightsDeparture) {
                $currentDateTime = new DateTime();
                $currentDateTime->add(new DateInterval('PT8H'));

                $dateDeparture = $itemTourFlightsDeparture->date . ' ' . $itemTourFlightsDeparture->dep_time;

                if ($dateDeparture <= $currentDateTime->format('Y-m-d H:i:s')) {
                    $valid = false;
                    break;
                }
            }

            if (!$valid) {
                // Exclude the record from the result set
                $modelTour->andWhere(['!=', 'tour.id', $tour->id]);
                continue;
            }

            $modelTourForm->setTour($tour);

            $dates[strtotime($tour->start_date)] = [
                'date' => date('d M', strtotime($tour->start_date)),
                'dateStart' => date('d.m.Y', strtotime($tour->start_date)),
                'price' => CurrencyHelper::convertToCurrentCurrency($modelTourForm->price),
                'number_of_nights' => $tour['tourCore']->number_of_nights,
                'number_of_seats' => $tour->number_of_seats,
                'guide' => $tour->guide ?? $tour->tourCore->guide,
            ];
        }

        ksort($dates);

        return $dates;
    }

    private function getGraphicDate($dataProvider, $modelTourForm)
    {
        if (!$dataProvider) {
            return '';
        }

        $modelTourWithoutTourCoreId = Tour::find()
            ->joinWith(['tourCore AS tc'])
            ->where(['>=', 'tour.start_date', date('Y-m-d')])
            ->andWhere(['>=', 'tour.status', Tour::STATUS_ENABLED])
            ->andWhere(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['<=', 'tour.start_date', date('Y-m-d', strtotime('+11 days'))])
            ->andFilterWhere(['=', 'tc.id', $modelTourForm->form_tour_id]);

        $dates = [];
        foreach ($modelTourWithoutTourCoreId->each() as $key => $tour) {
            $valid = true;

            foreach ($tour->tourFlightsDeparture as $itemTourFlightsDeparture) {
                $currentDateTime = new DateTime();
                $currentDateTime->add(new DateInterval('PT8H'));

                $dateDeparture = $itemTourFlightsDeparture->date . ' ' . $itemTourFlightsDeparture->dep_time;

                if ($dateDeparture <= $currentDateTime->format('Y-m-d H:i:s')) {
                    $valid = false;
                    break;
                }
            }

            if (!$valid) {
                // Exclude the record from the result set
                $modelTourWithoutTourCoreId->andWhere(['!=', 'tour.id', $tour->id]);
                continue;
            }

            $modelTourForm->setTour($tour);

            $fromCityId = $tour['tourCore']->tourCoreOneCityFrom->city->id;
            $numberOfNights = $tour['tourCore']->number_of_nights;
            $startDate = date('d.m.Y', strtotime($tour->start_date));

            $food = 0;
            if (in_array($tour['tourCore']->food, \common\models\TourCore::getFoodArray())) {
                $food = $tour['tourCore']->food;
            }

            $link = '/tour/index/?TourForm%5Bfrom_city%5D='.$fromCityId.'&TourForm%5Bform_tour_id%5D='.$tour['tourCore']->id.'&TourForm%5Bnumber_of_nights%5D='.$numberOfNights.'&TourForm%5Bnumber_of_adults%5D=1&TourForm%5Bnumber_of_children%5D=0&TourForm%5Bnumber_of_baby%5D=0&TourForm%5Btypes_room%5D=1&TourForm%5Bstart_date%5D='.$startDate.'&visa='.$tour['tourCore']->visa.'&food='.$food.'&frontend%5Cmodels%5Cform%5CTourForm%5Bhas_guide%5D=1&TourForm%5Btype_tour%5D=0&page_size=10';

            $dates[rand() . $tour->id] = [
                'tourName' => $tour['tourCore']->title,
                'date' => date('d M', strtotime($tour->start_date)),
                'dateStart' => date('d.m.Y', strtotime($tour->start_date)),
                'price' => CurrencyHelper::convertToCurrentCurrency($modelTourForm->price),
                'number_of_nights' => $tour['tourCore']->number_of_nights,
                'number_of_seats' => $tour->number_of_seats,
                'link' => $link
            ];
        }

        usort($dates, function($a, $b) {
            return strtotime($a['dateStart']) - strtotime($b['dateStart']);
        });

        ksort($dates);

        return $dates;
    }

    private function getGuidesByNearestDate($dataProvider, $modelTourForm)
    {
        $dates = $this->getNearestDate($dataProvider, $modelTourForm);
        $guideStatusProAndTop = [];
        $guideStatusNone = [];

        $firstItemDate = Yii::$app->request->queryParams['TourForm']["start_date"];

        foreach ($dates as $item) {
            if ($firstItemDate === $item['dateStart']) {
                continue;
            }

            if (!empty($item['guide'])) {
                if ($item['guide']->status > 0) {
                    $guideStatusProAndTop[] = $item;
                } else {
                    $guideStatusNone[] = $item;
                }
            }
        }

        usort($guideStatusProAndTop, function ($a, $b) {
            $statusA = $a['guide']['status'];
            $statusB = $b['guide']['status'];

            return $statusA - $statusB;
        });

        return array_merge($guideStatusProAndTop, $guideStatusNone);
    }

    public function actionSearchTourCities()
    {
        $request = Yii::$app->request->get();

        $data = ['message' => 'Hello, this is an Ajax response!'];

        return Json::encode($data);
    }

    /**
     * @param $from_id
     * @param $to_id
     * @param $isFlight
     * @return array
     */
    public function getDays($from_id, $to_id, $isFlight)
    {
        $query = (new Query());
        $query->select('tour_core.id, tour_core.number_of_nights as count, tour_core.is_flight');
        $query->from('tour_core_city');
        $query->leftJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id');
        $query->leftJoin('tour', 'tour.tour_core_id = tour_core.id');

        if ($from_id && $to_id) {
            $cityIds = [$from_id, $to_id];
            $query->where(['and', ['in', 'city_id', $cityIds]]);
        } else {

            if ($from_id) {
                $cityIds = [$from_id];
                $query->where(['and',
                    ['in', 'city_id', $cityIds],
                    ['tour_core.from_city_id' => $from_id],
                ]);
            }

            if ($to_id) {
                $cityIds = [$to_id];
                $query->where(['and',
                    ['in', 'city_id', $cityIds],
                ]);
            }
        }

        $query->andWhere(['tour_core.is_flight' => $isFlight]);
        $query->andWhere(['>=', 'tour.start_date', date('Y-m-d')]);
        $query->groupBy('tour_core.number_of_nights');
        $query->orderBy(['tour_core.number_of_nights' => SORT_ASC]);

        $results = $query->all();

        return $results;
    }

    public function actionUpdateDataLeaderGroup()
    { 
        $guideID = Yii::$app->request->get('id');
        $guide = Guide::findOne(['id' => $guideID]);

        return $this->renderAjax('guide/index', ['guide' => $guide]);
    }

    public function actionUpdateDataTourDescription()
    { 
        $tourCoreID = Yii::$app->request->get('id');
        $modelTourCore = TourCore::findOne(['id' => $tourCoreID]);

        return $this->renderAjax('tour-description/index', ['modelTourCore' => $modelTourCore]);
    }

    public function actionTourOptionsModal()
    {
        $tourID = Yii::$app->request->get('id');

        $modelTour = Tour::findOne($tourID);
        $modelTourCore = $modelTour->tourCore;

        return $this->renderAjax('modal/index', [
            'modelTour' => $modelTour,
            'modelTourCore' => $modelTourCore,
        ]);
    }

    public function actionTourProgramPdf()
    {
        $id = Yii::$app->request->get('id');
        $modelTourCore = $this->getModelTourCore($id);

        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        $pdf = new Pdf([
            'mode' => Pdf::MODE_UTF8,
            'destination' => Pdf::DEST_BROWSER,
            'content' => $this->renderPartial('tour-program-pdf', [
                'modelTourCore' => $modelTourCore
            ]),
            'options' => [

            ],
            'cssFile' => '@frontend/web/css/pdf/tour-program.css',
        ]);
        return $pdf->render();
    }

    public function actionGuide($id)
    {
        $guideID = Yii::$app->request->get('id');
        $guide = Guide::findOne(['id' => $guideID]);

        return $this->render('guide/index', ['guide' => $guide]);
    }
}
