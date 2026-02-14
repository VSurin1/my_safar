<?php

namespace backend\controllers;

use backend\models\search\guide\GuideSearch;
use backend\models\search\TopOffersSearch;
use common\models\TopOffers;
use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;

class TopOffersController extends Controller
{
    /**
     * Lists all TourCore models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TopOffersSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionCreate()
    {
        $model = new TopOffers();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $images = UploadedFile::getInstances($model, 'image');
            $this->upload($images, $model, 'image');


            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = TopOffers::findOne($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $images = UploadedFile::getInstances($model, 'image');
            $this->upload($images, $model, 'image');


            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionView($id)
    {
        $model = TopOffers::findOne($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = TopOffers::findOne($id);
        $model->delete();

        return $this->redirect(['index']);
    }


    private function upload($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/top-offers/' . $model->id . '/';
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
}