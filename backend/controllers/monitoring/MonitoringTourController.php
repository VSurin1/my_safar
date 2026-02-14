<?php

namespace backend\controllers\monitoring;

use common\models\OrderItem;
use common\models\RBAC;
use common\models\TourCore;
use common\models\User;
use yii\data\ArrayDataProvider;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class MonitoringTourController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view'],
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_USERS]
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
        ];
    }

    public function actionIndex(): string
    {
        $query = TourCore::find()
            ->where(['status' => TourCore::STATUS_ENABLED])
            ->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 30,
            ],
        ]);

        return $this->render('index', compact('dataProvider'));
    }

    public function actionView(int $id): string
    {
        $model = TourCore::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Тур не найден.');
        }

        $tourData = [
            ['label' => 'Заказов тура', 'value' => $model->getOrderItemsCount()],
            ['label' => 'Осталось мест', 'value' => $model->getToursNumberOfSeats()],
            ['label' => 'Чаще всего заказывал агент', 'value' => $model->getOrderFullNameBestAgent()],
            ['label' => 'Заказов от агентов', 'value' => $model->getOrderCountByAgent()],
            ['label' => 'Заказов от туристов', 'value' => $model->getOrderCountByUser()],
            ['label' => 'Отмен брони', 'value' => $model->getOrderItemsCountCancel()],
            ['label' => 'Ждет рассмотрения чеков об оплате', 'value' => $model->getPendingPaymentReviewStatus()],
            ['label' => 'Ждет оплату', 'value' => $model->getPendingPaymentStatus()],
        ];

        $dataProvider = new ArrayDataProvider([
            'allModels' => $tourData,
            'pagination' => false,
        ]);

        $query = OrderItem::find()
            ->andWhere(new \yii\db\Expression(
                "JSON_EXTRACT(data, '$.tours.tour_core_id') = :tourCoreId",
                [':tourCoreId' => $id]
            ));

        $dataProviderOrderItems = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 30,
            ],
        ]);

        return $this->render('view', compact('model', 'dataProvider', 'dataProviderOrderItems'));
    }
}