<?php

namespace backend\controllers;

use backend\traits\tour\CopyTourTrait;
use backend\models\search\ExcursionRequest;
use backend\models\search\Hotel;
use backend\models\search\Tour as TourSearch;
use common\components\SubscriptionCheckBehavior;
use common\models\City;
use common\models\hotel\HotelOrder;
use common\models\Order;
use common\models\Resort;
use common\models\DynamicFormModel;
use common\models\HotelRoom;
use common\models\RBAC;
use common\models\service\search\AdditionalServiceSearch;
use common\models\service\TourCoreAdditionalService;
use common\models\tour\TourCoreCity;
use common\models\tour\TourCoreCityFrom;
use common\models\tour\TourCoreCityTo;
use common\models\tour\TourCoreCountry;
use common\models\tour\TourCoreCountryTo;
use common\models\tour\TourCoreGallery;
use common\models\tour\TourCoreCountryFrom;
use common\models\tour\TourCoreProgram;
use common\models\tour\TourCoreServices;
use common\models\tour\TourCoreMark;
use common\models\tour\TourNight;
use common\models\TourCoreFlightRoute;
use common\models\TourCoreHotel;
use common\models\TourCoreTransferRoute;
use common\models\TourCoreTypeRooms;
use common\models\Transfer;
use common\models\transfer\TransferOrder;
use common\models\User;
use common\models\visa\VisaOrder;
use Exception;
use kartik\depdrop\DepDropAction;
use Throwable;
use Yii;
use common\models\TourCore;
use common\models\TourHotel;
use backend\models\search\TourCore as TourCoreSearch;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\db\ActiveRecord;
use yii\db\Query;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\tour\TourCoreVoucherInfo;
use backend\models\form\tour\ImportForm;
use yii\web\UploadedFile;
use yii\helpers\BaseFileHelper;

/**
 * TourCoreController implements the CRUD actions for TourCore model.
 */
class TourCoreController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_TOUR],
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::class,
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
            'sub' => [
                'class' => DepDropAction::class,
                'outputCallback' => function () {
                    $parents = Yii::$app->request->post('depdrop_parents');
                    $count = count($parents);
                    $data = [];
                    switch ($count) {
                        case 1:
                            $data = Resort::find()->select(['id', 'name'])->where(['country_id' => $parents[0]])->asArray()->all();
                            break;
                        case 2:
                            $data = Hotel::find()->select(['id', 'title as name'])->where(['resort_id' => $parents[1]])->asArray()->all();
                            break;
                        case 3:
                            $data = HotelRoom::find()->select(['id', 'title as name'])->where(['hotel_id' => $parents[2]])->asArray()->all();
                            break;
                    }
                    return $data;
                }
            ],
            'sub-transfer' => [
                'class' => DepDropAction::class,
                'outputCallback' => function () {
                    $parents = Yii::$app->request->post('depdrop_parents');
                    if (empty($parents[0]) || empty($parents[1])) {
                        return [];
                    }
                    return Transfer::getArrayForDropdownForCityAndType($parents[0], $parents[1], true);
                }
            ],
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

                    $model = $this->findModel($parents[1]);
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

                    $model = $this->findModel($parents[1]);
                    $tourCoreCityTo = $model->tourCoreCityTo;
                    $cities = ArrayHelper::getColumn($tourCoreCityTo, 'city_id', 'city_id');

                    return $cities;
                }
            ]
        ]);
    }

    /**
     * Lists all TourCore models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TourCoreSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $modelImportForm = new ImportForm();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modelImportForm' => $modelImportForm,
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
        $model = $this->findModel($id);
        $searchModel = new TourSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $model->getTours());

        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    /**
     * Creates a new TourCore model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @throws InvalidConfigException
     */
    public function actionCreate()
    {
        $model = new TourCore();
        $modelTourHotels = [new TourHotel(['scenario' => TourHotel::SCENARIO_UPDATE_TOUR])];
        $tourCoreCountryFrom = [new TourCoreCountryFrom];
        $tourCoreCountryTo = [new TourCoreCountryTo];
        $tourCoreCityTo = [new TourCoreCityTo];
        $tourCoreCityFrom = [new TourCoreCityFrom];
        $tourCoreTypeRooms = [new TourCoreTypeRooms];

        $tourCoreVoucherInfo = $model->tourCoreVoucherInfo;
        $tourCoreProgram = $model->tourCoreProgram;
        $tourCoreGallery = $model->tourCoreGallery;
        $tourCoreServices = $model->tourCoreServices;
        $tourCoreMark = $model->tourCoreMark;

        $additionalServiceSearchModel = new AdditionalServiceSearch();
        $additionalServiceDataProvider = $additionalServiceSearchModel->searchForTour();

        if ($model->load(Yii::$app->request->post())) {
            $tourCoreVoucherInfo = DynamicFormModel::createMultiple(TourCoreVoucherInfo::classname(), $tourCoreVoucherInfo);
            $tourCoreProgram = DynamicFormModel::createMultiple(TourCoreProgram::classname(), $tourCoreProgram);
            $tourCoreGallery = DynamicFormModel::createMultiple(TourCoreGallery::classname(), $tourCoreGallery);
            $tourCoreServices = DynamicFormModel::createMultiple(TourCoreServices::classname(), $tourCoreServices);
            $tourCoreMark = DynamicFormModel::createMultiple(TourCoreMark::classname(), $tourCoreMark);
            $tourCoreTypeRooms = DynamicFormModel::createMultiple(TourCoreTypeRooms::classname(), $tourCoreTypeRooms);

            Model::loadMultiple($tourCoreVoucherInfo, Yii::$app->request->post());
            Model::loadMultiple($tourCoreProgram, Yii::$app->request->post());
            Model::loadMultiple($tourCoreGallery, Yii::$app->request->post());
            Model::loadMultiple($tourCoreServices, Yii::$app->request->post());
            Model::loadMultiple($tourCoreMark, Yii::$app->request->post());
            Model::loadMultiple($tourCoreTypeRooms, Yii::$app->request->post());

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $tourCoreVoucherInfo, $tourCoreProgram, $tourCoreGallery, $tourCoreServices, $tourCoreMark, $tourCoreTypeRooms);

                if ($model->validate()) {
                    $model->save(false);

                    $model->uploadTourLogo()
                        ->uploadTourEnLogo()
                        ->uploadMeetingSignImg()
                        ->createAdditionalService()
                        ->save(false);

                    $model->imageFile = UploadedFile::getInstance($model, 'img');
                    $model->tourImageFile = UploadedFile::getInstance($model, 'tour_img');
                    if ($model->imageFile) {
                        $model->upload();
                        $model->save(false);
                    }

                    if ($model->tourImageFile) {
                        $model->uploadTourImage();
                        $model->save(false);
                    }

                    foreach ($tourCoreGallery as $key => &$item) {
                        $item->imageFile = UploadedFile::getInstance($item, "[$key]src");

                        if ($item->imageFile) {
                            $item->tour_core_id = $model->id;
                            $item->upload();
                        }
                    }

                    foreach ($tourCoreProgram as $key => &$item) {
                        $item->imageFile = UploadedFile::getInstance($item, "[$key]img");

                        if ($item->imageFile) {
                            $item->tour_core_id = $model->id;
                            $item->upload();
                            $item->save(false);
                        }
                    }

                    $model->is_flight = Yii::$app->request->post('TourCore')['is_flight'][0];
                    $model->save(false);

                    $hotels = Yii::$app->request->post('TourHotel')['hotel_id'];
                    if (!empty($hotels)) {
                        foreach ($hotels as $hotel) {
                            (new TourHotel(['hotel_id' => $hotel, 'tour_core_id' => $model->id]))->save();
                        }
                    }

                    $countriesForm = Yii::$app->request->post('TourCoreCountryFrom')['country_id'];
                    if (!empty($countriesForm)) {
                        foreach ($countriesForm as $countryFrom) {
                            (new TourCoreCountryFrom(['country_id' => $countryFrom, 'tour_core_id' => $model->id]))->save();
                        }
                    }

                    $countriesTo = Yii::$app->request->post('TourCoreCountryTo')['country_id'];
                    if (!empty($countriesTo)) {
                        foreach ($countriesTo as $countryTo) {
                            (new TourCoreCountryTo(['country_id' => $countryTo, 'tour_core_id' => $model->id]))->save();
                        }
                    }

                    $citiesFrom = Yii::$app->request->post('TourCoreCityFrom')['city_id'];
                    if (!empty($citiesFrom)) {
                        foreach ($citiesFrom as $cityFrom) {
                            (new TourCoreCityFrom(['city_id' => $cityFrom, 'tour_core_id' => $model->id]))->save();
                        }
                    }

                    $citiesTo = Yii::$app->request->post('TourCoreCityTo')['city_id'];
                    if (!empty($citiesTo)) {
                        foreach ($citiesTo as $cityTo) {
                            (new TourCoreCityTo(['city_id' => $cityTo, 'tour_core_id' => $model->id]))->save();
                        }
                    }

                    foreach ($tourCoreTypeRooms as $item) {
                        $item->tour_id = $model->id;
                    }

                    foreach ($tourCoreVoucherInfo as $item) {
                        $item->tour_core_id = $model->id;
                    }
                    foreach ($tourCoreProgram as $item) {
                        $item->tour_core_id = $model->id;
                    }
                    foreach ($tourCoreGallery as $item) {
                        $item->tour_core_id = $model->id;
                    }
                    foreach ($tourCoreServices as $item) {
                        $item->tour_core_id = $model->id;
                    }
                    foreach ($tourCoreMark as $item) {
                        $item->tour_core_id = $model->id;
                    }

                    if (Model::validateMultiple($allModels)) {
                        foreach ($allModels as $i => $lModel) {
                            $lModel->save(false);
                        }

                        $transaction->commit();
                        return $this->redirect(['tour-core/update', 'id' => $model->id]);
                    }
                }

                $transaction->rollBack();
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        $tourNight = TourNight::find()->all();

        return $this->render('create', [
            'model' => $model,
            'modelTourHotels' => $modelTourHotels,
            'tourCoreVoucherInfo' => [new TourCoreVoucherInfo],
            'tourCoreProgram' => (empty($tourCoreProgram)) ? [new TourCoreProgram] : $tourCoreProgram,
            'tourCoreGallery' => (empty($tourCoreGallery)) ? [new TourCoreGallery] : $tourCoreGallery,
            'tourCoreServices' => (empty($tourCoreServices)) ? [new TourCoreServices()] : $tourCoreServices,
            'tourCoreMark' => (empty($tourCoreMark)) ? [new TourCoreMark()] : $tourCoreMark,
            'tourCoreCountryFrom' => (empty($tourCoreCountryFrom)) ? [new TourCoreCountryFrom] : $tourCoreCountryFrom,
            'tourCoreCountryTo' => (empty($tourCoreCountryTo)) ? [new TourCoreCountryTo] : $tourCoreCountryTo,
            'tourCoreCityFrom' => (empty($tourCoreCityFrom)) ? [new TourCoreCityFrom] : $tourCoreCityFrom,
            'tourCoreCityTo' => (empty($tourCoreCityTo)) ? [new TourCoreCityTo] : $tourCoreCityTo,
            'tourCoreTypeRooms' => (empty($tourCoreTypeRooms)) ? [new TourCoreTypeRooms] : $tourCoreTypeRooms,
            'tourNight' => $tourNight,
            'additionalServiceSearchModel' => $additionalServiceSearchModel,
            'additionalServiceDataProvider' => $additionalServiceDataProvider,
        ]);
    }

    /**
     * Updates an existing TourCore model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws InvalidConfigException
     */
    public function actionUpdate($id)
    {
        $model = $this->findNotDeletedModel($id);
        $modelTourHotels = $model->tourHotels ?: [new TourHotel()];
        foreach ($modelTourHotels as $modelTourHotel) {
            $modelTourHotel->scenario = TourHotel::SCENARIO_UPDATE_TOUR;
        }

        $tourCoreVoucherInfo = $model->tourCoreVoucherInfo;
        $tourCoreProgram = $model->tourCoreProgram;
        $tourCoreGallery = $model->tourCoreGallery;
        $tourCoreServices = $model->tourCoreServices;
        $tourCoreMark = $model->tourCoreMark;
        $tourCoreCountryFrom = $model->tourCoreCountryFrom;
        $tourCoreCountryTo = $model->tourCoreCountryTo;
        $tourCoreCityTo = $model->tourCoreCityTo;
        $tourCoreTypeRooms = $model->tourCoreTypeRooms;
        $tourCoreCityFrom = $model->tourCoreCityFrom;

        $additionalServiceSearchModel = new AdditionalServiceSearch();
        $additionalServiceDataProvider = $additionalServiceSearchModel->searchForTour();

        if ($model->load(Yii::$app->request->post())) {
            $tourCoreVoucherInfoOldIDs = ArrayHelper::map($tourCoreVoucherInfo, 'id', 'id');
            $tourCoreProgramOldIDs = ArrayHelper::map($tourCoreProgram, 'id', 'id');
            $tourCoreGalleryOldIDs = ArrayHelper::map($tourCoreGallery, 'id', 'id');
            $tourCoreServicesOldIDs = ArrayHelper::map($tourCoreServices, 'id', 'id');
            $tourCoreMarkOldIDs = ArrayHelper::map($tourCoreMark, 'id', 'id');

            $tourCoreVoucherInfo = DynamicFormModel::createMultiple(TourCoreVoucherInfo::classname(), $tourCoreVoucherInfo);
            $tourCoreProgram = DynamicFormModel::createMultiple(TourCoreProgram::classname(), $tourCoreProgram);
            $tourCoreGallery = DynamicFormModel::createMultiple(TourCoreGallery::classname(), $tourCoreGallery);
            $tourCoreServices = DynamicFormModel::createMultiple(TourCoreServices::classname(), $tourCoreServices);
            $tourCoreMark = DynamicFormModel::createMultiple(TourCoreMark::classname(), $tourCoreMark);
            $tourCoreTypeRooms = DynamicFormModel::createMultiple(TourCoreTypeRooms::classname(), $tourCoreTypeRooms);

            Model::loadMultiple($tourCoreVoucherInfo, Yii::$app->request->post());
            Model::loadMultiple($tourCoreProgram, Yii::$app->request->post());
            Model::loadMultiple($tourCoreGallery, Yii::$app->request->post());
            Model::loadMultiple($tourCoreServices, Yii::$app->request->post());
            Model::loadMultiple($tourCoreMark, Yii::$app->request->post());
            Model::loadMultiple($tourCoreTypeRooms, Yii::$app->request->post());

            $tourCoreVoucherInfoDeletedIDs = array_diff($tourCoreVoucherInfoOldIDs, array_filter(ArrayHelper::map($tourCoreVoucherInfo, 'id', 'id')));
            $tourCoreProgramDeletedIDs = array_diff($tourCoreProgramOldIDs, array_filter(ArrayHelper::map($tourCoreProgram, 'id', 'id')));
            $tourCoreGalleryDeletedIDs = array_diff($tourCoreGalleryOldIDs, array_filter(ArrayHelper::map($tourCoreGallery, 'id', 'id')));
            $tourCoreServicesDeletedIDs = array_diff($tourCoreServicesOldIDs, array_filter(ArrayHelper::map($tourCoreServices, 'id', 'id')));
            $tourCoreMarkDeletedIDs = array_diff($tourCoreMarkOldIDs, array_filter(ArrayHelper::map($tourCoreMark, 'id', 'id')));
            $tourCoreTypeRoomsOldIDs = ArrayHelper::map($model->tourCoreTypeRooms, 'id', 'id');
            $tourCoreTypeRoomsDeletedIDs = array_diff($tourCoreTypeRoomsOldIDs, array_filter(ArrayHelper::map($tourCoreTypeRooms, 'id', 'id')));

            foreach ($tourCoreGallery as $key => &$item) {
                $item->imageFile = UploadedFile::getInstance($item, "[$key]src");
                $item->tour_core_id = $model->id;

                if ($item->imageFile) {
                    $item->upload();
                } else {
                    $item->src = $item->getOldAttribute('src');
                }
                $item->save();
            }

            foreach ($tourCoreProgram as $key => &$item) {
                $item->imageFile = UploadedFile::getInstance($item, "[$key]img");
                $item->tour_core_id = $model->id;

                if ($item->imageFile) {
                    $item->upload();
                } else {
                    $item->img = $item->getOldAttribute('img');
                }
                $item->save();
            }

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $tourCoreVoucherInfo, $tourCoreServices, $tourCoreMark, $tourCoreTypeRooms
                );

                if (Model::validateMultiple($allModels)) {
                    $model->imageFile = UploadedFile::getInstance($model, 'img');
                    $model->tourImageFile = UploadedFile::getInstance($model, 'tour_img');
                    if ($model->imageFile) {
                        $model->upload();
                    } else {
                        $model->img = $model->getOldAttribute('img');
                    }

                    if ($model->tourImageFile) {
                        $model->uploadTourImage();
                    } else {
                        $model->tour_img = $model->getOldAttribute('tour_img');
                    }

                    $model->is_flight = Yii::$app->request->post('TourCore')['is_flight'][0];
                    $model->uploadTourLogo()
                        ->uploadTourEnLogo()
                        ->uploadMeetingSignImg()
                        ->save(false);

                    $tourNights = Yii::$app->request->post('TourCore')['number_of_nights'];
                    $model->setTourNight(TourNight::findOrCreate($tourNights));

                    $hotels = Yii::$app->request->post('TourHotel')['hotel_id'];
                    TourHotel::deleteAll(['tour_core_id' => $id]);
                    $hotels = !empty($hotels) ? $hotels : [];
                    foreach ($hotels as $hotel) {
                        (new TourHotel(['hotel_id' => $hotel, 'tour_core_id' => $id]))->save();
                    }

                    $tourCoreCountryFromIds = Yii::$app->request->post('TourCoreCountryFrom')['country_id'];
                    TourCoreCountryFrom::deleteAll(['tour_core_id' => $id, 'type' => TourCoreCountry::TYPE_FROM]);
                    foreach ($tourCoreCountryFromIds as $item) {
                        (new TourCoreCountryFrom(['country_id' => $item, 'tour_core_id' => $id]))->save();
                    }

                    $tourCoreCountryToIds = Yii::$app->request->post('TourCoreCountryTo')['country_id'];
                    TourCoreCountryTo::deleteAll(['tour_core_id' => $id, 'type' => TourCoreCountry::TYPE_TO]);
                    foreach ($tourCoreCountryToIds as $item) {
                        (new TourCoreCountryTo(['country_id' => $item, 'tour_core_id' => $id]))->save();
                    }

                    $tourCoreCityFromIds = Yii::$app->request->post('TourCoreCityFrom')['city_id'];
                    TourCoreCityFrom::deleteAll(['tour_core_id' => $id, 'type' => TourCoreCity::TYPE_FROM]);
                    foreach ($tourCoreCityFromIds as $item) {
                        (new TourCoreCityFrom(['city_id' => $item, 'tour_core_id' => $id]))->save();
                    }

                    $tourCoreCityToIds = Yii::$app->request->post('TourCoreCityTo')['city_id'];
                    TourCoreCityTo::deleteAll(['tour_core_id' => $id, 'type' => TourCoreCity::TYPE_TO]);
                    foreach ($tourCoreCityToIds as $item) {
                        (new TourCoreCityTo(['city_id' => $item, 'tour_core_id' => $id]))->save();
                    }

                    foreach ($tourCoreTypeRooms as $item) {
                        $item->tour_id = $id;
                    }

                    if (!empty($tourCoreVoucherInfoDeletedIDs)) {
                        TourCoreVoucherInfo::deleteAll(['id' => $tourCoreVoucherInfoDeletedIDs]);
                    }
                    if (!empty($tourCoreProgramDeletedIDs)) {
                        TourCoreProgram::deleteAll(['id' => $tourCoreProgramDeletedIDs]);
                    }
                    if (!empty($tourCoreGalleryDeletedIDs)) {
                        foreach ($tourCoreGalleryDeletedIDs as $tourCoreGalleryDeletedID) {
                            $modelTourCoreGallery = TourCoreGallery::findOne($tourCoreGalleryDeletedID);
                            $modelTourCoreGallery->deleteImage();
                        }
                        TourCoreGallery::deleteAll(['id' => $tourCoreGalleryDeletedIDs]);
                    }
                    if (!empty($tourCoreServicesDeletedIDs)) {
                        TourCoreServices::deleteAll(['id' => $tourCoreServicesDeletedIDs]);
                    }
                    if (!empty($tourCoreMarkDeletedIDs)) {
                        TourCoreMark::deleteAll(['id' => $tourCoreMarkDeletedIDs]);
                    }
                    if (!empty($tourCoreTypeRoomsDeletedIDs)) {
                        TourCoreTypeRooms::deleteAll(['id' => $tourCoreTypeRoomsDeletedIDs]);
                    }

                    foreach ($allModels as $i => $lModel) {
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

        $modelTourCore = $this->findModel($id);
        $searchModel = new TourSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $modelTourCore->getTours());
        $tourNight = TourNight::find()->all();

        return $this->render('update', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modelTourHotels' => $modelTourHotels,
            'tourCoreVoucherInfo' => (empty($tourCoreVoucherInfo)) ? [new TourCoreVoucherInfo] : $tourCoreVoucherInfo,
            'tourCoreProgram' => (empty($tourCoreProgram)) ? [new TourCoreProgram] : $tourCoreProgram,
            'tourCoreGallery' => (empty($tourCoreGallery)) ? [new TourCoreGallery] : $tourCoreGallery,
            'tourCoreServices' => (empty($tourCoreServices)) ? [new TourCoreServices] : $tourCoreServices,
            'tourCoreMark' => (empty($tourCoreMark)) ? [new TourCoreMark] : $tourCoreMark,
            'tourCoreCountryFrom' => (empty($tourCoreCountryFrom)) ? [new TourCoreCountryFrom] : $tourCoreCountryFrom,
            'tourCoreCountryTo' => (empty($tourCoreCountryTo)) ? [new TourCoreCountryTo] : $tourCoreCountryTo,
            'tourCoreCityFrom' => (empty($tourCoreCityFrom)) ? [new TourCoreCityFrom] : $tourCoreCityFrom,
            'tourCoreCityTo' => (empty($tourCoreCityTo)) ? [new TourCoreCityTo] : $tourCoreCityTo,
            'tourCoreTypeRooms' => (empty($tourCoreTypeRooms)) ? [new TourCoreTypeRooms] : $tourCoreTypeRooms,
            'tourNight' => $tourNight,
            'additionalServiceSearchModel' => $additionalServiceSearchModel,
            'additionalServiceDataProvider' => $additionalServiceDataProvider,
        ]);
    }

    /**
     * Deletes an existing TourCore model.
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
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);

        $allModelsTourCore = count(TourCore::find()->where(['is_deleted' => null])->all());

        $referrerUrl = Yii::$app->getRequest()->getReferrer();

        if ($allModelsTourCore <= 20) {
            return $this->redirect(['index']);
        } elseif (strpos($referrerUrl, 'view')) {
            return $this->redirect(['index']);
        } else {
            return $this->redirect($referrerUrl ?: ['index']);
        }
    }

    public function actionDeleteSelectTour()
    {
        $selectedItems = Yii::$app->request->post('selection', []);

        foreach ($selectedItems as $selectedItem) {
            $model = $this->findModel($selectedItem);
            $model->is_deleted = $model::IS_DELETED;
            $model->save(false);
        }

        $referrerUrl = Yii::$app->getRequest()->getReferrer();

        return $this->redirect($referrerUrl);
    }

    /**
     * Finds the TourCore model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TourCore the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TourCore::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the not deleted TourCore model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TourCore the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findNotDeletedModel($id)
    {
        $model = TourCore::findOne($id);

        if ($model !== null && $model->is_deleted === null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     *
     * For support this DocBlock install
     * @link https://plugins.jetbrains.com/plugin/9927-deep-assoc-completion
     *
     * @param array $models = [
     *     'model' => ActiveRecord,
     *     $anyKey => [
     *         integer => ActiveRecord
     *     ],
     * ]
     * @param bool $create
     * @return boolean
     * @throws InvalidConfigException
     */
    protected function saveModel(&$models, $create = false)
    {
        if (!($models['model'] instanceof yii\db\ActiveRecord)) {
            throw new InvalidConfigException('The "models[\'model\']" property must be set and must extend from "yii\\db\\ActiveRecord".');
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $allModels = [$models['model']];
            $deleted = [];

            /**
             * @var ActiveRecord[] $arrayOfModels
             * @var string $name
             */
            foreach ($models as $name => &$arrayOfModels) {
                if ($name == 'model') {
                    continue;
                }

                /**
                 * @var ActiveRecord $class
                 */
                $class = get_class($arrayOfModels[0]);
                $oldIDs = ArrayHelper::map($arrayOfModels, 'id', 'id');
                $arrayOfModels = DynamicFormModel::createMultiple($class, ($create) ? [] : $arrayOfModels);
                Model::loadMultiple($arrayOfModels, Yii::$app->request->post());
                $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($arrayOfModels, 'id', 'id')));
                if (!empty($deletedIDs)) {
                    $deleted[$class] = array_diff($oldIDs, array_filter(ArrayHelper::map($arrayOfModels, 'id', 'id')));
                }
                $allModels = array_merge($allModels, $arrayOfModels);
            }

            if (Model::validateMultiple($allModels)) {
                $models['model']->save(false);
                $id = $models['model']->id;

                /**
                 * @var ActiveRecord[] $arrayOfModels
                 * @var string $name
                 */
                foreach ($models as $name => &$arrayOfModels) {
                    if ($name == 'model') {
                        continue;
                    }

                    foreach ($arrayOfModels as $model) {
                        $model->tour_id = $id;
                        $model->save(false);
                    }

                    foreach ($deleted as $class => $ids) {
                        $class::deleteAll(['id' => $ids]);
                    }
                }
                $transaction->commit();
                return true;
            }
            return false;

        } catch (Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionDeleteFile($id)
    {
        $model = $this->findModel($id);

        unlink(__DIR__ . '/' . $model->getImgPath());

        $model->img = '';
        $model->save();

        $this->redirect(['tour-core/update', 'id' => $id]);
    }

    public function actionDeleteTourFile($id)
    {
        $model = $this->findModel($id);

        unlink(__DIR__ . '/' . $model->getTourImgPath());

        $model->tour_img = '';
        $model->save();

        $this->redirect(['tour-core/update', 'id' => $id]);
    }

    public function actionDeleteTourLogo($id)
    {
        $model = $this->findModel($id);

        unlink(__DIR__ . '/' . $model->getTourLogoPath());

        $model->logo = '';
        $model->save();

        $this->redirect(['tour-core/update', 'id' => $id]);
    }

    public function actionCopy($id)
    {
        $modelTourCore = $this->findModel($id);

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $cloneModelTourCoreAttributes = $modelTourCore->getAttributes(null, ['id']);
            $cloneModelTourCore = new TourCore($cloneModelTourCoreAttributes);
            $cloneModelTourCore->save(false);

            foreach ($modelTourCore->tours as $tour) {
                $this->copyTour($tour, $cloneModelTourCore->id);
            }

            foreach ($modelTourCore->tourCoreFlightRoutes as $tourCoreFlightRoute) {
                $cloneTourCoreFlightRoute = $tourCoreFlightRoute->getAttributes();
                unset($cloneTourCoreFlightRoute['id']);
                $cloneTourCoreFlightRoute['tour_id'] = $cloneModelTourCore->id;
                $cloneTourCoreFlightRoute = new TourCoreFlightRoute($cloneTourCoreFlightRoute);
                $cloneTourCoreFlightRoute->save(false);
            }

            foreach ($modelTourCore->tourCoreGallery as $tourCoreGallery) {
                $cloneTourCoreGallery = $tourCoreGallery->getAttributes();
                unset($cloneTourCoreGallery['id']);
                $cloneTourCoreGallery['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourCoreGallery = new TourCoreGallery($cloneTourCoreGallery);
                $cloneTourCoreGallery->save(false);
            }

            foreach ($modelTourCore->tourCoreHotels as $tourCoreHotel) {
                $cloneTourCoreHotel = $tourCoreHotel->getAttributes();
                unset($cloneTourCoreHotel['id']);
                $cloneTourCoreHotel['tour_id'] = $cloneModelTourCore->id;
                $cloneTourCoreHotel = new TourCoreHotel($cloneTourCoreHotel);
                $cloneTourCoreHotel->save(false);
            }

            foreach ($modelTourCore->tourCoreProgram as $tourCoreProgram) {
                $cloneTourCoreProgram = $tourCoreProgram->getAttributes();
                unset($cloneTourCoreProgram['id']);
                $cloneTourCoreProgram['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourCoreProgram = new TourCoreProgram($cloneTourCoreProgram);
                $cloneTourCoreProgram->save(false);
            }

            foreach ($modelTourCore->tourCoreTransferRoutes as $tourCoreTransferRoute) {
                $cloneTourCoreTransferRoute = $tourCoreTransferRoute->getAttributes();
                unset($cloneTourCoreTransferRoute['id']);
                $cloneTourCoreTransferRoute['tour_id'] = $cloneModelTourCore->id;
                $cloneTourCoreTransferRoute = new TourCoreTransferRoute($cloneTourCoreTransferRoute);
                $cloneTourCoreTransferRoute->save(false);
            }

            foreach ($modelTourCore->tourHotels as $tourHotel) {
                $cloneTourHotel = $tourHotel->getAttributes();
                unset($cloneTourHotel['id']);
                $cloneTourHotel['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourHotel = new TourHotel($cloneTourHotel);
                $cloneTourHotel->save(false);
            }

            foreach ($modelTourCore->tourCoreVoucherInfo as $tourCoreVoucherInfo) {
                $cloneTourCoreVoucherInfo = $tourCoreVoucherInfo->getAttributes();
                unset($cloneTourCoreVoucherInfo['id']);
                $cloneTourCoreVoucherInfo['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourCoreVoucherInfo = new TourCoreVoucherInfo($cloneTourCoreVoucherInfo);
                $cloneTourCoreVoucherInfo->save(false);
            }

            foreach ($modelTourCore->tourCoreServices as $tourCoreServices) {
                $cloneTourCoreServices = $tourCoreServices->getAttributes();
                unset($cloneTourCoreServices['id']);
                $cloneTourCoreServices['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourCoreServices = new TourCoreServices($cloneTourCoreServices);
                $cloneTourCoreServices->save(false);
            }

            foreach ($modelTourCore->tourCoreMark as $tourCoreMark) {
                $cloneTourCoreMark = $tourCoreMark->getAttributes();
                unset($cloneTourCoreMark['id']);
                $cloneTourCoreMark['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourCoreMark = new TourCoreMark($cloneTourCoreMark);
                $cloneTourCoreMark->save(false);
            }

            foreach ($modelTourCore->tourCoreCountry as $tourCoreCountry) {
                $cloneTourCoreCountry = $tourCoreCountry->getAttributes();
                unset($cloneTourCoreCountry['id']);
                $cloneTourCoreCountry['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourCoreCountry = new TourCoreCountry($cloneTourCoreCountry);
                $cloneTourCoreCountry->save(false);
            }

            foreach ($modelTourCore->tourCoreCity as $tourCoreCity) {
                $cloneTourCoreCity = $tourCoreCity->getAttributes();
                unset($cloneTourCoreCity['id']);
                $cloneTourCoreCity['tour_core_id'] = $cloneModelTourCore->id;
                $cloneTourCoreCity = new TourCoreCity($cloneTourCoreCity);
                $cloneTourCoreCity->save(false);
            }

            foreach ($modelTourCore->tourCoreTypeRooms as $tourCoreTypeRooms) {
                $cloneTourCoreTypeRooms = $tourCoreTypeRooms->getAttributes();
                unset($cloneTourCoreTypeRooms['id']);
                $cloneTourCoreTypeRooms['tour_id'] = $cloneModelTourCore->id;
                $cloneTourCoreTypeRooms = new TourCoreTypeRooms($cloneTourCoreTypeRooms);
                $cloneTourCoreTypeRooms->save(false);
            }

            if (!is_dir(Yii::getAlias('@frontend') . '/web/uploads/tour_core/' . $modelTourCore->id)) {
                BaseFileHelper::createDirectory(
                    Yii::getAlias('@frontend') . '/web/uploads/tour_core/' . $modelTourCore->id
                );
            }

            BaseFileHelper::copyDirectory(
                Yii::getAlias('@frontend') . '/web/uploads/tour_core/' . $modelTourCore->id,
                Yii::getAlias('@frontend') . '/web/uploads/tour_core/' . $cloneModelTourCore->id
            );

            $transaction->commit();

            $this->redirect(['tour-core/index']);
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionGetNewOrders()
    {
        $tourCount = $this->getOrderCount();
        $excursionCount = $this->getExcursionRequestCount();
        $transfersCount = $this->getTransferOrderCount();
        $visaCount = $this->getVisaOrderCount();
        $hotelCount = $this->getHotelOrderCount();

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return $this->asJson([
            'tourCount' => $tourCount,
            'excursionOrdersCount' => $excursionCount,
            'transfersCount' => $transfersCount,
            'visaOrdersCount' => $visaCount,
            'hotelOrdersCount' => $hotelCount
        ]);
    }

    public function actionAjaxDisplayUpdate()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isAjax) {
            $additionalServiceId = Yii::$app->request->post('additional_service_id');
            $tourCoreId = Yii::$app->request->post('tour_core_id');
            $checked = Yii::$app->request->post('checked');

            $modelTourCoreAdditionalService = TourCoreAdditionalService::find()->where([
                'additional_service_id' => $additionalServiceId,
                'tour_core_id' => $tourCoreId,
            ])->one();

            $modelTourCoreAdditionalService = $modelTourCoreAdditionalService ?? new TourCoreAdditionalService();
            $modelTourCoreAdditionalService->enabled = $checked === 'true' ? 1 : 0;
            $modelTourCoreAdditionalService->additional_service_id = $additionalServiceId;
            $modelTourCoreAdditionalService->tour_core_id = $tourCoreId;
            $modelTourCoreAdditionalService->save();

            return ['success' => true, $modelTourCoreAdditionalService];
        }

        return ['success' => false, 'error' => 'Invalid request'];
    }

    private function getOrderCount()
    {
        return (new Query())->from('order')
            ->leftJoin('user', 'user.id = order.user_id')
            ->where([
                'order.status' => Order::STATUS_WAIT_MODERATOR,
                'user.status' => User::STATUS_ACTIVE
            ])
            ->orWhere([
                'order.status' => Order::STATUS_WAIT_PAID,
                'order.created_at' => new \yii\db\Expression('order.updated_at'),
                'user.status' => User::STATUS_ACTIVE,
            ])
            ->count();
    }

    private function getTransferOrderCount()
    {
        return (new Query())->from('transfer_order')
            ->leftJoin('user', 'user.id = transfer_order.user_id')
            ->where([
                'transfer_order.status' => TransferOrder::STATUS_WAIT_MODERATOR,
                'user.status' => User::STATUS_ACTIVE
            ])
            ->count();
    }

    private function getExcursionRequestCount()
    {
        return (new Query())->from('excursion_requests')
            ->leftJoin('user', 'user.id = excursion_requests.user_id')
            ->where([
                'excursion_requests.status' => ExcursionRequest::STATUS_WAIT_MODERATOR,
                'user.status' => User::STATUS_ACTIVE
            ])
            ->count();
    }

    private function getVisaOrderCount()
    {
        return (new Query())->from('visa_order')
            ->leftJoin('user', 'user.id = visa_order.user_id')
            ->where([
                'visa_order.status' => VisaOrder::STATUS_WAIT_MODERATOR,
                'user.status' => User::STATUS_ACTIVE
            ])
            ->count();
    }

    private function getHotelOrderCount()
    {
        return (new Query())->from('hotel_order')
            ->leftJoin('user', 'user.id = hotel_order.user_id')
            ->where([
                'hotel_order.status' => HotelOrder::STATUS_WAIT_MODERATOR,
                'user.status' => User::STATUS_ACTIVE
            ])
            ->count();
    }
}
