<?php

namespace partners\frontend\controllers;

use common\models\partners\PaUserTransaction;
use partners\frontend\models\forms\AgentManagerForm;
use partners\frontend\models\rbac\RBAC;
use partners\frontend\models\search\AgentManagerSearch;
use partners\frontend\models\search\PaUserTransactionSearch;
use Throwable;
use yii\db\StaleObjectException;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use Exception;
use Yii;

/**
 * Manager controller
 */
class ManagerController extends Controller
{
    /**
     * @return array[]
     */
    public function behaviors(): array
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

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        $searchModel = new AgentManagerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, RBAC::ROLE_MANAGER);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @return string|yii\web\Response
     * @throws Exception
     */
    public function actionCreate()
    {
        $model = new AgentManagerForm();

        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            $this->updateMemberRole($model);
            Yii::$app->session->setFlash('success', 'Менеджер успешно создан.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * @param $id
     *
     * @return string|yii\web\Response
     * @throws NotFoundHttpException
     * @throws Exception
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $password = Yii::$app->request->post('AgentManagerForm')['password'] ?? null;

        if ($password !== null) {
            $model->setPassword($password);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->updateMemberRole($model);

            Yii::$app->session->setFlash('success', 'Информация о менеджере успешно обновлена.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * @param $id
     *
     * @return yii\web\Response
     * @throws NotFoundHttpException
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        Yii::$app->session->setFlash('success', 'Менеджер успешно удален.');

        return $this->redirect(['index']);
    }

    /**
     * @param $id
     *
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        $model = $this->findModel($id);
        $modelPaUserTransaction = new PaUserTransactionSearch();

        if (Yii::$app->request->isPost) {
            PaUserTransaction::balanceUp($id);
        }

        return $this->render('view', [
            'model' => $model,
            'modelPaUserTransaction' => $modelPaUserTransaction,
        ]);
    }

    /**
     * @param $id
     *
     * @return AgentManagerForm|null
     * @throws NotFoundHttpException
     */
    protected function findModel($id): ?AgentManagerForm
    {
        if (($model = AgentManagerForm::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрошенная страница не существует.');
    }

    /**
     * @param AgentManagerForm $model
     *
     * @return void
     * @throws Exception
     */
    private function updateMemberRole(AgentManagerForm $model)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($model->memberRole);
        $auth->revokeAll($model->id);
        $auth->assign($role, $model->id);
    }
}