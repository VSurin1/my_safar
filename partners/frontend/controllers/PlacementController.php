<?php

namespace partners\frontend\controllers;

use common\models\PaRoomTypePlacement;
use partners\frontend\models\search\PaRoomTypePlacementSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Управление турами
 */
class PlacementController extends Controller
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

    public function actionIndex()
    {
        $this->view->title = 'Размещения';

        $searchModel = new PaRoomTypePlacementSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new PaRoomTypePlacement model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $this->view->title = 'Добавление размещения';

        $model = new PaRoomTypePlacement(['partner_id' => Yii::$app->user->identity->id]);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех']);
            return $this->redirect(['update', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PaRoomTypePlacement model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $this->view->title = 'Редактирование размещения';

        $model = $this->findModel($id, false);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех']);
            return $this->redirect(['update', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing PaRoomTypePlacement model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);

        return $this->redirect(['index']);
    }

    /**
     * Finds the PaRoomTypePlacement model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @param bool $withDeleted Default get all items
     * @return PaRoomTypePlacement the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $withDeleted = true)
    {
        $request = PaRoomTypePlacement::find()->where(['id' => $id]);

        if ($withDeleted === false) {
            $request->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        $model = $request->one();

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}