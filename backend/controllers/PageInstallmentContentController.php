<?php

namespace backend\controllers;

use common\models\PageInstallmentContent;
use Yii;
use yii\base\Exception;
use yii\filters\AccessControl;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PageInstallmentContentController implements the CRUD actions for Order model.
 */
class PageInstallmentContentController extends Controller
{

    /**
     * @return mixed
     */
    public function actionIndex($id = 1)
    {
        $model = PageInstallmentContent::findOne($id) ?? new PageInstallmentContent();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('index', [
            'model' => $model
        ]);
    }

}
