<?php

namespace backend\controllers\hotel;

use backend\models\search\hotel\HotelOrderSearch;
use backend\models\search\visa\VisaOrderSearch;
use common\models\hotel\HotelOrder;
use common\models\hotel\HotelOrderFile;
use common\models\service\AdditionalService;
use common\models\transfer\TransferOrderFile;
use common\models\visa\VisaOrderFile;
use common\models\voucher\VoucherLogo;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use common\components\SubscriptionCheckBehavior;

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
        $searchModel = new HotelOrderSearch();
        $dataProvider = $searchModel->searchUsers(Yii::$app->request->queryParams);

        return $this->render('users', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all VisaOrder models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new HotelOrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single HotelOrder model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $modelHotelOrderFile = new HotelOrderFile();

        if (Yii::$app->request->isPost) {
            $modelHotelOrderFile->load(Yii::$app->request->post());
            $modelHotelOrderFile->hotel_order_id = $id;
            $modelHotelOrderFile->imageFile = UploadedFile::getInstance($modelHotelOrderFile, 'file');
            if ($modelHotelOrderFile->upload() && $modelHotelOrderFile->save()) {
                $this->refresh();
            }
        }

        return $this->render('view', [
            'model' => $this->findModel($id),
            'modelHotelOrderFile' => $modelHotelOrderFile,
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
     * Deletes an existing HotelOrderFile model.
     * If deletion is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDeleteHotelOrderFile($id)
    {
        $modelHotelOrderFile = $this->findModelHotelOrderFile($id);
        $modelHotelOrderFile->delete();
        return $this->redirect(['hotel/order/view', 'id' => $modelHotelOrderFile->hotel_order_id]);
    }

    /**
     * Finds the HotelOrderFile File model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return HotelOrderFile the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelHotelOrderFile($id)
    {
        if (($model = HotelOrderFile::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionConfirm($id)
    {
        $model = $this->findModel($id);
        $model->confirm();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $this->sendEmail(
            'Ваш заказ на отель подтвержден и ожидает оплату',
            $model->user->email,
            'emailHotelOrderConfirm-html',
            ['modelHotelOrder' => $model, 'logo' => $modelVoucherLogo]
        );

        return $this->redirect(['hotel/order/view', 'id' => $id]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $email = $model->user->email;
        $model->delete();

        return $this->redirect('/hotel/order/index?HotelOrderSearch%5Bemail%5D=' . $email);
    }


    /**
     * Finds the VisaOrder model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return HotelOrder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = HotelOrder::findOne($id)) !== null) {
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