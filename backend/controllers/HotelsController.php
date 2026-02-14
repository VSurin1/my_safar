<?php

namespace backend\controllers;

use backend\models\search\BedSearch;
use backend\models\search\Hotel as HotelSearch;
use backend\models\search\HotelRoom as HotelRoomSearch;
use backend\models\search\ParamsSearch;
use backend\models\search\HotelReviewsSearch;
use common\models\Hotel;
use common\models\hotel\HotelNear;
use common\models\hotel\HotelNearItem;
use common\models\hotel\HotelParams;
use common\models\hotel\HotelRestaurant;
use common\models\hotel\HotelSpa;
use common\models\hotel\HotelTopParams;
use common\models\hotel\Param;
use common\models\hotel\room\Bed;
use common\models\hotel\room\RoomAboutParam;
use common\models\hotel\room\RoomAdviceItem;
use common\models\hotel\room\RoomBed;
use common\models\hotel\room\RoomImage;
use common\models\hotel\room\RoomNear;
use common\models\hotel\room\RoomNearItem;
use common\models\hotel\room\RoomQa;
use common\models\HotelImage;
use common\models\HotelReviews;
use common\models\HotelRoom;
use common\models\Resort;
use common\models\hotel\room\RoomDaysRange;
use Yii;
use yii\base\DynamicModel;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use common\components\SubscriptionCheckBehavior;

class HotelsController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    /**
     * Lists all Hotel models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new HotelSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new Hotel();
        $hotelParams = [new HotelParams];
        $resorts = Resort::getResortForDropdown();
        $hotelPlacesNearby = $model->hotelNear;
        $hotelTopParams = [new HotelTopParams];
        $modelHotelImage = new HotelImage();
        $modelHotelRestaurant = new HotelRestaurant();
        $modelHotelSpa = new HotelSpa();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $modelHotelImage->imageFiles = UploadedFile::getInstances($modelHotelImage, 'imageFiles');
            $modelHotelImage->upload($model->id);

            $mainImage = UploadedFile::getInstances($model, 'main_image');
            $this->upload($mainImage, $model, 'main_image');

            $aboutSmallImage = UploadedFile::getInstances($model, 'about_small_image');
            $this->upload($aboutSmallImage, $model, 'about_small_image');

            $aboutBigImage = UploadedFile::getInstances($model, 'about_big_image');
            $this->upload($aboutBigImage, $model, 'about_big_image');

            if (isset(Yii::$app->request->post()['HotelRestaurant']) && !empty(Yii::$app->request->post()['HotelRestaurant']['title'])) {
                $modelHotelRestaurant->title = Yii::$app->request->post()['HotelRestaurant']['title'];
                $modelHotelRestaurant->description = Yii::$app->request->post()['HotelRestaurant']['description'];
                $modelHotelRestaurant->hotel_id = $model->id;
                $modelHotelRestaurant->save();

                $modelHotelRestaurant->restImage = UploadedFile::getInstances($modelHotelRestaurant, 'image');
                $modelHotelRestaurant->upload($model->id);
            }

            if (isset(Yii::$app->request->post()['HotelSpa']) && !empty(Yii::$app->request->post()['HotelSpa']['title'])) {
                $modelHotelSpa->title = Yii::$app->request->post()['HotelSpa']['title'];
                $modelHotelSpa->description = Yii::$app->request->post()['HotelSpa']['description'];
                $modelHotelSpa->hotel_id = $model->id;
                $modelHotelSpa->save();

                $modelHotelSpa->spaImage = UploadedFile::getInstances($modelHotelSpa, 'image');
                $modelHotelSpa->upload($model->id);
            }

            if (isset(Yii::$app->request->post()['HotelNear'])) {
                $nearbyOldIDs = ArrayHelper::map($hotelPlacesNearby, 'id', 'id');
                $nearbyItemsOldIDs = [];

                $existingNearbyIDs = [];
                $existingNearbyItemIDs = [];
                foreach (Yii::$app->request->post()['HotelNear'] as $index => $hotelNear) {
                    if (!isset($hotelNear['id']) || empty($hotelNear['id'])) {
                        $modelHotelNear = new HotelNear();
                        $modelHotelNear->hotel_id = $model->id;
                    } else {
                        $existingNearbyIDs[$hotelNear['id']] = (int)$hotelNear['id'];
                        $modelHotelNear = HotelNear::findOne($hotelNear['id']);

                        foreach ($modelHotelNear->items as $item) {
                            $nearbyItemsOldIDs[$item->id] = $item->id;
                        }
                    }

                    $modelHotelNear->title = $hotelNear['title'];
                    $modelHotelNear->save();

                    foreach (Yii::$app->request->post()['HotelNearItem'][$index] as $hotelNearItem) {
                        if (!isset($hotelNearItem['id'])) {
                            $modelHotelNearItem = new HotelNearItem();
                            $modelHotelNearItem->near_id = $modelHotelNear->id;
                        } else {
                            $modelHotelNearItem = HotelNearItem::findOne($hotelNearItem['id']);
                            $existingNearbyItemIDs[] = $hotelNearItem['id'];
                        }
                        $modelHotelNearItem->title = $hotelNearItem['title'];
                        $modelHotelNearItem->save();
                    }
                }

                $nearbyDeletedIDs = array_diff($nearbyOldIDs, $existingNearbyIDs);
                $nearbyItemsDeletedIDs = array_diff($nearbyItemsOldIDs, $existingNearbyItemIDs);

                if (!empty($nearbyDeletedIDs)) {
                    HotelNear::deleteAll(['id' => $nearbyDeletedIDs]);
                }

                if (!empty($nearbyItemsDeletedIDs)) {
                    HotelNearItem::deleteAll(['id' => $nearbyDeletedIDs]);
                }
            }

            if (!empty(Yii::$app->request->post()['HotelParams']['id'])) {
                foreach (Yii::$app->request->post()['HotelParams']['id'] as $hotelParam) {
                    $modelHotelParam = new HotelParams();
                    $modelHotelParam->param_id = $hotelParam;
                    $modelHotelParam->hotel_id = $model->id;
                    $modelHotelParam->save();
                }

            }

            if (Yii::$app->request->post()['HotelTopParams']['id']) {
                foreach (Yii::$app->request->post()['HotelTopParams']['id'] as $hotelTopParam) {
                    $modelHotelTopParam = new HotelTopParams();
                    $modelHotelTopParam->param_id = $hotelTopParam;
                    $modelHotelTopParam->hotel_id = $model->id;
                    $modelHotelTopParam->save();
                }
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'resorts' => $resorts,
            'modelHotelImage' => $modelHotelImage,
            'excursionDaysInfo' => [],
            'imageLinks' => '',
            'hotelParams' => (empty($hotelParams)) ? [new HotelParams] : $hotelParams,
            'hotelTopParams' => (empty($hotelTopParams)) ? new HotelTopParams : $hotelTopParams,
            'hotelPlacesNearby' => (empty($hotelPlacesNearby)) ? [new HotelNear, new HotelNear, new HotelNear, new HotelNear, new HotelNear, new HotelNear] : $hotelPlacesNearby,
            'hotelPlacesNearbyItemModel' => [new HotelNearItem],
            'modelHotelRestaurant' => (empty($modelHotelRestaurant)) ? new HotelRestaurant() : $modelHotelRestaurant,
            'modelHotelSpa' =>  (empty($modelHotelSpa)) ? new HotelSpa() : $modelHotelSpa,
        ]);
    }

    /**
     * Displays a single Hotel model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $roomSearchModel = new HotelRoomSearch(['hotel_id' => $id]);
        $roomDataProvider = $roomSearchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
            'model' => $this->findModel($id),
            'roomSearchModel' => $roomSearchModel,
            'roomDataProvider' => $roomDataProvider,
        ]);
    }

    /**
     * Updates an existing Hotel model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $resorts = Resort::getResortForDropdown();
        $modelHotelImage = new HotelImage();
        $hotelPlacesNearby = $model->hotelNear;
        $hotelParams = $model->hotelParams;
        $hotelTopParams = $model->topParams;
        $modelHotelRestaurant = (empty($model->hotelRestaurant)) ? new HotelRestaurant() : $model->hotelRestaurant;
        $modelHotelSpa = (empty($model->hotelSpa)) ? new HotelSpa() : $model->hotelSpa;

        $formModel = new DynamicModel(['imageFiles']);
        $formModel->addRule(['imageFiles'], 'required');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $modelHotelImage->imageFiles = UploadedFile::getInstances($modelHotelImage, 'imageFiles');
            $modelHotelImage->upload($id);

            $mainImage = UploadedFile::getInstances($model, 'main_image');
            $this->upload($mainImage, $model, 'main_image');

            $aboutSmallImage = UploadedFile::getInstances($model, 'about_small_image');
            $this->upload($aboutSmallImage, $model, 'about_small_image');

            $aboutBigImage = UploadedFile::getInstances($model, 'about_big_image');
            $this->upload($aboutBigImage, $model, 'about_big_image');

            if (isset(Yii::$app->request->post()['HotelRestaurant']) && !empty(Yii::$app->request->post()['HotelRestaurant']['title'])) {
                $modelHotelRestaurant->title = Yii::$app->request->post()['HotelRestaurant']['title'];
                $modelHotelRestaurant->description = Yii::$app->request->post()['HotelRestaurant']['description'];
                $modelHotelRestaurant->hotel_id = $model->id;
                $modelHotelRestaurant->save();

                $modelHotelRestaurant->restImage = UploadedFile::getInstances($modelHotelRestaurant, 'image');
                $modelHotelRestaurant->upload($id);
            }

            if (isset(Yii::$app->request->post()['HotelSpa']) && !empty(Yii::$app->request->post()['HotelSpa']['title'])) {
                $modelHotelSpa->title = Yii::$app->request->post()['HotelSpa']['title'];
                $modelHotelSpa->description = Yii::$app->request->post()['HotelSpa']['description'];
                $modelHotelSpa->hotel_id = $model->id;
                $modelHotelSpa->save();

                $modelHotelSpa->spaImage = UploadedFile::getInstances($modelHotelSpa, 'image');
                $modelHotelSpa->upload($id);
            }

            if (isset(Yii::$app->request->post()['HotelNear'])) {
                $nearbyOldIDs = ArrayHelper::map($hotelPlacesNearby, 'id', 'id');
                $nearbyItemsOldIDs = [];
                $existingNearbyIDs = [];
                $hotelParamsOldIDs = ArrayHelper::map($hotelParams, 'param_id', 'param_id');

                foreach (Yii::$app->request->post()['HotelNear'] as $index => $hotelNear) {
                    if(!isset($hotelNear['id'])) {
                        $modelHotelNear = new HotelNear();
                        $modelHotelNear->hotel_id = $model->id;
                    } else {
                        $existingNearbyIDs[$hotelNear['id']] = (int)$hotelNear['id'];
                        $modelHotelNear = HotelNear::findOne($hotelNear['id']);

                        foreach ($modelHotelNear->items as $item) {
                            $nearbyItemsOldIDs[$item->id] = $item->id;
                        }
                    }

                    $modelHotelNear->title = $hotelNear['title'];
                    $modelHotelNear->save();

                    foreach (Yii::$app->request->post()['HotelNearItem'][$index] as $hotelNearItem) {
                        if (!isset($hotelNearItem['id']) || empty($hotelNearItem['id'])) {

                            $modelHotelNearItem = new HotelNearItem();
                            $modelHotelNearItem->near_id = $modelHotelNear->id;
                        } else {
                            $modelHotelNearItem = HotelNearItem::findOne($hotelNearItem['id']);
                            $existingNearbyItemIDs[] = $hotelNearItem['id'];
                        }
                        $modelHotelNearItem->title = $hotelNearItem['title'];
                        $modelHotelNearItem->save();
                    }
                }

                $nearbyDeletedIDs = array_diff($nearbyOldIDs, $existingNearbyIDs);
                $nearbyItemsDeletedIDs = array_diff($nearbyItemsOldIDs, $existingNearbyItemIDs);

                if (!empty($nearbyDeletedIDs)) {
                    HotelNear::deleteAll(['id' => $nearbyDeletedIDs]);
                }

                if (!empty($nearbyItemsDeletedIDs)) {
                    HotelNearItem::deleteAll(['id' => $nearbyDeletedIDs]);
                }
            }

            if (!empty(Yii::$app->request->post()['HotelParams']['id'])) {
                foreach (Yii::$app->request->post()['HotelParams']['id'] as $hotelParam) {
                    $modelHotelParam = new HotelParams();
                    $modelHotelParam->param_id = $hotelParam;
                    $modelHotelParam->hotel_id = $model->id;
                    $modelHotelParam->save();

                    $existingHotelParamsIDs[$hotelParam] = (int)$hotelParam;
                }
            }

            $hotelParamsDeletedIDs = !empty($existingHotelParamsIDs)
                ? array_diff($hotelParamsOldIDs, $existingHotelParamsIDs)
                : $hotelParamsOldIDs;

            if (!empty($hotelParamsDeletedIDs)) {
                HotelParams::deleteAll(['hotel_id' => $model->id, 'param_id' => $hotelParamsDeletedIDs]);
            }

            if (Yii::$app->request->post()['HotelTopParams']['id']) {
                foreach (Yii::$app->request->post()['HotelTopParams']['id'] as $hotelTopParam) {
                    $modelHotelTopParam = new HotelTopParams();
                    $modelHotelTopParam->param_id = $hotelTopParam;
                    $modelHotelTopParam->hotel_id = $model->id;
                    $modelHotelTopParam->save();
                }
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'resorts' => $resorts,
            'modelHotelImage' => $modelHotelImage,
            'imageLinks' => $model->imageLinks,
            'hotelParams' => (empty($hotelParams)) ? [new HotelParams] : $hotelParams,
            'hotelTopParams' => (empty($hotelTopParams)) ? [new HotelTopParams] : $hotelTopParams,
            'hotelPlacesNearby' => (empty($hotelPlacesNearby)) ? [new HotelNear, new HotelNear, new HotelNear] : $hotelPlacesNearby,
            'hotelPlacesNearbyItemModel' => [new HotelNearItem],
            'modelHotelRestaurant' => (empty($modelHotelRestaurant)) ? new HotelRestaurant() : $modelHotelRestaurant,
            'modelHotelSpa' =>  (empty($modelHotelSpa)) ? new HotelSpa() : $modelHotelSpa,
        ]);
    }

    /**
     * Deletes an existing Hotel model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);

        return $this->redirect(['index']);
    }

    /**
     * Deletes an existing Bed model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDeleteBed($id)
    {
        $this->findBedModel($id)->delete();

        return $this->redirect(['beds']);
    }

    public function actionHotelParams()
    {
        $searchModel = new ParamsSearch();
        $searchModel->type = 1;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('@app/views/hotels/params/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'type' => 'hotel',
            'title' => 'Параметры отеля',
        ]);
    }

    public function actionHotelParamCreate()
    {
        $model = new Param();

        if ($model->load(Yii::$app->request->post())) {
            $model->type = 1;
            $model->save();
            return $this->redirect(['hotel-params']);
        }

        return $this->render('@app/views/hotels/params/create', [
            'model' => $model
        ]);
    }

    public function actionHotelParamsUpdate($id)
    {
        $model = Param::findOne($id);

        if ($model->load(Yii::$app->request->post())) {
            $model->save();
            return $this->redirect(['hotel-params']);
        }

        return $this->render('@app/views/hotels/params/update', [
            'model' => $model,
            'modelParamCategory' => $model->getParamCategory()
        ]);
    }

    public function actionHotelParamsDelete($id)
    {
        $model = Param::findOne($id);
        $model->delete();
        return $this->redirect(['hotel-params']);
    }

    public function actionRoomParams()
    {
        $searchModel = new ParamsSearch();
        $searchModel->type = 2;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('@app/views/hotels/params/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'type' => 'room',
            'title' => 'Параметры номера',
        ]);
    }

    public function actionRoomParamCreate()
    {
        $model = new Param();

        if ($model->load(Yii::$app->request->post())) {
            $model->type = 2;
            $model->save();
            return $this->redirect(['room-params']);
        }

        return $this->render('@app/views/hotels/params/create', [
            'model' => $model
        ]);
    }

    public function actionRoomParamsDelete($id)
    {
        $model = Param::findOne($id);
        $model->delete();
        return $this->redirect(['room-params']);
    }

    /**
     * Creates a new HotelRoom model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionCreateRoom($id)
    {
        $hotelModel = $this->findModel($id);
        $model = new HotelRoom(['hotel_id' => $id]);
        $roomImage = new RoomImage;

        $roomDaysRange = [new RoomDaysRange];
        $roomQa = [new RoomQa];
        $advice = [new RoomAdviceItem, new RoomAdviceItem, new RoomAdviceItem];
        $aboutParams = [new RoomAboutParam];
        $additionalItems = [new RoomNear, new RoomNear, new RoomNear, new RoomNear, new RoomNear, new RoomNear];
        $modelBeds = [new Bed];

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $roomImage->imageFiles = UploadedFile::getInstances($roomImage, 'imageFiles');
            $roomImage->upload($model->id, $model->hotel_id);

            $file = UploadedFile::getInstances($model, 'main_photo');
            $model->upload($file);

            if (isset(Yii::$app->request->post()['RoomAdviceItem'])) {
                $existingRoomAdviceItemsIDs = [];
                $existingRoomAdviceItemsOldIDs = [];
                if ($advice) {
                    $existingRoomAdviceItemsOldIDs = ArrayHelper::map($advice, 'id', 'id');
                }

                foreach (Yii::$app->request->post()['RoomAdviceItem'] as $roomAdviceItem) {
                    if (!empty($roomAdviceItem['id'])) {
                        $existingRoomAdviceItemsIDs[$roomAdviceItem['id']] = $roomAdviceItem['id'];
                        $modelRoomAdviceItem = RoomAdviceItem::findOne($roomAdviceItem['id']);
                    } else {
                        $modelRoomAdviceItem = new RoomAdviceItem();
                        $modelRoomAdviceItem->room_id = $model->id;
                    }

                    $modelRoomAdviceItem->title = $roomAdviceItem['title'];
                    $modelRoomAdviceItem->save();
                }

                $roomAdviceItemsDeletedIDs = array_diff($existingRoomAdviceItemsOldIDs, $existingRoomAdviceItemsIDs);
                if (!empty($roomAdviceItemsDeletedIDs)) {
                    RoomAdviceItem::deleteAll(['id' => $roomAdviceItemsDeletedIDs]);
                }
            }

            if (isset(Yii::$app->request->post()['RoomQa'])) {
                $existingRoomQaIDs = [];
                $existingRoomQaOldIDs = [];
                if ($roomQa) {
                    $existingRoomQaOldIDs = ArrayHelper::map($roomQa, 'id', 'id');
                }

                if (!empty(Yii::$app->request->post()['RoomQa'])) {
                    foreach (Yii::$app->request->post()['RoomQa'] as $roomQa) {
                        if(!empty($roomQa['id'])) {
                            $existingRoomQaIDs[$roomQa['id']] = $roomQa['id'];
                            $modelRoomQa = RoomQa::findOne($roomQa['id']);
                        } else {
                            $modelRoomQa = new RoomQa();
                            $modelRoomQa->room_id = $model->id;
                        }

                        $modelRoomQa->title = $roomQa['title'];
                        $modelRoomQa->answer = $roomQa['answer'];
                        $modelRoomQa->save();
                    }

                    $roomDaysRangeDeletedIDs = array_diff($existingRoomQaOldIDs, $existingRoomQaIDs);

                    if ($roomDaysRangeDeletedIDs) {
                        RoomQa::deleteAll(['id' => $roomDaysRangeDeletedIDs]);
                    }
                }
            }

            if (isset(Yii::$app->request->post()['RoomAboutParam'])) {
                $existingRoomAboutParamIDs = [];
                if ($aboutParams) {
                    $existingRoomAboutParamIDs = ArrayHelper::map($aboutParams, 'param_id', 'param_id');
                }

                if (!empty(Yii::$app->request->post()['RoomAboutParam']['id'])) {
                    foreach (Yii::$app->request->post()['RoomAboutParam']['id'] as $roomParam) {
                        $existingRoomAboutParamIDs[$roomParam] = $roomParam;
                        $modelRoomParam = new RoomAboutParam();
                        $modelRoomParam->param_id = $roomParam;
                        $modelRoomParam->room_id = $model->id;
                        $modelRoomParam->save();
                    }
                }
            }

            if (!empty(Yii::$app->request->post()['Bed']['id'])) {
                $existingRoomBedIDs = [];
                $roomBedOldIDs = [];
                if ($modelBeds) {
                    $roomBedOldIDs = ArrayHelper::map($modelBeds, 'id', 'id');
                }

                foreach (Yii::$app->request->post()['Bed']['id'] as $item) {
                    $existingRoomBedIDs[$item] = $item;
                    if (!$roomBedOldIDs[$item]) {
                        $modelRoomBed = new RoomBed();
                        $modelRoomBed->room_id = $model->id;
                        $modelRoomBed->bed_id = $item;
                        $modelRoomBed->save();
                    }
                }
            }

            if (isset(Yii::$app->request->post()['RoomDaysRange'])) {
                $existingRoomDaysRangeIDs = [];
                $roomDaysRangeOldIDs = [];
                if ($roomDaysRange) {
                    $roomDaysRangeOldIDs = ArrayHelper::map($roomDaysRange, 'id', 'id');
                }

                foreach (Yii::$app->request->post()['RoomDaysRange'] as $index => $item) {
                    if (empty($item['id'])) {
                        $modelRoomDaysRange = new RoomDaysRange();
                        $modelRoomDaysRange->room_id = $model->id;
                    } else {
                        $existingRoomDaysRangeIDs[$item['id']] = (int)$item['id'];
                        $modelRoomDaysRange = RoomDaysRange::findOne($item['id']);
                    }

                    $modelRoomDaysRange->date_from = $item['date_from'];
                    $modelRoomDaysRange->date_to = $item['date_to'];
                    $modelRoomDaysRange->price = $item['price'];
                    $modelRoomDaysRange->save();
                }

                $roomDaysRangeDeletedIDs = array_diff($roomDaysRangeOldIDs, $existingRoomDaysRangeIDs);
                if ($existingRoomDaysRangeIDs) {
                    RoomDaysRange::deleteAll(['id' => $roomDaysRangeDeletedIDs]);
                }
            }

            if (isset(Yii::$app->request->post()['RoomNear'])) {
                $nearbyOldIDs = ArrayHelper::map($additionalItems, 'id', 'id');
                $nearbyItemsOldIDs = [];

                $existingNearbyIDs = [];
                $existingNearbyItemIDs = [];
                foreach (Yii::$app->request->post()['RoomNear'] as $index => $roomNear) {
                    if (!isset($roomNear['id'])) {
                        $modelRoomNear = new RoomNear();
                        $modelRoomNear->room_id = $model->id;
                    } else {
                        $existingNearbyIDs[$roomNear['id']] = (int)$roomNear['id'];
                        $modelRoomNear = RoomNear::findOne($roomNear['id']);

                        foreach ($modelRoomNear->items as $item) {
                            $nearbyItemsOldIDs[$item->id] = $item->id;
                        }
                    }

                    $modelRoomNear->title = $roomNear['title'];
                    $modelRoomNear->save();

                    foreach (Yii::$app->request->post()['RoomNearItem'][$index] as $roomNearItem) {
                        if (!isset($roomNearItem['id'])) {
                            $modelRoomNearItem = new RoomNearItem();
                            $modelRoomNearItem->room_near_id = $modelRoomNear->id;
                        } else {
                            $modelRoomNearItem = RoomNearItem::findOne($roomNearItem['id']);
                            $existingNearbyItemIDs[] = $roomNearItem['id'];
                        }
                        $modelRoomNearItem->title = $roomNearItem['title'];
                        $modelRoomNearItem->save();
                    }
                }

                $nearbyDeletedIDs = array_diff($nearbyOldIDs, $existingNearbyIDs);
                $nearbyItemsDeletedIDs = array_diff($nearbyItemsOldIDs, $existingNearbyItemIDs);

                if (!empty($nearbyDeletedIDs)) {
                    RoomNear::deleteAll(['id' => $nearbyDeletedIDs]);
                }

                if (!empty($nearbyItemsDeletedIDs)) {
                    RoomNearItem::deleteAll(['id' => $nearbyDeletedIDs]);
                }
            }

            return $this->redirect(['view', 'id' => $model->hotel_id]);
        }

        return $this->render('create-room', [
            'model' => $model,
            'hotelModel' => $hotelModel,
            'roomDaysRange' => $roomDaysRange,
            'roomQa' => $roomQa,
            'advice' => $advice,
            'aboutParams' => $aboutParams,
            'additionalItems' => $additionalItems,
            'roomImage' => $roomImage,
            'modelBeds' => $modelBeds,
        ]);
    }

    /**
     * Updates an existing HotelRoom model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdateRoom($id)
    {
        $model = $this->findRoomModel($id);
        $roomQa = $model->qa;
        $advice = $model->adviceItems;
        $aboutParams = $model->aboutParams;
        $additionalItems = $model->near;
        $roomDaysRange = $model->daysRange;
        $roomImage = new RoomImage();
        $imagLinks = $model->imageLinks;
        $modelBeds = $model->beds;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $roomImage->imageFiles = UploadedFile::getInstances($roomImage, 'imageFiles');
            $roomImage->upload($model->id, $model->hotel_id);

            $file = UploadedFile::getInstances($model, 'main_photo');
            $this->uploadMainImage($file, $model, 'main_photo');

            if (isset(Yii::$app->request->post()['RoomAdviceItem'])) {
                $existingRoomAdviceItemsIDs = [];
                $existingRoomAdviceItemsOldIDs = [];
                if ($advice) {
                    $existingRoomAdviceItemsOldIDs = ArrayHelper::map($advice, 'id', 'id');
                }

                foreach (Yii::$app->request->post()['RoomAdviceItem'] as $roomAdviceItem) {
                    if (!empty($roomAdviceItem['id'])) {
                        $existingRoomAdviceItemsIDs[$roomAdviceItem['id']] = $roomAdviceItem['id'];
                        $modelRoomAdviceItem = RoomAdviceItem::findOne($roomAdviceItem['id']);
                    } else {
                        $modelRoomAdviceItem = new RoomAdviceItem();
                        $modelRoomAdviceItem->room_id = $model->id;
                    }

                    $modelRoomAdviceItem->title = $roomAdviceItem['title'];
                    $modelRoomAdviceItem->save();
                }

                $roomAdviceItemsDeletedIDs = array_diff($existingRoomAdviceItemsOldIDs, $existingRoomAdviceItemsIDs);
                if (!empty($roomAdviceItemsDeletedIDs)) {
                    RoomAdviceItem::deleteAll(['id' => $roomAdviceItemsDeletedIDs]);
                }
            }

            if (isset(Yii::$app->request->post()['RoomQa'])) {
                $existingRoomQaIDs = [];
                $existingRoomQaOldIDs = [];
                if ($roomQa) {
                    $existingRoomQaOldIDs = ArrayHelper::map($roomQa, 'id', 'id');
                }

                if (!empty(Yii::$app->request->post()['RoomQa'])) {
                    foreach (Yii::$app->request->post()['RoomQa'] as $roomQa) {
                        if (!empty($roomQa['id'])) {
                            $existingRoomQaIDs[$roomQa['id']] = $roomQa['id'];
                            $modelRoomQa = RoomQa::findOne($roomQa['id']);
                        } else {
                            $modelRoomQa = new RoomQa();
                            $modelRoomQa->room_id = $model->id;
                        }

                        $modelRoomQa->title = $roomQa['title'];
                        $modelRoomQa->answer = $roomQa['answer'];
                        $modelRoomQa->save();
                    }

                    $roomDaysRangeDeletedIDs = array_diff($existingRoomQaOldIDs, $existingRoomQaIDs);

                    if ($roomDaysRangeDeletedIDs) {
                        RoomQa::deleteAll(['id' => $roomDaysRangeDeletedIDs]);
                    }
                }
            }

            if (isset(Yii::$app->request->post()['RoomAboutParam'])) {
                $existingRoomAboutParamIDs = [];
                $existingRoomAboutParamOldIDs = [];
                if ($aboutParams) {
                    $existingRoomAboutParamOldIDs = ArrayHelper::map($aboutParams, 'param_id', 'param_id');
                }

                if (!empty(Yii::$app->request->post()['RoomAboutParam']['id'])) {
                    foreach (Yii::$app->request->post()['RoomAboutParam']['id'] as $roomParam) {
                        $existingRoomAboutParamIDs[$roomParam] = $roomParam;
                        if (!$existingRoomAboutParamOldIDs[$roomParam]) {
                            $modelRoomParam = new RoomAboutParam();
                            $modelRoomParam->param_id = $roomParam;
                            $modelRoomParam->room_id = $model->id;
                            $modelRoomParam->save();
                        }
                    }

                    $roomDaysRangeDeletedIDs = array_diff($existingRoomAboutParamOldIDs, $existingRoomAboutParamIDs);
                    if ($roomDaysRangeDeletedIDs) {
                        RoomAboutParam::deleteAll(['and', ['IN', 'id', $roomDaysRangeDeletedIDs], ['room_id' => $model->id]]);
                    }
                } else {
                    RoomAboutParam::deleteAll(['room_id' => $model->id]);
                }
            }

            if (isset(Yii::$app->request->post()['RoomDaysRange'])) {
                $existingRoomDaysRangeIDs = [];
                $roomDaysRangeOldIDs = [];
                if ($roomDaysRange) {
                    $roomDaysRangeOldIDs = ArrayHelper::map($roomDaysRange, 'id', 'id');
                }

                foreach (Yii::$app->request->post()['RoomDaysRange'] as $index => $item) {
                    if (empty($item['id'])) {
                        $modelRoomDaysRange = new RoomDaysRange();
                        $modelRoomDaysRange->room_id = $model->id;
                    } else {
                        $existingRoomDaysRangeIDs[$item['id']] = (int)$item['id'];
                        $modelRoomDaysRange = RoomDaysRange::findOne($item['id']);
                    }

                    $modelRoomDaysRange->date_from = $item['date_from'];
                    $modelRoomDaysRange->date_to = $item['date_to'];
                    $modelRoomDaysRange->price = $item['price'];
                    $modelRoomDaysRange->save();
                }

                $roomDaysRangeDeletedIDs = array_diff($roomDaysRangeOldIDs, $existingRoomDaysRangeIDs);
                if ($existingRoomDaysRangeIDs) {
                    RoomDaysRange::deleteAll(['id' => $roomDaysRangeDeletedIDs]);
                }
            }

            if (isset(Yii::$app->request->post()['RoomNear'])) {
                $nearbyOldIDs = ArrayHelper::map($additionalItems, 'id', 'id');
                $nearbyItemsOldIDs = [];

                $existingNearbyIDs = [];
                $existingNearbyItemIDs = [];
                foreach (Yii::$app->request->post()['RoomNear'] as $index => $roomNear) {
                    if (!isset($roomNear['id']) || empty($roomNear['id'])) {

                        $modelRoomNear = new RoomNear();
                        $modelRoomNear->room_id = $model->id;
                        $modelRoomNear->title = $roomNear['title'];
                        $modelRoomNear->save();
                    } else {
                        $existingNearbyIDs[$roomNear['id']] = (int)$roomNear['id'];
                        $modelRoomNear = RoomNear::findOne($roomNear['id']);

                        foreach ($modelRoomNear->items as $item) {
                            $nearbyItemsOldIDs[$item->id] = $item->id;
                        }
                        $modelRoomNear->title = $roomNear['title'];
                        $modelRoomNear->save();
                    }

                    foreach (Yii::$app->request->post()['RoomNearItem'][$index] as $roomNearItem) {
                        if (!isset($roomNearItem['id']) || empty($roomNearItem['id'])) {
                            $modelRoomNearItem = new RoomNearItem();
                            $modelRoomNearItem->room_near_id = $modelRoomNear->id;
                        } else {
                            $modelRoomNearItem = RoomNearItem::findOne($roomNearItem['id']);
                            $existingNearbyItemIDs[] = $roomNearItem['id'];
                        }
                        $modelRoomNearItem->title = $roomNearItem['title'];
                        $modelRoomNearItem->save();
                    }
                }

                $nearbyDeletedIDs = array_diff($nearbyOldIDs, $existingNearbyIDs);
                $nearbyItemsDeletedIDs = array_diff($nearbyItemsOldIDs, $existingNearbyItemIDs);

                if (!empty($nearbyDeletedIDs)) {
                    $nearbyDeletedIDs = array_keys($nearbyDeletedIDs);
                    RoomNear::deleteAll(['id' => $nearbyDeletedIDs]);

                }

                if (!empty($nearbyItemsDeletedIDs)) {
                    $nearbyItemsDeletedIDs = array_keys($nearbyItemsDeletedIDs);
                    RoomNearItem::deleteAll(['id' => $nearbyItemsDeletedIDs]);
                }
            }

            if (!empty(Yii::$app->request->post()['RoomBed']['id'])) {
                $existingRoomBedIDs = [];
                $roomBedOldIDs = [];
                if ($modelBeds) {
                    $roomBedOldIDs = ArrayHelper::map($modelBeds, 'id', 'id');
                }

                foreach (Yii::$app->request->post()['RoomBed']['id'] as $item) {
                    $existingRoomBedIDs[$item] = $item;
                    if (!$roomBedOldIDs[$item]) {
                        $modelRoomBed = new RoomBed();
                        $modelRoomBed->room_id = $model->id;
                        $modelRoomBed->bed_id = $item;
                        $modelRoomBed->save();
                    }
                }

                $roomBedDeletedIDs = array_diff($roomBedOldIDs, $existingRoomBedIDs);
                if ($existingRoomBedIDs) {
                    RoomBed::deleteAll(['id' => $roomBedDeletedIDs]);
                }
            } else {
                RoomBed::deleteAll(['room_id' => $model->id]);
            }

            return $this->redirect(['view', 'id' => $model->hotel_id]);
        }

        return $this->render('update-room', [
            'model' => $model,
            'hotelModel' => $model->hotel,
            'roomDaysRange' => (empty($roomDaysRange)) ? [new RoomDaysRange] : $roomDaysRange,
            'roomQa' => (empty($roomQa)) ? [new RoomQa] : $roomQa,
            'advice' => (empty($advice)) ? [new RoomAdviceItem] : $advice,
            'aboutParams' => (empty($aboutParams)) ? [new RoomAboutParam] : $aboutParams,
            'additionalItems' => (empty($additionalItems)) ? [new RoomNear] : $additionalItems,
            'roomImage' => (empty($roomImage)) ? new RoomImage : $roomImage,
            'imagLinks' => $imagLinks,
            'modelBeds' => (empty($modelBeds)) ? [new RoomBed] : $modelBeds,
        ]);
    }

    /**
     * Deletes an existing HotelRoom model.
     * If deletion is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDeleteRoom($id)
    {
        $model = $this->findRoomModel($id);
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);
        return $this->redirect(['view', 'id' => $model->hotel_id]);
    }

    public function actionReviews()
    {
        $searchModel = new HotelReviewsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('reviews/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Reviews model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionReviewCreate()
    {
        $model = new HotelReviews();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $clientPhoto = UploadedFile::getInstances($model, 'client_photo');
            $this->upload($clientPhoto, $model, 'client_photo');
            return $this->redirect(['hotels/review-view', 'id' => $model->id]);
        }

        return $this->render('reviews/create', [
            'model' => $model,
        ]);
    }

    public function actionReviewUpdate($id)
    {
        $model = $this->findReviewModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $clientPhoto = UploadedFile::getInstances($model, 'client_photo');
            $this->upload($clientPhoto, $model, 'client_photo');
            return $this->redirect(['hotels/review-view', 'id' => $model->id]);
        }

        return $this->render('reviews/update', [
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Reviews model.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionReviewView($id)
    {
        return $this->render('reviews/view', [
            'model' => $this->findReviewModel($id),
        ]);
    }

    public function actionBeds()
    {
        $searchModel = new BedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('beds/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreateBed()
    {
        $model = new Bed();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['hotels/view-bed', 'id' => $model->id]);
        }

        return $this->render('beds/create', [
            'model' => $model,
        ]);
    }

    public function actionUpdateBed($id)
    {
        $model = $this->findBedModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['hotels/view-bed', 'id' => $model->id]);
        }

        return $this->render('beds/update', [
            'model' => $model,
        ]);
    }

    public function actionViewBed($id)
    {
        return $this->render('beds/view', [
            'model' => $this->findBedModel($id),
        ]);
    }

    public function findBedModel($id)
    {
        if (($model = Bed::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the Hotel model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Hotel the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Hotel::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function upload($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/hotels/' . $model->id . '/';
            //$path = Yii::getAlias('@webroot') . '/images/hotels/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $images[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadHotelMainImage($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/hotels/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $images[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadMainImage($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/hotels/'. $model->hotel->id .'/rooms/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $images[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    /**
     * Finds the Hotel model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return HotelRoom the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findRoomModel($id)
    {
        if (($model = HotelRoom::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    protected function findReviewModel($id)
    {
        if (($model = HotelReviews::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}