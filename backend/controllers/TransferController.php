<?php

namespace backend\controllers;

use backend\models\search\TransferStation as TransferStationSearch;
use common\models\DynamicFormModel;
use common\models\RBAC;
use common\models\TransferStation;
use Exception;
use Yii;
use common\models\Transfer;
use backend\models\search\Transfer as TransferSearch;
use yii\base\Model;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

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
                        'roles' => [RBAC::PERMISSION_MANAGE_TRANSFER]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
        ];
    }

    /**
     * Lists all Transfer models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TransferStationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Transfer model.
     * @param integer $id
     * @param integer $type
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $type)
    {
        $model = $this->findModel($id, $type);

        $searchModel = new TransferSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $model->getTransfers());

        return $this->render('view', [
            'model' => $this->findModel($id, $type),
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Updates an existing Transfer model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @param integer $type
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id, $type)
    {
        $model = $this->findModel($id, $type);
        $transfers = $model->transfers;

        if (count($transfers) < 1) {
            $transfers = [new Transfer()];
        }

        if (yii::$app->request->isPost) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $oldIDs = ArrayHelper::map($transfers, 'id', 'id');
                $transfers = DynamicFormModel::createMultiple(Transfer::class, $transfers);
                Model::loadMultiple($transfers, Yii::$app->request->post());
                $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($transfers, 'id', 'id')));
                if (Model::validateMultiple($transfers)) {
                    foreach ($transfers as $transfer) {
                        $transfer->fromType = $type;
                        $transfer->fromId = $id;
                        $transfer->save(false);
                    }
                    if (!empty($deletedIDs)) {
                        Transfer::deleteAll(['id' => $deletedIDs]);
                    }
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $id, 'type' => $type]);
                }
            } catch (Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('update', [
            'model' => $model,
            'transfers' => $transfers,
        ]);
    }

    /**
     * Finds the Transfer model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @param integer $type
     * @return TransferStation the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $type)
    {
        if (($model = TransferStation::findOne(['id' => $id, 'type' => $type])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
