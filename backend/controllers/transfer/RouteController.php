<?php

namespace backend\controllers\transfer;

use common\components\SubscriptionCheckBehavior;
use Yii;
use common\models\RBAC;
use common\models\transfer\TransferRoute;
use backend\models\search\transfer\TransferRouteSearch;
use common\models\transfer\TransferRouteBasketInfo;
use common\models\transfer\TransferRouteCountry;
use common\models\transfer\TransferRouteCity;
use common\models\transfer\TransferRouteTypeTransfer;
use common\models\City;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\DynamicFormModel;
use yii\base\Model;

/**
 * TransferRouteController implements the CRUD actions for TransferRoute model.
 */
class RouteController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_TRANSFER],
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
                ],
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    /**
     * Lists all TransferRoute models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TransferRouteSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TransferRoute model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new TransferRoute model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new TransferRoute();
        $transferRouteCountry = new TransferRouteCountry();
        $transferRouteCity = new TransferRouteCity();
        $transferRouteTypeTransfer = new TransferRouteTypeTransfer();
        $transferRouteBasketInfo = $model->transferRouteBasketInfo;

        if ($model->load(Yii::$app->request->post())) {
            $transferRouteBasketInfo = DynamicFormModel::createMultiple(TransferRouteBasketInfo::classname(), $transferRouteBasketInfo);

            Model::loadMultiple($transferRouteBasketInfo, Yii::$app->request->post());

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $transferRouteBasketInfo);

                if ($model->validate()) {
                    $model->save(false);

                    foreach ($transferRouteBasketInfo as $item) {
                        $item->transfer_route_id = $model->id;
                    }

                    $isCountry = Yii::$app->request->post('TransferRouteCountry')['country_id'];
                    if (!empty($isCountry)) {
                        $transferRouteCountry = new TransferRouteCountry();
                        $transferRouteCountry->country_id = $isCountry;
                        $transferRouteCountry->transfer_route_id = $model->id;
                        $transferRouteCountry->save(false);
                    }

                    $isCity = Yii::$app->request->post('TransferRouteCity')['city_id'];
                    if (!empty($isCity)) {
                        $transferRouteCity = new TransferRouteCity();
                        $transferRouteCity->city_id = $isCity;
                        $transferRouteCity->transfer_route_id = $model->id;
                        $transferRouteCity->save(false);
                    }

                    $isTypeTransfer = Yii::$app->request->post('TransferRouteTypeTransfer')['transfer_id'];
                    if (!empty($isTypeTransfer)) {
                        $transferRouteCity = new TransferRouteTypeTransfer();
                        $transferRouteCity->transfer_id = $isTypeTransfer;
                        $transferRouteCity->transfer_route_id = $model->id;
                        $transferRouteCity->save(false);
                    }
                }

                if (Model::validateMultiple($allModels)) {
                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('create', [
            'model' => $model,
            'transferRouteBasketInfo' => (empty($transferRouteBasketInfo)) ? [new TransferRouteBasketInfo()] : $transferRouteBasketInfo,
            'transferRouteCountry' => $transferRouteCountry,
            'transferRouteCity' => $transferRouteCity,
            'transferRouteTypeTransfer' => $transferRouteTypeTransfer,
        ]);
    }

    /**
     * Updates an existing TransferRoute model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $transferRouteBasketInfo = $model->transferRouteBasketInfo;
        $transferRouteCountry = $model->transferRouteCountry;
        $transferRouteCity = $model->transferRouteCity;
        $transferRouteTypeTransfer = $model->transferRouteTypeTransfer;

        if ($model->load(Yii::$app->request->post())) {
            $transferRouteBasketInfoOldIDs = ArrayHelper::map($transferRouteBasketInfo, 'id', 'id');

            $transferRouteBasketInfo = DynamicFormModel::createMultiple(TransferRouteBasketInfo::classname(), $transferRouteBasketInfo);

            Model::loadMultiple($transferRouteBasketInfo, Yii::$app->request->post());

            $transferRouteBasketInfoDeletedIDs = array_diff($transferRouteBasketInfoOldIDs, array_filter(ArrayHelper::map($transferRouteBasketInfo, 'id', 'id')));

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $transferRouteBasketInfo);

                if (Model::validateMultiple($allModels)) {
                    $model->save(false);

                    if (!empty($transferRouteBasketInfoDeletedIDs)) {
                        TransferRouteBasketInfo::deleteAll(['id' => $transferRouteBasketInfoDeletedIDs]);
                    }

                    $transferRouteCityId = Yii::$app->request->post('TransferRouteCity')['city_id'];
                    $existingTransferRouteCity = TransferRouteCity::findOne(['transfer_route_id' => $model->id]);
                    if ($existingTransferRouteCity !== null) {
                        $existingTransferRouteCity->city_id = $transferRouteCityId;
                        $existingTransferRouteCity->save(false);
                    }

                    $transferRouteCountryId = Yii::$app->request->post('TransferRouteCountry')['country_id'];
                    $existingTransferRouteCountry = TransferRouteCountry::findOne(['transfer_route_id' => $model->id]);
                    if ($existingTransferRouteCountry !== null) {
                        $existingTransferRouteCountry->country_id = $transferRouteCountryId;
                        $existingTransferRouteCountry->save(false);
                    }

                    $transferRouteTypeTransferId = Yii::$app->request->post('TransferRouteTypeTransfer')['transfer_id'];
                    $existingTransferRouteTypeTransfer = TransferRouteTypeTransfer::findOne(['transfer_route_id' => $model->id]);
                    if ($existingTransferRouteTypeTransfer !== null) {
                        $existingTransferRouteTypeTransfer->transfer_id = $transferRouteTypeTransferId;
                        $existingTransferRouteTypeTransfer->save(false);
                    }

                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('update', [
            'model' => $model,
            'transferRouteBasketInfo' => (empty($transferRouteBasketInfo)) ? [new TransferRouteBasketInfo()] : $transferRouteBasketInfo,
            'transferRouteCountry' => $transferRouteCountry,
            'transferRouteCity' => $transferRouteCity,
            'transferRouteTypeTransfer' => $transferRouteTypeTransfer,
        ]);
    }

    /**
     * Deletes an existing Transfer model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);

        return $this->redirect(['index']);
    }

    /**
     * Finds the TransferRoute model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TransferRoute the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TransferRoute::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
