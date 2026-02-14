<?php

namespace backend\controllers\tour;

use Yii;
use yii\db\Exception;
use yii\web\Controller;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use common\models\TourCore;
use common\models\City;
use common\models\TourHotel;
use backend\models\form\tour\ImportForm;
use common\models\Tour;
use common\models\tour\TourMadinahMakkah;
use common\models\TourAccommodation;
use common\models\TourFlight;
use common\models\TourTransport;
use common\models\tour\TourBasketInfo;

/**
 * Import tour
 */
class ImportController extends Controller
{
    const TAB_INDEX_TOUR = 0;
    const TAB_INDEX_INSTANCE_TOUR = 1;
    const TAB_INDEX_INSTANCE_TOUR_DEPARTURE = 2;
    const TAB_INDEX_INSTANCE_TOUR_ARRIVAL = 3;
    const TAB_INDEX_INSTANCE_TOUR_ACCOMMODATION = 4;
    const TAB_INDEX_INSTANCE_TOUR_TRANSPORT = 5;
    const TAB_INDEX_INSTANCE_TOUR_MADINAH = 6;
    const TAB_INDEX_INSTANCE_TOUR_MAKKAH = 7;
    const TAB_INDEX_INSTANCE_TOUR_BASKET_INFO_DEPARTURE = 8;

    private $spreadsheet;
    private $tours = [];
    private $instanceTours = [];
    private $departures = [];
    private $arrivals = [];
    private $accommodations = [];
    private $transports = [];
    private $madinahs = [];
    private $makkahs = [];
    private $basketInfoDeparture = [];

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Reader\Exception
     */
    public function actionMain()
    {
        $this->loadSpreadsheet();
        $this->loadExcelTours();

        return $this->redirect(['tour-core/index']);
    }

    private function loadExcelTours()
    {
        foreach ($this->tours as $excelTourRow) {
            $transaction = Yii::$app->db->beginTransaction();

            try {
                $modelTourCore = $this->createCoreTour($excelTourRow);
                $this->createTourHotel($excelTourRow, $modelTourCore);
                $this->createTour($modelTourCore);

                $transaction->commit();
            } catch (Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }
    }

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Reader\Exception
     */
    private function loadSpreadsheet()
    {
        if (!Yii::$app->request->isPost) {
            throw new Exception('Вы не выбрали файлы для мипорта');
        }

        $excelFilePath = (new ImportForm())->upload();

        $reader = new Xlsx();
        $reader->setReadDataOnly(true);
        $this->spreadsheet = $reader->load($excelFilePath);

        if (empty($this->spreadsheet)) {
            throw new Exception('Файл импорта не загружен');
        }

        $this->loadTours();
        $this->loadInstanceTours();
        $this->loadDepartures();
        $this->loadArrivals();
        $this->loadAccommodations();
        $this->loadTransports();
        $this->loadMadinahs();
        $this->loadMakkahs();
        $this->loadBasketInfoDeparture();

        unlink($excelFilePath);
    }

    /**
     * @return void
     * @throws Exception
     */
    private function loadTours(): void
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_TOUR);
        $this->tours = $sheet->toArray();
        unset($this->tours[0]);

        if (empty($this->tours)) {
            throw new Exception('В файле нету туров');
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    private function loadInstanceTours(): void
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR);
        $this->instanceTours = $sheet->toArray();
        unset($this->instanceTours[0]);

        if (empty($this->instanceTours)) {
            throw new Exception('В файле нету экземпляра тура');
        }

        foreach ($this->instanceTours as &$item) {
            $item[1] = !empty($item[1]) ? $this->formatDate($item[1]) : '';
        }
    }

    private function loadDepartures(): void
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR_DEPARTURE);
        $this->departures = $sheet->toArray();
        unset($this->departures[0]);

        if (empty($this->departures)) {
            throw new Exception('В файле нету вылета');
        }

        foreach ($this->departures as &$item) {
            $item[1] = !empty($item[1]) ? $this->formatDate($item[1]) : '';
            $item[2] = !empty($item[2]) ? $this->formatDate($item[2]) : '';
            $item[3] = !empty($item[3]) ? $this->formatDate($item[3], 'H:i') : '';
            $item[6] = !empty($item[6]) ? $this->formatDate($item[6], 'H:i') : '';
        }
    }

    private function loadArrivals(): void
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR_ARRIVAL);
        $this->arrivals = $sheet->toArray();
        unset($this->arrivals[0]);

        if (empty($this->arrivals)) {
            throw new Exception('В файле нету прилета');
        }

        foreach ($this->arrivals as &$item) {
            $item[1] = !empty($item[1]) ? $this->formatDate($item[1]) : '';
            $item[2] = !empty($item[2]) ? $this->formatDate($item[2]) : '';
            $item[3] = !empty($item[3]) ? $this->formatDate($item[3], 'H:i') : '';
            $item[6] = !empty($item[6]) ? $this->formatDate($item[6], 'H:i') : '';
        }
    }

    private function loadAccommodations(): void
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR_ACCOMMODATION);
        $this->accommodations = $sheet->toArray();
        unset($this->accommodations[0]);

        if (empty($this->accommodations)) {
            throw new Exception('В файле нету проживания');
        }

        foreach ($this->accommodations as &$item) {
            $item[2] = !empty($item[2]) ? $this->formatDate($item[2]) : '';
            $item[5] = !empty($item[5]) ? $this->formatDate($item[5]) : '';
        }
    }

    private function loadTransports(): void
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR_TRANSPORT);
        $this->transports = $sheet->toArray();
        unset($this->transports[0]);

        if (empty($this->transports)) {
            throw new Exception('В файле нету транспорта');
        }

        foreach ($this->transports as &$item) {
            $item[2] = !empty($item[2]) ? $this->formatDate($item[2]) : '';
        }
    }

    private function loadMadinahs()
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR_MADINAH);
        $this->madinahs = $sheet->toArray();
        unset($this->madinahs[0]);

        if (empty($this->madinahs)) {
            throw new Exception('В файле нету madinah');
        }
    }

    private function loadMakkahs()
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR_MAKKAH);
        $this->makkahs = $sheet->toArray();
        unset($this->makkahs[0]);

        if (empty($this->makkahs)) {
            throw new Exception('В файле нету madinahs');
        }
    }

    private function loadBasketInfoDeparture()
    {
        $sheet = $this->spreadsheet->getSheet(self::TAB_INDEX_INSTANCE_TOUR_BASKET_INFO_DEPARTURE);
        $this->basketInfoDeparture = $sheet->toArray();
        unset($this->basketInfoDeparture[0]);

        if (empty($this->basketInfoDeparture)) {
            throw new Exception('В файле нету отправления');
        }
    }

    private function formatDate($date, $format = "Y-m-d")
    {
        $unix_date = ($date - 25569) * 86400;
        $date = 25569 + ($unix_date / 86400);
        $unix_date = ($date - 25569) * 86400;

        return gmdate($format, $unix_date);
    }

    /**
     * @param $excelTourRow
     * @return TourCore
     * @throws Exception
     */
    private function createCoreTour($excelTourRow)
    {
        $modelTourCore = new TourCore([
            'title' => $this->getDateExcelTour($excelTourRow, 'title'),
            'from_country_id' => $this->getDateExcelTour($excelTourRow, 'countryDeparture'),
            'from_city_id' => $this->getDateExcelTour($excelTourRow, 'cityDepartureId'),
            'country_id' => $this->getDateExcelTour($excelTourRow, 'countryArrivalId'),
            'status' => $this->getDateExcelTour($excelTourRow, 'statusId'),
            'number_of_nights' => $this->getDateExcelTour($excelTourRow, 'numberOfNights'),
            'type_tour' => $this->getDateExcelTour($excelTourRow, 'typeTourId'),
        ]);

        if ($modelTourCore->save()) {
            return $modelTourCore;
        }

        throw new Exception('Не удалось добавить TourCore');
    }

    private function getDateExcelTour($excelTourRow, $key)
    {
        $cityDepartureId = (int)$excelTourRow[1];
        $modelCity = City::find()->select('country_id')->where(['id' => $cityDepartureId])->one();
        if (empty($modelCity)) {
            throw new Exception('Не удалось найти страну');
        }

        $result = [
            'title' => $excelTourRow[0],
            'cityDepartureId' => $cityDepartureId,
            'countryDeparture' => $modelCity->country_id,
            'countryArrivalId' => (int)$excelTourRow[2],
            'statusId' => (int)$excelTourRow[4],
            'numberOfNights' => (int)$excelTourRow[3],
            'typeTourId' => (int)$excelTourRow[5],
        ];

        if (isset($result[$key])) {
            return $result[$key];
        }

        throw new Exception('Не удалось найти ключ значение в таблице, ключ =  ' . $key);
    }

    private function createTourHotel($excelTourRow, TourCore $modelTourCore)
    {
        $hotels = [];
        if (!empty($excelTourRow[6])) {
            foreach (explode(';', $excelTourRow[6]) as $item) {
                $hotels[] = (int)$item;
            }
        }

        foreach ($hotels as $hotelId) {
            $modelTourCoreHotel = new TourHotel([
                'tour_core_id' => $modelTourCore->id,
                'hotel_id' => $hotelId,
            ]);

            if (!$modelTourCoreHotel->save()) {
                throw new Exception('Не удалось сохранить отель тура');
            };
        }
    }

    /**
     * @throws Exception
     */
    private function createTour(TourCore $modelTourCore)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTourCore->title) {
                $date = date('Y-m-d', strtotime($instanceTour[1]));

                $modelTour = new Tour([
                    'tour_core_id' => $modelTourCore->id,
                    'start_date' => $date,
                    'number_of_seats' => (int)$instanceTour[2],
                    'status' => (int)$instanceTour[3],
                    'type_tour' => (int)$instanceTour[4],
                ]);

                if (!$modelTour->save()) {
                    throw new Exception('Не удалось сохранить экземпляра тура');
                }

                $this->createDeparture($modelTour);
                $this->createArrival($modelTour);
                $this->createAccommodations($modelTour);
                $this->createTransports($modelTour);
                $this->createMadinahs($modelTour);
                $this->createMakkahs($modelTour);
                $this->createBasketInfoDeparture($modelTour);
            }
        }
    }

    private function createDeparture(Tour $modelTour)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTour->tourCore->title) {
                foreach ($this->departures as $departure) {
                    $date = date('Y-m-d', strtotime($departure[1]));
                    $depTime = !empty($departure[3]) ? $this->formatDate($departure[3], 'H:i') : '';
                    $arrTime = !empty($departure[6]) ? $this->formatDate($departure[6], 'H:i') : '';

                    $modelTourFlight = new TourFlight([
                        'tour_id' => $modelTour->id,
                        'type' => 1,
                        'date' => $date,
                        'number' => (string)$departure[4],
                        'from' => $departure[2],
                        'to' => (string)$departure[5],
                        'dep_time' => $depTime,
                        'arr_time' => $arrTime,
                    ]);

                    if (!$modelTourFlight->save()) {
                        throw new Exception('Не удалось сохранить вылет:' . print_r($modelTourFlight->getErrors(), 1));
                    }
                }
            }
        }
    }

    private function createArrival(Tour $modelTour)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTour->tourCore->title) {
                foreach ($this->arrivals as $arrival) {
                    $date = date('Y-m-d', strtotime($arrival[1]));
                    $depTime = !empty($arrival[3]) ? $this->formatDate($arrival[3], 'H:i') : '';
                    $arrTime = !empty($arrival[6]) ? $this->formatDate($arrival[6], 'H:i') : '';

                    $modelTourFlight = new TourFlight([
                        'tour_id' => $modelTour->id,
                        'type' => 2,
                        'date' => $date,
                        'number' => (string)$arrival[4],
                        'from' => $arrival[2],
                        'to' => (string)$arrival[5],
                        'dep_time' => $depTime,
                        'arr_time' => $arrTime,
                    ]);

                    if (!$modelTourFlight->save()) {
                        throw new Exception('Не удалось сохранить прилет:' . print_r($modelTourFlight->getErrors(), 1));
                    }
                }
            }
        }
    }

    private function createAccommodations(Tour $modelTour)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTour->tourCore->title) {
                foreach ($this->accommodations as $accommodation) {
                    $checkIn = date('Y-m-d', strtotime($accommodation[2]));
                    $checkOut = date('Y-m-d', strtotime($accommodation[5]));

                    $modelTourAccommodation = new TourAccommodation([
                        'tour_id' => $modelTour->id,
                        'city' => (string)$accommodation[1],
                        'name' => (string)$accommodation[4],
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'meal' => (string)$accommodation[3],
                        'type_of_room' => (string)$accommodation[6],
                    ]);

                    if (!$modelTourAccommodation->save()) {
                        throw new Exception('Не удалось сохранить проживание:' . print_r($modelTourAccommodation->getErrors(), 1));
                    }
                }
            }
        }
    }

    private function createTransports(Tour $modelTour)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTour->tourCore->title) {
                foreach ($this->transports as $transport) {
                    $dateTime = date('Y-m-d', strtotime($transport[2]));

                    $modelTourTransport = new TourTransport([
                        'tour_id' => $modelTour->id,
                        'from' => (string)$transport[1],
                        'to' => (string)$transport[4],
                        'date_time' => $dateTime,
                        'flight_number' => (string)$transport[5],
                        'bus' => (string)$transport[3],
                    ]);

                    if (!$modelTourTransport->save()) {
                        throw new Exception('Не удалось сохранить транспорт:' . print_r($modelTourTransport->getErrors(), 1));
                    }
                }
            }
        }
    }

    private function createMadinahs(Tour $modelTour)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTour->tourCore->title) {
                foreach ($this->madinahs as $madinah) {
                    $modelTourMadinahMakkah = new TourMadinahMakkah([
                        'tour_id' => $modelTour->id,
                        'type' => 1,
                        'double' => (string)$madinah[1],
                        'triple' => (string)$madinah[4],
                        'quadra' => (string)$madinah[2],
                        'male' => (int)$madinah[5],
                        'female' => (int)$madinah[3],
                        'total' => (int)$madinah[6],
                    ]);

                    if (!$modelTourMadinahMakkah->save()) {
                        throw new Exception('Не удалось сохранить madinah:' . print_r($modelTourMadinahMakkah->getErrors(), 1));
                    }
                }
            }
        }
    }

    private function createMakkahs(Tour $modelTour)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTour->tourCore->title) {
                foreach ($this->makkahs as $makkah) {
                    $modelTourMadinahMakkah = new TourMadinahMakkah([
                        'tour_id' => $modelTour->id,
                        'type' => 2,
                        'double' => (string)$makkah[1],
                        'triple' => (string)$makkah[4],
                        'quadra' => (string)$makkah[2],
                        'male' => (int)$makkah[5],
                        'female' => (int)$makkah[3],
                        'total' => (int)$makkah[6],
                    ]);

                    if (!$modelTourMadinahMakkah->save()) {
                        throw new Exception('Не удалось сохранить makkah:' . print_r($modelTourMadinahMakkah->getErrors(), 1));
                    }
                }
            }
        }
    }

    private function createBasketInfoDeparture(Tour $modelTour)
    {
        foreach ($this->instanceTours as $instanceTour) {
            if ($instanceTour[0] === $modelTour->tourCore->title) {
                foreach ($this->basketInfoDeparture as $basketInfoDeparture) {
                    $modelTourBasketInfo = new TourBasketInfo([
                        'tour_id' => $modelTour->id,
                        'type' => TourBasketInfo::TYPE_VOYAGE,
                        'title' => $basketInfoDeparture[1],
                    ]);

                    if (!$modelTourBasketInfo->save()) {
                        throw new Exception('Не удалось сохранить отправление:' . print_r($modelTourBasketInfo->getErrors(), 1));
                    }

                    $modelTourBasketInfo = new TourBasketInfo([
                        'tour_id' => $modelTour->id,
                        'type' => TourBasketInfo::TYPE_TIME,
                        'title' => $basketInfoDeparture[2],
                    ]);

                    if (!$modelTourBasketInfo->save()) {
                        throw new Exception('Не удалось сохранить отправление:' . print_r($modelTourBasketInfo->getErrors(), 1));
                    }
                }
            }
        }
    }
}



