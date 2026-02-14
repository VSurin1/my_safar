<?php

namespace backend\controllers\tour;

use common\models\City;
use common\models\Country;
use common\models\Hotel;
use yii\web\Controller;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

/**
 * Export tour
 */
class ExportController extends Controller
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
    const TAB_INDEX_INSTANCE_TOUR_CITY_DEPARTURE = 9;
    const TAB_INDEX_INSTANCE_TOUR_COUNTRY_TOUR = 10;
    const TAB_INDEX_INSTANCE_TOUR_HOTEL_TOUR = 11;

    private $spreadsheet;

    public function actionIndex()
    {

        $modelCity = City::find()->all();
        $modelCountry = Country::find()->all();
        $modelHotel = Hotel::find()->all();

        $this->spreadsheet = new Spreadsheet();
        $this->spreadsheet->getActiveSheet()->setTitle('Туры');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR)->setTitle('Экземпляра тура');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_DEPARTURE)->setTitle('Вылет');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_ARRIVAL)->setTitle('Прилет');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_ACCOMMODATION)->setTitle('Проживание');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_TRANSPORT)->setTitle('Транспорт');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_MADINAH)->setTitle('Madinah');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_MAKKAH)->setTitle('Makkah');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_BASKET_INFO_DEPARTURE)->setTitle('Отправление');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_CITY_DEPARTURE)->setTitle('Город отправления');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_COUNTRY_TOUR)->setTitle('Страна (где будет тур)');
        $this->spreadsheet->createSheet(self::TAB_INDEX_INSTANCE_TOUR_HOTEL_TOUR)->setTitle('Отелти');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_TOUR)
            ->setCellValue('A1', 'Название')
            ->setCellValue('B1', 'Город отправления')
            ->setCellValue('C1', 'Страна (где будет тур)')
            ->setCellValue('D1', 'Количество ночей')
            ->setCellValue('E1', 'Статус')
            ->setCellValue('F1', 'Типа тура')
            ->setCellValue('G1', 'Отель')
            ->setCellValue('H1', 'Колл-центр')
            ->setCellValue('I1', 'Багаж')
            ->setCellValue('J1', 'Текстовый поля (title)')
            ->setCellValue('K1', 'Текстовый поля (desc)');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'Дата начала')
            ->setCellValue('C1', 'Количество мест')
            ->setCellValue('D1', 'Статус')
            ->setCellValue('E1', 'Тип тура');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_DEPARTURE)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'Date')
            ->setCellValue('C1', 'From')
            ->setCellValue('D1', 'Dep Time')
            ->setCellValue('E1', 'Number')
            ->setCellValue('F1', 'To')
            ->setCellValue('G1', 'Arr Time');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_ARRIVAL)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'Date')
            ->setCellValue('C1', 'From')
            ->setCellValue('D1', 'Dep Time')
            ->setCellValue('E1', 'Number')
            ->setCellValue('F1', 'To')
            ->setCellValue('G1', 'Arr Time');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_ACCOMMODATION)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'City')
            ->setCellValue('C1', 'Check In')
            ->setCellValue('D1', 'Meal')
            ->setCellValue('E1', 'Name')
            ->setCellValue('F1', 'Check Out')
            ->setCellValue('G1', 'Type Of Room');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_TRANSPORT)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'From')
            ->setCellValue('C1', 'Date Time')
            ->setCellValue('D1', 'Bus')
            ->setCellValue('E1', 'To')
            ->setCellValue('F1', 'Flight Number');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_MADINAH)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'Double')
            ->setCellValue('C1', 'Quadra')
            ->setCellValue('D1', 'Female')
            ->setCellValue('E1', 'Triple')
            ->setCellValue('F1', 'Male')
            ->setCellValue('G1', 'Total');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_MAKKAH)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'Double')
            ->setCellValue('C1', 'Quadra')
            ->setCellValue('D1', 'Female')
            ->setCellValue('E1', 'Triple')
            ->setCellValue('F1', 'Male')
            ->setCellValue('G1', 'Total');

        $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_BASKET_INFO_DEPARTURE)
            ->setCellValue('A1', 'Тур')
            ->setCellValue('B1', 'Рейс')
            ->setCellValue('C1', 'Время пути');

        foreach ($modelCity as $key => $item) {
            $i = $key + 1;
            $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_CITY_DEPARTURE)
                ->setCellValue('A' . $i, $item->id . ': ' . $item->country->title . '; ' . $item->title);
        }

        foreach ($modelCountry as $key => $item) {
            $i = $key + 1;
            $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_COUNTRY_TOUR)
                ->setCellValue('A' . $i, $item->id . ': ' . $item->title);
        }

        foreach ($modelHotel as $key => $item) {
            $i = $key + 1;
            $this->spreadsheet->setActiveSheetIndex(self::TAB_INDEX_INSTANCE_TOUR_HOTEL_TOUR)
                ->setCellValue('A' . $i, $item->id . ': ' . $item->title);
        }

        $this->generateHeader();
        exit;
    }

    private function generateHeader() {
        $this->spreadsheet->getProperties()->setCreator('Maarten Balliauw')
            ->setLastModifiedBy('Maarten Balliauw')
            ->setTitle('Office 2007 XLSX Test Document')
            ->setSubject('Office 2007 XLSX Test Document')
            ->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')
            ->setKeywords('office 2007 openxml php')
            ->setCategory('Test result file');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=export_tours.xls');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $writer = IOFactory::createWriter($this->spreadsheet, 'Xls');
        $writer->save('php://output');
    }
}