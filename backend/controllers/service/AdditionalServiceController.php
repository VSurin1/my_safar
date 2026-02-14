<?php

namespace backend\controllers\service;

use common\models\service\AdditionalServiceGallery;
use common\models\tour\TourCoreGallery;
use Yii;
use common\models\service\AdditionalService;
use common\models\service\search\AdditionalServiceSearch;
use common\models\DynamicFormModel;
use yii\base\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

/**
 * AdditionalServiceController implements the CRUD actions for AdditionalService model.
 */
class AdditionalServiceController extends Controller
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
        ];
    }

    /**
     * Lists all AdditionalService models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AdditionalServiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AdditionalService model.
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
     * Creates a new AdditionalService model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new AdditionalService();
        $additionalServiceGallery = $model->additionalServiceGallery;

        if ($model->load(Yii::$app->request->post())) {
            $additionalServiceGallery = DynamicFormModel::createMultiple(AdditionalServiceGallery::classname(), $additionalServiceGallery);

            Model::loadMultiple($additionalServiceGallery, Yii::$app->request->post());

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $additionalServiceGallery);

                if ($model->validate()) {
                    $model->save();

                    foreach ($additionalServiceGallery as $key => &$item) {
                        $item->imageFile = UploadedFile::getInstance($item, "[$key]src");

                        if ($item->imageFile) {
                            $item->additional_service_id = $model->id;
                            $item->upload();
                        }
                    }

                    foreach ($additionalServiceGallery as $item) {
                        $item->additional_service_id = $model->id;
                    }

                    if (Model::validateMultiple($allModels)) {
                        foreach ($allModels as $i => $lModel) {
                            $lModel->save(false);
                        }

                        $transaction->commit();
                        return $this->redirect(['update', 'id' => $model->id]);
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
            'additionalServiceGallery' => (empty($additionalServiceGallery)) ? [new AdditionalServiceGallery] : $additionalServiceGallery,
        ]);
    }

    /**
     * Updates an existing AdditionalService model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $additionalServiceGallery = $model->additionalServiceGallery;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $additionalServiceGalleryOldIDs = ArrayHelper::map($additionalServiceGallery, 'id', 'id');

            $additionalServiceGallery = DynamicFormModel::createMultiple(AdditionalServiceGallery::classname(), $additionalServiceGallery);

            Model::loadMultiple($additionalServiceGallery, Yii::$app->request->post());

            $additionalServiceGalleryDeletedIDs = array_diff($additionalServiceGalleryOldIDs, array_filter(ArrayHelper::map($additionalServiceGallery, 'id', 'id')));

            foreach ($additionalServiceGallery as $key => &$item) {
                $item->imageFile = UploadedFile::getInstance($item, "[$key]src");
                $item->additional_service_id = $model->id;

                if ($item->imageFile) {
                    $item->upload();
                } else {
                    $item->src = $item->getOldAttribute('src');
                }
                $item->save();
            }

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $modelAdditionalService = [$model];

                if (Model::validateMultiple($modelAdditionalService)) {
                    if (!empty($additionalServiceGalleryDeletedIDs)) {
                        foreach ($additionalServiceGalleryDeletedIDs as $additionalServiceGalleryDeletedID) {
                            $additionalServiceGallery = AdditionalServiceGallery::findOne($additionalServiceGalleryDeletedID);
                            $additionalServiceGallery->deleteImage();
                        }
                        AdditionalServiceGallery::deleteAll(['id' => $additionalServiceGalleryDeletedIDs]);
                    }

                    foreach ($modelAdditionalService as $i => $lModel) {
                        $lModel->save(false);
                    }

                    $transaction->commit();
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'additionalServiceGallery' => (empty($additionalServiceGallery)) ? [new AdditionalServiceGallery] : $additionalServiceGallery,
        ]);
    }

    /**
     * Deletes an existing AdditionalService model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    public function actionAjaxDisplayUpdate()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isAjax) {
            $id = Yii::$app->request->post('id');
            $checked = Yii::$app->request->post('checked');
            $name = Yii::$app->request->post('name');
            $model = $this->findModel($id);

            $model->$name = $checked === 'true' ? 1 : 0;
            $model->save();
            return ['success' => true, $model];
        }

        return ['success' => false, 'error' => 'Invalid request'];
    }

    /**
     * Finds the AdditionalService model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AdditionalService the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AdditionalService::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
