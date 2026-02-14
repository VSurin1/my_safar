<?php

namespace backend\controllers;

use backend\traits\tour\CopyTourTrait;
use common\models\tour\TourBasketInfoFlight;
use common\models\tour\TourFood;
use common\models\tour\TourVisa;
use Yii;
use common\models\PlaneFlightRoute;
use common\models\RBAC;
use common\models\tour\TourAirline;
use common\models\tour\TourMadinah;
use common\models\tour\TourMakkah;
use common\models\tour_flight\TourFlightArrival;
use common\models\tour_flight\TourFlightDeparture;
use common\models\TourAccommodation;
use common\models\TourCore;
use common\models\TourTransport;
use DateInterval;
use DateTime;
use Throwable;
use common\models\Tour;
use backend\models\search\Tour as TourSearch;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\ArrayHelper;
use common\models\DynamicFormModel;
use common\models\tour\TourBasketInfoAdditionally;
use common\models\tour\TourBasketInfoBenefit;
use common\models\tour\TourBasketInfoVoyage;
use yii\web\UploadedFile;

/**
 * TourInstanceController implements the CRUD actions for Tour model.
 */
class TourInstanceController extends Controller
{
    use CopyTourTrait;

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
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_TOUR]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'get-flights' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Tour models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TourSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Tour model.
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
     * Creates a new Tour model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @param $coreId integer
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionCreate($coreId)
    {
        $model = new Tour();
        $model->tour_core_id = $coreId;
        $tourFlightsDeparture = $model->tourFlightsDeparture;
        $tourFlightsArrival = $model->tourFlightsArrival;
        $tourAccommodations = $model->tourAccommodation;
        $tourTransports = $model->tourTransport;
        $tourMadinahs = $model->tourMadinah;
        $tourMakkahs = $model->tourMakkah;
        $tourAirline = $model->tourAirline;
        $tourBasketInfoAdditionally = $model->tourBasketInfoAdditionally;
        $tourBasketInfoBenefit = $model->tourBasketInfoBenefit;
        $tourBasketInfoFlight = $model->tourBasketInfoFlight;
        $tourBasketInfoVoyage = $model->tourBasketInfoVoyage;
        $tourFoods = $model->tourFoods;
        $tourVisas = $model->tourVisas;

        if ($model->load(Yii::$app->request->post())) {
            $model->status = $model::STATUS_ENABLED;
            if ($model->isOn == 0) {
                $model->status = $model::STATUS_DISABLED;
            }

            $model->setGuideIds(Yii::$app->request->post('Tour')['guidesIds'] ?? []);

            $tourFlightsArrival = DynamicFormModel::createMultiple(TourFlightArrival::classname(), $tourFlightsArrival);
            $tourFlightsDeparture = DynamicFormModel::createMultiple(TourFlightDeparture::classname(), $tourFlightsDeparture);
            $tourAccommodations = DynamicFormModel::createMultiple(TourAccommodation::classname(), $tourAccommodations);
            $tourTransports = DynamicFormModel::createMultiple(TourTransport::classname(), $tourTransports);
            $tourMadinahs = DynamicFormModel::createMultiple(TourMadinah::classname(), $tourMadinahs);
            $tourMakkahs = DynamicFormModel::createMultiple(TourMakkah::classname(), $tourMakkahs);
            $tourAirline = DynamicFormModel::createMultiple(TourAirline::classname(), $tourAirline);
            $tourBasketInfoAdditionally = DynamicFormModel::createMultiple(TourBasketInfoAdditionally::classname(), $tourBasketInfoAdditionally);
            $tourBasketInfoBenefit = DynamicFormModel::createMultiple(TourBasketInfoBenefit::classname(), $tourBasketInfoBenefit);
            $tourBasketInfoFlight = DynamicFormModel::createMultiple(TourBasketInfoFlight::classname(), $tourBasketInfoFlight);
            $tourBasketInfoVoyage = DynamicFormModel::createMultiple(TourBasketInfoVoyage::classname(), $tourBasketInfoVoyage);
            $tourFoods = DynamicFormModel::createMultiple(TourFood::classname(), $tourFoods);
            $tourVisas = DynamicFormModel::createMultiple(TourVisa::classname(), $tourVisas);

            Model::loadMultiple($tourFlightsDeparture, Yii::$app->request->post());
            Model::loadMultiple($tourFlightsArrival, Yii::$app->request->post());
            Model::loadMultiple($tourAccommodations, Yii::$app->request->post());
            Model::loadMultiple($tourTransports, Yii::$app->request->post());
            Model::loadMultiple($tourMadinahs, Yii::$app->request->post());
            Model::loadMultiple($tourMakkahs, Yii::$app->request->post());
            Model::loadMultiple($tourAirline, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoAdditionally, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoBenefit, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoFlight, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoVoyage, Yii::$app->request->post());
            Model::loadMultiple($tourFoods, Yii::$app->request->post());
            Model::loadMultiple($tourVisas, Yii::$app->request->post());

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $tourFlightsDeparture, $tourFlightsArrival, $tourAccommodations, $tourTransports,
                    $tourMadinahs, $tourMakkahs, $tourAirline, $tourBasketInfoAdditionally,
                    $tourBasketInfoBenefit, $tourBasketInfoFlight, $tourBasketInfoVoyage, $tourFoods, $tourVisas,
                );

                if ($model->validate()) {
                    $model->save(false);

                    $model->imageLeaderGroup = UploadedFile::getInstance($model, 'leader_group_img');
                    if ($model->imageLeaderGroup) {
                        $model->uploadImageLeaderGroup();
                        $model->save(false);
                    }

                    $model->imageLogoAirline = UploadedFile::getInstance($model, 'logo_airline');
                    if ($model->imageLogoAirline) {
                        $model->uploadImageLogoAirline();
                        $model->save(false);
                    }

                    foreach ($tourFlightsDeparture as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourFlightsArrival as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourAccommodations as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourTransports as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourMadinahs as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourMakkahs as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourAirline as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourBasketInfoAdditionally as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourBasketInfoBenefit as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourBasketInfoFlight as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourBasketInfoVoyage as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourFoods as $item) {
                        $item->tour_id = $model->id;
                    }
                    foreach ($tourVisas as $item) {
                        $item->tour_id = $model->id;
                    }
                }

                if (Model::validateMultiple($allModels)) {
                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }
                    $transaction->commit();
                    return $this->redirect(['tour-instance/update', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        $tourBasketInfoVoyage[0] = (empty($tourBasketInfoVoyage[0])) ? new TourBasketInfoVoyage : $tourBasketInfoVoyage[0];
        $tourBasketInfoVoyage[1] = (empty($tourBasketInfoVoyage[1])) ? new TourBasketInfoVoyage : $tourBasketInfoVoyage[1];

        return $this->render('create', [
            'model' => $model,
            'tourFlightsArrival' => (empty($tourFlightsArrival)) ? [new TourFlightArrival] : $tourFlightsArrival,
            'tourFlightsDeparture' => (empty($tourFlightsDeparture)) ? [new TourFlightDeparture] : $tourFlightsDeparture,
            'tourAccommodations' => (empty($tourAccommodations)) ? [new TourAccommodation] : $tourAccommodations,
            'tourTransports' => (empty($tourTransports)) ? [new TourTransport] : $tourTransports,
            'tourMadinahs' => (empty($tourMadinahs)) ? [new TourMadinah] : $tourMadinahs,
            'tourMakkahs' => (empty($tourMakkahs)) ? [new TourMakkah] : $tourMakkahs,
            'tourAirline' => (empty($tourAirline)) ? [new TourAirline] : $tourAirline,
            'tourBasketInfoAdditionally' => (empty($tourBasketInfoAdditionally)) ? [new TourBasketInfoAdditionally] : $tourBasketInfoAdditionally,
            'tourBasketInfoBenefit' => (empty($tourBasketInfoBenefit)) ? [new TourBasketInfoBenefit] : $tourBasketInfoBenefit,
            'tourBasketInfoFlight' => (empty($tourBasketInfoFlight)) ? [new TourBasketInfoFlight] : $tourBasketInfoFlight,
            'tourBasketInfoVoyage' => $tourBasketInfoVoyage,
            'tourFoods' => (empty($tourFoods)) ? [new TourFood()] : $tourFoods,
            'tourVisas' => (empty($tourVisas)) ? [new TourVisa()] : $tourVisas,
        ]);
    }

    /**
     * Updates an existing Tour model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $tourFlightsDeparture = $model->tourFlightsDeparture;
        $tourFlightsArrival = $model->tourFlightsArrival;
        $tourAccommodations = $model->tourAccommodation;
        $tourTransports = $model->tourTransport;
        $tourMadinahs = $model->tourMadinah;
        $tourMakkahs = $model->tourMakkah;
        $tourAirline = $model->tourAirline;
        $tourBasketInfoAdditionally = $model->tourBasketInfoAdditionally;
        $tourBasketInfoBenefit = $model->tourBasketInfoBenefit;
        $tourBasketInfoFlight = $model->tourBasketInfoFlight;
        $tourBasketInfoVoyage = $model->tourBasketInfoVoyage;
        $tourFoods = $model->tourFoods;
        $tourVisas = $model->tourVisas;

        if ($model->load(Yii::$app->request->post())) {
            $model->status = $model::STATUS_ENABLED;
            if ($model->isOn == 0) {
                $model->status = $model::STATUS_DISABLED;
            }

            $model->setGuideIds(Yii::$app->request->post('Tour')['guidesIds'] ?? []);

            $tourFlightsArrivalOldIDs = ArrayHelper::map($tourFlightsArrival, 'id', 'id');
            $tourFlightsDepartureOldIDs = ArrayHelper::map($tourFlightsDeparture, 'id', 'id');
            $tourAccommodationOldIDs = ArrayHelper::map($tourAccommodations, 'id', 'id');
            $tourTransportOldIDs = ArrayHelper::map($tourTransports, 'id', 'id');
            $tourMadinahOldIDs = ArrayHelper::map($tourMadinahs, 'id', 'id');
            $tourMakkahOldIDs = ArrayHelper::map($tourMakkahs, 'id', 'id');
            $tourAirlineOldIDs = ArrayHelper::map($tourAirline, 'id', 'id');
            $tourBasketInfoAdditionallyOldIDs = ArrayHelper::map($tourBasketInfoAdditionally, 'id', 'id');
            $tourBasketInfoBenefitOldIDs = ArrayHelper::map($tourBasketInfoBenefit, 'id', 'id');
            $tourBasketInfoFlightOldIDs = ArrayHelper::map($tourBasketInfoFlight, 'id', 'id');
            $tourBasketInfoVoyageOldIDs = ArrayHelper::map($tourBasketInfoVoyage, 'id', 'id');
            $tourFoodsOldIDs = ArrayHelper::map($tourFoods, 'id', 'id');
            $tourVisasOldIDs = ArrayHelper::map($tourVisas, 'id', 'id');

            $tourFlightsArrival = DynamicFormModel::createMultiple(TourFlightArrival::classname(), $tourFlightsArrival);
            $tourFlightsDeparture = DynamicFormModel::createMultiple(TourFlightDeparture::classname(), $tourFlightsDeparture);
            $tourAccommodations = DynamicFormModel::createMultiple(TourAccommodation::classname(), $tourAccommodations);
            $tourTransports = DynamicFormModel::createMultiple(TourTransport::classname(), $tourTransports);
            $tourMadinahs = DynamicFormModel::createMultiple(TourMadinah::classname(), $tourMadinahs);
            $tourMakkahs = DynamicFormModel::createMultiple(TourMakkah::classname(), $tourMakkahs);
            $tourAirline = DynamicFormModel::createMultiple(TourAirline::classname(), $tourAirline);
            $tourBasketInfoAdditionally = DynamicFormModel::createMultiple(TourBasketInfoAdditionally::classname(), $tourBasketInfoAdditionally);
            $tourBasketInfoBenefit = DynamicFormModel::createMultiple(TourBasketInfoBenefit::classname(), $tourBasketInfoBenefit);
            $tourBasketInfoFlight = DynamicFormModel::createMultiple(TourBasketInfoFlight::classname(), $tourBasketInfoFlight);
            $tourBasketInfoVoyage = DynamicFormModel::createMultiple(TourBasketInfoVoyage::classname(), $tourBasketInfoVoyage);
            $tourFoods = DynamicFormModel::createMultiple(TourFood::classname(), $tourFoods);
            $tourVisas = DynamicFormModel::createMultiple(TourVisa::classname(), $tourVisas);

            Model::loadMultiple($tourFlightsDeparture, Yii::$app->request->post());
            Model::loadMultiple($tourFlightsArrival, Yii::$app->request->post());
            Model::loadMultiple($tourAccommodations, Yii::$app->request->post());
            Model::loadMultiple($tourTransports, Yii::$app->request->post());
            Model::loadMultiple($tourMadinahs, Yii::$app->request->post());
            Model::loadMultiple($tourMakkahs, Yii::$app->request->post());
            Model::loadMultiple($tourAirline, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoAdditionally, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoBenefit, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoFlight, Yii::$app->request->post());
            Model::loadMultiple($tourBasketInfoVoyage, Yii::$app->request->post());
            Model::loadMultiple($tourFoods, Yii::$app->request->post());
            Model::loadMultiple($tourVisas, Yii::$app->request->post());

            $tourFlightsArrivalDeletedIDs = array_diff($tourFlightsArrivalOldIDs, array_filter(ArrayHelper::map($tourFlightsArrival, 'id', 'id')));
            $tourFlightsDepartureDeletedIDs = array_diff($tourFlightsDepartureOldIDs, array_filter(ArrayHelper::map($tourFlightsDeparture, 'id', 'id')));
            $tourAccommodationDeletedIDs = array_diff($tourAccommodationOldIDs, array_filter(ArrayHelper::map($tourAccommodations, 'id', 'id')));
            $tourTransportDeletedIDs = array_diff($tourTransportOldIDs, array_filter(ArrayHelper::map($tourTransports, 'id', 'id')));
            $tourMadinahDeletedIDs = array_diff($tourMadinahOldIDs, array_filter(ArrayHelper::map($tourMadinahs, 'id', 'id')));
            $tourMakkahDeletedIDs = array_diff($tourMakkahOldIDs, array_filter(ArrayHelper::map($tourMakkahs, 'id', 'id')));
            $tourAirlineDeletedIDs = array_diff($tourAirlineOldIDs, array_filter(ArrayHelper::map($tourAirline, 'id', 'id')));
            $tourBasketInfoAdditionallyDeletedIDs = array_diff($tourBasketInfoAdditionallyOldIDs, array_filter(ArrayHelper::map($tourBasketInfoAdditionally, 'id', 'id')));
            $tourBasketInfoBenefitDeletedIDs = array_diff($tourBasketInfoBenefitOldIDs, array_filter(ArrayHelper::map($tourBasketInfoBenefit, 'id', 'id')));
            $tourBasketInfoFlightDeletedIDs = array_diff($tourBasketInfoFlightOldIDs, array_filter(ArrayHelper::map($tourBasketInfoFlight, 'id', 'id')));
            $tourBasketInfoVoyageDeletedIDs = array_diff($tourBasketInfoVoyageOldIDs, array_filter(ArrayHelper::map($tourBasketInfoVoyage, 'id', 'id')));
            $tourFoodsDeletedIDs = array_diff($tourFoodsOldIDs, array_filter(ArrayHelper::map($tourFoods, 'id', 'id')));
            $tourVisasDeletedIDs = array_diff($tourVisasOldIDs, array_filter(ArrayHelper::map($tourVisas, 'id', 'id')));

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $tourFlightsDeparture, $tourFlightsArrival, $tourAccommodations, $tourTransports,
                    $tourMadinahs, $tourMakkahs, $tourAirline, $tourBasketInfoAdditionally,  $tourBasketInfoBenefit,
                    $tourBasketInfoFlight, $tourBasketInfoVoyage, $tourFoods, $tourVisas,
                );

                if (Model::validateMultiple($allModels)) {
                    $leaderGroupImage = $model->getOldAttribute('leader_group_img');
                    $imageLogoAirline = $model->getOldAttribute('logo_airline');

                    $model->save(false);

                    $model->imageLeaderGroup = UploadedFile::getInstance($model, 'leader_group_img');
                    if ($model->imageLeaderGroup) {
                        $model->uploadImageLeaderGroup();
                        $model->save(false);
                    } else {
                        $model->leader_group_img = $leaderGroupImage;
                        $model->save(false);
                    }

                    $model->imageLogoAirline = UploadedFile::getInstance($model, 'logo_airline');
                    if ($model->imageLogoAirline) {
                        $model->uploadImageLogoAirline();
                        $model->save(false);
                    } else {
                        $model->logo_airline = $imageLogoAirline;
                        $model->save(false);
                    }

                    if (!empty($tourFlightsArrivalDeletedIDs)) {
                        TourFlightArrival::deleteAll(['id' => $tourFlightsArrivalDeletedIDs]);
                    }
                    if (!empty($tourFlightsDepartureDeletedIDs)) {
                        TourFlightDeparture::deleteAll(['id' => $tourFlightsDepartureDeletedIDs]);
                    }
                    if (!empty($tourAccommodationDeletedIDs)) {
                        TourAccommodation::deleteAll(['id' => $tourAccommodationDeletedIDs]);
                    }
                    if (!empty($tourTransportDeletedIDs)) {
                        TourTransport::deleteAll(['id' => $tourTransportDeletedIDs]);
                    }
                    if (!empty($tourMadinahDeletedIDs)) {
                        TourMadinah::deleteAll(['id' => $tourMadinahDeletedIDs]);
                    }
                    if (!empty($tourMakkahDeletedIDs)) {
                        TourMakkah::deleteAll(['id' => $tourMakkahDeletedIDs]);
                    }
                    if (!empty($tourAirlineDeletedIDs)) {
                        TourAirline::deleteAll(['id' => $tourAirlineDeletedIDs]);
                    }
                    if (!empty($tourBasketInfoAdditionallyDeletedIDs)) {
                        TourBasketInfoAdditionally::deleteAll(['id' => $tourBasketInfoAdditionallyDeletedIDs]);
                    }
                    if (!empty($tourBasketInfoBenefitDeletedIDs)) {
                        TourBasketInfoBenefit::deleteAll(['id' => $tourBasketInfoBenefitDeletedIDs]);
                    }
                    if (!empty($tourBasketInfoFlightDeletedIDs)) {
                        TourBasketInfoFlight::deleteAll(['id' => $tourBasketInfoFlightDeletedIDs]);
                    }
                    if (!empty($tourBasketInfoVoyageDeletedIDs)) {
                        TourBasketInfoVoyage::deleteAll(['id' => $tourBasketInfoVoyageDeletedIDs]);
                    }
                    if (!empty($tourFoodsDeletedIDs)) {
                        TourFood::deleteAll(['id' => $tourFoodsDeletedIDs]);
                    }
                    if (!empty($tourVisasDeletedIDs)) {
                        TourVisa::deleteAll(['id' => $tourVisasDeletedIDs]);
                    }

                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }

                    $transaction->commit();
                    return $this->redirect(['tour-instance/update', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        $tourBasketInfoVoyage[0] = (empty($tourBasketInfoVoyage[0])) ? new TourBasketInfoVoyage : $tourBasketInfoVoyage[0];
        $tourBasketInfoVoyage[1] = (empty($tourBasketInfoVoyage[1])) ? new TourBasketInfoVoyage : $tourBasketInfoVoyage[1];

        return $this->render('update', [
            'model' => $model,
            'tourFlightsArrival' => (empty($tourFlightsArrival)) ? [new TourFlightArrival] : $tourFlightsArrival,
            'tourFlightsDeparture' => (empty($tourFlightsDeparture)) ? [new TourFlightDeparture] : $tourFlightsDeparture,
            'tourAccommodations' => (empty($tourAccommodations)) ? [new TourAccommodation] : $tourAccommodations,
            'tourTransports' => (empty($tourTransports)) ? [new TourTransport] : $tourTransports,
            'tourMadinahs' => (empty($tourMadinahs)) ? [new TourMadinah] : $tourMadinahs,
            'tourMakkahs' => (empty($tourMakkahs)) ? [new TourMakkah] : $tourMakkahs,
            'tourAirline' => (empty($tourAirline)) ? [new TourAirline] : $tourAirline,
            'tourBasketInfoAdditionally' => (empty($tourBasketInfoAdditionally)) ? [new TourBasketInfoAdditionally] : $tourBasketInfoAdditionally,
            'tourBasketInfoBenefit' => (empty($tourBasketInfoBenefit)) ? [new TourBasketInfoBenefit] : $tourBasketInfoBenefit,
            'tourBasketInfoFlight' => (empty($tourBasketInfoFlight)) ? [new TourBasketInfoFlight] : $tourBasketInfoFlight,
            'tourBasketInfoVoyage' => $tourBasketInfoVoyage,
            'tourFoods' => empty($tourFoods) ? [new TourFood()] : $tourFoods,
            'tourVisas' => empty($tourVisas) ? [new TourVisa()] : $tourVisas,
        ]);
    }

    /**
     * Deletes an existing Tour model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $coreId = $model->tour_core_id;
        $model->is_deleted = $model::IS_DELETED;
        $model->save();

        return $this->redirect(['tour-core/update', 'id' => $coreId]);
    }

    /**
     * @param $coreId integer
     * @return array
     * @throws NotFoundHttpException
     * @throws InvalidConfigException
     * @throws Exception
     */
    public function actionGetFlights($coreId)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $startDate = Yii::$app->request->post('start-date');

        $tourCore = $this->findTourCoreModel($coreId);

        $res = [];
        $data = [];

        $startTimestamp = strtotime($startDate);
        $startDate = new DateTime();

        foreach ($tourCore->tourCoreFlightRoutes as $tourCoreFlightRoute) {

            $startDate->setTimestamp($startTimestamp);
            $startDate->add(new DateInterval('P' . $tourCoreFlightRoute->relative_date_in_day . 'D'));
            $data[] = PlaneFlightRoute::findIds($tourCoreFlightRoute->from_airport_id, $tourCoreFlightRoute->to_airport_id, $startDate->format('d.m.Y'));
        }
        $data = PlaneFlightRoute::loadModels($data);

        $f = Yii::$app->formatter;
        foreach ($data as $route) {
            $lRes = [];
            foreach ($route as $flightRoute) {
                $lRes[] = [
                    'id' => implode(',', $flightRoute->ids),
                    'name' =>
                        '(' . $f->asCurrency($flightRoute->price, 'USD',) . ') ' .
                        $flightRoute->titleFull .
                        ' (' . $f->asDatetime($flightRoute->arrivalTimeAsTimestamp, 'short') . ')',
                ];
            }
            $res[] = $lRes;
        }

        return $res;
    }

    /**
     * Finds the Tour model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Tour the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Tour::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the TourCore model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TourCore the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findTourCoreModel($id)
    {
        if (($model = TourCore::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionDeleteImageLeaderGroup($id)
    {
        $model = $this->findModel($id);

        unlink(__DIR__ . '/' . $model->getImageLeaderGroupPath());

        $model->leader_group_img = '';
        $model->save(false);

        $this->redirect(['tour-instance/update', 'id' => $id]);
    }

    public function actionDeleteLogoAirline($id)
    {
        $model = $this->findModel($id);

        unlink(__DIR__ . '/' . $model->getImageLogoAirlinePath());

        $model->logo_airline = '';
        $model->save(false);

        $this->redirect(['tour-instance/update', 'id' => $id]);
    }

    /**
     * Копирование даты на тур
     *
     * @param int $id
     * @return Response
     * @throws Exception
     * @throws NotFoundHttpException
     * @throws \yii\base\Exception
     */
    public function actionCopy(int $id): Response
    {
        $modelTour = $this->findModel($id);

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $this->copyTour($modelTour, $modelTour->tour_core_id);
            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }

        return $this->redirect(['tour-core/update', 'id' => $modelTour->tour_core_id]);
    }
}
