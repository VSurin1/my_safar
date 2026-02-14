<?php

namespace backend\controllers\transfer;

use common\components\SubscriptionCheckBehavior;
use common\models\service\AdditionalService;
use common\models\voucher\VoucherLogo;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\transfer\TransferOrder;
use backend\models\search\transfer\TransferOrderSearch;
use common\models\transfer\TransferOrderFile;
use yii\web\UploadedFile;
use common\models\RBAC;
use yii\filters\AccessControl;

/**
 * OrderController implements the CRUD actions for TransferOrder model.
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
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                    'ajax-cancel' => ['POST'],
                    'confirm' => ['POST'],
                ],
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    /**
     * @return string
     */
    public function actionUsers()
    {
        $searchModel = new TransferOrderSearch();
        $dataProvider = $searchModel->searchUsers(Yii::$app->request->queryParams);

        return $this->render('users', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all TransferOrder models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TransferOrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TransferOrder model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $modelTransferOrderFile = new TransferOrderFile();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        if (Yii::$app->request->isPost) {
            $modelTransferOrderFile->load(Yii::$app->request->post());
            $modelTransferOrderFile->transfer_order_id = $id;
            $modelTransferOrderFile->imageFile = UploadedFile::getInstance($modelTransferOrderFile, 'file');
            if ($modelTransferOrderFile->upload() && $modelTransferOrderFile->save()) {
                try {
                    $result = Yii::$app
                        ->mailer
                        ->compose(
                            ['html' => 'transferOrderAddFile-html'],
                            ['model' => $modelTransferOrderFile->order, 'user' => $modelTransferOrderFile->order->user, 'logo' => $modelVoucherLogo]
                        )
                        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                        ->setTo($modelTransferOrderFile->order->user->email)
                        ->setSubject('Добавлены файлы к вашему заказу')
                        ->send();

                    if (!$result) {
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
            'modelTransferOrderFile' => $modelTransferOrderFile,
            'modelAdditionalService' => new AdditionalService(),
        ]);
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

    /**
     * Deletes an existing TransferOrderFile model.
     * If deletion is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDeleteTransferOrderFile($id)
    {
        $modelTransferOrderFile = $this->findModelTransferOrderFile($id);
        $modelTransferOrderFile->delete();
        return $this->redirect(['transfer/order/view', 'id' => $modelTransferOrderFile->transfer_order_id]);
    }

    /**
     * Finds the TransferOrderFile File model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return TransferOrderFile the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelTransferOrderFile($id)
    {
        if (($model = TransferOrderFile::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Deletes an existing TransferOrder model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['transfer/order/users']);
    }

    public function actionAjaxCancel($id)
    {
        $model = $this->findModel($id);
        $model->cancel_message = Yii::$app->request->post('msg');
        $mail = $model->cancel();

        return '/transfer/order/index?TransferOrderSearch%5Bemail%5D=' . $mail;
    }

    public function actionConfirm($id)
    {
        $model = $this->findModel($id);
        $model->confirm();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $this->sendEmail(
            'Ваш заказ на трансфер подтвержден и ожидает оплату',
            $model->user->email,
            'emailChangeTransferOrderStatus-html',
            ['modelTransferOrder' => $model, 'logo' => $modelVoucherLogo]
        );

        return $this->redirect(['transfer/order/view', 'id' => $id]);
    }

    public function actionDone($id)
    {
        $this->findModel($id)->done();
        return $this->redirect(['transfer/order/view', 'id' => $id]);
    }

    public function actionImageDownload($file)
    {
        $file = '../../frontend/web/uploads/transfer_tickets/'. $file;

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
     * Finds the TransferOrder model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TransferOrder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TransferOrder::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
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
}
