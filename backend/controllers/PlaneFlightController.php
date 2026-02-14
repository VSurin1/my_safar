<?php

namespace backend\controllers;

use common\models\Airport;
use common\models\PlaceClass;
use common\models\PlaneFlightPlace;
use common\models\RBAC;
use Yii;
use common\models\PlaneFlight;
use backend\models\search\PlaneFlight as PlaneFlightSearch;
use yii\base\ErrorException;
use yii\base\Model;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PlaneFlightController implements the CRUD actions for PlaneFlight model.
 */
class PlaneFlightController extends Controller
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
                        'roles' => [RBAC::PERMISSION_MANAGE_PLANE_FLIGHT]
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

    /**
     * Lists all PlaneFlight models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new PlaneFlightSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'airports' => Airport::getArrayForDropdown(),
            'statuses' => PlaneFlight::getStatuses(),
        ]);
    }

    /**
     * Displays a single PlaneFlight model.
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
     * Creates a new PlaneFlight model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @throws \ErrorException
     * @throws \Throwable
     * @throws \yii\db\Exception
     * @throws \yii\db\StaleObjectException
     */
    public function actionCreate()
    {
        $model = new PlaneFlight();
        $classes = PlaceClass::getArrayForDropdown();
        $places = self::getClasses($classes);

        if ($model->load(Yii::$app->request->post()) && self::saveModel($model, $places)) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'airports' => Airport::getArrayForDropdown(),
            'statuses' => PlaneFlight::getStatuses(),
            'places' => $places,
            'classes' => $classes,
        ]);
    }

    /**
     * Updates an existing PlaneFlight model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \ErrorException
     * @throws \Throwable
     * @throws \yii\db\Exception
     * @throws \yii\db\StaleObjectException
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $classes = PlaceClass::getArrayForDropdown();
        $places = self::getClasses($classes, $id);

        if ($model->load(Yii::$app->request->post()) && self::saveModel($model, $places)) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'airports' => Airport::getArrayForDropdown(),
            'statuses' => PlaneFlight::getStatuses(),
            'places' => $places,
            'classes' => $classes,
        ]);
    }

    /**
     * Deletes an existing PlaneFlight model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * @param $planeFlight PlaneFlight
     * @param $places PlaneFlightPlace[]
     * @return bool
     * @throws \ErrorException
     * @throws \Throwable
     * @throws \yii\db\Exception
     * @throws \yii\db\StaleObjectException
     */
    protected static function saveModel($planeFlight, $places)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($planeFlight->save()) {
                Model::loadMultiple($places, Yii::$app->request->post());
                $error = false;
                foreach ($places as $place) {
                    if ($place->place_count != 0) {
                        if ($place->validate()) {
                            $planeFlight->link('planeFlightPlaces', $place);
                        } else {
                            $error = true;
                        }
                    } else {
                        $place->place_count = 0;
                        if ($place->id) {
                            $place->delete();
                        }
                    }
                }

                if ($error) {
                    throw new ErrorException('validation-error');
                } else {
                    $transaction->commit();
                    return true;
                }
            }
        } catch (\ErrorException $e) {
            $transaction->rollBack();
            if ($e->getMessage() !== 'validation-error') {
                throw $e;
            }
            return false;
        }
        return false;
    }

    /**
     * @param $classes []
     * @param $id integer
     * @return PlaneFlightPlace[]
     */
    protected static function getClasses($classes, $id = null)
    {
        /* @var $places PlaneFlightPlace[] */
        if ($id) {
            $places = PlaneFlightPlace::find()->where(['plane_flight_id' => $id])->indexBy('placeClass.title')->all();
        } else {
            $places = [];
        }
        foreach ($classes as $id => $class) {
            if (!isset($places[$class])) {
                $places[$class] = new PlaneFlightPlace(['place_class_id' => $id, 'scenario' => PlaneFlightPlace::SCENARIO_CREATE_FLIGHT]);
            } else {
                $places[$class]->scenario = PlaneFlightPlace::SCENARIO_CREATE_FLIGHT;
            }
        }
        return $places;
    }

    /**
     * Finds the PlaneFlight model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return PlaneFlight the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = PlaneFlight::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
