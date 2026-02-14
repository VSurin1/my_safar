<?php

namespace backend\controllers\avia;

use common\components\SubscriptionCheckBehavior;
use common\models\voucher\VoucherLogo;
use Throwable;
use Yii;
use yii\db\StaleObjectException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use common\models\avia\search\AviaTicketOrderSearch;
use common\models\service\AdditionalService;
use common\models\avia\AviaTicketOrder;
use common\models\avia\AviaTicketOrderFiles;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * TicketOrder implements the CRUD actions for AviaTicketOrder model.
 */
class OrderController extends Controller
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

    public function actionUsers()
    {
        $searchModel = new AviaTicketOrderSearch();
        $dataProvider = $searchModel->searchUsers(Yii::$app->request->queryParams);

        return $this->render('users', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionIndex()
    {
        $searchModel = new AviaTicketOrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TransferOrder model.
     *
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        $modelAviaTicketOrderFiles = new AviaTicketOrderFiles();

        if (Yii::$app->request->isPost) {
            $modelAviaTicketOrderFiles->load(Yii::$app->request->post());
            $modelAviaTicketOrderFiles->avia_ticket_order_id = $id;
            $modelAviaTicketOrderFiles->imageFile = UploadedFile::getInstance($modelAviaTicketOrderFiles, 'file');
            if ($modelAviaTicketOrderFiles->upload() && $modelAviaTicketOrderFiles->save()) {
                $this->refresh();
            }
        }

        return $this->render('view', [
            'model' => $this->findModel($id),
            'modelAviaTicketOrderFiles' => $modelAviaTicketOrderFiles,
            'modelAdditionalService' => new AdditionalService(),
        ]);
    }

    /**
     * Скачивания файла
     *
     * @param $url
     * @return void
     */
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
     * Deletes an existing AviaTicketOrderFile model.
     * If deletion is successful, the browser will be redirected to the 'view' page.
     *
     * @param $id
     * @return Response
     * @throws NotFoundHttpException
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function actionDeleteFile($id): Response
    {
        $modelOrderFile = $this->findModelAviaTicketOrderFiles($id);
        $modelOrderFile->delete();
        return $this->redirect(['avia/order/view', 'id' => $modelOrderFile->avia_ticket_order_id]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['avia/order/users']);
    }

    public function actionAjaxCancel($id)
    {
        $model = $this->findModel($id);
        $model->cancel_message = Yii::$app->request->post('msg');
        $mail = $model->cancel();

        return '/avia/order/index?TransferOrderSearch%5Bemail%5D=' . $mail;
    }

    public function actionConfirm($id)
    {
        $model = $this->findModel($id);
        $model->confirm();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $this->sendEmail(
            'Ваш заказ авиабилета подтвержден и ожидает оплату',
            $model->user->email,
            'emailVerifyAfterUserOrderAvia-html',
            ['model' => $model, 'logo' => $modelVoucherLogo]
        );

        return $this->redirect(['avia/order/view', 'id' => $id]);
    }

    public function actionDone($id)
    {
        $this->findModel($id)->done();
        return $this->redirect(['avia/order/view', 'id' => $id]);
    }

    /**
     * Finds the AviaTicketOrder model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AviaTicketOrder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): AviaTicketOrder
    {
        if (($model = AviaTicketOrder::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the AviaTicketOrderFile model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param $id
     * @return AviaTicketOrderFiles|null
     * @throws NotFoundHttpException
     */
    protected function findModelAviaTicketOrderFiles($id)
    {
        if (($model = AviaTicketOrderFiles::findOne($id)) !== null) {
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
