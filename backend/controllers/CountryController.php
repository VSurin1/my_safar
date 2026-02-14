<?php

namespace backend\controllers;

use common\components\SubscriptionCheckBehavior;
use common\models\CountryType;
use common\models\ExchangeRate;
use common\models\Language;
use common\models\RBAC;
use Yii;
use common\models\Country;
use backend\models\search\Country as CountrySearch;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\base\Model;

/**
 * CountryController implements the CRUD actions for Country model.
 */
class CountryController extends Controller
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
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    /**
     * Lists all country models.
     * @return mixed
     */
    public function actionTourIndex()
    {
        $searchModel = new CountrySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, ['{{%country_type}}.type' => CountryType::TYPE_TOUR]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all Country models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CountrySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Country model.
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
     * Creates a new Country model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Country();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'languages' => Language::getArrayForDropdown(),
            'exchangeRates' => ExchangeRate::getArrayForDropdown(),
        ]);
    }

    /**
     * Updates an existing Country model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $countryType = $model->countryType;

        if ($model->load(Yii::$app->request->post())) {
            $countryTypeOldIDs = ArrayHelper::map($countryType, 'id', 'id');
            $countryType = $this->loadCountryType();
            $countryTypeDeletedIDs = array_diff($countryTypeOldIDs, array_filter(ArrayHelper::map($countryType, 'id', 'id')));

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $countryType);
                $model->save(false);

                foreach ($countryType as &$item) {
                    $item->country_id = $model->id;
                }

                if (Model::validateMultiple($allModels)) {
                    if (!empty($countryTypeDeletedIDs)) {
                        CountryType::deleteAll(['id' => $countryTypeDeletedIDs]);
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
            'languages' => Language::getArrayForDropdown(),
            'exchangeRates' => ExchangeRate::getArrayForDropdown(),
            'countryType' => (empty($countryType)) ? [new CountryType] : $countryType,
        ]);
    }

    /**
     * Deletes an existing Country model.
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
     * Finds the Country model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Country the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Country::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function loadCountryType()
    {
        $countryType = [];

        if (Yii::$app->request->post('CountryType') && !empty(Yii::$app->request->post('CountryType')['type'])) {
            foreach (Yii::$app->request->post('CountryType')['type'] as $item) {
                $countryType[] = new CountryType(['type' => $item]);
            }
        }

        return $countryType;
    }
}
