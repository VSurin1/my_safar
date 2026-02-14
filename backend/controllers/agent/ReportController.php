<?php

namespace backend\controllers\agent;

use common\helpers\tour\TourPriceHelper;
use common\models\Order;
use common\models\RBAC;
use common\models\User;
use Yii;
use yii\data\ArrayDataProvider;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\data\ActiveDataProvider;

class ReportController extends Controller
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
                        'actions' => ['index', 'sub-agents'],
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_USERS]
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'dataProviderAgents' => $this->getAgents(),
            'dataProviderAgentsOrder' => $this->getAgentsOrders(),
            'dataProviderAgentsOrderIndicators' => $this->getAgentsOrderIndicators(),
        ]);
    }

    public function actionSubAgents($agentId): string
    {
        return $this->render('sub-agents', [
            'agent' => User::findOne($agentId),
            'dataProviderSubAgents' => $this->getSubAgents($agentId),
            'dataProviderAgentOrders' => $this->getAgentOrders($agentId),
            'dataProviderSubAgentsOrders' => $this->getSubAgentsOrders($agentId),
            'dataProviderSubAgentsOrderIndicators' => $this->getSubAgentsOrderIndicators($agentId),
        ]);
    }

    private function getSubAgents($agentId): ActiveDataProvider
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $query = User::find()->where(['id' => $subAgentIds ?: [0]]);

        return new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageParam' => 'page-sub-agents',
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);
    }

    private function getSubAgentsOrders($agentId): ActiveDataProvider
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $query = Order::find()
            ->where(['user_id' => $subAgentIds ?: [0]])
            ->with('user');

        return new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageParam' => 'page-sub-agents-orders',
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);
    }

    private function getAgentsOrders(): ActiveDataProvider
    {
        $query = Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']]);

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
                'pageParam' => 'page-agents-orders',
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);
    }

    private function getAgents(): ActiveDataProvider
    {
        $query = User::find()
            ->alias('u')
            ->join('INNER JOIN', 'auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => 'agent']);

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
                'pageParam' => 'page-agents',
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);
    }

    private function getAgentOrders(int $agentId): ActiveDataProvider
    {
        $query = Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => 'agent'])
            ->andWhere(['u.id' => $agentId]);

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageParam' => 'page-agent-orders',
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);
    }

    private function getAgentsOrderIndicators()
    {
        $agentsOrdersSum = $this->getAgentsOrdersSum();

        $tourData = [
            ['label' => 'Заказы турв', 'value' => $this->getAgentsOrdersCount()],
            ['label' => 'Заявки оменены', 'value' => $this->getAgentsOrdersCancelCount()],
            ['label' => 'Заявки ожидают оплату', 'value' => $this->getAgentsOrdersWaitPaidCount()],
            ['label' => 'Сумма заказов', 'value' => Yii::$app->formatter->asCurrency($agentsOrdersSum, 'USD')],
        ];

        return new ArrayDataProvider([
            'allModels' => $tourData,
            'pagination' => false,
        ]);
    }

    private function getSubAgentsOrderIndicators($agentId)
    {
        $subAgentsOrdersSum = $this->getSubAgentsOrdersSum($agentId);

        $tourData = [
            ['label' => 'Заказы турв', 'value' => $this->getSubAgentsOrdersCount($agentId)],
            ['label' => 'Заявки оменены', 'value' => $this->getSubAgentsOrdersCancelCount($agentId)],
            ['label' => 'Заявки ожидают оплату', 'value' => $this->getSubAgentsOrdersWaitPaidCount($agentId)],
            ['label' => 'Сумма заказов', 'value' => Yii::$app->formatter->asCurrency($subAgentsOrdersSum, 'USD')],
        ];

        return new ArrayDataProvider([
            'allModels' => $tourData,
            'pagination' => false,
        ]);
    }

    private function getAgentsOrdersCount()
    {
        return Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->count();
    }

    public function getAgentOrdersCount($agentId)
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $userIds = array_merge([$agentId], $subAgentIds ?: []);

        return Order::find()
            ->where(['user_id' => $userIds ?: [0]])
            ->count();
    }

    public function getSubAgentOrdersCount($subAgentId)
    {
        return Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['u.id' => $subAgentId])
            ->count();
    }

    private function getSubAgentsOrdersCount($agentId)
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $userIds = array_merge([$agentId], $subAgentIds ?: []);

        return Order::find()
            ->where(['user_id' => $userIds ?: [0]])
            ->with('user')
            ->count();
    }

    private function getAgentsOrdersCancelCount()
    {
        return Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['o.status' => Order::STATUS_CANCEL])
            ->count();
    }

    private function getSubAgentsOrdersCancelCount(int $agentId)
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $userIds = array_merge([$agentId], $subAgentIds ?: []);

        return Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['o.status' => Order::STATUS_CANCEL])
            ->andWhere(['u.id' => $userIds ?: [0]])
            ->count();
    }

    private function getAgentsOrdersWaitPaidCount()
    {
        return Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['o.status' => Order::STATUS_WAIT_PAID])
            ->count();
    }

    private function getSubAgentsOrdersWaitPaidCount(int $agentId)
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $userIds = array_merge([$agentId], $subAgentIds ?: []);

        return Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['o.status' => Order::STATUS_WAIT_PAID])
            ->andWhere(['u.id' => $userIds ?: [0]])
            ->count();
    }

    public function getAgentOrdersSum($agentId): float
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $userIds = array_merge([$agentId], $subAgentIds ?: []);

        $orders = Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['o.status' => Order::STATUS_PAID])
            ->andWhere(['u.id' => $userIds ?: [0]])
            ->all();

        $ordersPrice = 0;
        foreach ($orders as $order) {
            $modelTourPriceHelper = new TourPriceHelper(current($order->orderItems)->model->modelTour, [
                'countAdults' => current($order->orderItems)->model->prepareDataForOrder['number_of_adults'],
                'countChildren' => current($order->orderItems)->model->prepareDataForOrder['number_of_children'],
                'countBaby' => current($order->orderItems)->model->prepareDataForOrder['number_of_baby'],
                'idRoomTypePlacement' => current($order->orderPackage)->types_room,
                'visaId' => current($order->orderItems)->model->tour_visa_id ?? 1,
                'foodId' => current($order->orderItems)->model->tour_food_id ?? 1,
            ]);

            if ($order->user->isAgent() || $order->user->isSubAgent()) {
                $priceWithSale = $modelTourPriceHelper->calculatePriceForAgent($order->user)->getPrice();
            } else {
                $priceWithSale = $modelTourPriceHelper->calculateSalePrice()->getPrice();
            }

            $priceWithSale = $order->admin_price_with_sale ?? $priceWithSale;
            $priceWithSale += $order->priceAdditionalService;

            $ordersPrice += $priceWithSale;
        }

        return $ordersPrice;
    }

    public function getSubAgentOrdersSum($agentId): float
    {
        $orders = Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['o.status' => Order::STATUS_PAID])
            ->andWhere(['u.id' => $agentId])
            ->all();

        $ordersPrice = 0;
        foreach ($orders as $order) {
            $modelTourPriceHelper = new TourPriceHelper(current($order->orderItems)->model->modelTour, [
                'countAdults' => current($order->orderItems)->model->prepareDataForOrder['number_of_adults'],
                'countChildren' => current($order->orderItems)->model->prepareDataForOrder['number_of_children'],
                'countBaby' => current($order->orderItems)->model->prepareDataForOrder['number_of_baby'],
                'idRoomTypePlacement' => current($order->orderPackage)->types_room,
                'visaId' => current($order->orderItems)->model->tour_visa_id ?? 1,
                'foodId' => current($order->orderItems)->model->tour_food_id ?? 1,
            ]);

            if ($order->user->isAgent() || $order->user->isSubAgent()) {
                $priceWithSale = $modelTourPriceHelper->calculatePriceForAgent($order->user)->getPrice();
            } else {
                $priceWithSale = $modelTourPriceHelper->calculateSalePrice()->getPrice();
            }

            $priceWithSale = $order->admin_price_with_sale ?? $priceWithSale;
            $priceWithSale += $order->priceAdditionalService;

            $ordersPrice += $priceWithSale;
        }

        return $ordersPrice;
    }

    private function getAgentsOrdersSum(): float
    {
        $orders = Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->all();

        $ordersPrice = 0;
        foreach ($orders as $order) {
            $modelTourPriceHelper = new TourPriceHelper(current($order->orderItems)->model->modelTour, [
                'countAdults' => current($order->orderItems)->model->prepareDataForOrder['number_of_adults'],
                'countChildren' => current($order->orderItems)->model->prepareDataForOrder['number_of_children'],
                'countBaby' => current($order->orderItems)->model->prepareDataForOrder['number_of_baby'],
                'idRoomTypePlacement' => current($order->orderPackage)->types_room,
                'visaId' => current($order->orderItems)->model->tour_visa_id ?? 1,
                'foodId' => current($order->orderItems)->model->tour_food_id ?? 1,
            ]);

            if ($order->user->isAgent() || $order->user->isSubAgent()) {
                $priceWithSale = $modelTourPriceHelper->calculatePriceForAgent($order->user)->getPrice();
            } else {
                $priceWithSale = $modelTourPriceHelper->calculateSalePrice()->getPrice();
            }

            $priceWithSale = $order->admin_price_with_sale ?? $priceWithSale;
            $priceWithSale += $order->priceAdditionalService;

            $ordersPrice += $priceWithSale;
        }

        return $ordersPrice;
    }

    private function getSubAgentsOrdersSum(int $agentId): float
    {
        $subAgentIds = (new \yii\db\Query())
            ->select('sub_agent_id')
            ->from('sub_agent')
            ->where(['agent_id' => $agentId])
            ->column();

        $userIds = array_merge([$agentId], $subAgentIds ?: []);

        $orders = Order::find()
            ->alias('o')
            ->innerJoin('user u', 'u.id = o.user_id')
            ->innerJoin('auth_assignment aa', 'aa.user_id = u.id')
            ->where(['aa.item_name' => ['agent', 'sub-agent']])
            ->andWhere(['o.status' => Order::STATUS_PAID])
            ->andWhere(['u.id' => $userIds ?: [0]])
            ->all();

        $ordersPrice = 0;
        foreach ($orders as $order) {
            $modelTourPriceHelper = new TourPriceHelper(current($order->orderItems)->model->modelTour, [
                'countAdults' => current($order->orderItems)->model->prepareDataForOrder['number_of_adults'],
                'countChildren' => current($order->orderItems)->model->prepareDataForOrder['number_of_children'],
                'countBaby' => current($order->orderItems)->model->prepareDataForOrder['number_of_baby'],
                'idRoomTypePlacement' => current($order->orderPackage)->types_room,
                'visaId' => current($order->orderItems)->model->tour_visa_id ?? 1,
                'foodId' => current($order->orderItems)->model->tour_food_id ?? 1,
            ]);

            if ($order->user->isAgent() || $order->user->isSubAgent()) {
                $priceWithSale = $modelTourPriceHelper->calculatePriceForAgent($order->user)->getPrice();
            } else {
                $priceWithSale = $modelTourPriceHelper->calculateSalePrice()->getPrice();
            }

            $priceWithSale = $order->admin_price_with_sale ?? $priceWithSale;
            $priceWithSale += $order->priceAdditionalService;

            $ordersPrice += $priceWithSale;
        }

        return $ordersPrice;
    }
}