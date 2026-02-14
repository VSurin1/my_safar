<?php

namespace backend\controllers\blog;

use common\components\SubscriptionCheckBehavior;
use common\models\RBAC;
use Yii;
use common\models\blog\BlogSettings;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * SettingsController implements the CRUD actions for BlogSettings model.
 */
class SettingsController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION, RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }
    /**
     * Updates an existing BlogSettings model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionIndex()
    {
        $model = $this->findModelByTypeMain();

        if ($model->load(Yii::$app->request->post()) && $model->upload()->save()) {
            return $this->redirect(['/blog/settings']);
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    /**
     * Finds the BlogSettings model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @return BlogSettings the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelByTypeMain()
    {
        $model = BlogSettings::findOne(['type' => BlogSettings::TYPE_MAIN]);
        return $model ?? new BlogSettings(['type' => BlogSettings::TYPE_MAIN]);
    }
}
