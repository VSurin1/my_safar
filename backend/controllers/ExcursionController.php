<?php

namespace backend\controllers;

use backend\models\search\ExcursionRequest;
use common\models\City;
use common\models\Country;
use common\models\DynamicFormModel;
use common\models\Excursion;
use common\models\excursion\ExcursionDaysInfo;
use common\models\excursion\ExcursionDaysRange;
use common\models\excursion\ExcursionDaysRangeRepeat;
use common\models\excursion\ExcursionGallery;
use common\models\RBAC;
use Yii;
use yii\base\Exception;
use yii\base\Model;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use backend\models\search\Excursion as ExcursionSearch;
use backend\models\search\ExcursionRequest as ExcursionRequestSearch;

class ExcursionController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_EXCURSION]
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
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new ExcursionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionRequestsIndex()
    {
        $searchModel = new ExcursionRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('request/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionRequestView($id): string
    {
        $modelExcursionRequest = $this->findModelExcursionRequest($id);

        return $this->render('request/view', [
            'modelExcursionRequest' => $modelExcursionRequest,
        ]);
    }

    /**
     * @throws Exception
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionRequestConfirm($id)
    {
        $modelExcursionRequest = $this->findModelExcursionRequest($id);
        $modelExcursionRequest->confirm();

        $this->sendEmail(
            'Ваш заказ на экскурсию подтвержден и ожидает оплату',
            $modelExcursionRequest->email,
            'emailExcursionOrderConfirm-html',
            ['modelExcursionRequest' => $modelExcursionRequest]
        );

        return $this->redirect(['excursion/request-view', 'id' => $id]);
    }

    public function actionRequestDelete($id)
    {
        $model = $this->findModelExcursionRequest($id);
        $model->delete();

        return $this->redirect(['requests-index']);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $searchModel = new ExcursionSearch();

        return $this->render('view', [
            'searchModel' => $searchModel,
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Excursion();
        $excursionGallery = $model->excursionGallery;
        $excursionDaysInfo = $model->excursionDaysInfo;
        $excursionDaysRange = $model->excursionDaysRange;
        $excursionDaysRangeRepeat = $model->excursionDaysRangeRepeat;

        if ($model->load(Yii::$app->request->post())) {
            $model->save(false);

            $excursionDaysInfo = DynamicFormModel::createMultiple(ExcursionDaysInfo::classname(), $excursionDaysInfo);
            Model::loadMultiple($excursionDaysInfo, Yii::$app->request->post());
            foreach ($excursionDaysInfo as $item) {
                $item->excursion_id = $model->id;
            }

            $excursionDaysRange = DynamicFormModel::createMultiple(ExcursionDaysRange::classname(), $excursionDaysRange);
            Model::loadMultiple($excursionDaysRange, Yii::$app->request->post());
            foreach ($excursionDaysRange as $item) {
                $item->excursion_id = $model->id;
            }

            $excursionDaysRangeRepeat = DynamicFormModel::createMultiple(ExcursionDaysRangeRepeat::classname(), $excursionDaysRangeRepeat);
            Model::loadMultiple($excursionDaysRangeRepeat, Yii::$app->request->post());
            foreach ($excursionDaysRangeRepeat as $item) {
                $item->excursion_id = $model->id;
            }

            $allModels = [$model];
            $allModels = array_merge($allModels, $excursionDaysInfo, $excursionDaysRange, $excursionDaysRangeRepeat);

            $model->image = UploadedFile::getInstance($model, 'image');
            if ($model->image) {
                $model->uploadImage();
                $model->save(false);
            }

            $model->guide_avatar = UploadedFile::getInstance($model, 'guide_avatar');
            if ($model->guide_avatar) {
                $model->uploadGuideAvatar();
                $model->save(false);
            }

            foreach ($allModels as $i => $lModel) {
                $lModel->save(false);
            }

            $excursionGallery = DynamicFormModel::createMultiple(ExcursionGallery::classname(), $excursionGallery);

            if ($excursionGallery) {
                foreach ($excursionGallery as $key => &$item) {
                    $item->excursion_id = $model->id;
                    $item->imageFile = UploadedFile::getInstance($item, "[$key]src");
                    if ($item->imageFile) {
                        $item->upload();
                    } else {
                        $item->src = $item->getOldAttribute('src');
                    }
                    $item->save(false);
                }
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'cities' => City::getArrayForDropdown(),
            'countries' => Country::getArrayForDropdown(),
            'excursionGallery' => (empty($excursionGallery)) ? [new ExcursionGallery()] : $excursionGallery,
            'excursionDaysInfo' => [new ExcursionDaysInfo()],
            'excursionDaysRange' => [new ExcursionDaysRange()],
            'excursionDaysRangeRepeat' => [new ExcursionDaysRangeRepeat()],
        ]);
    }

    /**
     * Updates an existing TourCore model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $excursionGallery = $model->excursionGallery;
        $excursionDaysInfo = $model->excursionDaysInfo;
        $excursionDaysRange = $model->excursionDaysRange;
        $excursionDaysRangeRepeat = $model->excursionDaysRangeRepeat;

        if ($model->load(Yii::$app->request->post())) {
            $transaction = \Yii::$app->db->beginTransaction();

            try {
                /* Галерея */
                $oldExcursionGalleryIDs = ArrayHelper::map($excursionGallery, 'id', 'id');
                $excursionGallery = DynamicFormModel::createMultiple(ExcursionGallery::classname(), $excursionGallery);
                Model::loadMultiple($excursionGallery, Yii::$app->request->post());
                $deletedExcursionGalleryIDs = array_diff_key($oldExcursionGalleryIDs, ArrayHelper::map($excursionGallery, 'id', 'id'));

                if ($excursionGallery) {
                    foreach ($excursionGallery as $key => &$item) {
                        $item->excursion_id = $model->id;
                        $item->imageFile = UploadedFile::getInstance($item, "[$key]src");
                        if ($item->imageFile) {
                            $item->upload();
                        } else {
                            $item->src = $item->getOldAttribute('src');
                        }

                        $item->save();
                    }
                }

                if (! empty($deletedExcursionGalleryIDs)) {
                    ExcursionGallery::deleteAll(['id' => $deletedExcursionGalleryIDs]);
                }

                /* Установка цены на даты 1 */
                $excursionDaysInfoOldIDs = ArrayHelper::map($excursionDaysInfo, 'id', 'id');
                $excursionDaysInfo = DynamicFormModel::createMultiple(ExcursionDaysInfo::classname(), $excursionDaysInfo);
                Model::loadMultiple($excursionDaysInfo, Yii::$app->request->post());
                $excursionDaysInfoDeletedIDs = array_diff_key($excursionDaysInfoOldIDs, ArrayHelper::map($excursionDaysInfo, 'id', 'id'));

                if (!empty($excursionDaysInfoDeletedIDs)) {
                    ExcursionDaysInfo::deleteAll(['id' => $excursionDaysInfoDeletedIDs]);
                }

                /* Установка цены на даты 2 */
                $excursionDaysRangeOldIDs = ArrayHelper::map($excursionDaysRange, 'id', 'id');
                $excursionDaysRange = DynamicFormModel::createMultiple(ExcursionDaysRange::classname(), $excursionDaysRange);
                Model::loadMultiple($excursionDaysRange, Yii::$app->request->post());
                $excursionDaysRangeDeletedIDs = array_diff_key($excursionDaysRangeOldIDs, ArrayHelper::map($excursionDaysRange, 'id', 'id'));

                if (!empty($excursionDaysRangeDeletedIDs)) {
                    ExcursionDaysRange::deleteAll(['id' => $excursionDaysRangeDeletedIDs]);
                }

                /* Установка цены на даты 3 */
                $excursionDaysRangeRepeatOldIDs = ArrayHelper::map($excursionDaysRangeRepeat, 'id', 'id');
                $excursionDaysRangeRepeat = DynamicFormModel::createMultiple(ExcursionDaysRangeRepeat::classname(), $excursionDaysRangeRepeat);
                Model::loadMultiple($excursionDaysRangeRepeat, Yii::$app->request->post());
                $excursionDaysRangeRepeatDeletedIDs = array_diff_key($excursionDaysRangeRepeatOldIDs, ArrayHelper::map($excursionDaysRangeRepeat, 'id', 'id'));

                if (!empty($excursionDaysRangeRepeatDeletedIDs)) {
                    ExcursionDaysRangeRepeat::deleteAll(['id' => $excursionDaysRangeRepeatDeletedIDs]);
                }

                $allModels = [$model];
                $allModels = array_merge(
                    $allModels, $excursionDaysInfo, $excursionDaysRange, $excursionDaysRangeRepeat,
                );

                /* Основная картинка */
                $model->image = UploadedFile::getInstance($model, 'image');
                if ($model->image) {
                    $model->uploadImage();
                    $model->save(false);
                } else {
                    $model->image = $model->getOldAttribute('image');
                }

                /* Аватар гида */
                $model->guide_avatar = UploadedFile::getInstance($model, 'guide_avatar');
                if ($model->guide_avatar) {
                    $model->uploadGuideAvatar();
                    $model->save(false);
                } else {
                    $model->guide_avatar = $model->getOldAttribute('guide_avatar');
                }

                /* Сохранение всех моделей */
                foreach ($allModels as $lModel) {
                    $lModel->save(false);
                }

                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'cities' => City::getArrayForDropdown(),
            'countries' => Country::getArrayForDropdown(),
            'excursionGallery' => (empty($excursionGallery)) ? [new ExcursionGallery()] : $excursionGallery,
            'excursionDaysInfo' => (empty($excursionDaysInfo)) ? [new ExcursionDaysInfo()] : $excursionDaysInfo,
            'excursionDaysRange' => (empty($excursionDaysRange)) ? [new ExcursionDaysRange()] : $excursionDaysRange,
            'excursionDaysRangeRepeat' =>  (empty($excursionDaysRangeRepeat)) ? [new ExcursionDaysRangeRepeat()] : $excursionDaysRangeRepeat,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Excursion::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    protected function findModelExcursionRequest($id): ?ExcursionRequest
    {
        if (($model = ExcursionRequest::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);

        return $this->redirect(['index']);
    }

    public function actionDeleteImageFile($id)
    {
        $model = $this->findModel($id);

        unlink(__DIR__ . '/' . $model->getImageLink());

        $model->image = '';
        $model->save();

        $this->redirect(['excursion/update', 'id' => $id]);
    }

    public function actionDeleteAvatarFile($id)
    {
        $model = $this->findModel($id);

        unlink(__DIR__ . '/' . $model->getGuideAvatarLink());

        $model->guide_avatar = '';
        $model->save();

        $this->redirect(['excursion/update', 'id' => $id]);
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