<?php

namespace backend\controllers\visa;

use common\components\SubscriptionCheckBehavior;
use common\models\voucher\VoucherLogo;
use Yii;
use common\models\visa\VisaOrder;
use backend\models\search\visa\VisaOrderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\visa\VisaOrderFile;
use yii\web\UploadedFile;
use common\models\RBAC;
use yii\filters\AccessControl;
use common\models\service\AdditionalService;

/**
 * OrderController implements the CRUD actions for VisaOrder model.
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
        $searchModel = new VisaOrderSearch();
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
        $searchModel = new VisaOrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single VisaOrder model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $modelVisaOrderFile = new VisaOrderFile();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        if (Yii::$app->request->isPost) {
            $modelVisaOrderFile->load(Yii::$app->request->post());
            $modelVisaOrderFile->visa_order_id = $id;
            $modelVisaOrderFile->imageFile = UploadedFile::getInstance($modelVisaOrderFile, 'file');
            if ($modelVisaOrderFile->upload() && $modelVisaOrderFile->save()) {
                try {
                    $result = Yii::$app
                        ->mailer
                        ->compose(
                            ['html' => 'visaOrderAddFile-html'],
                            ['model' => $modelVisaOrderFile->order, 'user' => $modelVisaOrderFile->order->user, 'logo' => $modelVoucherLogo]
                        )
                        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                        ->setTo($modelVisaOrderFile->order->user->email)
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
            'modelVisaOrderFile' => $modelVisaOrderFile,
            'modelAdditionalService' => new AdditionalService(),
        ]);
    }

    /**
     * Creates a new VisaOrder model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new VisaOrder();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing VisaOrder model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing VisaOrder model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        foreach ($model->orderPersons as $orderPerson) {
            $orderPerson->delete();
        }
        $model->delete();

        return $this->redirect(['users']);
    }

    public function actionAjaxCancel($id)
    {
        $model = $this->findModel($id);
        $model->cancel_message = Yii::$app->request->post('msg');
        $mail = $model->cancel();

        return '/visa/order/index?VisaOrderSearch%5Bemail%5D=' . $mail;
    }

    public function actionConfirm($id)
    {
        $model = $this->findModel($id);
        $model->confirm();
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $this->sendEmail(
            'Ваш заказ на вызу подтвержден и ожидает оплату',
            $model->user->email,
            'emailVerifyAfterUserOrder-html',
            ['model' => $model, 'logo' => $modelVoucherLogo]
        );

        return $this->redirect(['visa/order/view', 'id' => $id]);
    }

    public function actionDone($id)
    {
        $this->findModel($id)->done();
        return $this->redirect(['visa/order/view', 'id' => $id]);
    }

    public function actionImageDownload($file)
    {
        $file = '../../frontend/web/uploads/visa/'. $file;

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
     * Deletes an existing VisaOrderFile model.
     * If deletion is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDeleteVisaOrderFile($id)
    {
        $modelVisaOrderFile = $this->findModelVisaOrderFile($id);
        $modelVisaOrderFile->delete();
        return $this->redirect(['visa/order/view', 'id' => $modelVisaOrderFile->visa_order_id]);
    }

    /**
     * Finds the VisaOrderFile model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return VisaOrderFile the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelVisaOrderFile($id)
    {
        if (($model = VisaOrderFile::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the VisaOrder model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return VisaOrder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = VisaOrder::findOne($id)) !== null) {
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
