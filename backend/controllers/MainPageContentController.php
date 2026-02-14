<?php

namespace backend\controllers;

use common\models\MainPageContent;
use Yii;
use yii\base\Exception;
use yii\filters\AccessControl;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MainPageContentController implements the CRUD actions for Order model.
 */
class MainPageContentController extends Controller
{

    /**
     * @return mixed
     */
    public function actionIndex($id = 1)
    {
        $model = MainPageContent::findOne($id) ?? new MainPageContent();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('index', [
            'model' => $model
        ]);
    }

}
