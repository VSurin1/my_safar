<?php

namespace backend\controllers\avia;

use common\components\SubscriptionCheckBehavior;
use common\models\avia\AviaDirectionAgentPrices;
use common\models\avia\search\AviaTicketSearch;
use common\models\avia\AviaDirectionService;
use common\models\avia\AviaDirectionMark;
use common\models\avia\AviaDirectionVoucherNote;
use common\models\City;
use common\models\avia\AviaDirection;
use common\models\avia\search\AviaDirectionSearch;
use common\models\DynamicFormModel;
use Yii;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use kartik\depdrop\DepDropAction;
use yii\base\Model;
use yii\web\Response;

/**
 * DirectionController implements the CRUD actions for AviaDirection model.
 */
class DirectionController extends Controller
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
                ],
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actions()
    {
        return ArrayHelper::merge(parent::actions(), [
            'sub-city-departure' => [
                'class' => DepDropAction::class,
                'outputCallback' => function () {
                    $parents = Yii::$app->request->post('depdrop_parents');

                    return City::getArrayForDropdownForCountries($parents[0]);
                },
                'selectedCallback' => function () {
                    $parents = Yii::$app->request->post('depdrop_parents');
                    if (empty($parents[1])) {
                        return [];
                    }

                    $model = $this->findModel($parents[1]);
                    $countryDeparture = $model->countryDeparture;
                    return ArrayHelper::getColumn((array)$countryDeparture, 'city_id', 'city_id');
                }
            ],
            'sub-city-arrival' => [
                'class' => DepDropAction::class,
                'outputCallback' => function () {
                    $parents = Yii::$app->request->post('depdrop_parents');

                    return City::getArrayForDropdownForCountries($parents[0]);
                },
                'selectedCallback' => function () {
                    $parents = Yii::$app->request->post('depdrop_parents');
                    if (empty($parents[1])) {
                        return [];
                    }

                    $model = $this->findModel($parents[1]);
                    $countryArrival = $model->countryArrival;

                    return ArrayHelper::getColumn($countryArrival, 'city_id', 'city_id');
                }
            ]
        ]);
    }

    /**
     * Lists all AviaDirection models.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $searchModel = new AviaDirectionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AviaDirection model.
     *
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     *  Creates a new AviaDirection model.
     *  If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return string|Response
     * @throws Exception
     */
    public function actionCreate()
    {
        $model = new AviaDirection();
        $aviaDirectionMark = $model->aviaDirectionMark;
        $aviaDirectionServices = $model->aviaDirectionServices;
        $aviaDirectionVoucherNote = $model->aviaDirectionVoucherNote;
        $aviaDirectionAgentPrices = $model->aviaDirectionAgentPrices;

        if ($model->load(Yii::$app->request->post())) {
            $aviaDirectionMark = DynamicFormModel::createMultiple(AviaDirectionMark::classname(), $aviaDirectionMark);
            Model::loadMultiple($aviaDirectionMark, Yii::$app->request->post());

            $aviaDirectionServices = DynamicFormModel::createMultiple(AviaDirectionService::classname(), $aviaDirectionServices);
            Model::loadMultiple($aviaDirectionServices, Yii::$app->request->post());

            $aviaDirectionVoucherNote = DynamicFormModel::createMultiple(AviaDirectionVoucherNote::classname(), $aviaDirectionVoucherNote);
            Model::loadMultiple($aviaDirectionVoucherNote, Yii::$app->request->post());

            $aviaDirectionAgentPrices = DynamicFormModel::createMultiple(AviaDirectionAgentPrices::classname(), $aviaDirectionAgentPrices);
            Model::loadMultiple($aviaDirectionAgentPrices, Yii::$app->request->post());

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $aviaDirectionMark, $aviaDirectionServices, $aviaDirectionVoucherNote,
                    $aviaDirectionAgentPrices
                );

                if ($model->validate()) {
                    $model->save(false);

                    foreach ($aviaDirectionMark as $item) {
                        $item->avia_direction_id = $model->id;
                    }

                    foreach ($aviaDirectionServices as $item) {
                        $item->avia_direction_id = $model->id;
                    }

                    foreach ($aviaDirectionVoucherNote as $item) {
                        $item->avia_direction_id = $model->id;
                    }

                    foreach ($aviaDirectionAgentPrices as $item) {
                        $item->avia_direction_id = $model->id;
                    }

                    if (Model::validateMultiple($allModels)) {
                        foreach ($allModels as $i => $lModel) {
                            $lModel->save(false);
                        }

                        $transaction->commit();
                        return $this->redirect(['avia/direction/update', 'id' => $model->id]);
                    }
                }
                $transaction->rollBack();
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'aviaDirectionMark' => (empty($aviaDirectionMark)) ? [new AviaDirectionMark] : $aviaDirectionMark,
            'aviaDirectionServices' => (empty($aviaDirectionServices)) ? [new AviaDirectionService()] : $aviaDirectionServices,
            'aviaDirectionVoucherNote' => (empty($aviaDirectionVoucherNote)) ? [new AviaDirectionVoucherNote()] : $aviaDirectionVoucherNote,
            'aviaDirectionAgentPrices' => (empty($aviaDirectionAgentPrices)) ? [new AviaDirectionAgentPrices()] : $aviaDirectionAgentPrices,
        ]);
    }

    /**
     * Updates an existing AviaDirection model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param $id
     * @return string|Response
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $aviaDirectionMark = $model->aviaDirectionMark;
        $aviaDirectionServices = $model->aviaDirectionServices;
        $aviaDirectionVoucherNote = $model->aviaDirectionVoucherNote;
        $aviaDirectionAgentPrices = $model->aviaDirectionAgentPrices;

        if ($model->load(Yii::$app->request->post())) {
            $aviaDirectionMarkOldIDs = ArrayHelper::map($aviaDirectionMark, 'id', 'id');
            $aviaDirectionMark = DynamicFormModel::createMultiple(AviaDirectionMark::classname(), $aviaDirectionMark);
            Model::loadMultiple($aviaDirectionMark, Yii::$app->request->post());
            $aviaDirectionMarkDeletedIDs = array_diff(
                $aviaDirectionMarkOldIDs,
                array_filter(
                    ArrayHelper::map($aviaDirectionMark, 'id', 'id')
                )
            );

            $aviaDirectionServiceOldIDs = ArrayHelper::map($aviaDirectionServices, 'id', 'id');
            $aviaDirectionServices = DynamicFormModel::createMultiple(AviaDirectionService::classname(), $aviaDirectionServices);
            Model::loadMultiple($aviaDirectionServices, Yii::$app->request->post());
            $aviaDirectionServiceDeletedIDs = array_diff(
                $aviaDirectionServiceOldIDs,
                array_filter(
                    ArrayHelper::map($aviaDirectionServices, 'id', 'id')
                )
            );

            $aviaDirectionVoucherNoteOldIDs = ArrayHelper::map($aviaDirectionVoucherNote, 'id', 'id');
            $aviaDirectionVoucherNote = DynamicFormModel::createMultiple(AviaDirectionVoucherNote::classname(), $aviaDirectionVoucherNote);
            Model::loadMultiple($aviaDirectionVoucherNote, Yii::$app->request->post());
            $aviaDirectionVoucherNoteDeletedIDs = array_diff(
                $aviaDirectionVoucherNoteOldIDs,
                array_filter(
                    ArrayHelper::map($aviaDirectionVoucherNote, 'id', 'id')
                )
            );

            $aviaDirectionAgentPriceOldIDs = ArrayHelper::map($aviaDirectionAgentPrices, 'id', 'id');
            $aviaDirectionAgentPrices = DynamicFormModel::createMultiple(AviaDirectionAgentPrices::classname(), $aviaDirectionAgentPrices);
            Model::loadMultiple($aviaDirectionAgentPrices, Yii::$app->request->post());
            $aviaDirectionAgentPriceDeletedIDs = array_diff(
                $aviaDirectionAgentPriceOldIDs,
                array_filter(
                    ArrayHelper::map($aviaDirectionAgentPrices, 'id', 'id')
                )
            );

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $aviaDirectionMark, $aviaDirectionServices, $aviaDirectionVoucherNote,
                    $aviaDirectionAgentPrices,
                );

                if (Model::validateMultiple($allModels)) {
                    $model->save(false);

                    if (!empty($aviaDirectionMarkDeletedIDs)) {
                        AviaDirectionMark::deleteAll(['id' => $aviaDirectionMarkDeletedIDs]);
                    }

                    if (!empty($aviaDirectionServiceDeletedIDs)) {
                        AviaDirectionService::deleteAll(['id' => $aviaDirectionServiceDeletedIDs]);
                    }

                    if (!empty($aviaDirectionVoucherNoteDeletedIDs)) {
                        AviaDirectionVoucherNote::deleteAll(['id' => $aviaDirectionVoucherNoteDeletedIDs]);
                    }

                    if (!empty($aviaDirectionAgentPriceDeletedIDs)) {
                        AviaDirectionAgentPrices::deleteAll(['id' => $aviaDirectionAgentPriceDeletedIDs]);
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

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $modelAviaTicketSearch = new AviaTicketSearch();
        $modelAviaTicketSearch->avia_direction_id = $id;
        $aviaTicketDataProvider = $modelAviaTicketSearch->search(Yii::$app->request->queryParams);

        return $this->render('update', [
            'model' => $model,
            'aviaDirectionMark' => (empty($aviaDirectionMark)) ? [new AviaDirectionMark] : $aviaDirectionMark,
            'aviaDirectionServices' => (empty($aviaDirectionServices)) ? [new AviaDirectionService()] : $aviaDirectionServices,
            'aviaDirectionVoucherNote' => (empty($aviaDirectionVoucherNote)) ? [new AviaDirectionVoucherNote()] : $aviaDirectionVoucherNote,
            'aviaDirectionAgentPrices' => (empty($aviaDirectionAgentPrices)) ? [new AviaDirectionAgentPrices()] : $aviaDirectionAgentPrices,
            'modelAviaTicketSearch' => $modelAviaTicketSearch,
            'aviaTicketDataProvider' => $aviaTicketDataProvider,
        ]);
    }

    /**
     * Deletes an existing AviaDirection model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param $id
     * @return Response
     * @throws NotFoundHttpException
     * @throws \Throwable
     * @throws StaleObjectException
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the AviaDirection model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return AviaDirection the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): AviaDirection
    {
        if (($model = AviaDirection::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
