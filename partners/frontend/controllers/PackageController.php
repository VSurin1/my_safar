<?php

namespace partners\frontend\controllers;

use common\models\Package;
use common\models\PackageCountry;
use partners\frontend\models\search\PackageSearch;
use common\models\DynamicFormModel;
use Yii;
use yii\base\Model;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Управление турами
 */
class PackageController extends Controller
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
        $this->view->title = 'Пакеты';

        $searchModel = new PackageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $this->view->title = 'Добавление пакета';

        $modelPackage = new Package(['partner_id' => Yii::$app->user->id]);
        $modelsPackageCountry = [new PackageCountry];

        if ($modelPackage->load(Yii::$app->request->post())) {
            $modelsPackageCountry = DynamicFormModel::createMultiple(PackageCountry::classname());
            Model::loadMultiple($modelsPackageCountry, Yii::$app->request->post());

            if ($modelPackage->validate()) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $modelPackage->save(false)) {
                        /* @var $modelPackageCountry PackageCountry */
                        foreach ($modelsPackageCountry as $modelPackageCountry) {
                            $modelPackageCountry->package_id = $modelPackage->id;
                            if (!$modelPackageCountry->validate() || !($flag = $modelPackageCountry->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }

                    if ($flag) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', ['title' => 'Успех']);
                        return $this->redirect(['update', 'id' => $modelPackage->id]);
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                }
            }
        }

        return $this->render('create', [
            'model' => $modelPackage,
            'packageCountry' => $modelsPackageCountry,
        ]);
    }

    public function actionUpdate($id)
    {
        $this->view->title = 'Редактирование пакета';

        $modelPackage = $this->findModel($id, false);
        $modelsPackageCountry = $modelPackage->packageCountry;

        if ($modelPackage->load(Yii::$app->request->post())) {
            $packageCountryOldIDs = ArrayHelper::map($modelsPackageCountry, 'id', 'id');
            $modelsPackageCountry = DynamicFormModel::createMultiple(PackageCountry::classname(), $modelsPackageCountry);
            Model::loadMultiple($modelsPackageCountry, Yii::$app->request->post());
            $modelsPackageCountryDeletedIDs = array_diff($packageCountryOldIDs, array_filter(ArrayHelper::map($modelsPackageCountry, 'id', 'id')));

            if ($modelPackage->validate()) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($flag = $modelPackage->save(false)) {
                        if (!empty($modelsPackageCountryDeletedIDs)) {
                            PackageCountry::deleteAll(['id' => $modelsPackageCountryDeletedIDs]);
                        }

                        /* @var $modelPackageCountry PackageCountry */
                        foreach ($modelsPackageCountry as $modelPackageCountry) {
                            $modelPackageCountry->package_id = $modelPackage->id;
                            if (!$modelPackageCountry->validate() || !($flag = $modelPackageCountry->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }

                    if ($flag) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', ['title' => 'Успех']);
                        return $this->redirect(['update', 'id' => $modelPackage->id]);
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                }
            }
        }

        return $this->render('update', [
            'model' => $modelPackage,
            'packageCountry' => !empty($modelsPackageCountry) ? $modelsPackageCountry : [new PackageCountry],
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = $model::IS_DELETED;
        $model->save(false);

        Yii::$app->session->setFlash('success', ['title' => 'Успех']);

        return $this->redirect(['index']);
    }


    /**
     * Finds the Package model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @param bool $withDeleted Default get all items
     * @return Package the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $withDeleted = true)
    {
        $request = Package::find()
            ->where(['id' => $id, 'partner_id' => Yii::$app->user->identity->id]);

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