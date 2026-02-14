<?php

namespace frontend\widgets;

use common\models\Tour;
use common\models\TourCore;
use common\models\tour\TourNearestStatistic;
use yii\base\Widget;
use DateInterval;
use DateTime;

class TourNearest extends Widget
{
    public function run()
    {
        $modelStatistic = TourNearestStatistic::find()->all();

        $data = Tour::find()
            ->alias('t')
            ->joinWith(['tourCore AS tc'])
            ->with([
                'guide', 'tourCore.tourCoreOneCityFrom.city', 'tourCore.tourCoreOneCityTo.city',
                'tourCore.package'
            ])
            ->orderBy(['t.start_date' => SORT_ASC])
            ->where(['>=', 't.start_date', date('Y-m-d')])
            ->andWhere(['>=', 't.status', Tour::STATUS_ENABLED])
            ->andWhere(['tc.is_flight' => TourCore::IS_FLIGHT])
            ->andWhere(['is', 't.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->all();

        if ($data) {
            foreach ($data as $key => $itemTour) {
                if ($itemTour) {
                    foreach ($itemTour->tourFlightsDeparture as $itemTourFlightsDeparture) {
                        $currentDateTime = new DateTime();
                        $currentDateTime->add(new DateInterval('PT8H'));

                        $dateDeparture = $itemTourFlightsDeparture->date . ' ' . $itemTourFlightsDeparture->dep_time;

                        if ($dateDeparture <= $currentDateTime->format('Y-m-d H:i:s')) {
                            unset($data[$key]);
                        }
                    }
                }
            }
        }

        $dataWithGuides = [];

        foreach ($data as $key => $item) {
            if ($item->tourCore->guide_id != 0) {
                $dataWithGuides[] = [
                    'item' => $item,
                    'guide' => $item->guide ?? $item->tourCore->guide,
                ];
            }
        }

        return $this->render('tour/nearest', [
            'data' => $dataWithGuides,
            'newData' => $dataWithGuides,
            'modelStatistic' => $modelStatistic,
        ]);
    }
}
