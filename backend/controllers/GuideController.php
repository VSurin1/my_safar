<?php
namespace backend\controllers;

use backend\models\search\guide\GuideSearch;;

use common\models\DynamicFormModel;
use common\models\guide\Guide;
use common\models\guide\GuideItem;
use common\models\tour\TourCoreVoucherInfo;
use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class GuideController extends Controller
{
    /**
     * Lists all TourCore models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new GuideSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new Guide();
        $modelGuideItems = [new GuideItem];

        if (!Yii::$app->request->post('status')) {
            $model->status = 0;
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $images = UploadedFile::getInstances($model, 'leader_group_photo');
            $this->upload($images, $model, 'leader_group_photo');


            // Галерея
            $galleryFiles = UploadedFile::getInstances($model, 'galleryFiles');
            $path = Yii::getAlias('@frontend/web/uploads/guides/' . $model->id . '/');
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }

            foreach ($galleryFiles as $file) {
                $filename = uniqid() . '.' . $file->extension;
                if ($file->saveAs($path . $filename)) {
                    $model->addToGallery($filename);
                }
            }
            $model->save(false);

            $modelGuideItemsRelation = DynamicFormModel::createMultiple(GuideItem::classname(), $model->guideItems);
            Model::loadMultiple($modelGuideItemsRelation, Yii::$app->request->post());

            if (Yii::$app->request->post('GuideItem')) {
                foreach (Yii::$app->request->post('GuideItem') as $i => $lModel) {
                    $modelGuideItemsRelation[$i]->guide_id = $model->id;
                }
            }

            foreach ($modelGuideItemsRelation as $i => $lModel) {
                $lModel->save(false);
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'modelGuideItems' => $modelGuideItems,
        ]);
    }


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelGuideItems = $model->guideItems;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $images = UploadedFile::getInstances($model, 'leader_group_photo');
            $this->upload($images, $model, 'leader_group_photo');

            // Галерея
            $galleryFiles = UploadedFile::getInstances($model, 'galleryFiles');
            $path = Yii::getAlias('@frontend/web/uploads/guides/' . $model->id . '/');
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }

            foreach ($galleryFiles as $file) {
                $filename = uniqid() . '.' . $file->extension;
                if ($file->saveAs($path . $filename)) {
                    $model->addToGallery($filename); // метод в модели Guide
                }
            }

            $model->save(false);

            $oldIDs = ArrayHelper::map($modelGuideItems, 'id', 'id');
            $modelGuideItems = DynamicFormModel::createMultiple(GuideItem::classname(), $modelGuideItems);
            DynamicFormModel::loadMultiple($modelGuideItems, Yii::$app->request->post());
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelGuideItems, 'id', 'id')));

            $modelGuideItemsRelation = DynamicFormModel::createMultiple(GuideItem::classname(), $model->guideItems);
            Model::loadMultiple($modelGuideItemsRelation, Yii::$app->request->post());

            if (Yii::$app->request->post('GuideItem')) {
                foreach (Yii::$app->request->post('GuideItem') as $i => $lModel) {
                    $modelGuideItemsRelation[$i]->guide_id = $model->id;
                }
            }

            foreach ($modelGuideItemsRelation as $i => $lModel) {
                $lModel->save(false);
            }

            if (! empty($deletedIDs)) {
                GuideItem::deleteAll(['id' => $deletedIDs]);
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'modelGuideItems' => (empty($modelGuideItems)) ? [new GuideItem] : $modelGuideItems,
            'model' => $model,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $modelGuideItems = $model->guideItems;

        return $this->render('view', [
            'modelGuideItems' => $modelGuideItems,
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);

        return $this->redirect(['index']);
    }

    public function actionDeleteGalleryImage($id, $file)
    {
        $model = $this->findModel($id);
        $path = Yii::getAlias('@frontend/web/uploads/guides/' . $model->id . '/' . $file);

        if (file_exists($path)) {
            unlink($path);
        }

        $model->removeFromGallery($file);
        $model->save(false);

        return $this->asJson(['success' => true]);
    }

    private function upload($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/guides/' . $model->id . '/';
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

    public function findModel($id)
    {
        if (($model = Guide::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}