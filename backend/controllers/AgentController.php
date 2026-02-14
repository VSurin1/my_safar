<?php

namespace backend\controllers;


use backend\models\search\User as UserSearch;
use common\components\SubscriptionCheckBehavior;
use common\models\agent\AgentBonus;
use common\models\agent\AgentBonusForAviaCompany;
use common\models\avia\AviaDirectionAgentPrices;
use common\models\avia\AviaDirectionService;
use common\models\DynamicFormModel;
use common\models\RBAC;
use common\models\User;
use common\models\UserTransaction;
use yii\base\Model;
use yii\db\ActiveRecord;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class AgentController extends Controller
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
                        'actions' => ['view'],
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_USERS]
                    ],
                    [
                        'allow' => true,
                        'actions' => ['bonus'],
                        'roles' => [RBAC::ROLE_ADMIN],
                        'matchCallback' => function ($rule, $action) {
                            $user = Yii::$app->user;
                            return $user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                $user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION);
                        }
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

    public function actionBonus(): string
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->searchAgent(Yii::$app->request->queryParams);

        return $this->render('bonus', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @param $id
     * @return string|Response
     * @throws NotFoundHttpException
     * @throws \Exception
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $tourAgentBonus = $this->getModelAgentBonus(AgentBonus::TYPE_TOUR, $id);
        $aviaAgentBonus = $this->getModelAgentBonus(AgentBonus::TYPE_AVIA, $id);
        $transferAgentBonus = $this->getModelAgentBonus(AgentBonus::TYPE_TRANSFER, $id);
        $visaAgentBonus = $this->getModelAgentBonus(AgentBonus::TYPE_VISA, $id);
        $agentBonusForAviaCompany = $this->getAgentBonusForAviaCompany($id);

        if (Yii::$app->request->isPost) {
            UserTransaction::balanceUp($model->id);

            if ($this->changePassword($model)) {
                return $this->redirect(['view', 'id' => $model->id]);
            };

            $transaction = Yii::$app->db->beginTransaction();
            try {
                $tourAgentBonus->loadPost(AgentBonus::TYPE_TOUR);
                $aviaAgentBonus->loadPost(AgentBonus::TYPE_AVIA);
                $transferAgentBonus->loadPost(AgentBonus::TYPE_TRANSFER);
                $visaAgentBonus->loadPost(AgentBonus::TYPE_VISA);

                $agentBonusForAviaCompanyOldIDs = ArrayHelper::map($agentBonusForAviaCompany, 'id', 'id');
                $agentBonusForAviaCompany = DynamicFormModel::createMultiple(AgentBonusForAviaCompany::classname(), $agentBonusForAviaCompany);
                Model::loadMultiple($agentBonusForAviaCompany, Yii::$app->request->post());
                $agentBonusForAviaCompanyDeletedIDs = array_diff(
                    $agentBonusForAviaCompanyOldIDs,
                    array_filter(
                        ArrayHelper::map($agentBonusForAviaCompany, 'id', 'id')
                    )
                );

                foreach ($agentBonusForAviaCompany as $model) {
                    $model->user_id = $id;
                }

                $allModels = [];
                $allModels = array_merge($allModels, [$tourAgentBonus]);
                $allModels = array_merge($allModels, [$transferAgentBonus]);
                $allModels = array_merge($allModels, [$visaAgentBonus]);
                $allModels = array_merge($allModels, [$aviaAgentBonus], $agentBonusForAviaCompany);

                if (Model::validateMultiple($allModels)) {
                    if (!empty($agentBonusForAviaCompanyDeletedIDs)) {
                        AgentBonusForAviaCompany::deleteAll(['id' => $agentBonusForAviaCompanyDeletedIDs]);
                    }

                    foreach ($allModels as $lModel) {
                        $lModel->save(false);
                    }

                    $transaction->commit();

                    return $this->redirect(['view', 'id' => $id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }

        return $this->render('view', [
            'model' => $model,
            'modelUserTransaction' => new UserTransaction(),
            'tourAgentBonus' => $tourAgentBonus,
            'aviaAgentBonus' => $aviaAgentBonus,
            'transferAgentBonus' => $transferAgentBonus,
            'visaAgentBonus' => $visaAgentBonus,
            'agentBonusForAviaCompany' => $agentBonusForAviaCompany,
        ]);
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

    /**
     * @param User $model
     * @return bool
     */
    private function changePassword(User $model): bool
    {
        if (!empty(Yii::$app->request->post('User')['password_hash'])) {
            $model->setPassword(Yii::$app->request->post('User')['password_hash']);
            $model->save();

            Yii::$app->session->setFlash('success', ['title' => 'Пароль был успешно изменен']);
            return true;
        }

        return false;
    }

    /**
     * @param string $type
     * @param $userId
     * @return array|AgentBonus|ActiveRecord
     * @throws \Exception
     */
    private function getModelAgentBonus(string $type, $userId)
    {
        if (!in_array($type, AgentBonus::getTypes())) {
            throw new \Exception("Вы указали не верный тип '$type' для модели AgentBonus");
        }

        $model = AgentBonus::find()->where(['type' => $type, 'user_id' => $userId])->one();

        return !empty($model)
            ? $model
            : new AgentBonus(['type' => $type, 'user_id' => $userId]);
    }

    /**
     * @param $userId
     * @return array|AgentBonusForAviaCompany[]|ActiveRecord[]
     */
    private function getAgentBonusForAviaCompany($userId): array
    {
        $model = AgentBonusForAviaCompany::find()->where(['user_id' => $userId])->all();
        return !empty($model)
            ? $model
            : [new AgentBonusForAviaCompany(['user_id' => $userId])];
    }
}