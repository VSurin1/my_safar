<?php

namespace backend\controllers\transfer;

use common\components\SubscriptionCheckBehavior;
use Yii;
use common\models\RBAC;
use common\models\transfer\Transfer;
use backend\models\search\transfer\TransferSearch;
use common\models\transfer\TransferBasketInfoAdvantage;
use common\models\transfer\TransferBasketInfoExtra;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\DynamicFormModel;
use yii\base\Model;
use yii\web\UploadedFile;

/**
 * TransferController implements the CRUD actions for Transfer model.
 */
class TransferController extends Controller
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
     * Lists all Transfer models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TransferSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Transfer model.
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
     * Creates a new Transfer model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Transfer();
        $transferBasketInfoAdvantages = $model->transferBasketInfoAdvantages;
        $transferBasketInfoExtra = $model->transferBasketInfoExtra;

        if ($model->load(Yii::$app->request->post())) {
            $transferBasketInfoAdvantages = DynamicFormModel::createMultiple(TransferBasketInfoAdvantage::classname(), $transferBasketInfoAdvantages);
            $transferBasketInfoExtra = DynamicFormModel::createMultiple(TransferBasketInfoExtra::classname(), $transferBasketInfoExtra);

            Model::loadMultiple($transferBasketInfoAdvantages, Yii::$app->request->post());
            Model::loadMultiple($transferBasketInfoExtra, Yii::$app->request->post());

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $transferBasketInfoAdvantages, $transferBasketInfoExtra);


                if ($model->validate()) {
                    $model->save(false);

                    $model->imageFile = UploadedFile::getInstance($model, 'img');
                    if ($model->imageFile) {
                        $model->upload();
                        $model->save(false);
                    }

                    foreach ($transferBasketInfoAdvantages as $item) {
                        $item->transfer_id = $model->id;
                    }
                    foreach ($transferBasketInfoExtra as $item) {
                        $item->transfer_id = $model->id;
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
            'transferBasketInfoAdvantages' => (empty($transferBasketInfoAdvantages)) ? [new TransferBasketInfoAdvantage] : $transferBasketInfoAdvantages,
            'transferBasketInfoExtra' => (empty($transferBasketInfoExtra)) ? [new TransferBasketInfoExtra] : $transferBasketInfoExtra,
        ]);
    }

    /**
     * Updates an existing Transfer model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $transferBasketInfoAdvantages = $model->transferBasketInfoAdvantages;
        $transferBasketInfoExtra = $model->transferBasketInfoExtra;

        if ($model->load(Yii::$app->request->post())) {
            $transferBasketInfoAdvantagesOldIDs = ArrayHelper::map($transferBasketInfoAdvantages, 'id', 'id');
            $transferBasketInfoExtraOldIDs = ArrayHelper::map($transferBasketInfoExtra, 'id', 'id');

            $transferBasketInfoAdvantages = DynamicFormModel::createMultiple(TransferBasketInfoAdvantage::classname(), $transferBasketInfoAdvantages);
            $transferBasketInfoExtra = DynamicFormModel::createMultiple(TransferBasketInfoExtra::classname(), $transferBasketInfoExtra);

            Model::loadMultiple($transferBasketInfoAdvantages, Yii::$app->request->post());
            Model::loadMultiple($transferBasketInfoExtra, Yii::$app->request->post());

            $transferBasketInfoAdvantagesDeletedIDs = array_diff($transferBasketInfoAdvantagesOldIDs, array_filter(ArrayHelper::map($transferBasketInfoAdvantages, 'id', 'id')));
            $transferBasketInfoExtraDeletedIDs = array_diff($transferBasketInfoExtraOldIDs, array_filter(ArrayHelper::map($transferBasketInfoExtra, 'id', 'id')));

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $transferBasketInfoAdvantages, $transferBasketInfoExtra);

                if (Model::validateMultiple($allModels)) {
                    $model->save(false);

                    $model->imageFile = UploadedFile::getInstance($model, 'img');
                    if ($model->imageFile) {
                        $model->upload();
                    } else {
                        $model->img = $model->getOldAttribute('img');
                    }

                    if (!empty($transferBasketInfoAdvantagesDeletedIDs)) {
                        TransferBasketInfoAdvantage::deleteAll(['id' => $transferBasketInfoAdvantagesDeletedIDs]);
                    }
                    if (!empty($transferBasketInfoExtraDeletedIDs)) {
                        TransferBasketInfoExtra::deleteAll(['id' => $transferBasketInfoExtraDeletedIDs]);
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
            'transferBasketInfoAdvantages' => (empty($transferBasketInfoAdvantages)) ? [new TransferBasketInfoAdvantage] : $transferBasketInfoAdvantages,
            'transferBasketInfoExtra' => (empty($transferBasketInfoExtra)) ? [new TransferBasketInfoExtra] : $transferBasketInfoExtra,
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
     * Finds the Transfer model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Transfer the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Transfer::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
