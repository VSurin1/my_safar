<?php

namespace backend\controllers;

use common\components\SubscriptionCheckBehavior;
use common\models\CityType;
use common\models\Country;
use common\models\RBAC;
use kartik\depdrop\DepDropAction;
use Yii;
use common\models\City;
use backend\models\search\City as CitySearch;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\base\Model;

/**
 * CityController implements the CRUD actions for City model.
 */
class CityController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_TOUR]
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'update', 'view', 'create', 'delete'],
                        'roles' => [RBAC::PERMISSION_BACKEND_LOGIN]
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
                    return City::find()->select(['id', 'title as name'])->where(['country_id' => $parents[0]])->asArray()->all();
                }
            ],
        ]);
    }

    /**
     * Lists all City models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CitySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'countries' => Country::getArrayForDropdown()
        ]);
    }

    /**
     * Lists all City models.
     * @return mixed
     */
    public function actionTourIndex()
    {
        $searchModel = new CitySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, ['{{%city_type}}.type' => CityType::TYPE_TOUR]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'countries' => Country::getArrayForDropdown()
        ]);
    }

    /**
     * Displays a single City model.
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
     * Creates a new City model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new City();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'countries' => Country::getArrayForDropdown()
        ]);
    }

    /**
     * Updates an existing City model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $cityType = $model->cityType;

        if ($model->load(Yii::$app->request->post())) {
            $cityTypeOldIDs = ArrayHelper::map($cityType, 'id', 'id');
            $cityType = $this->loadCityType();
            $cityTypeDeletedIDs = array_diff($cityTypeOldIDs, array_filter(ArrayHelper::map($cityType, 'id', 'id')));

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $cityType);
                $model->save(false);

                foreach ($cityType as &$item) {
                    $item->city_id = $model->id;
                }

                if (Model::validateMultiple($allModels)) {
                    if (!empty($cityTypeDeletedIDs)) {
                        CityType::deleteAll(['id' => $cityTypeDeletedIDs]);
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

        return $this->render('update', [
            'model' => $model,
            'countries' => Country::getArrayForDropdown(),
            'cityType' => (empty($cityType)) ? [new CityType] : $cityType,
        ]);
    }

    /**
     * Deletes an existing City model.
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
     * Finds the City model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return City the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = City::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function loadCityType()
    {
        $cityType = [];

        if (Yii::$app->request->post('CityType') && !empty(Yii::$app->request->post('CityType')['type'])) {
            foreach (Yii::$app->request->post('CityType')['type'] as $item) {
                $cityType[] = new CityType(['type' => $item]);
            }
        }

        return $cityType;
    }
}
