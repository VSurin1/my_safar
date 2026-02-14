<?php

namespace backend\controllers\dashboard;

use backend\models\search\dashboard\ReportOrderSearch;
use common\components\SubscriptionCheckBehavior;
use common\models\OrderComment;
use common\models\RBAC;
use yii\filters\AccessControl;
use yii\web\Controller;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ReportController extends Controller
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
                        'roles' => [RBAC::ROLE_ADMIN, RBAC::ROLE_ACCOUNTANT],
                        'matchCallback' => function ($rule, $action) {
                            $user = Yii::$app->user;
                            return $user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) ||
                                $user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                $user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION);
                        }
                    ]
                ],
                'denyCallback' => function () {
                    return Yii::$app->controller->goHome();
                }
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new ReportOrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionAdd()
    {
        $request = Yii::$app->request;

        if (!$request->isAjax) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        $id = $request->post('id');
        $value = $request->post('value');
        $type = $request->post('type');

        $orderComment = OrderComment::findOne(['order_id' => $id, 'type' => $type]);

        if (empty(trim($value)) && $orderComment !== null) {
            $orderComment->delete();

            return ['success' => true, 'message' => 'Комментарий удален'];
        }

        if ($orderComment === null) {
            (new OrderComment([
                'order_id' => $id,
                'comment' => $value,
                'type' => $type,
            ]))->save();
            return ['success' => true, 'message' => 'Комментарий добавлен'];
        }

        $orderComment->comment = $value;
        $orderComment->type = $type;

        if ($orderComment->save()) {
            return ['success' => true, 'message' => 'Комментарий успешно обновлен'];
        }

        return ['success' => false, 'message' => 'Ошибка при сохранении комментария'];
    }
}