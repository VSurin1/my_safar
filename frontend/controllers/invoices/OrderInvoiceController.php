<?php

namespace frontend\controllers\invoices;

use common\models\Order;
use common\models\OrderInvoices;
use common\services\invoice\PdfInvoiceService;
use common\services\telegram\TelegramNotificationService;
use yii\base\InvalidConfigException;
use yii\filters\VerbFilter;
use yii\httpclient\Exception;
use yii\web\Controller;
use Yii;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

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
                    'upload-invoice' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Скачать оплаченный инвойс
     *
     * @param string $id
     * @param string $typeOrder
     * @return Response
     */
    public function actionDownloadPaidInvoice(string $id, string $typeOrder)
    {
        $model = $this->getModel($id, $typeOrder, OrderInvoices::TYPE_FOR_PAY);

        if ($model->type === OrderInvoices::TYPE_FOR_PAY && $model->amount_usd !== null) {
            $pdf = new PdfInvoiceService();
            $fileName = $pdf->generate($model, (float)$model->amount);

            if ($model->file !== $fileName) {
                $model->file = $fileName;
                $model->save(false);
            }
        }

        $file =  Yii::getAlias('@frontend') . '/web/uploads/invoices/'. $model ->type_order .'/' . $id . '/' . $model->file;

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
        $model = $this->getModel($post['object_id'], $post['type_order'], OrderInvoices::TYPE_PAID, true);

        $uploadedFile = UploadedFile::getInstance($model, 'file');
        if ($uploadedFile !== null) {
            $model->file = md5($uploadedFile->baseName) . '_' . time() . '.' . $uploadedFile->extension;
            $directory = Yii::getAlias('@frontend/web/uploads/invoices/'.$post['type_order'].'/' . $post['object_id']);
            FileHelper::createDirectory($directory);
            $filePath = $directory . '/' . $model->file;

            if ($uploadedFile->saveAs($filePath)) {
                $model->save(false);

                if ($post['type_order'] === 'tour') {
                    $this->sendTelegramNotification($model->order);
                }

                Yii::$app->session->setFlash('success', Yii::t('app', "Файл успешно загружен. <br>Смотрите в документах."));
            }
        } else {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Что-то пошло не так'));
        }

        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * @throws Exception
     * @throws InvalidConfigException
     */
    private function sendTelegramNotification(Order $model): void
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
            "title" => "Чек об оплате успешно прикреплен.",
            "description" => "По заказу $orderTitle чек был успешно прикреплен",
        ]);

        $telegramNotificationService->sendMessageToManagers([
            "title" => "Прикреплен новый чек об оплате",
            "description" => "По заказу $orderTitle был прикреплен чек для рассмотрения. Обратите пожалуйста внимание. ",
        ]);
    }

    public function getModel($id, $typeOrder, $type, $isInc = false)
    {
        $lastOrderInvoicePaid = OrderInvoices::find()->where([
            'object_id' => $id,
            'type_order' => $typeOrder,
            'type' => $type,
        ])->orderBy(['number' => SORT_DESC])
          ->limit(1)
          ->one();

        $number = $isInc ? ($lastOrderInvoicePaid->number + 1) : $lastOrderInvoicePaid->number;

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

}
