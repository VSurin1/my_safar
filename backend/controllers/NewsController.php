<?php

namespace backend\controllers;

use backend\models\search\NewsSearch;
use common\models\News;
use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;

class NewsController extends Controller
{
    /**
     * Lists all Page models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new NewsSearch();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new News();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $images = UploadedFile::getInstances($model, 'image');
            $this->upload($images, $model, 'image');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'type' => Yii::$app->request->get('type') ?? 1
        ]);
    }


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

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
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        return $this->redirect(['index', 'type' => $model->type]);
    }





    private function upload($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/news/' . $model->id . '/';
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

    private function findModel($id)
    {
        if (($model = News::findOne($id)) !== null) {
            return $model;
        }
    }

}