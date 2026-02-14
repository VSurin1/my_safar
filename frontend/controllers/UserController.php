<?php

namespace frontend\controllers;

use backend\models\search\Tour;
use common\components\PercentageHelper;
use common\helpers\CurrencyHelper;
use common\helpers\DateHelper;
use common\helpers\tour\TourPriceHelper;
use common\models\Country;
use common\models\ExchangeRate;
use common\models\ExcursionRequest;
use common\models\hotel\HotelOrder;
use common\models\Messages;
use common\models\MessengerId;
use common\models\Order;
use common\models\OrderCustomer;
use common\models\OrderInvoices;
use common\models\OrderItem;
use common\models\OrderPackage;
use common\models\OrderTourist;
use common\models\Package;
use common\models\partners\PaUserTransaction;
use common\models\referral\Referral;
use common\models\service\AdditionalService;
use common\models\TourCore;
use common\models\transfer\TransferOrder;
use common\models\UserTransactionCurrency;
use common\models\visa\VisaOrder;
use common\models\UserTransaction;
use common\models\UserDetail;
use common\models\avia\AviaTicketOrder;
use common\models\voucher\VoucherInfo;
use common\models\voucher\VoucherContacts;
use common\models\voucher\VoucherLogo;
use common\services\invoice\PdfInvoiceService;
use frontend\models\form\UserRequestSearchForm;
use frontend\models\form\UserSettingsForm;
use frontend\models\search\ExcursionRequestSearch;
use frontend\models\User;
use common\helpers\DirectoryHelper;
use frontend\models\search\TransferOrderSearch;
use frontend\models\search\VisaOrderSearch;
use frontend\models\search\HotelOrderSearch;
use frontend\models\search\AviaOrderSearch;
use common\components\payments\freedompay\FreedomPay;
use PhpOffice\PhpSpreadsheet\Calculation\Logical\Boolean;
use managers\frontend\models\PartnerPaymentSettings;
use frontend\models\search\ReportOrderSearch;
use Yii;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\validators\Validator;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use kartik\mpdf\Pdf;
use yii\data\ArrayDataProvider;
use yii\widgets\ActiveForm;

class UserController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => [
                            'requests', 'settings', 'index', 'fast-order', 'disable-fast-order', 'pdf',
                            'render-calendar', 'create-fast-order', 'excursions','transfer', 'visa', 'avia', 'file-download',
                            'referral', 'chat', 'request-pay', 'visa-pay', 'transfer-pay', 'clients', 'upload-image',
                            'hotels', 'hotel-pay',  'avia-pay', 'modal-order', 'modal-order-visa', 'modal-add-documents', 'update-tourist-docs',
                            'sales-report', 'test-request-pay', 'modal-edit-tourist', 'update-tourist', 'settings-validate',
                            'has-auth',
                        ],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => [
                            'referral-add', 'has-email'
                        ],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'create-fast-order' => ['POST'],
                    'has-email' => ['POST'],
                    'has-auth' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $this->layout = 'adminlte/main';

        $countOrders = [
            'all' =>
                (int)Yii::$app->user->identity->getCountOrders()
                + (int)Yii::$app->user->identity->getCountTransfers()
                + (int)Yii::$app->user->identity->getCountVisaOrder()
                + (int)Yii::$app->user->identity->getCountExcursionRequest()
                + (int)Yii::$app->user->identity->getCountHotelOrder()
                + (int)Yii::$app->user->identity->getCountAviaOrder(),
            'moderator' =>
                (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_WAIT_MODERATOR)
                + (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_WAIT_CONFIRM_EMAIL)
                + (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_WAIT_PAID)
                + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_WAIT_MODERATOR)
                + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_WAIT_CONFIRM_EMAIL)
                + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_WAIT_PAID)
                + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_WAIT_MODERATOR)
                + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_WAIT_CONFIRM_EMAIL)
                + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_WAIT_PAID)
                + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_WAIT_MODERATOR)
                + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_WAIT_CONFIRM_EMAIL)
                + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_WAIT_PAID),
            'paid' =>
                (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_PAID)
                + (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_DONE)
                + (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_CONFIRMED)
                + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_PAID)
                + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_DONE)
                + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_CONFIRMED)
                + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_PAID)
                + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_DONE)
                + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_CONFIRMED)
                + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_PAID)
                + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_DONE)
                + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_CONFIRMED),
            'cancel' =>
                (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_CANCEL)
                + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_CANCEL)
                + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_CANCEL)
                + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_CANCEL)
        ];

        $searchModelTourOrder = new UserRequestSearchForm();
        $searchModelExcursionOrder = new ExcursionRequestSearch();
        $searchModelTransferOrder = new TransferOrderSearch();
        $searchModelVisaOrder = new VisaOrderSearch();

        // Perform the search for each model and get the DataProviders
        $searchModelTourOrder = $searchModelTourOrder->search(Yii::$app->request->queryParams);
        $searchModelExcursionOrder = $searchModelExcursionOrder->search(Yii::$app->request->queryParams);
        $searchModelTransferOrder = $searchModelTransferOrder->search(Yii::$app->request->queryParams);
        $searchModelVisaOrder = $searchModelVisaOrder->search(Yii::$app->request->queryParams);

        // Combine the DataProviders into one ArrayDataProvider
        $arrayDataProvider = new ArrayDataProvider([
            'allModels' => array_merge($searchModelTourOrder->getModels(), $searchModelExcursionOrder->getModels(), $searchModelTransferOrder->getModels(), $searchModelVisaOrder->getModels()),
            'pagination' => [
                'pageSize' => 20, // Set your desired page size here
            ],
        ]);

        $noReadMessages = Messages::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->andWhere(['status' => 1])
            ->count();

        return $this->render('index', [
            'countOrders' => $countOrders,
            'noReadMessages' => $noReadMessages,
            'dataProvider' => $arrayDataProvider,
        ]);
    }

    public function actionSalesReport()
    {
        $this->layout = 'adminlte/main';

        $searchModel = new ReportOrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('sales-report', [
            'dataProvider' => $dataProvider,
        ]);
    }

    private function sendVoucher(Order $model, $fileNumber = '01')
    {
        $pathFile = Yii::getAlias('@frontend') . '/web/uploads/vouchers/' . $model->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile, 0777, true);
            chmod($pathFile, 0777);
        }

        $tourBasket = current($model->orderItems)->model;
        $tour = Tour::findOne($tourBasket->tours['id']);
        $userDetail = $model->user->userDetail;
        $user = $model->user;
        $tourCoreId = $tourBasket->tours['tour_core_id'];
        $modelTourCore = TourCore::findOne($tourCoreId);
        $numberVoucher = $model->id;
        $modelVoucherInfo = VoucherInfo::findOne(1);
        $modelVoucherContacts = VoucherContacts::findOne(1);
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $pathFile = $pathFile . '/' . 'voucher.pdf';

        $users['customer'] = [
            'isAgent' => Yii::$app->user->identity->isAgent(),
            'email' => Yii::$app->user->identity->email
        ];
        foreach (current($model->orderItems)->order->orderTourist as $tourist) {
            if (Yii::$app->user->identity->email == $tourist->email) {
                continue;
            }

            $users['tourist'][] = $tourist->email;
        }

        try {
            $items = current($model->orderItems)->model ?? null;
            $visaId = $items->tour_visa_id ?? null;
            $visa = $items->modelTour->tourCore->getVisa($visaId) ?? null;
        } catch (\Exception $e) {
            $visa = null;
        }

        foreach ($users as $key => $item) {
            $height = 160;
            $itemHeight = 28;
            $itemHeightRowInfo = 7;

            if (empty($tour->tourFlightsDeparture)) {
                $height += $itemHeight * 2;
            } else {
                $height += (count($tour->tourFlightsDeparture) * ($itemHeight * 2)) + $itemHeight;
            }

            if (empty($tour->tourFlightsArrival)) {
                $height += $itemHeight * 3;
            } else {
                $height += (count($tour->tourFlightsArrival) * ($itemHeight * 2)) + $itemHeight;
            }

            if (empty($tour->tourAccommodation)) {
                $height += $itemHeight * 3;
            } else {
                $height += (count($tour->tourAccommodation) * ($itemHeight * 2));
            }

            if (empty($tour->tourTransport)) {
                $height += $itemHeight * 3;
            } else {
                $height += (count($tour->tourTransport) * ($itemHeight * 2));
            }

            if (empty($tour->tourMadinah)) {
                $height += $itemHeight * 3;
            } else {
                $height += (count($tour->tourMadinah) * ($itemHeight * 2));
            }

            if (empty($tour->tourMakkah)) {
                $height += $itemHeight * 3;
            } else {
                $height += (count($tour->tourMakkah) * ($itemHeight * 2));
            }

            foreach ($modelTourCore->tourCoreVoucherInfo as $item) {
                $height += ($itemHeight * 2);
                $height += (strlen($item->title . $item->desc) / 100) * $itemHeightRowInfo;
            }

            $content = $this->renderPartial(
                'voucher/customer',
                [
                    'height' => $height,
                    'model' => $model,
                    'modelTourCore' => $modelTourCore,
                    'numberVoucher' => $numberVoucher,
                    'userDetail' => $userDetail,
                    'user' => $user,
                    'tourBasket' => $tourBasket,
                    'tour' => $tour,
                    'countTourist' => $tourBasket->number_of_adults + $tourBasket->number_of_children + $tourBasket->number_of_baby,
                    'isAgent' => isset($item['isAgent']),
                    'agentLogo' => Yii::$app->user->identity->isAgent()
                        ? '/uploads/users/' . Yii::$app->user->identity->userDetail->img
                        : false,
                    'isOrderByFlight' => current($model->orderItems)->order->orderPackage[0]->package->isOrderByFlight,
                    'modelAdditionalService' => new AdditionalService(),
                    'modelVoucherInfo' => $modelVoucherInfo,
                    'modelVoucherContacts' => $modelVoucherContacts,
                    'modelVoucherLogo' => $modelVoucherLogo,
                    'visa' => $visa,
                ]
            );

            $domain = Yii::$app->params['frontSite'];

            $pdf = new Pdf([
                'filename' => $pathFile,
                'destination' => Pdf::DEST_FILE,
                'format' => [360, 297],
                'orientation' => Pdf::ORIENT_LANDSCAPE,
                'marginTop' => 0,
                'marginBottom' => 0,
                'marginLeft' => 0,
                'marginRight' => 0,
                'marginHeader' => 0,
                'marginFooter' => 0,
                'content' => $content,
                'cssFile' => '@frontend/web/css/voucher-style-2-pdf.css',
                'methods' => [
                    'SetHTMLHeader' => [
                        '<div>
                            <img src="'. $domain . '/img/voucher/up-bg.png" style="width: 100%;" />
                        </div>'
                    ],
                    'SetHTMLFooter' => [
                        '<div>
                            <img src="' . $domain . '/img/voucher/bottom-bg.png" style="width: 100%;" />
                        </div>'
                    ],
                ],
            ]);
            $pdf->output($content, $pathFile, Pdf::DEST_FILE);
        }
    }

    public function actionRequests()
    {
        $userBalance = UserTransaction::getBalance(Yii::$app->user->identity->id);

        $modelOrder = Order::find()->where(['user_id' => Yii::$app->user->identity->id])
            ->andWhere(['status' => Order::STATUS_PAID, 'is_show_modal_success_order' => false])
            ->orderBy(['created_at' => SORT_DESC])
            ->one();

        if ($modelOrder) {
            Yii::$app->session->setFlash('success-user-to-pay-order', [
                'title' => Yii::t('app', 'Заказ на тур оформлен'),
                'body' => $this->renderPartial('request/_alert', ['id' => $modelOrder->id])
            ]);

            $modelOrder->is_show_modal_success_order = true;
            $modelOrder->save();
        }

        if (Yii::$app->request->get('id')) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $this->_actionRequest($userBalance);

                $transaction->commit();
                return $this->redirect(['user/requests']);
            } catch (\Exception $e) {
                $transaction->rollBack();
            }
        }

        $this->layout = 'adminlte/main';

        $userRequestSearchForm = new UserRequestSearchForm();
        $dataProvider = $userRequestSearchForm->search(Yii::$app->request->queryParams);

        // TODO: move search res to separate file for ajax render
        return $this->render('requests', [
            'userRequestSearchForm' => $userRequestSearchForm,
            'dataProvider' => $dataProvider,
            'userBalance' => $userBalance
        ]);
    }

    /**
     * @throws Exception
     * @throws ForbiddenHttpException
     */
    private function _actionRequest($userBalance)
    {
        $modelOrder = Order::findOne(Yii::$app->request->get('id'));

        $price = $modelOrder->orderInvoiceLastForPay->getCurrentAmount();

        if ($userBalance < $price) {
            throw new ForbiddenHttpException('Недостаточно средств');
        }

        $orderInvoiceLastForPay = $modelOrder->orderInvoiceLastForPay;

        // Change status for paid is confirmed
        $orderInvoiceLastForPay->setAttribute('status', OrderInvoices::STATUS_CONFIRMED);
        $orderInvoiceLastForPay->save();

        // Amount for paid
        $totalAmount = $orderInvoiceLastForPay->number == 1 ? $orderInvoiceLastForPay->total_amount : $orderInvoiceLastForPay->amount;
        $remainingAmount = $totalAmount - $orderInvoiceLastForPay->amount;

        // Voucher generation
        $pdf = new PdfInvoiceService();
        $filePath = $pdf->generate($orderInvoiceLastForPay, $remainingAmount);

        if ($remainingAmount > 1) {
            // New invoice creation for paid
            $newInvoiceForPaid = new OrderInvoices([
                'object_id' => $modelOrder->id,
                'type_order' => OrderInvoices::TYPE_ORDER_TOUR,
                'number' => $orderInvoiceLastForPay->number,
                'amount' => $orderInvoiceLastForPay->amount,
                'type' => OrderInvoices::TYPE_PAID,
                'file' => '',
                'status' => OrderInvoices::STATUS_CONFIRMED,
            ]);

            $newInvoiceForPaid->save();

            // New invoice creation fo pay
            $newInvoiceForPay = new OrderInvoices([
                'object_id' => $modelOrder->id,
                'type_order' => OrderInvoices::TYPE_ORDER_TOUR,
                'number' => $orderInvoiceLastForPay->number + 1,
                'amount' => $remainingAmount,
                'type' => OrderInvoices::TYPE_FOR_PAY,
                'file' => $filePath,
                'status' => OrderInvoices::STATUS_NOT_CONFIRMED,
            ]);

            $newInvoiceForPay->save();
        } else {
            $ticketNumber = time() . substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2);
            $modelOrder->status = $modelOrder::STATUS_PAID;
            $modelOrder->is_show_modal_success_order = false;
            $modelOrder->ticket_number = $ticketNumber;
            $modelOrder->save(false);
        }

        $modelUserTransaction = new UserTransaction([
            'user_id' => Yii::$app->user->identity->id,
            'type' => UserTransaction::TYPE_PAID,
            'amount' => $price,
            'order_id' => $modelOrder->id,
            'desc' => 'Оплата тура - ' . $modelOrder->tourCore->title,
        ]);
        $modelUserTransaction->save();

        $currency = CurrencyHelper::getSessionCurrency();
        $modelExchangeRate = ExchangeRate::findOne(['slug' => $currency]);

        $modelUserTransactionCurrency = new UserTransactionCurrency([
            'transaction_id' => $modelUserTransaction->id,
            'amount' => $price * $modelExchangeRate->rate,
            'rate' => $modelExchangeRate->rate,
            'currency' => $currency
        ]);
        $modelUserTransactionCurrency->save();

        $tour = Tour::findOne(current($modelOrder->orderItems)->model->tours['id']);
        if ($tour->tourCore->partner_id) {
            (new PaUserTransaction([
                'partner_id' => $tour->tourCore->partner_id,
                'type' => PaUserTransaction::TYPE_ORDER,
                'status' => PaUserTransaction::STATUS_PAID,
                'amount' => $price,
                'commission' => PartnerPaymentSettings::getCommission($price),
                'order_id' => $modelOrder->id,
                'user_transaction_id' => $modelUserTransaction->id,
            ]))->save();
        }

        $actionRequest = [
            'ticketNumber' => $ticketNumber,
            'modelOrder' => $modelOrder,
        ];

        $this->sendVoucher($actionRequest['modelOrder']);

        $this->saveTicket($actionRequest['modelOrder'], $actionRequest['ticketNumber']);

        return $actionRequest;
    }

    public function actionRequestPay()
    {
        /* @var $modelOrder Order | Boolean */
        $modelOrder = (new FreedomPay)->hasOrder( Order::class);

        if (!$modelOrder) {
            return $this->redirect(['/user/requests/']);
        }

        $orderInvoiceLastForPay = $modelOrder->orderInvoiceLastForPay;

        // Change status for paid is confirmed
        $orderInvoiceLastForPay->setAttribute('status', OrderInvoices::STATUS_CONFIRMED);
        $orderInvoiceLastForPay->save();

        // Amount for paid
        $totalAmount = $orderInvoiceLastForPay->number == 1 ? $orderInvoiceLastForPay->total_amount : $orderInvoiceLastForPay->amount;
        $remainingAmount = $totalAmount - $orderInvoiceLastForPay->amount;

        // Voucher generation
        $pdf = new PdfInvoiceService();
        $filePath = $pdf->generate($orderInvoiceLastForPay, $remainingAmount);

        if ($remainingAmount > 1) {
            // New invoice creation for paid
            $newInvoiceForPaid = new OrderInvoices([
                'object_id' => $modelOrder->id,
                'type_order' => OrderInvoices::TYPE_ORDER_TOUR,
                'number' => $orderInvoiceLastForPay->number,
                'amount' => $orderInvoiceLastForPay->amount,
                'type' => OrderInvoices::TYPE_PAID,
                'file' => '',
                'status' => OrderInvoices::STATUS_CONFIRMED,
            ]);

            $newInvoiceForPaid->save();

            // New invoice creation fo pay
            $newInvoiceForPay = new OrderInvoices([
                'object_id' => $modelOrder->id,
                'type_order' => OrderInvoices::TYPE_ORDER_TOUR,
                'number' => $orderInvoiceLastForPay->number + 1,
                'amount' => $remainingAmount,
                'type' => OrderInvoices::TYPE_FOR_PAY,
                'file' => $filePath,
                'status' => OrderInvoices::STATUS_NOT_CONFIRMED,
            ]);

            $newInvoiceForPay->save();
        } else {
            $ticketNumber = time() . substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2);
            $modelOrder->status = $modelOrder::STATUS_PAID;
            $modelOrder->is_show_modal_success_order = false;
            $modelOrder->ticket_number = $ticketNumber;
            $modelOrder->save(false);
        }

        try {
            $modelUserTransaction = new UserTransaction([
                'user_id' => Yii::$app->user->identity->id,
                'type' => UserTransaction::TYPE_FREEDOM_PAY_TOUR,
                'amount' => $orderInvoiceLastForPay->amount,
                'order_id' => $modelOrder->id,
                'desc' => 'Оплата тура - ' . $modelOrder->tourCore->title,
            ]);
            $modelUserTransaction->save();

            $modelUserTransactionCurrency = new UserTransactionCurrency([
                'transaction_id' => $modelUserTransaction,
                'amount' => $orderInvoiceLastForPay->amount,
                'rate' => 1,
                'currency' => 'test'
            ]);
            $modelUserTransactionCurrency->save();
        } catch (\Exception $e) {
        }

        try {
            $tour = Tour::findOne(current($modelOrder->orderItems)->model->tours['id']);
            if ($tour->tourCore->partner_id) {
                (new PaUserTransaction([
                    'partner_id' => $tour->tourCore->partner_id,
                    'type' => PaUserTransaction::TYPE_ORDER,
                    'status' => PaUserTransaction::STATUS_PAID,
                    'amount' => $orderInvoiceLastForPay->amount,
                    'commission' => PartnerPaymentSettings::getCommission($orderInvoiceLastForPay->amount),
                    'order_id' => $modelOrder->id,
                    'user_transaction_id' => $modelUserTransaction->id,
                ]))->save();
            }
        } catch (\Exception $e) {

        }

        try {
            if ($modelOrder->status == $modelOrder::STATUS_PAID) {
                $actionRequest = [
                    'ticketNumber' => $ticketNumber,
                    'modelOrder' => $modelOrder,
                ];

                $this->sendVoucher($actionRequest['modelOrder']);

                $this->saveTicket($actionRequest['modelOrder'], $actionRequest['ticketNumber']);
            }
        } catch (\Exception $e) {

        }

        return $this->redirect(['/user/requests/']);
    }

    public function actionFastOrder()
    {
        $this->layout = 'adminlte/main';

        $userRequestSearchForm = new UserRequestSearchForm();
        $dataProvider = $userRequestSearchForm->search(Yii::$app->request->queryParams);

        return $this->render('fast-order',
            ['dataProvider' => $dataProvider]
        );
    }

    public function actionCreateFastOrder()
    {
        $id = Yii::$app->request->post('id');
        $day = Yii::$app->request->post('day');
        $month = Yii::$app->request->post('month') + 1;
        $year = Yii::$app->request->post('year');
        $tourDate = $year . '-' . sprintf("%'.02d", $month) . '-' . sprintf("%'.02d", $day);

        $modelOrder = Order::findOne($id);
        $modelTour = Tour::findOne(['start_date' => $tourDate]);
        if (!$modelOrder || $modelOrder->user_id !== Yii::$app->user->identity->id || !$modelTour) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $orderData = $modelOrder->getAttributes(null, ['id', 'created_at', 'updated_at']);
            $newOrder = new Order($orderData);
            $newOrder->status = Order::STATUS_WAIT_MODERATOR;
            $newOrder->ticket_number = '';
            $success = $newOrder->save();

            foreach ($modelOrder->orderItems as $orderItem) {
                $orderItemData = $orderItem->getAttributes(null, ['id']);
                $itemData = json_decode($orderItemData['data']);
                $itemData->startDate = date('d.m.Y', strtotime($tourDate));
                foreach ($itemData->tours as $key => &$itemTour) {
                    $itemData->tours->start_date = $tourDate;
                }
                $orderItemData['data'] = json_encode($itemData);
                $orderItemData['order_id'] = $newOrder->id;
                $newOrderItem = new OrderItem($orderItemData);
                $success = $success && $newOrderItem->save();
            }

            foreach ($modelOrder->orderCustomer as $orderCustomer) {
                $orderCustomerData = $orderCustomer->getAttributes(null, ['id']);
                $newOrderCustomer = new OrderCustomer($orderCustomerData);
                $newOrderCustomer->order_id = $newOrder->id;
                $success = $success && $newOrderCustomer->save();
            }

            foreach ($modelOrder->orderPackage as $orderPackage) {
                $orderPackageData = $orderPackage->getAttributes(null, ['id']);
                $newOrderPackage = new OrderPackage($orderPackageData);
                $newOrderPackage->order_id = $newOrder->id;
                $success = $success && $newOrderPackage->save();
            }

            foreach ($modelOrder->orderTourist as $orderTourist) {
                $orderTouristData = $orderTourist->getAttributes(null, ['id']);
                $newOrderTourist = new OrderTourist($orderTouristData);
                $newOrderTourist->order_id = $newOrder->id;
                $success = $success && $newOrderTourist->save();
            }

            if (!$success) {
                $transaction->rollBack();
                return false;
            }

            DirectoryHelper::copy('../web/uploads/passports/' . $modelOrder->id, '../web/uploads/passports/' . $newOrder->id);

            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Быстрый заказ был успешно добавлен']);
            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionRenderCalendar($id)
    {
        $modelOrder = Order::findOne($id);
        if (empty($modelOrder) || $modelOrder->user_id !== Yii::$app->user->identity->id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $tourCoreId = current($modelOrder->orderItems)->model->tours['tour_core_id'];
        $modelTourCore = TourCore::findOne($tourCoreId);
        if (empty($modelTourCore) || empty($modelTourCore->tours)) {
            return false;
        }

        $result = [];
        foreach ($modelTourCore->tours as $item) {
            if ($item->start_date < date('Y-m-d')) {
                continue;
            }

            $result[] = date('j.n.Y', strtotime($item->start_date));
        }

        return empty($result) ? 'false' : Json::encode($result);
    }

    public function actionDisableFastOrder($id)
    {
        $model = Order::findOne(['id' => $id, 'user_id' => Yii::$app->user->identity->id]);
        if (!$model) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $model->fast_order_disable = 1;
        $model->save();
    }

    public function actionSettingsValidate()
    {
        $model = UserSettingsForm::loadFromDB(Yii::$app->user->identity->id);

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }
    }

    public function actionSettings()
    {
        $this->layout = 'adminlte/main';
        $model = UserSettingsForm::loadFromDB(Yii::$app->user->identity->id);
        $modelAgentContact = Yii::$app->user->identity->agentContact;

        if ($modelAgentContact && $modelAgentContact->load(Yii::$app->request->post())) {
            $modelAgentContact->save();
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, "imageFile");
            if ($model->imageFile) {
                $model->upload();
            }

            if ($model->date_of_birth) {
                $timestamp = strtotime($model->date_of_birth);
                if ($timestamp !== false) {
                    $model->date_of_birth = date('Y-m-d', $timestamp);
                } else {
                    $model->date_of_birth = null;
                }
            }

            $this->syncMessengerIds($model);

            $model->scenario = 'skip_messengers';
            $model->save();

            Yii::$app->session->addFlash('success', ['title' => 'Сохранение настроек', 'body' => 'Настройки успешно сохранены.']);
            return $this->redirect(['user/settings']);
        }

        return $this->render('settings', ['model' => $model, 'modelAgentContact' => $modelAgentContact]);
    }

    public function actionUploadImage()
    {
        $uploadedImage = UploadedFile::getInstanceByName('file');

        if ($uploadedImage) {
            // Process and save the uploaded image here.
            // For example, you can save it to a specific folder.
            $pathToSave = Yii::getAlias('@webroot/uploads/users/');
            $imageName = md5(time()) . '.' . $uploadedImage->extension;
            $uploadedImage->saveAs($pathToSave . $imageName);

            // Get the user detail model for the currently logged-in user
            $userDetail = UserDetail::findOne(['user_id' => Yii::$app->user->identity->id]);

            // If the user detail model does not exist, create a new one
            if (!$userDetail) {
                $userDetail = new UserDetail();
                $userDetail->user_id = Yii::$app->user->identity->id;
            }

            // Save the image path to the user_detail table
            $userDetail->img = $imageName; // Assuming "img" is the column name in the user_detail table
            $userDetail->save();

            // Respond with the path to the saved image, so Dropzone can display the image on the page.
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['imagePath' => $imageName];
        }

        // If no image is uploaded or any other error occurs, respond with an error message.
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['error' => 'Failed to upload image.'];
    }

    public function actionClients()
    {
        $this->layout = 'adminlte/main';
        $model = UserSettingsForm::loadFromDB(Yii::$app->user->identity->id);
        $modelAgentContact = Yii::$app->user->identity->agentContact;

        return $this->render('clients');
    }

    public function actionHotels()
    {
        $this->layout = 'adminlte/main';
        $userBalance = UserTransaction::getBalance(Yii::$app->user->identity->id);

        if (Yii::$app->request->get('id')) {
            $modelHotelOrder = HotelOrder::findOne(Yii::$app->request->get('id'));

            if ($userBalance < $modelHotelOrder->price) {
                throw new ForbiddenHttpException('Недостаточно средств');
            }

            $modelHotelOrder->paid(UserTransaction::TYPE_PAID);

            $this->sendVoucherHotelOrder($modelHotelOrder);

            Yii::$app->session->setFlash('success-user-to-pay-order', [
                'title' => Yii::t('app', 'Заказ на отель оформлен'),
                'body' => $this->renderPartial('hotel/_alert', ['id' => $modelHotelOrder->id])
            ]);

            return $this->redirect(['user/hotels']);
        }

        $hotelOrderSearch = new HotelOrderSearch();
        $dataProvider = $hotelOrderSearch->search(Yii::$app->request->queryParams);

        return $this->render('hotels', [
            'hotelOrderSearch' => $hotelOrderSearch,
            'dataProvider' => $dataProvider,
            'userBalance' => $userBalance
        ]);
    }

    public function actionExcursions()
    {
        $this->layout = 'adminlte/main';
        $userBalance = UserTransaction::getBalance(Yii::$app->user->identity->id);

        if (Yii::$app->request->get('id')) {
            if (!empty(Yii::$app->request->get('type'))) {
                /* @var $modelExcursionRequest ExcursionRequest | Boolean */
                $modelExcursionRequest = (new FreedomPay)->hasOrder( ExcursionRequest::class);
                if (!$modelExcursionRequest) {
                    return $this->redirect(['/user/excursions/']);
                }

                $modelExcursionRequest->paid(UserTransaction::TYPE_FREEDOM_PAY_EXCURSION);
            } else {
                $modelExcursionRequest = ExcursionRequest::findOne(Yii::$app->request->get('id'));
                $date = $modelExcursionRequest->date;
                $excursionPrice = $modelExcursionRequest->excursion->getPriceByDate($date);

                if ($userBalance < $excursionPrice) {
                    throw new ForbiddenHttpException('Недостаточно средств');
                }

                $modelExcursionRequest->paid();
            }

            $this->sendVoucherExcursion($modelExcursionRequest);

            Yii::$app->session->setFlash('success-user-to-pay-order', [
                'title' => Yii::t('app', 'Заказ на экскурсию оформлен'),
                'body' => $this->renderPartial('excursion/_alert', ['id' => $modelExcursionRequest->id])
            ]);

            return $this->redirect(['user/excursions']);
        }

        $excursionRequestSearch = new ExcursionRequestSearch();
        $dataProvider = $excursionRequestSearch->search(Yii::$app->request->queryParams);

        return $this->render('excursions', [
            'excursionRequestSearch' => $excursionRequestSearch,
            'dataProvider' => $dataProvider,
            'userBalance' => $userBalance,
        ]);
    }

    public function actionTransfer()
    {
        $this->layout = 'adminlte/main';
        $userBalance = UserTransaction::getBalance(Yii::$app->user->identity->id);

        if (Yii::$app->request->get('id')) {
            $modelTransferOrder = TransferOrder::findOne(Yii::$app->request->get('id'));

            if ($userBalance < $modelTransferOrder->fullPrice) {
                throw new ForbiddenHttpException('Недостаточно средств');
            }

            $modelTransferOrder->paid(UserTransaction::TYPE_PAID);

            $this->sendVoucherTransfer($modelTransferOrder);

            Yii::$app->session->setFlash('success-user-to-pay-order', [
                'title' => Yii::t('app', 'Заказ на трансфер оформлен'),
                'body' => $this->renderPartial('transfer/_alert', ['id' => $modelTransferOrder->id])
            ]);

            return $this->redirect(['user/transfer']);
        }

        $transferOrderSearch = new TransferOrderSearch();
        $dataProvider = $transferOrderSearch->search(Yii::$app->request->queryParams);

        return $this->render('transfers', [
            'transferOrderSearch' => $transferOrderSearch,
            'dataProvider' => $dataProvider,
            'userBalance' => $userBalance
        ]);
    }

    public function actionAvia()
    {
        $this->layout = 'adminlte/main';
        $userBalance = UserTransaction::getBalance(Yii::$app->user->identity->id);

        if (Yii::$app->request->get('id')) {
            $modelAviaOrder = AviaTicketOrder::findOne(Yii::$app->request->get('id'));

            if ($userBalance < $modelAviaOrder->aviaTicket->price) {
                throw new ForbiddenHttpException('Недостаточно средств');
            }

            $modelAviaOrder->paid(UserTransaction::TYPE_PAID);

            $this->sendVoucherAvia($modelAviaOrder);

            Yii::$app->session->setFlash('success-user-to-pay-order', [
                'title' => Yii::t('app', 'Заказ на авиабилет оформлен'),
                'body' => $this->renderPartial('avia/_alert', ['id' => $modelAviaOrder->id])
            ]);

            return $this->redirect(['user/avia']);
        }

        $aviaOrderSearch = new AviaOrderSearch();
        $dataProvider = $aviaOrderSearch->search(Yii::$app->request->queryParams);

        return $this->render('avia', [
            'aviaOrderSearch' => $aviaOrderSearch,
            'dataProvider' => $dataProvider,
            'userBalance' => $userBalance
        ]);
    }

    public function actionAviaPay()
    {
        /* @var $modelAviaTicketOrder AviaTicketOrder | Boolean */
        $modelAviaTicketOrder = (new FreedomPay)->hasOrder( AviaTicketOrder::class);
        if (!$modelAviaTicketOrder) {
            return $this->redirect(['/user/avia/']);
        }

        $modelAviaTicketOrder->paid();

        $this->sendVoucherAvia($modelAviaTicketOrder);

        Yii::$app->session->setFlash('success-user-to-pay-order', [
            'title' => 'Заказ на трансфер оформлен',
            'body' => $this->renderPartial('avia/_alert', ['id' => $modelAviaTicketOrder->id])
        ]);

        return $this->redirect(['/user/avia/']);
    }

    public function actionTransferPay()
    {
        /* @var $modelTransferOrder TransferOrder | Boolean */
        $modelTransferOrder = (new FreedomPay)->hasOrder( TransferOrder::class);
        if (!$modelTransferOrder) {
            return $this->redirect(['/user/transfer/']);
        }

        $modelTransferOrder->paid();

        $this->sendVoucherTransfer($modelTransferOrder);

        Yii::$app->session->setFlash('success-user-to-pay-order', [
            'title' => 'Заказ на трансфер оформлен',
            'body' => $this->renderPartial('transfer/_alert', ['id' => $modelTransferOrder->id])
        ]);

        return $this->redirect(['/user/transfer/']);
    }

    public function actionHotelPay()
    {
        /* @var $modelHotelOrder HotelOrder | Boolean */
        $modelHotelOrder = (new FreedomPay)->hasOrder( HotelOrder::class);
        if (!$modelHotelOrder) {
            return $this->redirect(['/user/hotels/']);
        }

        $modelHotelOrder->paid();

        $this->sendVoucherHotelOrder($modelHotelOrder);

        Yii::$app->session->setFlash('success-user-to-pay-order', [
            'title' => 'Заказ на отель оформлен',
            'body' => $this->renderPartial('hotel/_alert', ['id' => $modelHotelOrder->id])
        ]);

        return $this->redirect(['/user/hotels/']);
    }

    public function actionVisa()
    {
        $this->layout = 'adminlte/main';

        $visaOrderSearch = new VisaOrderSearch();
        $dataProvider = $visaOrderSearch->search(Yii::$app->request->queryParams);
        $userBalance = UserTransaction::getBalance(Yii::$app->user->identity->id);

        if (Yii::$app->request->get('id')) {
            $modelVisaOrder = VisaOrder::findOne(Yii::$app->request->get('id'));

            if ($userBalance < $modelVisaOrder->fullPrice) {
                throw new ForbiddenHttpException('Недостаточно средств');
            }

            $modelVisaOrder->paid(UserTransaction::TYPE_PAID);

            $this->sendVoucherVisa($modelVisaOrder);

            Yii::$app->session->setFlash('success-user-to-pay-order', [
                'title' => Yii::t('app', 'Заказ на визу оформлен'),
                'body' => $this->renderPartial('visa/_alert', ['id' => $modelVisaOrder->id])
            ]);

            return $this->redirect(['user/visa']);
        }

        return $this->render('visa', [
            'visaOrderSearch' => $visaOrderSearch,
            'dataProvider' => $dataProvider,
            'userBalance' => $userBalance,
        ]);
    }

    public function actionVisaPay()
    {
        /* @var $modelVisaOrder VisaOrder | Boolean */
        $modelVisaOrder = (new FreedomPay)->hasOrder( VisaOrder::class);
        if (!$modelVisaOrder) {
            return $this->redirect(['/user/visa/']);
        }

        $modelVisaOrder->paid();

        $this->sendVoucherVisa($modelVisaOrder);

        Yii::$app->session->setFlash('success-user-to-pay-order', [
            'title' => 'Заказ на визу оформлен',
            'body' => $this->renderPartial('visa/_alert', ['id' => $modelVisaOrder->id])
        ]);

        return $this->redirect(['/user/visa/']);
    }

    public function actionFileDownload($url)
    {
        if (file_exists($url)) {
            if (ob_get_level()) {
                ob_end_clean();
            }

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($url));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($url));
            // читаем файл и отправляем его пользователю
            if ($fd = fopen($url, 'rb')) {
                while (!feof($fd)) {
                    print fread($fd, 1024);
                }
                fclose($fd);
            }
            exit;
        }
    }

    private function saveTicket($modelOrder, $ticketNumber)
    {
        $pathFile = '../web/uploads/tickets/' . $modelOrder->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile);
        }

        $pathFile = $pathFile . '/' . $modelOrder->ticket_number . '.pdf';
        $content = $this->renderPartial(
            'ticket-pdf',
            ['modelOrder' => $modelOrder, 'ticketNumber' => $ticketNumber]
        );

        $pdf = new Pdf([
            'filename' => $pathFile,
            'destination' => Pdf::DEST_FILE,
            'content' => $content,
            'cssFile' => '@frontend/web/css/ticket-pdf.css',
        ]);
        $pdf->render();

        return $pathFile;
    }

    public function actionReferral()
    {
        $this->layout = 'adminlte/main';

        $models = Referral::find()
            ->where([
                'ref_id' => Yii::$app->user->identity->id,
                'is_referral' => Referral::TYPE_USER_REGISTER,
            ])
            ->all();

        return $this->render('referral/index', compact('models'));
    }

    public function actionReferralAdd($key)
    {
        $modelUser = Referral::findByKey($key);
        if ($modelUser) {
            $session = Yii::$app->session;
            $session->set('ref_link', $key);

            return $this->redirect('/');
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionChat()
    {
        $this->layout = 'adminlte/main';

        $model = new Messages();
        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->identity->id;
            $model->author_id = Yii::$app->user->identity->id;
            $model->created_at = time();
            $model->updated_at = time();

            if ($model->save()) {
                return $this->redirect(['/user/chat']);
            }
        }

        $modelMessages = Messages::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->orderBy('id')
            ->all();

        foreach ($modelMessages as $modelMessage) {
            $modelMessage->status = '2';
            $modelMessage->save();
        }

        return $this->render('chat/chat', [
            'modelMessages' => $modelMessages,
            'model' => $model,
        ]);
    }

    public function actionHasEmail()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $email = Yii::$app->request->post('email');

        $result = ['result' => false];
        if (User::findByEmail($email)) {
            $result = ['result' => true];
        }

        return $result;
    }

    public function actionHasAuth()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return ['result' => !Yii::$app->user->isGuest];
    }

    public function actionModalOrder()
    {
        $orderID = Yii::$app->request->post('orderId');

        $modelOrder = Order::findOne($orderID);

        return $this->renderPartial('request/modal/index', [
            'modelOrder' => $modelOrder,
        ]);
    }

    public function actionModalOrderVisa()
    {
        $orderID = Yii::$app->request->post('orderId');

        $modelOrder = VisaOrder::findOne($orderID);

        return $this->renderPartial('visa/modal/index', [
            'modelOrder' => $modelOrder,
        ]);
    }

    public function actionModalAddDocuments ($touristId)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $modelTourist = OrderTourist::find()->where(['id' => $touristId])->one();

        return [
            'view' => $this->renderAjax( '@frontend/views/user/request/modal/form', [
                'touristId' => $touristId,
                'modelTourist' => $modelTourist
            ]),
        ];
    }

    public function actionUpdateTouristDocs ($touristId)
    {
        $modelOrderTourist = OrderTourist::findOne($touristId);
        $modelOrder = Order::findOne($modelOrderTourist->order_id);

        if (Yii::$app->request->isPost) {
            $modelOrderTourist->load(Yii::$app->request->post());

            $modelOrderTourist->passport_number = Yii::$app->request->post()['OrderTourist']['passport_number'];
            $modelOrderTourist->passport_series = '-';
            $modelOrderTourist->type_of_document = Yii::$app->request->post()['OrderTourist']['type_of_document'];
            $modelOrderTourist->passport_validity_period = Yii::$app->request->post()['OrderTourist']['passport_validity_period'];
            $modelOrderTourist->passport_date_issue = null;
            $modelOrderTourist->not_document = 0;

            $modelOrderTourist->passportFile = UploadedFile::getInstance($modelOrderTourist, "passportFile");
            $modelOrderTourist->uploadPassport($modelOrder);

            if ($modelOrderTourist->validate() && $modelOrderTourist->save()) {
                return $this->redirect('/user/requests');
            }
        }
    }

    public function actionModalEditTourist ($touristId)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $modelTourist = OrderTourist::find()->where(['id' => $touristId])->one();
        $modelTourist->validators->append(Validator::createValidator('required', $modelTourist, 'passportFile'));

        $allCountries = Country::getArrayForDropdown();

        return [
            'view' => $this->renderAjax( '@frontend/views/user/request/modal/tourist-form', [
                'touristId' => $touristId,
                'modelTourist' => $modelTourist,
                'allCountries' => $allCountries,
            ]),
        ];
    }

    public function actionUpdateTourist ($touristId)
    {
        $modelOrderTourist = OrderTourist::findOne($touristId);
        $modelOrder = Order::findOne($modelOrderTourist->order_id);

        if (Yii::$app->request->isPost) {
            $modelOrderTourist->load(Yii::$app->request->post());

            $modelOrderTourist->person_category = Yii::$app->request->post()['OrderTourist']['person_category'];
            $modelOrderTourist->gender = Yii::$app->request->post()['OrderTourist']['gender'];
            $modelOrderTourist->first_name = Yii::$app->request->post()['OrderTourist']['first_name'];
            $modelOrderTourist->last_name = Yii::$app->request->post()['OrderTourist']['last_name'];
            $modelOrderTourist->date_of_birth = Yii::$app->request->post()['OrderTourist']['date_of_birth'];
            $modelOrderTourist->email = Yii::$app->request->post()['OrderTourist']['email'];
            $modelOrderTourist->phone = Yii::$app->request->post()['OrderTourist']['phone'];
            $modelOrderTourist->nationality = Yii::$app->request->post()['OrderTourist']['nationality'];
            $modelOrderTourist->passport_number = Yii::$app->request->post()['OrderTourist']['passport_number'];
            $modelOrderTourist->passport_validity_period = Yii::$app->request->post()['OrderTourist']['passport_validity_period'];
            $modelOrderTourist->type_of_document = Yii::$app->request->post()['OrderTourist']['type_of_document'];
            $modelOrderTourist->passport_series = '-';
            $modelOrderTourist->passport_date_issue = null;
            $modelOrderTourist->not_document = 0;

            $modelOrderTourist->passportFile = UploadedFile::getInstance($modelOrderTourist, "passportFile");
            $modelOrderTourist->uploadPassport($modelOrder);

            if ($modelOrderTourist->validate() && $modelOrderTourist->save(false)) {
                return $this->redirect('/user/requests');
            }
        }
    }

    private function sendVoucherTransfer(TransferOrder $modelTransferOrder)
    {
        $pathFile = '../web/uploads/transfer/vouchers/' . $modelTransferOrder->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile, 0777, true);
            chmod($pathFile, 0777);
        }

        $modelVoucherInfo = VoucherInfo::findOne(1);
        $modelVoucherContacts = VoucherContacts::findOne(1);
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $pathFile = $pathFile . '/' . 'voucher.pdf';

        $content = $this->renderPartial('transfer/voucher', [
            'modelTransferOrder' => $modelTransferOrder,
            'userDetail' => $modelTransferOrder->user->userDetail,
            'user' => $modelTransferOrder->user,
            'modelVoucherInfo' => $modelVoucherInfo,
            'modelVoucherContacts' => $modelVoucherContacts,
            'modelVoucherLogo' => $modelVoucherLogo,
        ]);

        $pdf = new Pdf([
            'filename' => $pathFile,
            'destination' => Pdf::DEST_FILE,
            'format' => [360, 297],
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'marginTop' => 5,
            'marginBottom' => 5,
            'marginLeft' => 5,
            'marginRight' => 5,
            'content' => $content,
            'cssFile' => '@frontend/web/css/voucher-style-2-pdf.css',
        ]);

        $pdf->output($content, $pathFile, Pdf::DEST_FILE);

        try {
            $resultSentMessage = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'transfer-voucher-pdf-html'],
                    ['modelTransferOrder' => $modelTransferOrder, 'logo' => $modelVoucherLogo],
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($modelTransferOrder->user->email)
                ->setSubject('Ваш ваучер')
                ->attach($pathFile)
                ->send();

            if (!$resultSentMessage) {
                Yii::error('Failed to send email');
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }
    }

    private function sendVoucherHotelOrder(HotelOrder $modelHotelOrder)
    {
        $pathFile = '../web/uploads/hotel/vouchers/' . $modelHotelOrder->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile, 0777, true);
            chmod($pathFile, 0777);
        }

        $modelVoucherInfo = VoucherInfo::findOne(1);
        $modelVoucherContacts = VoucherContacts::findOne(1);
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $pathFile = $pathFile . '/' . 'voucher.pdf';

        $content = $this->renderPartial('hotel/voucher', [
            'modelHotelOrder' => $modelHotelOrder,
            'userDetail' => $modelHotelOrder->user->userDetail,
            'user' => $modelHotelOrder->user,
            'modelVoucherInfo' => $modelVoucherInfo,
            'modelVoucherContacts' => $modelVoucherContacts,
            'modelVoucherLogo' => $modelVoucherLogo,
        ]);

        $pdf = new Pdf([
            'filename' => $pathFile,
            'destination' => Pdf::DEST_FILE,
            'format' => [360, 297],
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'marginTop' => 5,
            'marginBottom' => 5,
            'marginLeft' => 5,
            'marginRight' => 5,
            'content' => $content,
            'cssFile' => '@frontend/web/css/voucher-style-2-pdf.css',
        ]);

        $pdf->output($content, $pathFile, Pdf::DEST_FILE);

        try {
            $resultSentMessage = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'hotel-voucher-pdf-html'],
                    ['modelHotelOrder' => $modelHotelOrder, 'logo' => $modelVoucherLogo],
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($modelHotelOrder->user->email)
                ->setSubject('Ваш ваучер')
                ->attach($pathFile)
                ->send();
            if (!$resultSentMessage) {
                Yii::error('Failed to send email');
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }
    }

    private function sendVoucherExcursion(ExcursionRequest $modelExcursionRequest)
    {
        $pathFile = '../web/uploads/excursion/vouchers/' . $modelExcursionRequest->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile, 0777, true);
            chmod($pathFile, 0777);
        }

        $pathFile = $pathFile . '/' . 'voucher.pdf';

        $content = $this->renderPartial('excursion/voucher', [
            'modelExcursionRequest' => $modelExcursionRequest,
            'userDetail' => $modelExcursionRequest->user->userDetail,
            'user' => $modelExcursionRequest->user,
        ]);

        $pdf = new Pdf([
            'filename' => $pathFile,
            'destination' => Pdf::DEST_FILE,
            'format' => [360, 297],
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'marginTop' => 15,
            'marginBottom' => 15,
            'marginLeft' => 0,
            'marginRight' => 0,
            'content' => $content,
            'cssFile' => '@frontend/web/css/voucher-pdf.css',
        ]);

        $pdf->output($content, $pathFile, Pdf::DEST_FILE);

        try {
            $resultSentMessage = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'excursion-voucher-pdf-html'],
                    ['modelExcursionRequest' => $modelExcursionRequest],
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($modelExcursionRequest->user->email)
                ->setSubject('Ваш ваучер')
                ->attach($pathFile)
                ->send();
            if (!$resultSentMessage) {
                Yii::error('Failed to send email');
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }
    }

    private function sendVoucherVisa(VisaOrder $modelVisaOrder)
    {
        $pathFile = '../web/uploads/visa/vouchers/' . $modelVisaOrder->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile, 0777, true);
            chmod($pathFile, 0777);
        }

        $modelVoucherInfo = VoucherInfo::findOne(1);
        $modelVoucherContacts = VoucherContacts::findOne(1);
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $pathFile = $pathFile . '/' . 'voucher.pdf';

        $content = $this->renderPartial('visa/voucher', [
            'modelVisaOrder' => $modelVisaOrder,
            'userDetail' => $modelVisaOrder->user->userDetail,
            'user' => $modelVisaOrder->user,
            'modelVoucherInfo' => $modelVoucherInfo,
            'modelVoucherContacts' => $modelVoucherContacts,
            'modelVoucherLogo' => $modelVoucherLogo,
        ]);

        $pdf = new Pdf([
            'filename' => $pathFile,
            'destination' => Pdf::DEST_FILE,
            'format' => [360, 297],
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'marginTop' => 5,
            'marginBottom' => 5,
            'marginLeft' => 5,
            'marginRight' => 5,
            'content' => $content,
            'cssFile' => '@frontend/web/css/voucher-style-2-pdf.css',
        ]);

        $pdf->output($content, $pathFile, Pdf::DEST_FILE);

        try {
            $resultSentMessage = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'visa-voucher-pdf-html'],
                    ['modelVisaOrder' => $modelVisaOrder, 'logo' => $modelVoucherLogo],
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($modelVisaOrder->user->email)
                ->setSubject('Ваш ваучер')
                ->attach($pathFile)
                ->send();
            if (!$resultSentMessage) {
                Yii::error('Failed to send email');
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }
    }

    private function sendVoucherAvia(AviaTicketOrder $modelAviaOrder)
    {
        $pathFile = '../web/uploads/avia/vouchers/' . $modelAviaOrder->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile, 0777, true);
            chmod($pathFile, 0777);
        }

        $modelVoucherInfo = VoucherInfo::findOne(1);
        $modelVoucherContacts = VoucherContacts::findOne(1);
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $pathFile = $pathFile . '/' . 'voucher.pdf';

        $content = $this->renderPartial('avia/voucher', [
            'modelAviaOrder' => $modelAviaOrder,
            'userDetail' => $modelAviaOrder->user->userDetail,
            'user' => $modelAviaOrder->user,
            'modelVoucherInfo' => $modelVoucherInfo,
            'modelVoucherContacts' => $modelVoucherContacts,
            'modelVoucherLogo' => $modelVoucherLogo,
        ]);

        $pdf = new Pdf([
            'filename' => $pathFile,
            'destination' => Pdf::DEST_FILE,
            'format' => [360, 297],
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'marginTop' => 15,
            'marginBottom' => 15,
            'marginLeft' => 0,
            'marginRight' => 0,
            'content' => $content,
            'cssFile' => '@frontend/web/css/avia/voucher-pdf.css',
        ]);

        $pdf->output($content, $pathFile, Pdf::DEST_FILE);

        try {
            $resultSentMessage = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'avia-voucher-pdf-html'],
                    ['modelAviaOrder' => $modelAviaOrder, 'logo' => $modelVoucherLogo],
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($modelAviaOrder->user->email)
                ->setSubject('Ваш ваучер')
                ->attach($pathFile)
                ->send();
            if (!$resultSentMessage) {
                Yii::error('Failed to send email');
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }
    }

    private static function syncMessengerIds(&$user)
    {
        $telegramRecord = MessengerId::find()
            ->where(['messenger_type' => MessengerId::TYPE_TELEGRAM])
            //->andWhere(['>', 'created_at', new \yii\db\Expression('NOW() - INTERVAL 1 HOUR')])
            ->one();

        $user->telegram_id = $telegramRecord->messenger_id ?? $user->telegram_id;

        if (!empty($telegramRecord)) {
            $telegramRecord->delete();
        }
    }
}