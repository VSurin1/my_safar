<?php

namespace backend\controllers;

use common\components\SubscriptionCheckBehavior;
use common\models\InstallmentEmails;
use common\models\RBAC;
use Yii;
use yii\base\Exception;
use yii\base\Model;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use common\models\DynamicFormModel;
use kartik\depdrop\DepDropAction;
use Throwable;
use yii\base\InvalidConfigException;
use yii\db\ActiveRecord;
use yii\db\StaleObjectException;
use backend\models\search\Installment as InstallmentSearch;

class InstallmentController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new InstallmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        $modelInstallmentRequest = $this->findModelInstallmentRequest($id);

        return $this->render('view', [
            'modelInstallmentRequest' => $modelInstallmentRequest,
        ]);
    }

    public function actionSettings()
    {
        $model = InstallmentEmails::find()->all();

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            
            if ($this->saveEmails($postData, $model)) {
                Yii::$app->session->setFlash('success', 'Данные успешно сохранены');
                $this->refresh();
            } else {
                Yii::$app->session->setFlash('error', 'Сохранение не удалось');
            }
        }

        return $this->render('settings', [
            'model' => (empty($model)) ? [new InstallmentEmails] : $model,
        ]);
    }

    private function saveEmails($postData, $model)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $model = InstallmentEmails::find()->all();
            $postData = Yii::$app->request->post();
            $itemsToDelete = [];

            foreach ($model as $key => $item) {
                if (isset($postData['InstallmentEmails'][$key])) {
                    $item->attributes = $postData['InstallmentEmails'][$key];
                    $existingItem = InstallmentEmails::findOne($item->id);

                    if ($existingItem) {
                        $existingItem->attributes = $item->attributes;
                        $existingItem->save();
                    }
                } else {
                    $itemsToDelete[] = $item->id;
                }
            }

            if (isset($postData['InstallmentEmails'])) {
                foreach ($postData['InstallmentEmails'] as $key => $emailData) {
                    $existingItem = InstallmentEmails::findOne(['id' => $emailData['id']]);
                    if (!$existingItem) {
                        $newEmail = new InstallmentEmails();
                        $newEmail->attributes = $emailData;
                        $newEmail->save();
                    }
                }
            }

            if (!empty($itemsToDelete)) {
                InstallmentEmails::deleteAll(['id' => $itemsToDelete]);
            }

            $transaction->commit();
            return $this->refresh();
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
        }

    }

    protected function findModelInstallmentRequest($id): ?InstallmentSearch
    {
        if (($model = InstallmentSearch::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}