<?php

namespace backend\traits\tour;

use Yii;
use common\models\Tour;
use common\models\tour\TourAirline;
use common\models\tour\TourBasketInfo;
use common\models\tour\TourMadinahMakkah;
use common\models\TourAccommodation;
use common\models\TourFlight;
use common\models\TourTransfer;
use common\models\TourTransport;
use yii\base\Exception;
use yii\helpers\BaseFileHelper;

trait CopyTourTrait
{
    /**
     * Копирование даты на тур
     *
     * @param Tour $tour
     * @param int $tourCoreId
     * @return void
     * @throws Exception
     */
    public function copyTour(Tour $tour, int $tourCoreId)
    {
        $cloneTour = $tour->getAttributes(null, ['id']);
        $cloneTour = new Tour($cloneTour);
        $cloneTour->tour_core_id = $tourCoreId;
        $cloneTour->save(false);

        if (!is_dir(Yii::getAlias('@frontend') . '/web/uploads/tour/' . $cloneTour->id)) {
            BaseFileHelper::createDirectory(
                Yii::getAlias('@frontend') . '/web/uploads/tour/' . $cloneTour->id
            );
        }

        if (is_dir(Yii::getAlias('@frontend') . '/web/uploads/tour/' . $tour->id)) {
            BaseFileHelper::copyDirectory(
                Yii::getAlias('@frontend') . '/web/uploads/tour/' . $tour->id,
                Yii::getAlias('@frontend') . '/web/uploads/tour/' . $cloneTour->id
            );
        }

        foreach ($tour->tourAccommodation as $tourAccommodation) {
            $cloneTourAccommodation = $tourAccommodation->getAttributes();
            unset($cloneTourAccommodation['id']);
            $cloneTourAccommodation['tour_id'] = $cloneTour->id;
            $cloneTourAccommodation = new TourAccommodation($cloneTourAccommodation);
            $cloneTourAccommodation->save(false);
        }

        foreach ($tour->tourAirline as $tourAirline) {
            $cloneTourAirline = $tourAirline->getAttributes();
            unset($cloneTourAirline['id']);
            $cloneTourAirline['tour_id'] = $cloneTour->id;
            $cloneTourAirline = new TourAirline($cloneTourAirline);
            $cloneTourAirline->save(false);
        }

        foreach ($tour->tourBasketInfo as $tourBasketInfo) {
            $cloneTourBasketInfo = $tourBasketInfo->getAttributes();
            unset($cloneTourBasketInfo['id']);
            $cloneTourBasketInfo['tour_id'] = $cloneTour->id;
            $cloneTourBasketInfo = new TourBasketInfo($cloneTourBasketInfo);
            $cloneTourBasketInfo->save(false);
        }

        foreach ($tour->tourFlights as $tourFlight) {
            $cloneTourFlight = $tourFlight->getAttributes();
            unset($cloneTourFlight['id']);
            $cloneTourFlight['tour_id'] = $cloneTour->id;
            $cloneTourFlight = new TourFlight($cloneTourFlight);
            $cloneTourFlight->save(false);
        }

        foreach ($tour->tourMadinahMakkah as $tourMadinahMakkah) {
            $cloneTourMadinahMakkah = $tourMadinahMakkah->getAttributes();
            unset($cloneTourMadinahMakkah['id']);
            $cloneTourMadinahMakkah['tour_id'] = $cloneTour->id;
            $cloneTourMadinahMakkah = new TourMadinahMakkah($cloneTourMadinahMakkah);
            $cloneTourMadinahMakkah->save(false);
        }

        foreach ($tour->tourTransfers as $tourTransfer) {
            $cloneTourTransfer = $tourTransfer->getAttributes();
            unset($cloneTourTransfer['id']);
            $cloneTourTransfer['tour_id'] = $cloneTour->id;
            $cloneTourTransfer = new TourTransfer($cloneTourTransfer);
            $cloneTourTransfer->save(false);
        }

        foreach ($tour->tourTransport as $tourTransport) {
            $cloneTourTransport = $tourTransport->getAttributes();
            unset($cloneTourTransport['id']);
            $cloneTourTransport['tour_id'] = $cloneTour->id;
            $cloneTourTransport = new TourTransport($cloneTourTransport);
            $cloneTourTransport->save(false);
        }
    }
}