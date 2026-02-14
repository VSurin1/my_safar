<?php

namespace frontend\controllers\userDocs;

use common\models\search\UserDocs as UserDocsSearch;
use common\models\user\UserDocs;
use common\models\Order;
use common\models\OrderFile;
use common\models\hotel\HotelOrder;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use common\models\avia\AviaTicketOrder;
use common\models\transfer\TransferOrderFile;
use common\models\visa\VisaOrderFile;
use common\models\hotel\HotelOrderFile;
use common\models\avia\AviaTicketOrderFiles;
use yii\web\UploadedFile;
use yii\web\Controller;
use Yii;
use yii\web\Response;
use yii\web\NotFoundHttpException;

/**
 * DocsController implements the CRUD actions for Airport model.
 */
class UserDocsController extends Controller
{
    const VIEW_PATH = '@frontend/views/user-documents';

    public function actionIndex()
    {
        $this->layout = 'adminlte/main';

        $user_id = Yii::$app->user->identity->id;
        $modelUserDocs = new UserDocs(['user_id' => $user_id, 'user_created_id' => Yii::$app->user->identity->id, 'order_type' => 'tour', 'order_id' => 651]);
        $modelSearchUserDocs = new UserDocsSearch(['user_id' => $user_id,]);
        $dataProviderUserDocs = $modelSearchUserDocs->search(Yii::$app->request->queryParams);

        /* @var $item UserDocs */
        foreach ($dataProviderUserDocs->getModels() as $item) {
            $result[$item->type][] = $item;
        }

        return $this->render('index', [
            'modelSearchUserDocs' => $modelSearchUserDocs,
            'dataProviderUserDocs' => $dataProviderUserDocs,
            'modelUserDocs' => $modelUserDocs,
            'result' => !empty($result) ? $result : [],
        ]);
    }

    public function actionGetDocuments($orderId, $orderType) : array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $modelDocs = UserDocs::find()->where(['order_id' => $orderId, 'order_type' => $orderType])->all();

        if ($orderType == 'tour') {
            $modelTourFiles = OrderFile::find()->where(['order_id' => $orderId])->all();
            $modelDocs = array_merge($modelDocs, $modelTourFiles);
            $model = Order::find()->where(['id' => $orderId])->one();
        } else if ($orderType == 'visa') {
            $modelVisaFiles = VisaOrderFile::find()->where(['visa_order_id' => $orderId])->all();
            $modelDocs = array_merge($modelDocs, $modelVisaFiles);
            $model = VisaOrder::find()->where(['id' => $orderId])->one();
        } else if ($orderType == 'transfer') {
            $modelTransferFiles = TransferOrderFile::find()->where(['transfer_order_id' => $orderId])->all();
            $modelDocs = array_merge($modelDocs, $modelTransferFiles);
            $model = TransferOrder::find()->where(['id' => $orderId])->one();
        } else if ($orderType == 'hotel') {
            $modelHotelFiles = HotelOrderFile::find()->where(['hotel_order_id' => $orderId])->all();
            $modelDocs = array_merge($modelDocs, $modelHotelFiles);
            $model = HotelOrder::find()->where(['id' => $orderId])->one();
        } else if ($orderType == 'avia') {
            $modelAviaFiles = AviaTicketOrderFiles::find()->where(['avia_ticket_order_id' => $orderId])->all();
            $modelDocs = array_merge($modelDocs, $modelAviaFiles);
            $model = AviaTicketOrder::find()->where(['id' => $orderId])->one();
        }

        return [
            'view' => $this->renderAjax(self::VIEW_PATH . '/documents', [
                'orderId' => $orderId,
                'orderType' => $orderType,
                'modelDocs' => $modelDocs,
                'model' => $model,
            ]),
        ];
    }

    public function actionGetFormDocuments($orderId, $orderType) : array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $modelUserDocs = new UserDocs(['user_id' => Yii::$app->user->identity->id, 'user_created_id' => Yii::$app->user->identity->id, 'type' => 1]);

        return [
            'view' => $this->renderAjax(self::VIEW_PATH . '/_form', [
                'orderId' => $orderId,
                'orderType' => $orderType,
                'modelUserDocs' => $modelUserDocs
            ]),
        ];
    }

    public function actionCreate()
    {
        $modelUserDocs = new UserDocs(['file' => '-']);

        if ($modelUserDocs->load(Yii::$app->request->post())) {
            $modelUserDocs->userFile = UploadedFile::getInstance($modelUserDocs, 'userFile');
            if ($modelUserDocs->upload() && $modelUserDocs->save()) {
                Yii::$app->response->format = Response::FORMAT_JSON;

                $modelDocs = UserDocs::find()->where(['order_id' => $modelUserDocs->order_id, 'order_type' => $modelUserDocs->order_type])->all();

                if ($modelUserDocs->order_type == 'tour') {
                    $modelTourFiles = OrderFile::find()->where(['order_id' => $modelUserDocs->order_id])->all();
                    $modelDocs = array_merge($modelDocs, $modelTourFiles);
                    $model = Order::find()->where(['id' => $modelUserDocs->order_id])->one();
                } else if ($modelUserDocs->order_type == 'visa') {
                    $modelVisaFiles = VisaOrderFile::find()->where(['visa_order_id' => $modelUserDocs->order_id])->all();
                    $modelDocs = array_merge($modelDocs, $modelVisaFiles);
                    $model = VisaOrder::find()->where(['id' => $modelUserDocs->order_id])->one();
                } else if ($modelUserDocs->order_type == 'transfer') {
                    $modelTransferFiles = TransferOrderFile::find()->where(['transfer_order_id' => $modelUserDocs->order_id])->all();
                    $modelDocs = array_merge($modelDocs, $modelTransferFiles);
                    $model = TransferOrder::find()->where(['id' => $modelUserDocs->order_id])->one();
                } else if ($modelUserDocs->order_type == 'hotel') {
                    $modelHotelFiles = HotelOrderFile::find()->where(['hotel_order_id' => $modelUserDocs->order_id])->all();
                    $modelDocs = array_merge($modelDocs, $modelHotelFiles);
                    $model = HotelOrder::find()->where(['id' => $modelUserDocs->order_id])->one();
                } else if ($modelUserDocs->order_type == 'avia') {
                    $modelAviaFiles = AviaTicketOrderFiles::find()->where(['avia_ticket_order_id' => $modelUserDocs->order_id])->all();
                    $modelDocs = array_merge($modelDocs, $modelAviaFiles);
                    $model = AviaTicketOrder::find()->where(['id' => $modelUserDocs->order_id])->one();
                }

                return [
                    'success' => true,
                    'view' => $this->renderAjax(self::VIEW_PATH . '/documents', [
                        'orderId' => $modelUserDocs->order_id,
                        'orderType' => $modelUserDocs->order_type,
                        'modelDocs' => $modelDocs,
                        'model' => $model
                    ]),
                ];
            }
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Updates an existing UserDocs model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $modelUserDocs = $this->findModel($id);

        if ($modelUserDocs->user_id != $modelUserDocs->user_created_id) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        if ($modelUserDocs->load(Yii::$app->request->post())) {
            $modelUserDocs->userFile = UploadedFile::getInstance($modelUserDocs, 'userFile');
            $modelUserDocs->upload();

            $modelUserDocs->save();
        }

        return $this->redirect(['/userDocs/user-docs']);
    }

    /**
     * Deletes an existing UserDocs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id)
    {
        $modelUserDocs = $this->findModel($id);
        $modelUserDocs->delete();

        return $this->redirect(['/userDocs/user-docs']);
    }

    public function actionPrintFile($id)
    {
        $this->layout = '/print/main';

        $model = $this->findModel($id);

        $url = Yii::$app->params['passport_site_url'] . $model->getFullPathFile();

        return $this->render('parts/print-img', ['url' => $url]);
    }

    public function actionDownload($id)
    {
        $modelUserDocs = $this->findModel($id);
        $url = $modelUserDocs::getPathUserDocFile($modelUserDocs->user_id) . '/' . $modelUserDocs->file;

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
     * Finds the UserDocs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UserDocs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UserDocs::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}