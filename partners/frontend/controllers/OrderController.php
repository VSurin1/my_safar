<?php

namespace partners\frontend\controllers;

use common\models\Order;
use kartik\mpdf\Pdf;
use partners\frontend\models\search\OrderSearch;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Управление заказами
 */
class OrderController extends Controller
{
    private $pathUploads;
    private $pathUploadsVouchers;
    private $pathUploadsPasports;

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
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actions()
    {
        $this->pathUploads = Yii::getAlias('@frontend') . '/web/uploads';
        $this->pathUploadsVouchers = $this->pathUploads . '/vouchers';
        $this->pathUploadsPasports = $this->pathUploads . '/passports';
    }
    
    public function actionIndex()
    {
        $this->view->title = 'Заказы';

        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(yii::$app->request->queryParams);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TourCore model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->renderPartial('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionAccept($id)
    {
        $model = $this->findModel($id);

        if ($model->order_from_widget) {
            if (!$this->orderWidgetPay($model)) {
                return $this->redirect(['/order/index/']);
            }
        }

        $model->confirm();

        Yii::$app->session->setFlash('success', ['title' => 'Успех']);
        return $this->redirect(['/order/index/']);
    }

    private function orderWidgetPay(Order $modelOrder)
    {
        if (!$modelOrder->paidFromPartnerWidget()) {
            return false;
        }

        $pathFile = $this->pathUploadsVouchers .'/' . $modelOrder->id;
        if (!is_dir($pathFile)) {
            mkdir($pathFile, 0777, true);
            chmod($pathFile, 0777);
        }

        $voucherName = time() . '_voucher.pdf';

        $pathFile = $pathFile . '/' . $voucherName;

        $height = 800;
        $model = $modelOrder;
        $tour = \backend\models\search\Tour::findOne(360);
        $countTourist = 2;

        $content = $this->renderPartial('/widget/tour/voucher', [
            'height' => $height,
            'model' => $model,
            'modelTourCore' => $model->tourCore,
            'numberVoucher' => $model->id,
            'tour' => $tour,
            'countTourist' => $countTourist,
            'isAgent' => false,
            'agentLogo' => false,
            'isOrderByFlight' => current($model->orderItems)->order->orderPackage[0]->package->isOrderByFlight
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
                    ['html' => 'widget/tour/email-voucher'],
                    [
                        'linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail',
                        'linkPayment' => Url::to(['widget/tour/payment',
                            'order_id' => $model->id,
                            'email' => $modelOrder->email,
                        ], true),
                        'linkVoucher' => Yii::$app->params['widgetSiteUrl2'] . '/widget/tour/download-voucher/?id=' . $model->id .'&file=' . $voucherName
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($modelOrder->email)
                ->setSubject('Ваш ваучер')
                ->attach($pathFile)
                ->send();

            if (!$resultSentMessage) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->cancel();
        Yii::$app->session->setFlash('success', ['title' => 'Успех']);
        return $this->redirect(['/order/index/']);
    }

    /**
     * Finds the Order model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return OrderSearch the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = OrderSearch::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionImageDownload($file)
    {
        $file = '../../../frontend/web/uploads/passports/'. $file;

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

    private function sendMailOrderForPay(Order $order)
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/tour/email-payment'],
                    [
                        'linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail',
                        'linkPayment' => Url::to(['widget/tour/payment',
                            'order_id' => $order->id,
                            'email' => $order->email,
                        ], true),
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($order->email)
                ->setSubject('Оплата заказа тура')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }
    }
}