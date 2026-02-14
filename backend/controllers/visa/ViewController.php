<?php

namespace backend\controllers\visa;

use common\components\SubscriptionCheckBehavior;
use Yii;
use common\models\RBAC;
use common\models\visa\VisaViewInfoAdvantage;
use common\models\visa\VisaViewInfoExtra;
use common\models\visa\VisaViewInfoPopup;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\visa\VisaViewCountry;
use common\models\visa\VisaView;
use backend\models\search\visa\VisaViewSearch;
use common\models\DynamicFormModel;
use yii\base\Model;
use yii\web\UploadedFile;

/**
 * ViewController implements the CRUD actions for VisaView model.
 */
class ViewController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_VISA],
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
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
     * Lists all VisaView models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new VisaViewSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single VisaView model.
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
     * Creates a new VisaView model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new VisaView();
        $modelVisaViewCountry = new VisaViewCountry();

        $visaViewInfoAdvantages = $model->visaViewInfoAdvantages;
        $visaViewInfoExtra = $model->visaViewInfoExtra;
        $visaViewInfoPopup = $model->visaViewInfoPopup;

        if ($model->load(Yii::$app->request->post())) {
            $visaViewInfoAdvantages = DynamicFormModel::createMultiple(VisaViewInfoAdvantage::classname(), $visaViewInfoAdvantages);
            $visaViewInfoExtra = DynamicFormModel::createMultiple(VisaViewInfoExtra::classname(), $visaViewInfoExtra);
            $visaViewInfoPopup = DynamicFormModel::createMultiple(VisaViewInfoPopup::classname(), $visaViewInfoPopup);

            Model::loadMultiple($visaViewInfoAdvantages, Yii::$app->request->post());
            Model::loadMultiple($visaViewInfoExtra, Yii::$app->request->post());
            Model::loadMultiple($visaViewInfoPopup, Yii::$app->request->post());

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $visaViewInfoAdvantages, $visaViewInfoExtra, $visaViewInfoPopup);

                if ($model->validate()) {
                    $model->save(false);

                    $model->imageFile = UploadedFile::getInstance($model, 'img');
                    if ($model->imageFile) {
                        $model->upload();
                        $model->save(false);
                    }

                    foreach ($visaViewInfoAdvantages as $item) {
                        $item->visa_view_id = $model->id;
                    }
                    foreach ($visaViewInfoExtra as $item) {
                        $item->visa_view_id = $model->id;
                    }
                    foreach ($visaViewInfoPopup as $item) {
                        $item->visa_view_id = $model->id;
                    }
                }

                if (Model::validateMultiple($allModels)) {
                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }

                    $countryIds = Yii::$app->request->post('VisaViewCountry')['visa_country_id'];
                    foreach ($countryIds as $countryId) {
                        $modelVisaViewCountry = new VisaViewCountry();
                        $modelVisaViewCountry->visa_country_id = $countryId;
                        $modelVisaViewCountry->visa_view_id = $model->id;
                        $modelVisaViewCountry->save();
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('create', [
            'model' => $model,
            'modelVisaViewCountry' => $modelVisaViewCountry,
            'visaViewInfoAdvantages' => (empty($visaViewInfoAdvantages)) ? [new VisaViewInfoAdvantage] : $visaViewInfoAdvantages,
            'visaViewInfoExtra' => (empty($visaViewInfoExtra)) ? [new VisaViewInfoExtra] : $visaViewInfoExtra,
            'visaViewInfoPopup' => (empty($visaViewInfoPopup)) ? [new VisaViewInfoPopup] : $visaViewInfoPopup,
        ]);
    }

    /**
     * Updates an existing VisaView model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelVisaViewCountry = new VisaViewCountry();
        $visaViewInfoAdvantages = $model->visaViewInfoAdvantages;
        $visaViewInfoExtra = $model->visaViewInfoExtra;
        $visaViewInfoPopup = $model->visaViewInfoPopup;

        if ($model->load(Yii::$app->request->post())) {
            $visaViewInfoAdvantagesOldIDs = ArrayHelper::map($visaViewInfoAdvantages, 'id', 'id');
            $visaViewInfoExtraOldIDs = ArrayHelper::map($visaViewInfoExtra, 'id', 'id');
            $visaViewInfoPopupOldIDs = ArrayHelper::map($visaViewInfoPopup, 'id', 'id');

            $visaViewInfoAdvantages = DynamicFormModel::createMultiple(VisaViewInfoAdvantage::classname(), $visaViewInfoAdvantages);
            $visaViewInfoExtra = DynamicFormModel::createMultiple(VisaViewInfoExtra::classname(), $visaViewInfoExtra);
            $visaViewInfoPopup = DynamicFormModel::createMultiple(VisaViewInfoPopup::classname(), $visaViewInfoPopup);

            Model::loadMultiple($visaViewInfoAdvantages, Yii::$app->request->post());
            Model::loadMultiple($visaViewInfoExtra, Yii::$app->request->post());
            Model::loadMultiple($visaViewInfoPopup, Yii::$app->request->post());

            $visaViewInfoAdvantagesDeletedIDs = array_diff($visaViewInfoAdvantagesOldIDs, array_filter(ArrayHelper::map($visaViewInfoAdvantages, 'id', 'id')));
            $visaViewInfoExtraDeletedIDs = array_diff($visaViewInfoExtraOldIDs, array_filter(ArrayHelper::map($visaViewInfoExtra, 'id', 'id')));
            $visaViewInfoPopupDeletedIDs = array_diff($visaViewInfoPopupOldIDs, array_filter(ArrayHelper::map($visaViewInfoPopup, 'id', 'id')));

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allModels = [$model];
                $allModels = array_merge($allModels, $visaViewInfoAdvantages, $visaViewInfoExtra, $visaViewInfoPopup);

                if (Model::validateMultiple($allModels)) {
                    $model->save(false);

                    $model->imageFile = UploadedFile::getInstance($model, 'img');
                    if ($model->imageFile) {
                        $model->upload();
                    } else {
                        $model->img = $model->getOldAttribute('img');
                    }

                    if (!empty($visaViewInfoAdvantagesDeletedIDs)) {
                        VisaViewInfoAdvantage::deleteAll(['id' => $visaViewInfoAdvantagesDeletedIDs]);
                    }
                    if (!empty($visaViewInfoExtraDeletedIDs)) {
                        VisaViewInfoExtra::deleteAll(['id' => $visaViewInfoExtraDeletedIDs]);
                    }
                    if (!empty($visaViewInfoPopupDeletedIDs)) {
                        VisaViewInfoPopup::deleteAll(['id' => $visaViewInfoPopupDeletedIDs]);
                    }

                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }
                }

                $countryIds = Yii::$app->request->post('VisaViewCountry')['visa_country_id'];
                VisaViewCountry::deleteAll(['visa_view_id' => $model->id]);
                foreach ($countryIds as $countryId) {
                    $modelVisaViewCountry = new VisaViewCountry();
                    $modelVisaViewCountry->visa_country_id = $countryId;
                    $modelVisaViewCountry->visa_view_id = $model->id;
                    $modelVisaViewCountry->save();
                }

                $transaction->commit();
                return $this->redirect(['view', 'id' => $model->id]);
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('update', [
            'model' => $model,
            'modelVisaViewCountry' => $modelVisaViewCountry,
            'visaViewInfoAdvantages' => (empty($visaViewInfoAdvantages)) ? [new VisaViewInfoAdvantage] : $visaViewInfoAdvantages,
            'visaViewInfoExtra' => (empty($visaViewInfoExtra)) ? [new VisaViewInfoExtra] : $visaViewInfoExtra,
            'visaViewInfoPopup' => (empty($visaViewInfoPopup)) ? [new VisaViewInfoPopup] : $visaViewInfoPopup,
        ]);
    }

    /**
     * Deletes an existing VisaView model.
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
     * Finds the VisaView model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return VisaView the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = VisaView::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
