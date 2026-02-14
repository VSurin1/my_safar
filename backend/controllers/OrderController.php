<?php

namespace backend\controllers;

use common\components\SubscriptionCheckBehavior;
use common\helpers\CurrencyHelper;
use common\models\Messages;
use common\models\RBAC;
use common\models\service\AdditionalService;
use common\models\user\UserNotice;
use common\models\voucher\VoucherLogo;
use common\services\invoice\PdfInvoiceService;
use Mpdf\MpdfException;
use setasign\Fpdi\PdfParser\CrossReference\CrossReferenceException;
use setasign\Fpdi\PdfParser\PdfParserException;
use setasign\Fpdi\PdfParser\Type\PdfTypeException;
use Throwable;
use Yii;
use common\models\Order;
use backend\models\search\Order as OrderSearch;
use yii\base\InvalidConfigException;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\TourCore;
use backend\models\User;
use common\models\OrderFile;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * OrderController implements the CRUD actions for Order model.
 */
class OrderController extends Controller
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
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_REQUESTS]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'cancel' => ['POST'],
                    'ajax-cancel' => ['POST'],
                    'confirm' => ['POST'],
                    'done' => ['POST'],
                    'paid' => ['POST'],
                    'delete' => ['POST'],
                    'change-price' => ['POST'],
                ],
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actionUsers($type = TourCore::TYPE_TOUR_INSIDE)
    {
        $searchModel = new OrderSearch();

        if ($type == TourCore::TYPE_TOUR_INSIDE) {
            $dataProvider = $searchModel->searchUsers(Yii::$app->request->queryParams, TourCore::TYPE_TOUR_INSIDE);
        } else {
            $dataProvider = $searchModel->searchUsers(Yii::$app->request->queryParams, TourCore::TYPE_TOUR_PILGRIMAGE);
        }

        return $this->render('users', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'type' => $type
        ]);
    }

    /**
     * Lists all Order models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, TourCore::TYPE_TOUR_INSIDE);
        $modelMessages = new Messages();
        $this->saveMessages($modelMessages);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modelMessages' => $modelMessages,
            'messages' => $this->findMessages(),
        ]);
    }

    /**
     * Lists all Order models.
     * @return mixed
     */
    public function actionPilgrimage()
    {
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, TourCore::TYPE_TOUR_PILGRIMAGE);
        $modelMessages = new Messages();
        $this->saveMessages($modelMessages);
        $messages = $this->findMessages();
        $modelUser = User::findByEmail(Yii::$app->request->queryParams['Order']['email']);
        if ($modelUser) {
            UserNotice::checkMessage($modelUser);
        }

        if (Yii::$app->request->isAjax) {
            $modelMessages = new Messages();
            $messages = $this->findMessages();

            foreach ($messages as $message) {
                $message->current_manager_id = Yii::$app->user->id;
                $message->save();
            }

            return $this->renderPartial('messages', [
                'modelMessages' => $modelMessages,
                'messages' => $messages
            ]);
        }

        $is_show_message = false;
        if (
            !empty($messages)
            && (
                Yii::$app->user->id === end($messages)->current_manager_id
                || is_null(end($messages)->current_manager_id)
                || (
                    Yii::$app->user->id !== end($messages)->current_manager_id
                    && (time() - end($messages)->updated_at) > 900
                )
            )
        ) {
            $is_show_message = true;
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modelMessages' => $modelMessages,
            'messages' => $messages,
            'is_show_message' => $is_show_message,
        ]);
    }

    /**
     * Displays a single Order model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $modelOrderFile = new OrderFile();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        if (Yii::$app->request->isPost) {
            $modelOrderFile->load(Yii::$app->request->post());
            $modelOrderFile->order_id = $id;
            $modelOrderFile->imageFile = UploadedFile::getInstance($modelOrderFile, 'file');
            if ($modelOrderFile->upload() && $modelOrderFile->save()) {
                try {
                    $resultSentMessage = Yii::$app
                        ->mailer
                        ->compose(
                            ['html' => 'orderAddFile-html'],
                            ['model' => $modelOrderFile->order, 'user' => $modelOrderFile->order->user, 'logo' => $modelVoucherLogo]
                        )
                        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                        ->setTo($modelOrderFile->order->user->email)
                        ->setSubject('Добавлены файлы к вашему заказу')
                        ->send();

                    if (!$resultSentMessage) {
                        Yii::error('Failed to send email');
                    }
                } catch (\Exception $e) {
                    Yii::error('Error sending email');
                }

                $this->refresh();
            }
        }

        return $this->render('view', [
            'model' => $this->findModel($id),
            'modelOrderFile' => $modelOrderFile,
            'modelAdditionalService' => new AdditionalService(),
        ]);
    }

    public function actionUpdateOrderTourist($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = \common\models\OrderTourist::findOne($id);
        if (!$model) {
            return ['error' => 'Турист не найден'];
        }

        $data = json_decode(Yii::$app->request->getRawBody(), true);

        $allowedFields = [
            'gender', 'first_name', 'last_name', 'date_of_birth', 'email', 'phone', 'nationality', 'type_of_document',
            'passport_number', 'passport_validity_period',
        ];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $model->$field = $data[$field];
            }
        }

        if ($model->save(false)) {
            return array_intersect_key($model->toArray(), array_flip($allowedFields));
        }

        return ['error' => 'Ошибка сохранения', 'errors' => $model->getErrors()];
    }

    public function actionConfirm($id)
    {
        $model = $this->findModel($id);
        $model->confirm();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        if ($model->order_from_widget) {
            $this->sendMailOrderForPay($model);
        } else {
            $this->sendEmail(
                'Ваш заказ на тур подтвержден и ожидает оплату',
                $model->user->email,
                'emailTourOrderPay-html',
                ['modelOrder' => $model, 'logo' => $modelVoucherLogo]
            );
        }

        return $this->redirect(['order/view', 'id' => $id]);
    }

    public function actionCancel($id)
    {
        $model = $this->findModel($id);
        $email = $model->cancel();
        $modelVoucherLogo = VoucherLogo::findOne(1);
        if (!$model->order_from_widget) {
            $this->sendEmail(
                'Ваш заказ на тур был отменен',
                $model->user->email,
                'emailTourOrderCancel-html',
                ['modelOrder' => $model, 'logo' => $modelVoucherLogo]
            );
        }

        return $this->redirect(['order/pilgrimage?Order%5Bemail%5D=' . $email]);
    }

    public function actionAjaxCancel($id)
    {
        $model = $this->findModel($id);
        $model->cancel_message = Yii::$app->request->post('msg');
        $email = $model->cancel();
        $modelVoucherLogo = VoucherLogo::findOne(1);
        if (!$model->order_from_widget) {
            $this->sendEmail(
                'Ваш заказ на тур был отменен',
                $model->user->email,
                'emailTourOrderCancel-html',
                ['modelOrder' => $model, 'logo' => $modelVoucherLogo]
            );
        }
        return '/order/pilgrimage?Order%5Bemail%5D=' . $email;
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

    public function actionImageDownload($file)
    {
        $file = '../../frontend/web/uploads/passports/'. $file;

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

    /**
     * Deletes an existing Order File model.
     * If deletion is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDeleteFile($id)
    {
        $modelOrderFile = $this->findModelOrderFile($id);
        $modelOrderFile->delete();
        return $this->redirect(['order/view', 'id' => $modelOrderFile->order_id]);
    }

    public function actionDone($id)
    {
        $this->findModel($id)->done();
        return $this->redirect(['order/view', 'id' => $id]);
    }

    public function actionPaid($id)
    {
        $this->findModel($id)->paid();
        return $this->redirect(['order/view', 'id' => $id]);
    }

    /**
     * @throws StaleObjectException
     * @throws Throwable
     * @throws NotFoundHttpException
     */
    public function actionChangePrice(int $id): Response
    {
        $model = $this->findModel($id);
        $model->scenario = $model::SCENARIO_ADMIN_CHANGE_PRICE;

        if ( $model->load(Yii::$app->request->post()) ) {
            $model->admin_price_date = date('Y-m-d H:i:s');

            if ($model->save()) {
                $this->updateInvoice($model);
                Yii::$app->session->setFlash('success', 'Цена заказа успешно изменена.');
            }
        } else {
            Yii::$app->session->setFlash('error', 'Введены некорректные данные.');
        }

        return $this->redirect(['order/view', 'id' => $id]);
    }

    /**
     * Finds the Order model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Order the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Order::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the Order File model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Order the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelOrderFile($id)
    {
        if (($model = OrderFile::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds a Messages
     */
    protected function findMessages()
    {
        $user = $this->getMessageUser();

        if (empty($user)) {
            return [];
        }

        return Messages::find()
            ->where(['user_id' => $user->id])
            ->orderBy('id')
            ->all();
    }

    private function saveMessages(&$model)
    {
        $user = $this->getMessageUser();
        if ($model->load(Yii::$app->request->post())) {
            $model->manager_id = Yii::$app->user->identity->id;
            $model->current_manager_id = Yii::$app->user->identity->id;
            $model->author_id = Yii::$app->user->identity->id;
            $model->user_id = $user->id;
            $model->created_at = time();
            $model->updated_at = time();

            if ($model->save()) {
                return $this->refresh();
            }
        }
    }

    private function sendMailOrderForPay(Order $order)
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/tour/email-payment'],
                    [
                        'linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail',
                        'linkPayment' => Yii::$app->params['widgetSiteUrl2'] . Url::to(['widget/tour/payment',
                                'order_id' => $order->id,
                                'email' => $order->email,
                            ]),
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($order->email)
                ->setSubject('Оплата заказа тура')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email');
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }

        return false;
    }

    /**
     * Sends email to user
     *
     * @param $subject
     * @param $templateHtml
     * @param $params
     *
     * @return bool
     */
    protected function sendEmail($subject, $email, $templateHtml, $params = [])
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => $templateHtml],
                    $params
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($email)
                ->setSubject($subject)
                ->send();

            if (!$result) {
                Yii::error('Failed to send email');
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }

        return false;
    }

    private function getMessageUser()
    {
        return User::find()->where(['email' => Yii::$app->request->queryParams['Order']['email']])->one();
    }

    /**
     * Deletes an existing Order model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        $this->updateNumberOfSeats($model);

        $model->cancel_message = '';
        $email = $model->cancel();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        if (!$model->order_from_widget) {
            $this->sendEmail(
                'Ваш заказ на тур был отменен',
                $model->user->email,
                'emailTourOrderCancel-html',
                ['modelOrder' => $model, 'logo' => $modelVoucherLogo]
            );
        }

        return $this->redirect('/order/pilgrimage?Order%5Bemail%5D=' . $email);
    }

    /**
     * @throws CrossReferenceException
     * @throws MpdfException
     * @throws InvalidConfigException
     * @throws PdfParserException
     * @throws PdfTypeException
     */
    private function updateInvoice(Order $model)
    {
        $orderInvoiceLastForPay = $model->orderInvoiceLastForPay;
        $orderInvoiceForPay = $model->orderInvoiceForPay;

        $totalAmountUsd = $model->admin_price_with_sale > 0
            ? $model->admin_price_with_sale
            : $model->admin_price;

        $totalAmountUsd = $totalAmountUsd > 0 ? $totalAmountUsd : $model->getPrice();

        $totalAmountKgs = CurrencyHelper::convertCurrency($totalAmountUsd, 'usd', 'kgs');
        $amountKgs = $totalAmountKgs * ($model->prepayment_percentage / 100);
        $amountUsd = $totalAmountUsd * ($model->prepayment_percentage / 100);

        $orderInvoiceForPay->total_amount_usd = $totalAmountUsd;
        $orderInvoiceForPay->amount_usd = $amountUsd;
        $orderInvoiceForPay->amount = $amountKgs;
        $orderInvoiceForPay->total_amount = CurrencyHelper::convertCurrency($amountUsd, 'usd', 'kgs');
        $orderInvoiceForPay->save();

        $paidAmountUsd = array_sum(array_map(function ($invoice) {
            return $invoice->amount_usd;
        }, (array)$model->orderInvoiceAllForPaid));

        $amount = $totalAmountUsd - $paidAmountUsd;

        $orderInvoiceLastForPay->amount_usd = $amount;
        $orderInvoiceLastForPay->amount = CurrencyHelper::convertCurrency($amount, 'usd', 'kgs');
        $orderInvoiceLastForPay->save();

        $pdf = new PdfInvoiceService();
        $fileName = $pdf->generate($orderInvoiceLastForPay, $orderInvoiceLastForPay->amount);

        $orderInvoiceLastForPay->file = $fileName;
        $orderInvoiceLastForPay->save();
    }

    private function updateNumberOfSeats(Order $model)
    {
        $modelTour = current($model->orderItems)->model->modelTour;
        $modelTour->number_of_seats += $model->getTouristStats();
        $modelTour->save(false);
    }
}
