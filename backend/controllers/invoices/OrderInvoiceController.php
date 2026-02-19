<?php

namespace backend\controllers\invoices;

use backend\models\search\Tour;
use common\helpers\CurrencyHelper;
use common\models\Colors;
use common\models\ExchangeRate;
use common\models\guide\Guide;
use common\models\Order;
use common\models\OrderInvoices;
use common\models\RBAC;
use common\models\service\AdditionalService;
use common\models\TourCore;
use common\models\UserTransaction;
use common\models\UserTransactionCurrency;
use common\models\voucher\VoucherContacts;
use common\models\voucher\VoucherInfo;
use common\models\voucher\VoucherLogo;
use common\services\telegram\TelegramNotificationService;
use kartik\mpdf\Pdf;
use yii\base\InvalidConfigException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use Yii;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use common\services\invoice\PdfInvoiceService;

class OrderInvoiceController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'accept-payment' => ['POST'],
                    'balance-up' => ['POST'],
                    'upload-invoice' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * 'voucher/customer'
     */
    public function actionCustomGenerateVoucher(int $orderId)
    {
        $order = Order::findOne($orderId);
        $this->senQrGenerateTourist($order);
        return $this->redirect('/order/view?id=' . $orderId);

        //        $this->sendVoucher($order);
    }

    /**
     * Подтвердить оплату
     */
    public function actionAcceptPayment($objectId, $typeOrder, $number): Response
    {
        $post = Yii::$app->request->post();

        if (!isset($post['OrderInvoices']['amount']) || !is_numeric($post['OrderInvoices']['amount'])) {
            Yii::$app->session->setFlash('error', 'Некорректная сумма оплаты');
            return $this->redirect(Yii::$app->request->referrer);
        }

        $paidAmount = (float) $post['OrderInvoices']['amount'];

        if ($paidAmount <= 0) {
            Yii::$app->session->setFlash('error', 'Сумма оплаты должна быть больше нуля');
            return $this->redirect(Yii::$app->request->referrer);
        }

        try {
            $model = $this->getModel($objectId, $typeOrder, OrderInvoices::TYPE_FOR_PAY, $number);
            $modelOrderInvoicesPaid = $this->getModel($objectId, $typeOrder, OrderInvoices::TYPE_PAID, $number);

            $totalAmount = $model->number == 1 ? $model->total_amount_usd : $model->amount_usd;
            $totalAmount = CurrencyHelper::convertCurrency($totalAmount, 'usd', 'uzs');
            $remainingAmount = $totalAmount - $paidAmount;
            $paidAmountUsd = CurrencyHelper::convertCurrency($paidAmount, 'uzs', 'usd');

            if ($paidAmount > $totalAmount) {
                Yii::$app->session->setFlash('error', 'Сумма оплаты превышает задолженность');
                return $this->redirect(Yii::$app->request->referrer);
            }

            $transaction = Yii::$app->db->beginTransaction();

            try {
                $model->status = OrderInvoices::STATUS_CONFIRMED;

                if (!$model->save()) {
                    throw new \Exception('Ошибка при сохранении инвойса: ' . implode(', ', $model->getFirstErrors()));
                }

                $modelOrderInvoicesPaid->amount = $paidAmount;
                $modelOrderInvoicesPaid->amount_usd = $paidAmountUsd;
                $modelOrderInvoicesPaid->status = OrderInvoices::STATUS_CONFIRMED;
                $modelOrderInvoicesPaid->save();

                $order = $model->order;
                if ($remainingAmount > 1) {
                    $pdf = new PdfInvoiceService();
                    $filePath = $pdf->generate($model, $remainingAmount, $model->number + 1);

                    $newInvoice = new OrderInvoices([
                        'object_id' => $model->object_id,
                        'type_order' => $model->type_order,
                        'number' => $model->number + 1,
                        'amount' => $remainingAmount,
                        'amount_usd' => CurrencyHelper::convertCurrency($remainingAmount, 'uzs', 'usd'),
                        'type' => OrderInvoices::TYPE_FOR_PAY,
                        'file' => $filePath,
                        'status' => OrderInvoices::STATUS_NOT_CONFIRMED,
                    ]);

                    if (!$newInvoice->save()) {
                        throw new \Exception('Ошибка при создании нового инвойса: ' . implode(', ', $newInvoice->getFirstErrors()));
                    }
                } else {
                    $ticketNumber = time() . substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2);
                    $order->status = Order::STATUS_PAID;
                    $order->is_show_modal_success_order = false;
                    $order->ticket_number = $ticketNumber;
                    $order->save(false);

                    $this->sendVoucher($order);
                    $this->saveTicket($order);
                    $this->senQrGenerateTourist($order);
                }

                $modelUserTransaction = new UserTransaction([
                    'user_id' => $order->user_id,
                    'type' => UserTransaction::TYPE_REPLENISHED,
                    'date' => time(),
                    'amount' => $paidAmount,
                    'order_id' => $model->object_id,
                    'desc' => 'Пополнение счета'
                ]);

                if (!$modelUserTransaction->save()) {
                    throw new \Exception('Ошибка 2 при создании нового инвойса: ' . implode(', ', $modelUserTransaction->getFirstErrors()));
                }

                $modelUserTransaction = new UserTransaction([
                    'user_id' => $order->user_id,
                    'type' => UserTransaction::TYPE_PAID,
                    'date' => time(),
                    'amount' => $paidAmount,
                    'order_id' => $model->object_id,
                    'desc' => 'Оплата тура - ' . $order->tourCore->title,
                ]);

                if (!$modelUserTransaction->save()) {
                    throw new \Exception('Ошибка 3 при создании нового инвойса: ' . implode(', ', $modelUserTransaction->getFirstErrors()));
                }

                $modelExchangeRate = ExchangeRate::findOne(['slug' => 'uzs']);
                $modelUserTransactionCurrency = new UserTransactionCurrency([
                    'transaction_id' => $modelUserTransaction->id,
                    'amount' => $paidAmount,
                    'rate' => $modelExchangeRate->rate,
                    'currency' => 'uzs'
                ]);

                if (!$modelUserTransactionCurrency->save()) {
                    throw new \Exception('Ошибка 4 при создании нового инвойса: ' . implode(', ', $modelUserTransactionCurrency->getFirstErrors()));
                }

                $transaction->commit();

                $message = "Оплата на сумму {$paidAmount} успешно подтверждена";
                if ($remainingAmount > 1) {
                    $message .= ". Создан новый инвойс на остаток {$remainingAmount}";

                    if ($typeOrder == 'tour') {
                        $this->sendTelegramNotification($model->order, $paidAmount);
                    }
                } else {
                    if ($typeOrder == 'tour') {
                        $this->sendTelegramNotificationFullPaid($model->order);
                    }
                }

                Yii::$app->session->setFlash('success', $message);

            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error("Ошибка при подтверждении оплаты: " . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Ошибка при обработке оплаты. Попробуйте еще раз.');
            }

        } catch (\Exception $e) {
            Yii::error("Ошибка при получении модели инвойса: " . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Инвойс не найден или недоступен');
        }

        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * @param Order $model
     * @return void
     * @throws InvalidConfigException
     * @throws \yii\httpclient\Exception
     */
    private function sendTelegramNotificationFullPaid(Order $model): void
    {
        $telegramId = $model->user->telegram_id ?? false;
        $orderTitle = $model->tourCore->title ?? false;
        $link = getenv('APP_FRONT_URL') . "/uploads/vouchers/" . $model->id . "/voucher.pdf";

        if (!$telegramId || !$orderTitle) {
            return;
        }

        $telegramNotificationService = new TelegramNotificationService();

        $telegramNotificationService->sendMessage([
            "type" => "telegram",
            "chatId" => $telegramId,
            "title" => "Ваш заказ $orderTitle успешно оплачен и оформлен",
            "description" => "Спасибо за ваш заказ, ниже вы найдете ваучер",
            "link" => $link,
            "textLink" => 'Просмотреть ваучер',
        ]);
    }

    /**
     * @param Order $model
     * @return void
     * @throws InvalidConfigException
     * @throws \yii\httpclient\Exception
     */
    private function sendTelegramNotification(Order $model, $paidAmount): void
    {
        $telegramId = $model->user->telegram_id ?? false;
        $orderTitle = $model->tourCore->title ?? false;

        if (!$telegramId || !$orderTitle) {
            return;
        }

        $telegramNotificationService = new TelegramNotificationService();

        $telegramNotificationService->sendMessage([
            "type" => "telegram",
            "chatId" => $telegramId,
            "title" => "Оплата за тур принята",
            "description" => "Мы получили оплату в сумме $paidAmount UZS за тур $orderTitle",
        ]);
    }

    /**
     * Пополнение баланса
     *
     * @param $userId
     * @return Response
     */
    public function actionBalanceUp($userId): Response
    {
        UserTransaction::balanceUp($userId);
        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * Скачать оплаченный инвойс
     *
     * @param string $id
     * @param string $typeOrder
     * @return void
     */
    public function actionDownloadPaidInvoice(string $id, string $typeOrder, $number)
    {
        $model = $this->getModel($id, $typeOrder, OrderInvoices::TYPE_PAID, $number);
        $file = Yii::getAlias(
            OrderInvoices::FILE_PATH
            . '/' . $model->type_order
            . '/' . $model->object_id
            . '/' . $model->file
        );

        if (file_exists($file)) {
            if (ob_get_level()) {
                ob_end_clean();
            }

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($file));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));
            // читаем файл и отправляем его пользователю
            if ($fd = fopen($file, 'rb')) {
                while (!feof($fd)) {
                    print fread($fd, 1024);
                }
                fclose($fd);
            }
            exit;
        }
    }

    public function actionUploadInvoice()
    {
        $post = Yii::$app->request->post('OrderInvoices');
        $model = $this->getModel($post['object_id'], $post['type_order'], OrderInvoices::TYPE_FOR_PAY, $post['number']);

        $uploadedFile = UploadedFile::getInstance($model, 'file');
        if ($uploadedFile !== null) {
            $directory = Yii::getAlias(OrderInvoices::FILE_PATH . '/' . $model->type_order . '/' . $post['object_id']);
            FileHelper::createDirectory($directory);
            $model->file = md5($uploadedFile->baseName) . '_' . time() . '.' . $uploadedFile->extension;
            $filePath = $directory . '/' . $model->file;

            if ($uploadedFile->saveAs($filePath)) {
                $model->save(false);

                Yii::$app->session->setFlash('success', 'Файл успешно загружен.');
            }
        } else {
            Yii::$app->session->setFlash('error', 'Что-то пошло не так');
        }

        return $this->redirect(Yii::$app->request->referrer);
    }

    public function getModel($id, $typeOrder, $type, $number)
    {
        $data = [
            'object_id' => $id,
            'type_order' => $typeOrder,
            'type' => $type,
            'number' => $number,
        ];

        $model = OrderInvoices::find()->where($data)->one();

        return !empty($model)
            ? $model
            : new OrderInvoices($data);
    }

    private function saveTicket($order)
    {
        $pathFile = Yii::getAlias('@frontend') . '/web/uploads/tickets/' . $order->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile);
        }

        $pathFile = $pathFile . '/' . $order->ticket_number . '.pdf';
        $content = $this->renderPartial(
            'ticket-pdf',
            ['modelOrder' => $order, 'ticketNumber' => $order->ticket_number]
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

    private function senQrGenerateTourist(Order $model)
    {

        $orderId = $model->id ?? 0;

        $path = Yii::getAlias('@backend/web/uploads/orders/' . $orderId . '/badges');
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
            sleep(1);
        }

        $url = getenv('URI_SERVICE_GENERATE_TOUR_QR');

        if (!$url) {
            Yii::error('Не задан URI_SERVICE_GENERATE_TOUR_QR');
            return null;
        }

        $guideIds = current($model->orderItems)->model->modelTour->guideIds ?? [];
        $guides = Guide::find()->select('leader_group')->where(['id' => $guideIds])->asArray()->all();
        $guides = array_map('trim', array_column($guides, 'leader_group'));
        $guides = implode(', ', $guides);

        $voucherLogo = VoucherLogo::findOne(1);

        $modelColor = Colors::find()->one();


        $data = [];
        foreach ($model->orderTourist as $tourist) {
            $data[] = [
                "fullName" => (($tourist->first_name ?? '') . ' ' . ($tourist->last_name ?? '')) ?? '',
                "leader" => $guides ?? '',
                "phone" => $voucherLogo->phone ?? '',
                "documentImg" => Yii::$app->params['passport_site_url'] . '/uploads/passports/' . $tourist->order_id . '/' . $tourist->passport_scan ?? '',
                "qrLink" => Yii::$app->params['frontSite'] . "/uploads/vouchers/" . $tourist->order_id . "/voucher.pdf" ?? '',
                "companyLogo" => $voucherLogo->getVoucherLogo() ?? '',
                "companyColor" => $modelColor->first_highlighted_color ?? '',
                "orderId" => $tourist->order_id ?? '',
                "clientId" => $tourist->id ?? '',
                "domain" => Yii::$app->params['frontSite'] ?? '',
            ];
        }

        $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . getenv('SERVICE_TOKEN_GENERATE_QR_BADGE')
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $response = [];
        }

        curl_close($ch);

        return json_decode($response);
    }

    private function sendVoucher(Order $model)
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
            $mails = '';
            if ($key == 'tourist') {
                $mails = $item;
            } elseif ($key == 'customer') {
                $mails = $item['email'];
            }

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
                            <img src="' . $domain . '/img/voucher/up-bg.png" style="width: 100%;" />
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

            try {
                $resultSentMessage = Yii::$app
                    ->mailer
                    ->compose(
                        ['html' => 'Order-pdf-html'],
                        ['modelOrder' => $model, 'logo' => $modelVoucherLogo],
                    )
                    ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                    ->setTo($mails)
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
    }

}