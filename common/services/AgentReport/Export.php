<?php

namespace common\services\AgentReport;

use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Export
{
    private $reportDataProvider;

    /**
     * @param mixed $reportDataProvider
     */
    public function setReportDataProvider($reportDataProvider): void
    {
        $this->reportDataProvider = $reportDataProvider;
    }

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function actionExport()
    {
        $spreadsheet = new Spreadsheet();

        $tabs = [
            'Отчеты' => ['ID Заказа', 'Пользователь', 'Название', 'Цена', 'Статус', 'Авиабилеты', 'Виза', 'Страховка', 'Проживание', 'Трансфер', 'Агентское вознаграждение', 'Прочие расходы',]
        ];

        $sheetIndex = 0;
        foreach ($tabs as $title => $columns) {
            if ($sheetIndex > 0) {
                $spreadsheet->createSheet();
            }
            $sheet = $spreadsheet->setActiveSheetIndex($sheetIndex);
            $sheet->setTitle($title);

            // Set a header row
            $col = 'A';
            foreach ($columns as $header) {
                $sheet->setCellValue($col.'1', $header);
                $col++;
            }

            $sheetIndex++;
        }

        $i = 1;
        foreach ($this->reportDataProvider->getModels() as $model) {
            $i++;

            $sheet = $spreadsheet->setActiveSheetIndex(0);

            $price = $model->order->admin_price_with_sale ?? $model->order->admin_price;
            $price = $price > 1
                ? \common\helpers\CurrencyHelper::convertCurrency($price, 'usd', 'kgs')
                : $model->price;

            $status = $model->status === 'approve' ? 'Обработанный' : 'Ожидает обработку';

            $sheet->setCellValue("A$i", $model->order_id); // ID
            $sheet->setCellValue("B$i", $model->customer); // Название
            $sheet->setCellValue("C$i", $model->tour_name); // Клиент
            $sheet->setCellValue("D$i", $price); // Цена
            $sheet->setCellValue("E$i", $status); // Статус
            $sheet->setCellValue("F$i", $model->ticket); // Авиабилеты
            $sheet->setCellValue("G$i", $model->visa); // Виза
            $sheet->setCellValue("H$i", $model->insurance); // Страховка
            $sheet->setCellValue("I$i", $model->apartment); // Проживание
            $sheet->setCellValue("J$i", $model->transfer); // Трансфер
            $sheet->setCellValue("K$i", $model->agency_reward); // Прочие расходы
            $sheet->setCellValue("L$i", $model->other); // 'Агентское вознаграждение
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="agent_report.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}