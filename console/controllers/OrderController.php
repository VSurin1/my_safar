<?php

namespace console\controllers;

use common\models\Order;
use common\models\order_conversation\OrderConversation;
use common\models\OrderCustomer;
use common\models\OrderFile;
use common\models\OrderItem;
use common\models\OrderNote;
use common\models\OrderPackage;
use common\models\service\additional_service\OrdersAddServiceStandard;
use common\models\service\additional_service\OrdersAddServiceTrain;
use common\models\service\additional_service\OrdersAddServiceTransfer;
use common\models\Tour;
use Throwable;
use Yii;
use yii\console\Controller;
use yii\db\Exception;
use yii\helpers\ArrayHelper;
use common\models\OrderTourist;

class OrderController extends Controller
{
    public function actionIndex()
    {
        $time = time() - 86400;

        $orders = Order::find()
            ->joinWith('orderItems')
            ->where(['<=', 'updated_at', $time])
            ->andWhere(['status' => Order::STATUS_WAIT_PAID])
            ->all();

        foreach ($orders as $order) {
            $countPeople = current($order->orderItems)->model->number_of_adults
                + current($order->orderItems)->model->number_of_children;

            $tour = Tour::findOne(current($order->orderItems)->model->tours['id']);
            $tour->number_of_seats -= $countPeople;
            if ($tour->number_of_seats < 1) {
                $tour->status = Tour::STATUS_DISABLED;
            }
            $tour->save(false);
        }

        $orderIds = ArrayHelper::getColumn($orders, 'id');

        Order::deleteAll(['id' => $orderIds]);
    }

    /**
     * Удалять заказы которые не опалчены и прострочены
     *
     * @throws Throwable
     * @throws Exception
     */
    public function actionDeleteExpiredOrders()
    {
        $orders = $this->getOrdersExpired(1);
        $orders = array_merge($orders, $this->getOrdersExpired(2));
        $orders = array_merge($orders, $this->getOrdersExpired(3));
        $orders = array_merge($orders, $this->getOrdersExpiredWithoutFlight());

        $transaction = Yii::$app->db->beginTransaction();
        try {
            OrderTourist::deleteAll(['order_id' => $orders]); // order_tourist
            OrderPackage::deleteAll(['order_id' => $orders]); // order_package
            OrderNote::deleteAll(['order_id' => $orders]); // order_note
            OrderFile::deleteAll(['order_id' => $orders]); // order_file
            OrderCustomer::deleteAll(['order_id' => $orders]); // order_customer
            OrderConversation::deleteAll(['order_id' => $orders, 'order_type' => 'tour']); // order_conversations
            OrdersAddServiceTransfer::deleteAll(['order_id' => $orders, 'order_type' => 'tour']); // orders_add_service_transfer
            OrdersAddServiceStandard::deleteAll(['order_id' => $orders, 'order_type' => 'tour']); // orders_add_service_standard
            OrdersAddServiceTrain::deleteAll(['order_id' => $orders, 'order_type' => 'tour']); // orders_add_service_train
            OrderItem::deleteAll(['order_id' => $orders]); // order_item
            Order::deleteAll(['id' => $orders]); // order

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        } catch (Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Получить ids истекших заказов с перелетом
     * @param int $condition [1, 2, 3]
     *
     * @return array
     *
     * @throws Exception
     */
    private function getOrdersExpired(int $condition)
    {
        Yii::$app->db->createCommand("SET sql_mode = ''")->execute();

        $status = Order::STATUS_WAIT_PAID;

        if ($condition === 1) {
            $hoursExpired = 2;

            $conditions = "AND ta.time_departure <= (NOW() + INTERVAL 2 DAY)";
        } else if ($condition === 2) {
            $hoursExpired = 10;

            $conditions = "
                AND ta.time_departure > (NOW() + INTERVAL 2 DAY)
                AND ta.time_departure < (NOW() + INTERVAL 5 DAY)
            ";
        } else if ($condition === 3) {
            $hoursExpired = 30;

            $conditions = "AND ta.time_departure >= (NOW() + INTERVAL 5 DAY)";
        } else {
            return false;
        }

        $sql = "
            SELECT 
                o.id, o.user_id, o.`status`, FROM_UNIXTIME(o.created_at) AS created_at,
                JSON_UNQUOTE(JSON_EXTRACT(oi.data, '$.id')) AS tour_id,
                ta.id AS tour_airline_id, ta.time_departure,
                TIMESTAMPDIFF(HOUR, FROM_UNIXTIME(o.created_at), NOW()) AS hours_expired
            FROM `order` o
            LEFT JOIN order_item oi ON oi.order_id = o.id
            LEFT JOIN tour t ON t.id = JSON_UNQUOTE(JSON_EXTRACT(oi.data, '$.id'))
            LEFT JOIN tour_core tc ON tc.id = t.tour_core_id                
            LEFT JOIN tour_airline ta ON ta.tour_id = JSON_UNQUOTE(JSON_EXTRACT(oi.data, '$.id'))
            LEFT JOIN order_invoices oinv ON oinv.object_id = o.id
            WHERE 
                ta.id = (
                    SELECT MIN(ta2.id)
                    FROM tour_airline ta2
                    WHERE ta2.tour_id = ta.tour_id
                )
                AND tc.is_flight = 1
                AND oinv.type_order IS NULL
                $conditions
                AND o.`status` IN ($status)
            GROUP BY o.id
            HAVING hours_expired >= $hoursExpired;
        ";

        $data = Yii::$app->db->createCommand($sql)->queryAll();

        return array_column($data, 'id');
    }

    /**
     * Получить ids истекших заказов без перелетом
     *
     * @return array
     *
     * @throws Exception
     */
    private function getOrdersExpiredWithoutFlight(): array
    {
        Yii::$app->db->createCommand("SET sql_mode = ''")->execute();

        $status = Order::STATUS_WAIT_PAID;
        $timeExpired = 30;

        $sql = "
            SELECT 
                o.id, o.user_id, o.`status`, FROM_UNIXTIME(o.created_at) AS created_at,
                tc.is_flight,
                JSON_UNQUOTE(JSON_EXTRACT(oi.data, '$.id')) AS tour_id,
                TIMESTAMPDIFF(HOUR, FROM_UNIXTIME(o.created_at), NOW()) AS hours_expired
            FROM `order` o
            LEFT JOIN order_item oi ON oi.order_id = o.id
            LEFT JOIN tour t ON t.id = JSON_UNQUOTE(JSON_EXTRACT(oi.data, '$.id'))
            LEFT JOIN tour_core tc ON tc.id = t.tour_core_id
            LEFT JOIN order_invoices oinv ON oinv.object_id = o.id
            WHERE 
                oinv.type_order IS NULL
                AND o.`status` IN ($status)
                AND tc.is_flight != 1
            GROUP BY o.id
            HAVING hours_expired >= $timeExpired
            order BY o.id DESC
        ";

        $data = Yii::$app->db->createCommand($sql)->queryAll();

        return array_column($data, 'id');
    }
}