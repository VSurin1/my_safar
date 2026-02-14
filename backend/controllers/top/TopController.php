<?php

namespace backend\controllers\top;

use common\models\UserTransaction;
use yii\web\Controller;
use yii\filters\AccessControl;
use common\models\RBAC;

class TopController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_DASHBOARD]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
        ];
    }

    public function actionIndex()
    {
        $this->layout = 'dashboard/main';

        $model = UserTransaction::find()
            ->alias('ut')
            ->select(['ut.user_id', "sum(ut.amount) AS sum", 'u.email', 'ud.full_name', 'ud.phone', 'u.created_at', 'ud.img'])
            ->leftJoin('{{%user}} AS u', 'u.id = ut.user_id')
            ->leftJoin('{{%user_detail}} AS ud', 'ud.user_id = ut.user_id')
            ->groupBy('ut.user_id')
            ->where(['ut.type' => UserTransaction::TYPE_PAID])
            ->orderBy(['sum' => SORT_DESC])
            ->limit(20)
            ->asArray()
            ->all();

        return $this->render('index', ['model' => $model]);
    }
}