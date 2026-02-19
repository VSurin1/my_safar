<?php

namespace frontend\controllers;

use common\components\PercentageHelper;
use common\helpers\CurrencyHelper;
use common\helpers\tour\TourPriceHelper;
use common\models\avia\AviaTicketOrder;
use common\models\hotel\HotelOrder;
use common\models\Order;
use common\models\OrderInvoices;
use common\models\service\AdditionalService;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use common\models\avia\AviaTicket;

class OrderTransactionsController extends Controller
{
    const VIEW_PATH = '@frontend/views/order-transactions';

    const STATUS_PAID = 1;
    const STATUS_NOT_PAID = 2;

    public function actionGetTransactions($orderId, $orderType): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = $this->getInitData();

        if ($orderType == 'visa') {
            $data = $this->getVisaData($orderId);
        } elseif ($orderType == 'tour') {
            $data = $this->getTourData($orderId);
        } elseif ($orderType == 'transfer') {
            $data = $this->getTransferData($orderId);
        } elseif ($orderType == 'hotel') {
            $data = $this->getHotelData($orderId);
        } elseif ($orderType == 'avia') {
            $data = $this->getAviaData($orderId);
        }

        $modelOrder = Order::findOne($orderId);

        return [
            'view' => $this->renderAjax(self::VIEW_PATH . '/transactions', [
                'orderId' => $orderId,
                'orderType' => $orderType,
                'modelAdditionalService' => new AdditionalService(),
                'data' => $data,
                'modelOrder' => $modelOrder,
            ]),
        ];
    }

    private function getInitData(): array
    {
        return [
            'title' => '',
            'price_catalog' => 0.00,
            'price_all' => 0.00,
            'price_paid' => 0.00,
            'title_discount' => '',
            'price_discount_percent' => 0,
            'price_discount_usd' => 0,
            'price_discount_total_usd' => 0,
            'status' => self::STATUS_NOT_PAID,
            'obj' => $this,
        ];
    }

    private function getVisaData(int $orderId): array
    {
        $model = VisaOrder::findOne($orderId);

        $price = $model->price * $model->people_count;
        $priceWithSale = $model->fullPrice - (float) $model->getPriceAdditionalService();
        $discount_percent = (($price - $priceWithSale) / $price) * 100;
        $discount_percent = round($discount_percent, 2);
        $priceSale = $price - ($model->fullPrice - $model->getPriceAdditionalService());

        $status = in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE,])
            ? self::STATUS_PAID
            : self::STATUS_NOT_PAID;

        return [
            'title' => $model->visaView->title,
            'price_catalog' => $price . '$',
            'price_all' => $priceWithSale . '$',
            'price_paid' => $priceWithSale . '$',
            'title_discount' => $model->visaView->title,
            'price_discount_percent' => $discount_percent . '%',
            'price_discount_usd' => $priceSale . '$',
            'price_discount_total_usd' => $priceSale . '$',
            'status' => $status,
        ];
    }

    private function getTourData(int $orderId): array
    {
        $model = Order::findOne($orderId);

        $status = in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE,])
            ? self::STATUS_PAID
            : self::STATUS_NOT_PAID;

        $orderInvoiceForPay = $model->orderInvoiceForPay;
        $totalAmount = $orderInvoiceForPay->number == 1 ? $orderInvoiceForPay->total_amount : $orderInvoiceForPay->amount;

        $orderInvoiceAllForPaid = $model->orderInvoiceAllForPaid;
        $prepayment = array_sum(array_map(function ($item) {
            return $item->status === OrderInvoices::STATUS_CONFIRMED ? $item->amount : 0;
        }, (array) $orderInvoiceAllForPaid));

        $pricePaid = $prepayment === 0 ? $totalAmount : $totalAmount - $prepayment;
        $pricePaid = $this->amountFormated($pricePaid);

        $prepayment = $this->amountFormated($prepayment);
        $priceCatalog = $this->amountFormated($model->getPriceUzs());
        $priceAll = $this->amountFormated($model->getPriceWithSaleUzs());

        $discountPercent = (($model->getPriceUzs() - $model->getPriceWithSaleUzs()) / $model->getPriceUzs()) * 100;

        $sale = $model->getPriceUzs() - $model->getPriceWithSaleUzs();
        $sale = $this->amountFormated($sale);

        return [
            'title' => current($model->orderItems)->model->title,
            'price_catalog' => $priceCatalog,
            'price_all' => $priceAll,
            'price_paid' => $pricePaid,
            'prepayment' => $prepayment,
            'title_discount' => current($model->orderItems)->model->title,
            'price_discount_percent' => round($discountPercent) . '%',
            'price_discount_usd' => $sale . '$',
            'price_discount_total_usd' => $sale . '$',
            'status' => $status,
        ];
    }

    private function amountFormated($amount): string
    {
        $result = CurrencyHelper::convertCurrency($amount, 'uzs', 'usd');
        return $amount . " uzs <br> ($" . $result . ")";
    }

    private function getTransferData($orderId): array
    {
        $model = TransferOrder::findOne($orderId);

        $priceWithSale = $model->fullPrice - (float) $model->getPriceAdditionalService();
        $discount_percent = (($model->price - $priceWithSale) / $model->price) * 100;
        $discount_percent = round($discount_percent, 2);
        $priceSale = $model->price - ($model->fullPrice - $model->getPriceAdditionalService());

        $status = in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE,])
            ? self::STATUS_PAID
            : self::STATUS_NOT_PAID;

        return [
            'title' => $model->transfer->title,
            'price_catalog' => $model->price . '$',
            'price_all' => $priceWithSale . '$',
            'price_paid' => $priceWithSale . '$',
            'title_discount' => $model->transfer->title,
            'price_discount_percent' => $discount_percent . '%',
            'price_discount_usd' => $priceSale . '$',
            'price_discount_total_usd' => $priceSale . '$',
            'status' => $status,
        ];
    }

    private function getHotelData($orderId): array
    {
        $model = HotelOrder::findOne($orderId);

        $title = '';
        foreach ($model->modelsRoom as $modelsRoom) {
            $title .= $modelsRoom->title . '<br>';
        }

        $status = in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE,])
            ? self::STATUS_PAID
            : self::STATUS_NOT_PAID;

        return [
            'title' => $title,
            'price_catalog' => $model->price - (float) $model->getPriceAdditionalService() . '$',
            'price_all' => $model->price - (float) $model->getPriceAdditionalService() . '$',
            'price_paid' => $model->price - (float) $model->getPriceAdditionalService() . '$',
            'title_discount' => $title,
            'price_discount_percent' => '0%',
            'price_discount_usd' => '0$',
            'price_discount_total_usd' => '0$',
            'status' => $status,
        ];
    }

    private function getAviaData($orderId)
    {
        $model = AviaTicketOrder::findOne($orderId);

        $title = $model->aviaTicket->getTitle();

        $status = in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE,])
            ? self::STATUS_PAID
            : self::STATUS_NOT_PAID;

        $aviaTicket = $model->aviaTicket;
        $aviaTicket->setCountTourists([
            AviaTicket::ADULT => $model->quantity_adults,
            AviaTicket::CHILD => $model->quantity_children,
            AviaTicket::BABY => $model->quantity_infants,
        ]);

        if (($model->priceWithSale < $model->price) && $model->priceWithSale > 0) {
            $price = $model->priceWithSale;
            $priceWithSale = $model->priceWithSale;
        } else if (($model->price < $model->priceWithSale) && $model->priceWithSale > 0) {
            $price = $model->price;
            $priceWithSale = $model->price;
        } else {
            $price = $model->price;
            $priceWithSale = $model->priceWithSale;
        }

        $commissionForAgent = 0;
        $commissionPercentForAgent = 0;
        if ($model->user->isAgent() || $model->user->isSubAgent()) {
            $priceWithSale = $model->aviaTicket->getAgentPrice($model->aviaTicketBack);
            $commissionForAgent = $price - $priceWithSale;
            $commissionPercentForAgent = ($commissionForAgent / $price) * 100;
            $commissionPercentForAgent = round($commissionPercentForAgent, 2);
        }

        return [
            'title' => $title,
            'price_catalog' => $price . '$',
            'price_all' => $priceWithSale . '$',
            'price_paid' => $priceWithSale . '$',
            'title_discount' => $title,
            'price_discount_percent' => $commissionPercentForAgent . '%',
            'price_discount_usd' => $commissionForAgent . '$',
            'price_discount_total_usd' => $commissionForAgent . '$',
            'status' => $status,
        ];
    }
}