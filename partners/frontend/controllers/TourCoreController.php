<?php

namespace partners\frontend\controllers;

use common\models\City;
use common\models\Tour;
use common\models\tour\TourAirline;
use common\models\tour\TourBasketInfoAdditionally;
use common\models\tour\TourBasketInfoBenefit;
use common\models\tour\TourBasketInfoFlight;
use common\models\tour\TourBasketInfoVoyage;
use common\models\tour\TourCoreCityFrom;
use common\models\tour\TourCoreCityTo;
use common\models\tour\TourCoreCountryFrom;
use common\models\tour\TourCoreCountryTo;
use common\models\tour\TourCoreGallery;
use common\models\tour\TourCoreProgram;
use common\models\tour\TourCoreVoucherInfo;
use common\models\tour_flight\TourFlightArrival;
use common\models\tour_flight\TourFlightDeparture;
use common\models\TourAccommodation;
use common\models\TourCore;
use common\models\TourCoreTypeRooms;
use common\models\TourHotel;
use common\models\DynamicFormModel;
use common\models\TourTransport;
use partners\frontend\models\search\TourCoreSearch;
use yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use kartik\depdrop\DepDropAction;
use yii\web\UploadedFile;

/**
 * Управление турами
 */
class TourCoreController extends Controller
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
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actions()
    {
        return ArrayHelper::merge(parent::actions(), [
            'sub-city-from' => [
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

                    $model = $this->findTourCoreModel($parents[1]);
                    $tourCoreCityFrom = $model->tourCoreCityFrom;
                    $cities = ArrayHelper::getColumn($tourCoreCityFrom, 'city_id', 'city_id');

                    return $cities;
                }
            ],
            'sub-city-to' => [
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

                    $model = $this->findTourCoreModel($parents[1]);
                    $tourCoreCityTo = $model->tourCoreCityTo;
                    $cities = ArrayHelper::getColumn($tourCoreCityTo, 'city_id', 'city_id');

                    return $cities;
                }
            ]
        ]);

    }
    public function actionIndex()
    {
        $this->view->title = 'Все туры';

        $searchModel = new TourCoreSearch();
        $dataProvider = $searchModel->search(yii::$app->request->queryParams);        

        return $this->render('index', [
            'dataProvider' => $dataProvider,            
        ]);
    }

    public function actionCreate()
    {
        $this->view->title = 'Добавить тур';

        $tourCoreModel = new TourCore([
            'partner_id' => Yii::$app->user->id,
            'status' => TourCore::STATUS_ENABLED,
            'type_tour' => TourCore::TYPE_TOUR_PILGRIMAGE,
        ]);
        $tourModel = new Tour();

        $modelTourHotels = [new TourHotel(['scenario' => TourHotel::SCENARIO_UPDATE_TOUR])];
        $tourCoreCountryFrom = [new tourCoreCountryFrom];
        $tourCoreCityFrom = [new tourCoreCityFrom];
        $tourCoreCountryTo = [new tourCoreCountryTo];
        $tourCoreCityTo = [new tourCoreCityTo];
        $tourCoreVoucherInfo = [new tourCoreVoucherInfo];
        $tourCoreProgram = [new tourCoreProgram];
        $tourCoreGallery = new TourCoreGallery();
        $tourCoreTypeRooms = [new TourCoreTypeRooms];

        // Tour
        $tourFlightsArrival = [new TourFlightArrival];
        $tourFlightsDeparture = [new TourFlightDeparture];
        $tourAccommodations = [new TourAccommodation];
        $tourTransports = [new TourTransport];
        $tourAirline = [new TourAirline];
        $tourBasketInfoAdditionally = [new TourBasketInfoAdditionally];
        $tourBasketInfoBenefit = [new TourBasketInfoBenefit];
        $tourBasketInfoFlight = [new TourBasketInfoFlight];
        $tourBasketInfoVoyage[0] = (empty($tourModel->tourBasketInfoVoyage[0])) ? new TourBasketInfoVoyage : $tourModel->tourBasketInfoVoyage[0];
        $tourBasketInfoVoyage[1] = (empty($tourModel->tourBasketInfoVoyage[1])) ? new TourBasketInfoVoyage : $tourModel->tourBasketInfoVoyage[1];

        if ($tourCoreModel->load(Yii::$app->request->post())) {
            $tourCoreModel->tour_with_free_placement = $tourCoreModel::NOT_FREE_PLACEMENT;
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $tourCoreModel->save(false);

                $tourCoreCountryFrom = DynamicFormModel::createMultipleWithIndex(TourCoreCountryFrom::classname(), 'country_id', $tourCoreCountryFrom);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCountryFrom, 'country_id');

                $tourCoreCityFrom = DynamicFormModel::createMultipleWithIndex(TourCoreCityFrom::classname(),  'city_id', $tourCoreCityFrom);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCityFrom, 'city_id');

                $tourCoreCountryTo = DynamicFormModel::createMultipleWithIndex(TourCoreCountryTo::classname(),  'country_id', $tourCoreCountryTo);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCountryTo, 'country_id');

                $tourCoreCityTo = DynamicFormModel::createMultipleWithIndex(TourCoreCityTo::classname(),  'city_id', $tourCoreCityTo);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCityTo, 'city_id');

                $tourCoreVoucherInfo = DynamicFormModel::createMultiple(TourCoreVoucherInfo::classname(), $tourCoreVoucherInfo);
                Model::loadMultiple($tourCoreVoucherInfo, Yii::$app->request->post(), 'TourCoreVoucherInfo');
                foreach ($tourCoreVoucherInfo as &$item) {
                    $item->tour_core_id = $tourCoreModel->id;
                }

                $tourCoreProgram = DynamicFormModel::createMultiple(TourCoreProgram::classname(), $tourCoreProgram);
                Model::loadMultiple($tourCoreProgram, Yii::$app->request->post());
                foreach ($tourCoreProgram as &$item) {
                    $item->tour_core_id = $tourCoreModel->id;
                }

                $tourCoreTypeRooms = Yii::$app->request->post('TourCore')['types_room'];
                if (!empty($tourCoreTypeRooms)) {
                    foreach ($tourCoreTypeRooms as $typeRoom) {
                        (new TourCoreTypeRooms(['room_id' => $typeRoom, 'tour_id' => $tourCoreModel->id]))->save();
                    }
                }

                $allModels = ArrayHelper::merge(
                    [$tourCoreModel],
                    $tourCoreCountryFrom,
                    $tourCoreCityFrom,
                    $tourCoreCountryTo,
                    $tourCoreCityTo,
                    $tourCoreVoucherInfo,
                    $tourCoreProgram,
                );

                if (DynamicFormModel::validateMultiple($allModels)) {
                    $hotels = Yii::$app->request->post('TourHotel')['hotel_id'];
                    if (!empty($hotels)) {
                        foreach ($hotels as $hotel) {
                            (new TourHotel(['hotel_id' => $hotel, 'tour_core_id' => $tourCoreModel->id]))->save();
                        }
                    }

                    foreach ($allModels as $i => $lModel) {
                        $lModel->save(false);
                    }

                    $this->saveTourCoreHotels($tourCoreModel);

                    $this->saveTourCoreMainImage($tourCoreModel);

                    $this->saveTourCoreGallery($tourCoreModel, $tourCoreGallery);

                    $tourModel->tour_core_id = $tourCoreModel->id;
                    $tourId = $this->createTourDate($tourModel);

                    $transaction->commit();

                    Yii::$app->session->setFlash('success', ['title' => 'Успех']);

                    return $this->redirect(['update', 'tourCoreId' => $tourCoreModel->id, 'tourId' => $tourId]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        // Render the create view with the models
        return $this->render('create', [
            'tourCoreModel' => $tourCoreModel,
            'tourModel' => $tourModel,
            'tourCoreCountryFrom' => (empty($tourCoreCountryFrom)) ? [new TourCoreCountryFrom] : $tourCoreCountryFrom,
            'tourCoreCityFrom' => (empty($tourCoreCityFrom)) ? [new TourCoreCityFrom] : $tourCoreCityFrom,
            'tourCoreCountryTo' => (empty($tourCoreCountryTo)) ? [new TourCoreCountryTo] : $tourCoreCountryTo,
            'tourCoreCityTo' => (empty($tourCoreCityTo)) ? [new TourCoreCityTo] : $tourCoreCityTo,
            'modelTourHotels' => $modelTourHotels,
            'tourCoreVoucherInfo' => empty($tourCoreVoucherInfo) ? [new TourCoreVoucherInfo] : $tourCoreVoucherInfo,
            'tourCoreProgram' => (empty($tourCoreProgram)) ? [new TourCoreProgram] : $tourCoreProgram,
            'tourCoreGallery' => (empty($tourCoreGallery)) ? [new TourCoreGallery] : $tourCoreGallery,
            'tourCoreTypeRooms' => (empty($tourCoreTypeRooms)) ? [new TourCoreTypeRooms] : $tourCoreTypeRooms,

            // Tour
            'tourFlightsArrival' => $tourFlightsArrival,
            'tourFlightsDeparture' => $tourFlightsDeparture,
            'tourAccommodations' => $tourAccommodations,
            'tourTransports' => $tourTransports,
            'tourAirline' => $tourAirline,
            'tourBasketInfoAdditionally' => $tourBasketInfoAdditionally,
            'tourBasketInfoBenefit' => $tourBasketInfoBenefit,
            'tourBasketInfoFlight' => $tourBasketInfoFlight,
            'tourBasketInfoVoyage' => $tourBasketInfoVoyage,
        ]);
    }

    /**
     * Updates an existing TourCore model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $tourCoreId
     * @param integer $tourId
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws InvalidConfigException
     */
    public function actionUpdate($tourCoreId, $tourId = null)
    {
        $this->view->title = 'Редактировать тур';

        $tourCoreModel = $this->findTourCoreModel($tourCoreId);
        $tourCoreModel->status = $tourCoreModel::STATUS_WAIT_ACCEPT;
        $tourModel = $this->findTourModel($tourCoreId, $tourId);

        $tourCoreCountryFrom = $tourCoreModel->tourCoreCountryFrom;
        $tourCoreCityFrom = $tourCoreModel->tourCoreCityFrom;
        $tourCoreCountryTo = $tourCoreModel->tourCoreCountryTo;
        $tourCoreCityTo = $tourCoreModel->tourCoreCityTo;
        $tourCoreVoucherInfo = $tourCoreModel->tourCoreVoucherInfo;
        $tourCoreProgram = $tourCoreModel->tourCoreProgram;
        $tourCoreGallery = new TourCoreGallery();
        $tourCoreTypeRooms = $tourCoreModel->tourCoreTypeRooms;

        $modelTourHotels = $tourCoreModel->tourHotels ?: [new TourHotel()];
        foreach ($modelTourHotels as $modelTourHotel) {
            $modelTourHotel->scenario = TourHotel::SCENARIO_UPDATE_TOUR;
        }

        // Tour
        $tourFlightsDeparture = (empty($tourModel->tourFlightsDeparture)) ? [new TourFlightDeparture] : $tourModel->tourFlightsDeparture;
        $tourFlightsArrival = (empty($tourModel->tourFlightsArrival)) ? [new TourFlightArrival] : $tourModel->tourFlightsArrival;
        $tourAccommodations = (empty($tourModel->tourAccommodation)) ? [new TourAccommodation] : $tourModel->tourAccommodation;
        $tourTransports = (empty($tourModel->tourTransport)) ? [new TourTransport] : $tourModel->tourTransport;
        $tourAirline = (empty($tourModel->tourAirline)) ? [new TourAirline] : $tourModel->tourAirline;
        $tourBasketInfoAdditionally = (empty($tourModel->tourBasketInfoAdditionally)) ? [new TourBasketInfoAdditionally] : $tourModel->tourBasketInfoAdditionally;
        $tourBasketInfoBenefit = (empty($tourModel->tourBasketInfoBenefit)) ? [new TourBasketInfoBenefit] : $tourModel->tourBasketInfoBenefit;
        $tourBasketInfoFlight = (empty($tourModel->tourBasketInfoFlight)) ? [new TourBasketInfoFlight] : $tourModel->tourBasketInfoFlight;
        $tourBasketInfoVoyage[0] = (empty($tourModel->tourBasketInfoVoyage[0])) ? new TourBasketInfoVoyage : $tourModel->tourBasketInfoVoyage[0];
        $tourBasketInfoVoyage[1] = (empty($tourModel->tourBasketInfoVoyage[1])) ? new TourBasketInfoVoyage : $tourModel->tourBasketInfoVoyage[1];

        if ($tourCoreModel->load(Yii::$app->request->post())) {
            $tourCoreModel->img = $tourCoreModel->getOldAttribute('img');
            $tourCoreModel->tour_with_free_placement = $tourCoreModel::NOT_FREE_PLACEMENT;
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $tourCoreCountryFromOldIDs = ArrayHelper::map($tourCoreCountryFrom, 'id', 'id');
                $tourCoreCountryFrom = DynamicFormModel::createMultipleWithIndex(TourCoreCountryFrom::classname(), 'country_id', $tourCoreCountryFrom);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCountryFrom, 'country_id');
                $tourCoreCountryFromDeletedIDs = array_diff($tourCoreCountryFromOldIDs, array_filter(ArrayHelper::map($tourCoreCountryFrom, 'id', 'id')));

                $tourCoreCityFromOldIDs = ArrayHelper::map($tourCoreCityFrom, 'id', 'id');
                $tourCoreCityFrom = DynamicFormModel::createMultipleWithIndex(TourCoreCityFrom::classname(), 'city_id', $tourCoreCityFrom);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCityFrom, 'city_id');
                $tourCoreCityFromDeletedIDs = array_diff($tourCoreCityFromOldIDs, array_filter(ArrayHelper::map($tourCoreCityFrom, 'id', 'id')));

                $tourCoreCountryToOldIDs = ArrayHelper::map($tourCoreCountryTo, 'id', 'id');
                $tourCoreCountryTo = DynamicFormModel::createMultipleWithIndex(TourCoreCountryTo::classname(), 'country_id', $tourCoreCountryTo);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCountryTo, 'country_id');
                $tourCoreCountryToDeletedIDs = array_diff($tourCoreCountryToOldIDs, array_filter(ArrayHelper::map($tourCoreCountryTo, 'id', 'id')));

                $tourCoreCityToOldIDs = ArrayHelper::map($tourCoreCityTo, 'id', 'id');
                $tourCoreCityTo = DynamicFormModel::createMultipleWithIndex(TourCoreCityTo::classname(), 'city_id', $tourCoreCityTo);
                $this->loadTourCoreSelect2From($tourCoreModel, $tourCoreCityTo, 'city_id');
                $tourCoreCityToDeletedIDs = array_diff($tourCoreCityToOldIDs, array_filter(ArrayHelper::map($tourCoreCityTo, 'id', 'id')));

                $tourCoreVoucherInfoOldIDs = ArrayHelper::map($tourCoreVoucherInfo, 'id', 'id');
                $tourCoreVoucherInfo = DynamicFormModel::createMultiple(TourCoreVoucherInfo::classname(), $tourCoreVoucherInfo);
                Model::loadMultiple($tourCoreVoucherInfo, Yii::$app->request->post(), 'TourCoreVoucherInfo');
                $tourCoreVoucherInfoDeletedIDs = array_diff($tourCoreVoucherInfoOldIDs, array_filter(ArrayHelper::map($tourCoreVoucherInfo, 'id', 'id')));

                $tourCoreProgramOldIDs = ArrayHelper::map($tourCoreProgram, 'id', 'id');
                $tourCoreProgram = DynamicFormModel::createMultiple(TourCoreProgram::classname(), $tourCoreProgram);
                Model::loadMultiple($tourCoreProgram, Yii::$app->request->post());
                $tourCoreProgramDeletedIDs = array_diff($tourCoreProgramOldIDs, array_filter(ArrayHelper::map($tourCoreProgram, 'id', 'id')));

                TourCoreTypeRooms::updateTypeRooms($tourCoreId, Yii::$app->request->post('TourCore')['types_room']);

                $allModels = ArrayHelper::merge(
                    [$tourCoreModel],
                    $modelTourHotels,
                    $tourCoreCountryFrom,
                    $tourCoreCityFrom,
                    $tourCoreCountryTo,
                    $tourCoreCityTo,
                    $tourCoreVoucherInfo,
                    $tourCoreProgram,
                );

                if (DynamicFormModel::validateMultiple($allModels) && DynamicFormModel::multisave($allModels)) {
                    $this->saveTourCoreHotels($tourCoreModel);

                    $this->saveTourCoreMainImage($tourCoreModel);

                    $this->saveTourCoreGallery($tourCoreModel, $tourCoreGallery);

                    $deleteData = [
                        [TourCoreCountryFrom::class, $tourCoreCountryFromDeletedIDs],
                        [TourCoreCityFrom::class, $tourCoreCityFromDeletedIDs],
                        [TourCoreCountryTo::class, $tourCoreCountryToDeletedIDs],
                        [TourCoreCityTo::class, $tourCoreCityToDeletedIDs],
                        [TourCoreVoucherInfo::class, $tourCoreVoucherInfoDeletedIDs],
                        [TourCoreProgram::class, $tourCoreProgramDeletedIDs],
                    ];

                    foreach ($deleteData as [$modelClass, $deletedIDs]) {
                        if (!empty($deletedIDs)) {
                            $modelClass::deleteAll(['id' => $deletedIDs]);
                        }
                    }

                    if (!empty($tourModel)) {
                        $this->updateTourDate($tourModel);
                    } else {
                        $tourId = $this->createTourDate(new Tour(['tour_core_id' => $tourCoreModel->id]));
                    }

                    $transaction->commit();
                    Yii::$app->session->setFlash('success', ['title' => 'Успех']);
                    return $this->redirect(['update', 'tourCoreId' => $tourCoreModel->id, 'tourId' => $tourId]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('update', [
            'tourCoreModel' => $tourCoreModel,
            'tourModel' => (empty($tourModel)) ? new Tour() : $tourModel,
            'tourCoreCountryFrom' => (empty($tourCoreCountryFrom)) ? [new TourCoreCountryFrom] : $tourCoreCountryFrom,
            'tourCoreCityFrom' => (empty($tourCoreCityFrom)) ? [new TourCoreCityFrom] : $tourCoreCityFrom,
            'tourCoreCountryTo' => (empty($tourCoreCountryTo)) ? [new TourCoreCountryTo] : $tourCoreCountryTo,
            'tourCoreCityTo' => (empty($tourCoreCityTo)) ? [new TourCoreCityTo] : $tourCoreCityTo,
            'modelTourHotels' => $modelTourHotels,
            'tourCoreVoucherInfo' => (empty($tourCoreVoucherInfo)) ? [new TourCoreVoucherInfo] : $tourCoreVoucherInfo,
            'tourCoreProgram' => (empty($tourCoreProgram)) ? [new TourCoreProgram] : $tourCoreProgram,
            'tourCoreGallery' => $tourCoreGallery,
            'tourCoreTypeRooms' => (empty($tourCoreTypeRooms)) ? [new TourCoreTypeRooms] : $tourCoreTypeRooms,

            // Tour
            'tourFlightsArrival' => $tourFlightsArrival,
            'tourFlightsDeparture' => $tourFlightsDeparture,
            'tourAccommodations' => $tourAccommodations,
            'tourTransports' => $tourTransports,
            'tourAirline' => $tourAirline,
            'tourBasketInfoAdditionally' => $tourBasketInfoAdditionally,
            'tourBasketInfoBenefit' => $tourBasketInfoBenefit,
            'tourBasketInfoFlight' => $tourBasketInfoFlight,
            'tourBasketInfoVoyage' => $tourBasketInfoVoyage,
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
            'model' => $this->findTourCoreModel($id),
        ]);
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

    /**
     * Finds the TourCore model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TourCore | null the loaded model
     */
    protected function findTourModel($tourCoreId, $id)
    {
        $request = Tour::find()
            ->where(['tour_core_id' => $tourCoreId, 'id' => $id])
            ->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        $model = $request->one();
        if ($model !== null) {
            return $model;
        }

        return null;
    }

    /**
     * @param $tourCoreModel
     * @param $models
     * @param $attributeIndex
     * @return void
     */
    private function loadTourCoreSelect2From($tourCoreModel, &$models, $attributeIndex)
    {
        if (empty($models[0])) {
            return $models;
        }

        $className = $models[0]::classname();
        $formName = (new $className)->formName();

        $data = array_map(function($value) use ($tourCoreModel, $attributeIndex) {
            return [
                'tour_core_id' => $tourCoreModel->id,
                "{$attributeIndex}" => $value,
            ];
        }, Yii::$app->request->post($formName)[$attributeIndex]);

        Model::loadMultiple($models, $data, '');
    }

    /**
     * @param $tourCoreModel TourCore
     * @return void
     */
    private function saveTourCoreMainImage(&$tourCoreModel)
    {
        $tourCoreModel->imageFile = UploadedFile::getInstance($tourCoreModel, 'img');
        if (!empty($tourCoreModel->imageFile)) {
            $tourCoreModel->upload();
        }

        $tourCoreModel->save(false);
    }

    private function saveTourCoreGallery(TourCore $tourCoreModel, $tourCoreGallery)
    {
        if (!$tourCoreModel->isNewRecord) {
            $tourCoreGalleryOldIDs = ArrayHelper::map($tourCoreModel->tourCoreGallery, 'id', 'id');
            $tourCoreGalleryDeletedIDs = [];
            if (!empty(Yii::$app->request->post('TourCoreGallery')['id'])) {
                $tourCoreGalleryDeletedIDs = array_diff($tourCoreGalleryOldIDs, Yii::$app->request->post('TourCoreGallery')['id']);
            }
            TourCoreGallery::deleteAll(['tour_core_id' => $tourCoreModel, 'id' => $tourCoreGalleryDeletedIDs]);
        }

        $tourCoreGallery->imageFiles = UploadedFile::getInstances($tourCoreGallery, 'src');
        if ($tourCoreGallery->imageFiles) {
            foreach ($tourCoreGallery->imageFiles as $imageFile) {
                $modelTourCoreGallery = new TourCoreGallery([
                    'tour_core_id' => $tourCoreModel->id,
                    'imageFile' => $imageFile
                ]);
                $modelTourCoreGallery->upload();
                $modelTourCoreGallery->save();
            }
        }
    }

    private function saveTourCoreHotels($tourCoreModel)
    {
        $hotels = Yii::$app->request->post('TourHotel')['hotel_id'];
        TourHotel::deleteAll(['tour_core_id' => $tourCoreModel->id]);
        $hotels = !empty($hotels) ? $hotels : [];
        foreach ($hotels as $hotel) {
            (new TourHotel(['hotel_id' => $hotel, 'tour_core_id' => $tourCoreModel->id]))->save();
        }
    }

    private function updateTourDate(Tour $tourModel)
    {
        $model = $tourModel;
        $tourFlightsDeparture = (empty($tourModel->tourFlightsDeparture)) ? [new TourFlightDeparture] : $tourModel->tourFlightsDeparture;
        $tourFlightsArrival = (empty($tourModel->tourFlightsArrival)) ? [new TourFlightArrival] : $tourModel->tourFlightsArrival;
        $tourAccommodations = (empty($tourModel->tourAccommodation)) ? [new TourAccommodation] : $tourModel->tourAccommodation;
        $tourTransports = (empty($tourModel->tourTransport)) ? [new TourTransport] : $tourModel->tourTransport;
        $tourAirline = (empty($tourModel->tourAirline)) ? [new TourAirline] : $tourModel->tourAirline;
        $tourBasketInfoBenefit = (empty($tourModel->tourBasketInfoBenefit)) ? [new TourBasketInfoBenefit] : $tourModel->tourBasketInfoBenefit;
        $tourBasketInfoVoyage = (empty($tourModel->tourBasketInfoVoyage)) ? [new TourBasketInfoVoyage] : $tourModel->tourBasketInfoVoyage;
        $tourBasketInfoAdditionally = (empty($tourModel->tourBasketInfoAdditionally)) ? [new TourBasketInfoAdditionally] : $tourModel->tourBasketInfoAdditionally;

        if ($model->load(Yii::$app->request->post())) {
            $tourFlightsDepartureOldIDs = ArrayHelper::map($tourFlightsDeparture, 'id', 'id');
            $tourFlightsDeparture = DynamicFormModel::createMultiple(TourFlightDeparture::classname(), $tourFlightsDeparture);
            Model::loadMultiple($tourFlightsDeparture, Yii::$app->request->post());
            $tourFlightsDepartureDeletedIDs = array_diff($tourFlightsDepartureOldIDs, array_filter(ArrayHelper::map($tourFlightsDeparture, 'id', 'id')));

            $tourFlightsArrivalOldIDs = ArrayHelper::map($tourFlightsArrival, 'id', 'id');
            $tourFlightsArrival = DynamicFormModel::createMultiple(TourFlightArrival::classname(), $tourFlightsArrival);
            Model::loadMultiple($tourFlightsArrival, Yii::$app->request->post());
            $tourFlightsArrivalDeletedIDs = array_diff($tourFlightsArrivalOldIDs, array_filter(ArrayHelper::map($tourFlightsArrival, 'id', 'id')));

            $tourAccommodationOldIDs = ArrayHelper::map($tourAccommodations, 'id', 'id');
            $tourAccommodations = DynamicFormModel::createMultiple(TourAccommodation::classname(), $tourAccommodations);
            Model::loadMultiple($tourAccommodations, Yii::$app->request->post());
            $tourAccommodationDeletedIDs = array_diff($tourAccommodationOldIDs, array_filter(ArrayHelper::map($tourAccommodations, 'id', 'id')));

            $tourTransportOldIDs = ArrayHelper::map($tourTransports, 'id', 'id');
            $tourTransports = DynamicFormModel::createMultiple(TourTransport::classname(), $tourTransports);
            Model::loadMultiple($tourTransports, Yii::$app->request->post());
            $tourTransportDeletedIDs = array_diff($tourTransportOldIDs, array_filter(ArrayHelper::map($tourTransports, 'id', 'id')));

            $tourAirlineOldIDs = ArrayHelper::map($tourAirline, 'id', 'id');
            $tourAirline = DynamicFormModel::createMultiple(TourAirline::classname(), $tourAirline);
            Model::loadMultiple($tourAirline, Yii::$app->request->post());
            $tourAirlineDeletedIDs = array_diff($tourAirlineOldIDs, array_filter(ArrayHelper::map($tourAirline, 'id', 'id')));

            $tourBasketInfoVoyageOldIDs = ArrayHelper::map($tourBasketInfoVoyage, 'id', 'id');
            $tourBasketInfoVoyage = DynamicFormModel::createMultiple(TourBasketInfoVoyage::classname(), $tourBasketInfoVoyage);
            Model::loadMultiple($tourBasketInfoVoyage, Yii::$app->request->post());
            $tourBasketInfoVoyageDeletedIDs = array_diff($tourBasketInfoVoyageOldIDs, array_filter(ArrayHelper::map($tourBasketInfoVoyage, 'id', 'id')));

            $tourBasketInfoBenefitOldIDs = ArrayHelper::map($tourBasketInfoBenefit, 'id', 'id');
            $tourBasketInfoBenefit = DynamicFormModel::createMultiple(TourBasketInfoBenefit::classname(), $tourBasketInfoBenefit);
            foreach (Yii::$app->request->post('TourBasketInfoBenefit', []) as $key => $itemTourBasketInfoBenefit) {
                if (empty($itemTourBasketInfoBenefit['title']) || empty($tourBasketInfoBenefit[$key])) {
                    continue;
                }
                $tourBasketInfoBenefit[$key]->title = $itemTourBasketInfoBenefit['title'];
                $tourBasketInfoBenefit[$key]->type = TourBasketInfoBenefit::TYPE_BENEFIT;
                $tourBasketInfoBenefit[$key]->tour_id = $model->id;
                if (!empty($itemTourBasketInfoFlight['id'])) {
                    $tourBasketInfoBenefit[$key]->id = $itemTourBasketInfoFlight['id'];
                }
            }
            $tourBasketInfoBenefitDeletedIDs = array_diff($tourBasketInfoBenefitOldIDs, array_filter(ArrayHelper::map($tourBasketInfoBenefit, 'id', 'id')));

            $tourBasketInfoAdditionallyOldIDs = ArrayHelper::map($tourBasketInfoAdditionally, 'id', 'id');
            $tourBasketInfoAdditionally = DynamicFormModel::createMultiple(TourBasketInfoAdditionally::classname(), $tourBasketInfoAdditionally);
            foreach (Yii::$app->request->post('TourBasketInfoAdditionally', []) as $key => $itemTourBasketInfoAdditionally) {
                if (empty($itemTourBasketInfoAdditionally['title']) || empty($tourBasketInfoAdditionally)) {
                    continue;
                }
                $tourBasketInfoAdditionally[$key]->title = $itemTourBasketInfoAdditionally['title'];
                $tourBasketInfoAdditionally[$key]->type = TourBasketInfoAdditionally::TYPE_ADDITIONALLY;
                $tourBasketInfoAdditionally[$key]->tour_id = $model->id;
                if (!empty($itemTourBasketInfoFlight['id'])) {
                    $tourBasketInfoAdditionally[$key]->id = $itemTourBasketInfoFlight['id'];
                }
            }
            $tourBasketInfoAdditionallyDeletedIDs = array_diff($tourBasketInfoAdditionallyOldIDs, array_filter(ArrayHelper::map($tourBasketInfoAdditionally, 'id', 'id')));

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $tourFlightsDeparture, $tourFlightsArrival, $tourAccommodations, $tourTransports,
                    $tourAirline, $tourBasketInfoVoyage, $tourBasketInfoBenefit, $tourBasketInfoAdditionally
                );

                if ($model->validate()) {
                    foreach ($allModels as $lModel) {
                        if ($lModel->hasProperty('tour_id')) {
                            $lModel->tour_id = $model->id;
                        }
                    }
                }

                if (Model::validateMultiple($allModels)) {
                    $model->save(false);

                    if (!empty($tourFlightsDepartureDeletedIDs)) {
                        TourFlightDeparture::deleteAll(['id' => $tourFlightsDepartureDeletedIDs]);
                    }
                    if (!empty($tourFlightsArrivalDeletedIDs)) {
                        TourFlightArrival::deleteAll(['id' => $tourFlightsArrivalDeletedIDs]);
                    }
                    if (!empty($tourAccommodationDeletedIDs)) {
                        TourAccommodation::deleteAll(['id' => $tourAccommodationDeletedIDs]);
                    }
                    if (!empty($tourTransportDeletedIDs)) {
                        TourTransport::deleteAll(['id' => $tourTransportDeletedIDs]);
                    }
                    if (!empty($tourAirlineDeletedIDs)) {
                        TourAirline::deleteAll(['id' => $tourAirlineDeletedIDs]);
                    }
                    if (!empty($tourBasketInfoVoyageDeletedIDs)) {
                        TourBasketInfoVoyage::deleteAll(['id' => $tourBasketInfoVoyageDeletedIDs]);
                    }
                    if (!empty($tourBasketInfoBenefitDeletedIDs)) {
                        TourBasketInfoFlight::deleteAll(['id' => $tourBasketInfoBenefitDeletedIDs]);
                    }
                    if (!empty($tourBasketInfoAdditionallyDeletedIDs)) {
                        TourBasketInfoAdditionally::deleteAll(['id' => $tourBasketInfoAdditionallyDeletedIDs]);
                    }

                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }

                    $transaction->commit();
                    Yii::$app->session->setFlash('success', ['title' => 'Успех']);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }
    }

    private function createTourDate(Tour $tourModel)
    {
        $model = $tourModel;
        $tourFlightsDeparture = (empty($tourModel->tourFlightsDeparture)) ? [new TourFlightDeparture] : $tourModel->tourFlightsDeparture;
        $tourFlightsArrival = (empty($tourModel->tourFlightsArrival)) ? [new TourFlightArrival] : $tourModel->tourFlightsArrival;
        $tourAccommodations = (empty($tourModel->tourAccommodation)) ? [new TourAccommodation] : $tourModel->tourAccommodation;
        $tourTransports = (empty($tourModel->tourTransport)) ? [new TourTransport] : $tourModel->tourTransport;
        $tourAirline = (empty($tourModel->tourAirline)) ? [new TourAirline] : $tourModel->tourAirline;
        $tourBasketInfoFlight = (empty($tourModel->tourBasketInfoFlight)) ? [new TourBasketInfoFlight] : $tourModel->tourBasketInfoFlight;
        $tourBasketInfoVoyage = (empty($tourModel->tourBasketInfoVoyage)) ? [new TourBasketInfoVoyage] : $tourModel->tourBasketInfoVoyage;
        $tourBasketInfoAdditionally = (empty($tourModel->tourBasketInfoAdditionally)) ? [new TourBasketInfoAdditionally] : $tourModel->tourBasketInfoAdditionally;
        $tourBasketInfoBenefit = (empty($tourModel->tourBasketInfoBenefit)) ? [new TourBasketInfoBenefit] : $tourModel->tourBasketInfoBenefit;

        if ($model->load(Yii::$app->request->post())) {
            $tourFlightsDeparture = DynamicFormModel::createMultiple(TourFlightDeparture::classname(), $tourFlightsDeparture);
            Model::loadMultiple($tourFlightsDeparture, Yii::$app->request->post());

            $tourFlightsArrival = DynamicFormModel::createMultiple(TourFlightArrival::classname(), $tourFlightsArrival);
            Model::loadMultiple($tourFlightsArrival, Yii::$app->request->post());

            $tourAccommodations = DynamicFormModel::createMultiple(TourAccommodation::classname(), $tourAccommodations);
            Model::loadMultiple($tourAccommodations, Yii::$app->request->post());

            $tourTransports = DynamicFormModel::createMultiple(TourTransport::classname(), $tourTransports);
            Model::loadMultiple($tourTransports, Yii::$app->request->post());

            $tourAirline = DynamicFormModel::createMultiple(TourAirline::classname(), $tourAirline);
            Model::loadMultiple($tourAirline, Yii::$app->request->post());

            $tourBasketInfoVoyage = DynamicFormModel::createMultiple(TourBasketInfoVoyage::classname(), $tourBasketInfoVoyage);
            Model::loadMultiple($tourBasketInfoVoyage, Yii::$app->request->post());

            $tourBasketInfoFlight = DynamicFormModel::createMultiple(TourBasketInfoFlight::classname(), $tourBasketInfoFlight);
            Model::loadMultiple($tourBasketInfoFlight, Yii::$app->request->post());

            $tourBasketInfoBenefit = DynamicFormModel::createMultiple(TourBasketInfoBenefit::classname(), $tourBasketInfoBenefit);
            foreach (Yii::$app->request->post('TourBasketInfoBenefit', []) as $key => $itemTourBasketInfoBenefit) {
                if (empty($itemTourBasketInfoBenefit['title']) || empty($tourBasketInfoBenefit[$key])) {
                    continue;
                }
                $tourBasketInfoBenefit[$key]->title = $itemTourBasketInfoBenefit['title'];
                $tourBasketInfoBenefit[$key]->type = TourBasketInfoBenefit::TYPE_BENEFIT;
                $tourBasketInfoBenefit[$key]->tour_id = $model->id;
                if (!empty($itemTourBasketInfoFlight['id'])) {
                    $tourBasketInfoBenefit[$key]->id = $itemTourBasketInfoFlight['id'];
                }
            }

            $tourBasketInfoAdditionally = DynamicFormModel::createMultiple(TourBasketInfoAdditionally::classname(), $tourBasketInfoAdditionally);
            foreach (Yii::$app->request->post('TourBasketInfoAdditionally', []) as $key => $itemTourBasketInfoAdditionally) {
                if (empty($itemTourBasketInfoAdditionally['title']) || empty($tourBasketInfoAdditionally)) {
                    continue;
                }
                $tourBasketInfoAdditionally[$key]->title = $itemTourBasketInfoAdditionally['title'];
                $tourBasketInfoAdditionally[$key]->type = TourBasketInfoAdditionally::TYPE_ADDITIONALLY;
                $tourBasketInfoAdditionally[$key]->tour_id = $model->id;
                if (!empty($itemTourBasketInfoFlight['id'])) {
                    $tourBasketInfoAdditionally[$key]->id = $itemTourBasketInfoFlight['id'];
                }
            }

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $tourFlightsDeparture, $tourFlightsArrival, $tourAccommodations, $tourTransports,
                    $tourAirline, $tourBasketInfoVoyage, $tourBasketInfoFlight, $tourBasketInfoAdditionally,
                    $tourBasketInfoBenefit
                );

                if ($model->validate()) {
                    $model->save(false);

                    foreach ($allModels as $lModel) {
                        if ($lModel->hasProperty('tour_id')) {
                            $lModel->tour_id = $model->id;
                        }
                    }
                }

                if (Model::validateMultiple($allModels)) {
                    foreach ($allModels as $lModel) {
                        $lModel->save();
                    }

                    $transaction->commit();
                    Yii::$app->session->setFlash('success', ['title' => 'Успех']);
                    return $model->id;
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }
    }

    public function actionDelete($tourCoreId)
    {
        $tourCoreModel = TourCore::findOne([
            'partner_id' => Yii::$app->user->id,
            'id' => $tourCoreId,
        ]);

        if (!$tourCoreModel) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $tourCoreModel->is_deleted = $tourCoreModel::IS_DELETED;
        $tourCoreModel->save(false);

        return $this->redirect(['/tour-core/index/']);
    }
}