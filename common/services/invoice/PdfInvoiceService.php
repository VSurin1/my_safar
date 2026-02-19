<?php

namespace common\services\invoice;

use common\helpers\CurrencyHelper;
use common\models\OrderInvoices;
use frontend\helpers\SitePartnerHelper;
use Mpdf\MpdfException;
use setasign\Fpdi\PdfParser\CrossReference\CrossReferenceException;
use setasign\Fpdi\PdfParser\PdfParserException;
use setasign\Fpdi\PdfParser\Type\PdfTypeException;
use Yii;
use kartik\mpdf\Pdf;
use yii\base\InvalidConfigException;
use yii\web\View;

class PdfInvoiceService
{
    /**
     * @param OrderInvoices $model
     * @param float $amount
     * @return string
     * @throws CrossReferenceException
     * @throws InvalidConfigException
     * @throws MpdfException
     * @throws PdfParserException
     * @throws PdfTypeException
     */
    public function generate(OrderInvoices $model, float $amount, ?int $number = null): string
    {
        $pathDir = Yii::getAlias(OrderInvoices::FILE_PATH . '/' . $model->type_order . '/' . $model->object_id);
        if (!is_dir($pathDir)) {
            mkdir($pathDir, 0777, true);
        }

        $number = $number ?? $model->number;
        $fileName = 'invoice_' . $number . '.pdf';
        $pathFile = $pathDir . '/' . $fileName;

        $content = SitePartnerHelper::viewCommonRender(Yii::$app->view, 'services/invoice/views/invoice_pdf', [
            'data' => $this->getData($model, $amount),
        ]);

        $pdf = new Pdf([
            'mode' => Pdf::MODE_UTF8,
            'destination' => Pdf::DEST_FILE,
            'filename' => $pathFile,
            'format' => [360, 297],
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'marginTop' => 10,
            'marginBottom' => 20,
            'marginLeft' => 20,
            'marginRight' => 20,
            'content' => $content,
            'cssFile' => '@frontend/web/css/invoice/pdf-invoice-style.css',
        ]);

        $pdf->render();

        return $fileName;
    }

    /**
     * @param OrderInvoices $model
     * @param float $amount
     * @return array
     * @throws InvalidConfigException
     */
    private function getData(OrderInvoices $model, float $amount): array
    {
        $order = $model->order;
        $amountUzs = $model->amount_usd !== null
            ? CurrencyHelper::convertCurrency((float)$model->amount_usd, 'usd', 'uzs')
            : $amount;

        switch ($model->type_order) {
            case OrderInvoices::TYPE_ORDER_TOUR:
                $serviceTitle = $order->tourCore->title;
                $numbersTourist = current($order->orderItems)->model->number_of_adults + current($order->orderItems)->model->number_of_children + current($order->orderItems)->model->number_of_baby;
                $date = date('d.m.Y', strtotime(current($order->orderItems)->model->tours['start_date'])) . ' ' . current($order->orderItems)->model->tours['start_time'];
                $tourists = $this->getTouristNames($order->orderTourist);
                $passportId = $order->user->passport_id ?? '';
                $userFullName = $order->user->userDetail->full_name ?? '';
                $inn = $order->user->agentContact->inn ?? $order->user->inn ?? '';
                $bik = $order->user->bik ?? '';
                $bank = $order->user->bank ?? '';
                $checkingAccount = $order->user->checking_account ?? '';

                break;
            case OrderInvoices::TYPE_ORDER_VISA:
                $serviceTitle = 'TYPE_ORDER_VISA';
                $numbersTourist = 1;
                $date = '';
                break;
            case OrderInvoices::TYPE_ORDER_TRANSFER:
                $serviceTitle = 'TYPE_ORDER_TRANSFER';
                $numbersTourist = 1;
                $date = '';
                break;
            case OrderInvoices::TYPE_ORDER_HOTEL:
                $serviceTitle = 'TYPE_ORDER_HOTEL';
                $numbersTourist = 1;
                $date = '';
                break;
            case OrderInvoices::TYPE_ORDER_AVIA:
                $serviceTitle = 'TYPE_ORDER_AVIA';
                $numbersTourist = 1;
                $date = '';
                break;
            default:
                throw new InvalidConfigException('Недопустимое значение type_order.');
        }

        return [
            'number' => $order->id,
            'invoiceCreationDate' => date('d.m.Y H:i'),
            'services' => [
                'title' => $serviceTitle,
                'amount' => Yii::$app->formatter->asCurrency($amountUzs, 'UZS'),
            ],
            'convertAmount' => $this->invoicePriceToWords($amountUzs),
            'numbersTourist' => $numbersTourist,
            'date' => $date,
            'tourists' => $tourists ?? '',
            'passportId' => $passportId ?? '',
            'userFullName' => $userFullName ?? '',
            'inn' => $inn ?? '',
            'bik' => $bik ?? '',
            'bank' => $bank ?? '',
            'checkingAccount' => $checkingAccount ?? '',
        ];
    }

    /**
     * Преобразует сумму в текст с указанием сомов и тыйынов.
     */
    public function invoicePriceToWords($amount): string
    {
        $amount = str_replace([',', ' '], '', $amount);
        $amount = number_format((float)$amount, 2, '.', '');
        [$som, $tyiyn] = explode('.', $amount);

        $somText = self::invoiceConvertNumToWords((int)$som) . ' ' . self::invoiceCurrencyWord($som, 'сом', 'сома', 'сомов');
        $tyiynText = (int)$tyiyn === 0 ? '00 тыйын' : self::invoiceConvertNumToWords((int)$tyiyn) . ' ' . self::invoiceCurrencyWord($tyiyn, 'тыйын', 'тыйына', 'тыйынов');

        return ucfirst($somText . ' ' . $tyiynText . '. СУМ');
    }

    /**
     * Определяет правильную форму слова в зависимости от числа.
     */
    private function invoiceCurrencyWord($num, $one, $two, $many): string
    {
        $num = abs((int)$num) % 100;
        if ($num >= 11 && $num <= 19) {
            return $many;
        }

        $lastDigit = $num % 10;

        switch ($lastDigit) {
            case 1:
                return $one;
            case 2:
            case 3:
            case 4:
                return $two;
            default:
                return $many;
        }
    }

    /**
     * Преобразует целое число в строку прописью.
     */
    private function invoiceConvertNumToWords($number): string
    {
        $units = [
            ['ноль', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять'],
            ['ноль', 'одна', 'две', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять'],
        ];
        $teens = [10=>'десять','одиннадцать','двенадцать','тринадцать','четырнадцать','пятнадцать','шестнадцать','семнадцать','восемнадцать','девятнадцать'];
        $tens = ['', '', 'двадцать','тридцать','сорок','пятьдесят','шестьдесят','семьдесят','восемьдесят','девяносто'];
        $hundreds = ['','сто','двести','триста','четыреста','пятьсот','шестьсот','семьсот','восемьсот','девятьсот'];
        $orders = [
            ['', '', '', 0],
            ['тысяча','тысячи','тысяч', 1],
            ['миллион','миллиона','миллионов', 0],
        ];

        if ((int)$number === 0) return 'ноль';

        $words = [];
        $order = 0;

        while ($number > 0) {
            $chunk = $number % 1000;
            if ($chunk > 0) {
                $gender = $orders[$order][3];
                $str = $hundreds[(int)($chunk / 100)] . ' ';
                $remainder = $chunk % 100;

                if ($remainder >= 10 && $remainder <= 19) {
                    $str .= $teens[$remainder] . ' ';
                } else {
                    $str .= $tens[(int)($remainder / 10)] . ' ';
                    $str .= $units[$gender][$remainder % 10] . ' ';
                }

                $str .= self::invoiceCurrencyWord($chunk, ...$orders[$order]);
                $words[] = trim($str);
            }

            $number = (int)($number / 1000);
            $order++;
        }

        return implode(' ', array_reverse($words));
    }

    private function getTouristNames($tourists): string
    {
        $fullNames = array_map(function ($tourist) {
            return $tourist->first_name . ' ' . $tourist->last_name;
        }, $tourists);

        return implode(', ', $fullNames);
    }
}
