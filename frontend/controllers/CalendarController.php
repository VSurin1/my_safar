<?php


namespace frontend\controllers;


use common\helpers\CurrencyHelper;
use common\models\Tour;
use common\models\tour\TourNight;
use DateTime;
use frontend\models\form\TourForm;
use Yii;
use yii\base\BaseObject;
use yii\data\ArrayDataProvider;
use yii\helpers\Json;
use yii\web\Controller;

class CalendarController extends Controller
{
    const RESERV = 0;
    const ACTICE = 1;
    const UNDEFINED = 2;

    private $pageSize = 100000;

    public function actionGetDays()
    {
        $datesToCheck = $this->generateTourDatesToCheck(Yii::$app->request->get());

        $prev = Yii::$app->request->get('prev');
        $next = Yii::$app->request->get('next');

        $mounths = $this->getMounth($datesToCheck, $prev, $next);
        $html = $this->renderPartial('@app/views/layouts/calendar/_calendar_days', [
            'mounths' => $mounths,
            'currency' => CurrencyHelper::getCurrentCurrency()
        ]);

        return Json::encode([
            'prev' => $this->isPrev($mounths, $next),
            'html' => $html,
        ]);
    }

    public function actionGetAllDays()
    {
        $prev = Yii::$app->request->get('prev');
        $next = Yii::$app->request->get('next');
        $name = Yii::$app->request->get('name');

        $mounths = $this->getMounth([], $prev, $next);
        $html = $this->renderPartial('@app/components/calendars/calendarFullDays/views/calendar', [
            'mounths' => $mounths,
            'name' => $name,
        ]);

        return Json::encode([
            'prev' => $this->isPrev($mounths, $next),
            'html' => $html
        ]);
    }

    public function getMounth($inputDates, $prev = null, $next = null)
    {
        $monthNames = $this->getMountsTitle();

        if (isset($prev)) {
            $currentMonth = date('m', strtotime($prev));
            $currentMonth -= 2;

            $currentYear = date('Y', strtotime($prev));
            $currentNextYear = date('Y', strtotime($prev));                        

            if ($currentMonth < 1) {
                $currentMonth = 12;
                $currentYear -= 1;       
            }
        } elseif (isset($next)) {
            $currentMonth = date('m', strtotime($next));
            $currentMonth += 1;

            $currentYear = date('Y', strtotime($next));
            $currentNextYear = date('Y', strtotime($next));
            if ($currentMonth > 11) {
                $currentNextYear += 1;             
            }

            if ($currentMonth > 12) {
                $currentYear += 1;
                $currentMonth = 1;
            }
        } else {
            $currentMonth = date('m');
            $currentNextYear = date('Y');
            if ($currentMonth == 12) {
                $currentNextYear = date('Y') + 1;
            }
            $currentYear = date('Y');
        }

        $currentMonth = sprintf('%02d', $currentMonth);
        $numDaysInCurrentMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        $firstDayOfNextMonth = date("$currentNextYear-m-d", strtotime('first day of next month', strtotime("$currentYear-$currentMonth-01")));
        $nextMonth = date('m', strtotime($firstDayOfNextMonth));
        $nextYear = date('Y', strtotime($firstDayOfNextMonth));
        $numDaysInNextMonth = cal_days_in_month(CAL_GREGORIAN, $nextMonth, $nextYear);

        $data = [];
        $mounts[] = [
            'year' => $currentYear,
            'month' => $currentMonth,
            'days' => $numDaysInCurrentMonth,
            'type' => 'current'
        ];

        $mounts[] = [
            'year' => $nextYear,
            'month' => $nextMonth,
            'days' => $numDaysInNextMonth,
            'type' => 'next'
        ];

        foreach ($mounts as $item) {
            for ($i = 1; $i <= $item['days']; $i++) {
                $day = date('d', strtotime("{$item['year']}-{$item['month']}-$i"));
                $fullDate = date('d.m.Y', strtotime("{$item['year']}-{$item['month']}-$i"));
                $week = date('W', strtotime("{$item['year']}-{$item['month']}-$i"));
                $dayOfWeek = date('N', strtotime("{$item['year']}-{$item['month']}-$i"));

                if (!isset($data[$item['type']]['weeks'][$week])) {
                    $data[$item['type']]['weeks'][$week] = array_fill(1, 7, [
                        'full_date' => $fullDate,
                        'status' => $this::UNDEFINED,
                    ]);
                }

                if (array_key_exists($fullDate, $inputDates)) {
                    $status = $this::ACTICE;
                    $param = $inputDates[$fullDate];
                } else {
                    $status = $this::RESERV;
                    $param = [
                        'price' => 0,
                        'number_of_nights' => 0
                    ];
                }

                $data[$item['type']]['year'] = $item['year'];
                $data[$item['type']]['month'] = $monthNames[$item['month']];
                $data[$item['type']]['month_num'] = $item['month'];
                $data[$item['type']]['weeks'][$week][$dayOfWeek] = [
                    'date' => $day,
                    'full_date' => $fullDate,
                    'status' => $status,
                    'price' => $param['price'],
                    'number_of_nights' => $param['number_of_nights'],
                ];
            }
        }

        return [
            'current' => $data['current'],
            'next' => $data['next'],
        ];
    }

    public function getMountsTitle()
    {
        return [
            '01' => Yii::t('app', 'Январь'),
            '02' => Yii::t('app', 'Февраль'),
            '03' => Yii::t('app', 'Март'),
            '04' => Yii::t('app', 'Апрель'),
            '05' => Yii::t('app', 'Май'),
            '06' => Yii::t('app', 'Июнь'),
            '07' => Yii::t('app', 'Июль'),
            '08' => Yii::t('app', 'Август'),
            '09' => Yii::t('app', 'Сентябрь'),
            '10' => Yii::t('app', 'Октябрь'),
            '11' => Yii::t('app', 'Ноябрь'),
            '12' => Yii::t('app', 'Декабрь')
        ];
    }

    public function isPrev($mounths, $next)
    {
        $month = date('m');

        if ($mounths["current"]["month_num"] > $month) {
            return 1;
        }

        return 0;
    }

    public function actionGetAvailableDaysList()
    {
        $date = Yii::$app->request->get('date');

        return Json::encode(TourNight::getAvailableDaysOnDate($date));
    }

    public function actionGetNearestTour()
    {
        $date = Yii::$app->request->get('date');

        $nearestTour = Tour::getNearestTour();
        foreach (Tour::getNearestTour()->tourCore->tourCoreCity as $item) {
            if ($item->type == 2) {
                $toCityID = $item->city_id;
            }
            if ($item->type == 1) {
                $fromCityID = $item->city_id;
            }
        }
        $response = [
            'start_date' => $nearestTour->start_date,
            'from_city_id' => $fromCityID,
            'to_city_id' => $toCityID
        ];

        return Json::encode($response);
    }

    public function actionCheckExistsTours()
    {
        $request = Yii::$app->request->get();
        unset($request['TourForm']['number_of_nights']);

        $datesToCheck = $this->generateTourDatesToCheck($request);
        $date = array_keys($datesToCheck)[0];

        $options = [
            'from_city_id' => $request['TourForm']['from_city'],
            'to_city_id' => $request['TourForm']['to_city']
        ];
        $nights = TourNight::getAvailableDaysOnDate($date, $options);
        return Json::encode([
            'tourCount' => count($datesToCheck),
            'datesToCheck' => $date,
            'nights' => $nights
        ]);

    }

    private function generateTourDatesToCheck($request)
    {
        $modelTourForm = new TourForm();
        if ($modelTourForm->load($request)) {
            if ($modelTourForm->getRequestId()) {
                $allModels = $modelTourForm->find(true);
            } else {
                $allModels = $modelTourForm->find(true);
            }

            $dataProvider = new ArrayDataProvider([
                'allModels' => $allModels,
                'pagination' => [
                    'pageSize' => $this->pageSize,
                ],
            ]);

            $datesToCheck = [];
            foreach ($dataProvider->getModels() as $model) {
                foreach ($model->tours as $tour) {
                    $modelTourForm->setTour($tour);

                    $tourCore = $tour->tourCore;

                    $price = CurrencyHelper::convertToCurrentCurrency($modelTourForm->getPrice());
                    $date = date('d.m.Y', strtotime($tour->startDate));
                    $datesToCheck[$date] = [
                        'price' => $price,
                        'number_of_nights' => $tourCore->number_of_nights
                    ];
                }
            }
        }

        return $datesToCheck;
    }

}