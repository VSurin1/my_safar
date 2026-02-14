<?php

namespace backend\controllers;

use common\components\SubscriptionCheckBehavior;
use common\models\api\Token;
use common\models\AuthAssignment;
use Yii;
use backend\models\AgentSettings;
use common\models\RBAC;
use common\models\referral\Referral;
use common\models\UserTransaction;
use pheme\settings\models\BaseSetting;
use common\models\User;
use backend\models\search\User as UserSearch;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\httpclient\Client;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
{
    function actions()
    {
        return [
            'update-default-percentage' => [
                'class' => 'pheme\settings\SettingsAction',
                'modelClass' => AgentSettings::class,
                'section' => 'agent',
                'viewName' => 'agent-settings',
            ],
        ];
    }

    public function beforeAction($action)
    {
        /**
         * Need to make sure the settings module init
         * Without this give error after save settings
         */
        if ($action->id == 'update-default-percentage') {
            Yii::$app->getModule('settings')->init();
        }
        return parent::beforeAction($action);
    }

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
                        'actions' => [
                            'index', 'view', 'update', 'update-percent', 'confirm', 'ban', 'unban', 'make-manager',
                            'make-admin', 'make-writer', 'make-top-manager', 'make-user', 'make-accountant', 'delete', 'active-agent', 'delete-all'
                        ],
                        'roles' => [RBAC::PERMISSION_BACKEND_USERS]
                    ],
                    [
                        'allow' => true,
                        'actions' => ['referral'],
                        'roles' => [RBAC::ROLE_ADMIN],
                        'matchCallback' => function ($rule, $action) {
                            $user = Yii::$app->user;
                            return $user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                $user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION);
                        }
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'confirm' => ['POST'],
                    'to-up-balance' => ['POST'],
                    'ban' => ['POST'],
                    'unban' => ['POST'],
                    'make-manager' => ['POST'],
                    'make-user' => ['POST'],
                    'make-admin' => ['POST'],
                    'make-top-manager' => ['POST'],
                    'make-accountant' => ['POST'],
                    'make-writer' => ['POST'],
                    'delete' => ['POST'],
                    'active-agent' => ['POST'],
                    'delete-all' => ['POST']
                ],
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    /**
     * Lists all User models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $dataProvider = new ActiveDataProvider([
            'query' => UserTransaction::find()->where(['user_id' => $id])->orderBy(['id' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        $model = $this->findModel($id);

        if (Yii::$app->request->isPost) {
            UserTransaction::balanceUp($id);

            if (!empty(Yii::$app->request->post('User')['password_hash'])) {
                $model->setPassword(Yii::$app->request->post('User')['password_hash']);
                $model->save();

                Yii::$app->session->setFlash('success', ['title' => 'Пароль был успешно изменен']);
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('view', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'modelUserTransaction' => new UserTransaction(),
        ]);
    }

    public function actionReferral()
    {
        $model = BaseSetting::findOne(['key' => Referral::BONUS_KEY]);
        if (empty($model)) {
            $model = new BaseSetting([
                'type' => 'float',
                'section' => 'referral',
                'active' => 1,
                'key' => 'referral_bonus',
            ]);

            $model->save();
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Цена поменялась']);
        }

        return $this->render('referral', ['model' => $model]);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdatePercent($id)
    {
        $model = $this->findModel($id)->agentGeneralInformation;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->user_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionConfirm($id)
    {
        $this->findModel($id)->confirm();
        return $this->redirect(['index']);
    }

    public function actionActiveAgent($id)
    {
        $this->findModel($id)->activeAgent();
        return $this->redirect(['index']);
    }

    public function actionBan($id)
    {
        $this->findModel($id)->ban();
        return $this->redirect(['index']);
    }

    public function actionUnban($id)
    {
        $this->findModel($id)->unban();
        return $this->redirect(['index']);
    }

    public function actionMakeManager($id)
    {
        $this->findModel($id)->makeManager();
        return $this->redirect(['index']);
    }

    public function actionMakeAdmin($id)
    {
        $this->findModel($id)->makeAdmin();
        return $this->redirect(['index']);
    }

    public function actionMakeWriter($id)
    {
        $this->findModel($id)->makeWriter();
        return $this->redirect(['index']);
    }

    public function actionMakeUser($id)
    {
        $this->findModel($id)->makeUser();
        return $this->redirect(['index']);
    }

    public function actionMakeTopManager($id)
    {
        $this->findModel($id)->makeTopManager();
        return $this->redirect(['index']);
    }

    public function actionMakeAccountant($id)
    {
        $this->findModel($id)->makeAccountant();
        return $this->redirect(['index']);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $token = Token::createToken();
        $client = new Client();

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl('https://wts.online/api/v1/user-email/delete')
            ->setHeaders([
                'Authorization' => "Bearer " . $token['token'],
                'Accept' => 'application/json'
            ])
            ->setFormat(Client::FORMAT_JSON)
            ->setData([
                'email' => $this->findModel($id)->email,
            ])
            ->send();

        if (!$response->isOk) {
            Yii::error('Request failed: ' . $response->statusCode);
            throw new \yii\web\HttpException($response->statusCode, 'Request failed');
        }

        AuthAssignment::deleteAll(['user_id' => $id]);
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    public function actionDeleteAll()
    {
        foreach (Yii::$app->request->post('ids') as $id) {
            $token = Token::createToken();
            $client = new Client();

            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl('https://wts.online/api/v1/user-email/delete')
                ->setHeaders([
                    'Authorization' => "Bearer " . $token['token'],
                    'Accept' => 'application/json'
                ])
                ->setFormat(Client::FORMAT_JSON)
                ->setData([
                    'email' => $this->findModel($id)->email,
                ])
                ->send();

            if (!$response->isOk) {
                Yii::error('Request failed: ' . $response->statusCode);
                throw new \yii\web\HttpException($response->statusCode, 'Request failed');
            }

            $this->findModel($id)->delete();
        }

        return $this->redirect(['index']);
    }
    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}