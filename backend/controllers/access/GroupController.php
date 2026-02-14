<?php

namespace backend\controllers\access;

use Yii;
use backend\models\AuthItemChild;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use common\models\RBAC;

class GroupController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_EDIT_RULES]
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
        ];
    }

    public function actionIndex()
    {
        $adminRules = $this->getAuthItemChild(RBAC::ROLE_ADMIN);
        $topManagerRules = $this->getAuthItemChild(RBAC::ROLE_TOP_MANAGER);
        $managerRules = $this->getAuthItemChild(RBAC::ROLE_MANAGER);
        $accountantRules = $this->getAuthItemChild(RBAC::ROLE_ACCOUNTANT);
        $writerRules = $this->getAuthItemChild(RBAC::ROLE_WRITER);

        if (Yii::$app->request->isAjax) {
            $modelAuthItemChild = AuthItemChild::find()->where([
                'parent' => Yii::$app->request->post('AuthItemChild')['parent'],
                'child' => Yii::$app->request->post('AuthItemChild')['child'],
            ])->one();

            $model = new AuthItemChild();
            $model->load(Yii::$app->request->post(), 'AuthItemChild');
            if (Yii::$app->request->post('isChecked') === 'true') {
                $model->save();
            } else {
                $modelAuthItemChild->delete();
            }
        }

        return $this->render('index', [
            'adminRules' => $adminRules,
            'topManagerRules' => $topManagerRules,
            'managerRules' => $managerRules,
            'accountantRules' => $accountantRules,
            'writerRules' => $writerRules,
        ]);
    }

    private function getAuthItemChild($parent = false)
    {
        $result = AuthItemChild::find()
            ->select('child')
            ->where(['parent' => $parent])
            ->asArray()
            ->all();

        return ArrayHelper::getColumn($result, 'child');
    }
}