<?php

namespace common\models\partners;

use common\models\Order;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "pa_user_transaction".
 *
 * @property int $id
 * @property int $partner_id
 * @property int $type
 * @property int $status
 * @property float $amount
 * @property float $commission
 * @property int|null $order_id
 * @property int|null $user_transaction_id
 * @property string|null $rejection_reason
 * @property int $created_at
 * @property int $updated_at
 */
class PaUserTransaction extends \yii\db\ActiveRecord
{
    const TYPE_ORDER = 1;
    const TYPE_WITHDRAW = 2;
    const TYPE_PAY_FROM_PARTNER_WIDGET = 3;
    const TYPE_COMMISSION_PARTNER_WIDGET = 4;

    const TYPE_REPLENISHMENT = 5;

    const STATUS_PAID = 1;
    const STATUS_WAITING_PAY = 2;
    const STATUS_WAITING_CONFIRM = 3;
    const STATUS_CONFIRM = 4;
    const STATUS_CANCEL = 5;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pa_user_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['amount'], 'required', 'message' => 'Значение не может быть пустым'],
            [['partner_id', 'type', 'amount'], 'required'],
            [['partner_id', 'type', 'order_id', 'user_transaction_id', 'created_at', 'updated_at'], 'integer'],
            [['amount', 'commission'], 'number'],
            [['rejection_reason'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'partner_id' => 'Partner ID',
            'type' => 'Type',
            'amount' => 'Amount',
            'commission' => 'Commission',
            'order_id' => 'Order ID',
            'user_transaction_id' => 'User Transaction Id',
            'rejection_reason' => 'Rejection reason',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public static function statusList()
    {
        return [
            self::STATUS_PAID => 'Оплачен',
            self::STATUS_WAITING_PAY => 'Ожидает оплаты',
            self::STATUS_WAITING_CONFIRM => 'Ожидает подтверждения',
            self::STATUS_CONFIRM => 'Одобрен',
            self::STATUS_CANCEL => 'Отменен',
        ];
    }

    public static function typeList()
    {
        return [
            self::TYPE_ORDER => 'Заказ',
            self::TYPE_WITHDRAW => 'Запрос на вывод средств',
            self::TYPE_PAY_FROM_PARTNER_WIDGET => 'Пополнение счета',
            self::TYPE_COMMISSION_PARTNER_WIDGET => 'Коммисия за покупку через виджет',
            self::TYPE_REPLENISHMENT => 'Пополнение счета',
        ];
    }

    public static function typeListForManager()
    {
        return [
            self::TYPE_ORDER => 'Заказ тура партнера',
            self::TYPE_WITHDRAW => 'Запрос на вывод средств',
            self::TYPE_PAY_FROM_PARTNER_WIDGET => 'Пополнение счета',
            self::TYPE_COMMISSION_PARTNER_WIDGET => 'Коммисия за покупку через виджет',
        ];
    }

    public static function statusColor()
    {
        return [
            self::STATUS_WAITING_CONFIRM => ['color' => '#ffffff', 'background' => '#ffffff26'],
            self::STATUS_WAITING_PAY => ['color' => '#ffffff', 'background' => '#ffffff26'],
            self::STATUS_PAID => ['color' => '#ffffff', 'background' => '#20a418'],
            self::STATUS_CONFIRM => ['color' => '#ffffff', 'background' => '#20a418'],
            self::STATUS_CANCEL => ['color' => '#ffffff', 'background' => '#f44336'],
        ];
    }

    public function getAmount(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where(['AND',
            ['partner_id' => $this->partner_id ?? Yii::$app->user->identity->id],
            ['type' => self::TYPE_ORDER],
            ['status' => self::STATUS_PAID],
        ]);

        $this->filterTime($request, $filters, $timestamp);

        return (float)$request->sum('amount');
    }

    public static function balanceUp($id)
    {
        $modelPaUserTransaction = new self([
            'partner_id' => $id,
            'type' => self::TYPE_REPLENISHMENT,
            'status' => self::STATUS_CONFIRM,
        ]);

        if (
            $modelPaUserTransaction->load(Yii::$app->request->post(), 'PaUserTransactionSearch')
            && $modelPaUserTransaction->save()
        ) {
            Yii::$app->session->setFlash('success', ['title' => 'Баланс пополнен']);
        }
    }

    public function getBalance(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where(['AND',
            ['partner_id' => $this->partner_id ?? Yii::$app->user->identity->id],
            ['type' => self::TYPE_ORDER],
            ['status' => self::STATUS_PAID],
        ]);

        $request2 = self::find()->where(['AND',
            ['partner_id' => $this->partner_id ?? Yii::$app->user->identity->id],
            ['type' => self::TYPE_WITHDRAW],
            ['not in', 'status', [self::STATUS_CANCEL]],
        ]);

        $this->filterTime($request, $filters, $timestamp);
        $this->filterTime($request2, $filters, $timestamp);

        $amount = (float)$request->sum('amount') - (float)$request2->sum('amount');
        $commission = (float)$request->sum('commission') + (float)$request2->sum('commission');
        return $amount - $commission;
    }

    public function getEarned(array $filters = [], $timestamp = false, $partnerId = false)
    {
        if ($partnerId === false) {
            $partnerId = $this->partner_id ?? Yii::$app->user->identity->id;
        }

        $request = self::find()->where(['AND',
            ['partner_id' => $partnerId],
            ['type' => [self::TYPE_ORDER, self::TYPE_COMMISSION_PARTNER_WIDGET]],
            ['status' => self::STATUS_PAID],
        ]);

        $request2 = self::find()->where(['AND',
            ['partner_id' => $partnerId],
            ['type' => self::TYPE_WITHDRAW],
            ['status' => self::STATUS_PAID],
        ]);

        $request3 = self::find()->where(['AND',
            ['partner_id' => $partnerId],
            ['type' => [self::TYPE_ORDER, self::TYPE_PAY_FROM_PARTNER_WIDGET]],
            ['status' => self::STATUS_PAID],
        ]);

        $request4 = self::find()->where(['AND',
            ['partner_id' => $partnerId],
            ['type' => [self::TYPE_REPLENISHMENT]],
            ['status' => self::STATUS_CONFIRM],
        ]);

        $this->filterTime($request, $filters, $timestamp);
        $this->filterTime($request2, $filters, $timestamp);

        $amount = (float)$request3->sum('amount') + (float)$request4->sum('amount')
            + ((float)$request->sum('amount') - (float)$request2->sum('amount'));
        $commission = (float)$request->sum('commission') + (float)$request2->sum('commission');

        return $amount - $commission;
    }

    public function getAmountFormat()
    {
        return Yii::$app->formatter->asCurrency($this->getAmount(), 'USD');
    }

    public function getEarnedFormat($partnerId = false)
    {
        if ($partnerId) {
            return Yii::$app->formatter->asCurrency($this->getEarned([], false, $partnerId), 'USD');
        }

        return Yii::$app->formatter->asCurrency($this->getEarned(), 'USD');
    }

    public function getCountSales(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where([
            'partner_id' => $this->partner_id ?? Yii::$app->user->identity->id,
            'type' => self::TYPE_ORDER,
        ]);

        $this->filterTime($request, $filters, $timestamp);

        return $request->count();
    }

    public function getCountWithdrawal(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where([
            'partner_id' => $this->partner_id ?? Yii::$app->user->identity->id,
            'type' => self::TYPE_WITHDRAW,
            'status' => [
                self::STATUS_CONFIRM,
                self::STATUS_WAITING_CONFIRM,
            ]
        ]);

        $this->filterTime($request, $filters, $timestamp);

        return $request->count();
    }

    public function getCountTourWaitPayment(array $filters = [], $timestamp = false)
    {
        $request = Order::find()
            ->leftJoin('tour_core', 'tour_core.id = order.tour_core_id')
            ->where(['order.status' => Order::STATUS_WAIT_PAID ,'tour_core.partner_id' => \Yii::$app->user->id]);

        $this->filterTime($request, $filters, $timestamp, 'order');

        return $request->count();
    }

    public function getCountTourWaitPaymentCurrentForMonth()
    {
        return $this->getCountTourWaitPayment(['filterByMonth' => true]);
    }

    public function getCountTourWaitPaymentCurrentForDay()
    {
        return $this->getCountTourWaitPayment(['filterByDay' => true]);
    }

    public function getCountTourWaitPaymentCurrentForYear()
    {
        return $this->getCountTourWaitPayment(['filterByYear' => true]);
    }

    public function getCountTourWaitPaymentAllMonth()
    {
        $year = date('Y');

        $result = [
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 1, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 2, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 3, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 4, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 5, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 6, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 7, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 8, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 9, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 10, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 11, 1, $year)),
            $this->getCountTourWaitPayment(['filterByMonth' => true], mktime(0, 0, 0, 12, 1, $year)),
        ];

        return json_encode($result);
    }

    public function getAmountCurrentForYear()
    {
        return $this->getAmount(['filterByYear' => true]);
    }

    public function getAmountCurrentForMonth()
    {
        return $this->getAmount(['filterByMonth' => true]);
    }

    public function getAmountAllMonth()
    {
        $year = date('Y');

        $result = [
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 1, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 2, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 3, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 4, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 5, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 6, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 7, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 8, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 9, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 10, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 11, 1, $year)),
            $this->getAmount(['filterByMonth' => true], mktime(0, 0, 0, 12, 1, $year)),
        ];

        return json_encode($result);
    }

    public function getAmountCurrentForDay()
    {
        return $this->getAmount(['filterByDay' => true]);
    }

    public function getCountSalesCurrentForYear()
    {
        return $this->getCountSales(['filterByYear' => true]);
    }

    public function getCountSalesCurrentForMonth()
    {
        return $this->getCountSales(['filterByMonth' => true]);
    }

    public function getCountSalesCurrentForDay()
    {
        return $this->getCountSales(['filterByDay' => true]);
    }

    public function getCountSalesMonth()
    {
        $year = date('Y');

        $result = [
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 1, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 2, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 3, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 4, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 5, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 6, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 7, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 8, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 9, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 10, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 11, 1, $year)),
            $this->getCountSales(['filterByMonth' => true], mktime(0, 0, 0, 12, 1, $year)),
        ];

        return json_encode($result);
    }

    public function getCountWithdrawalCurrentForYear()
    {
        return $this->getCountWithdrawal(['filterByYear' => true]);
    }

    public function getCountWithdrawalCurrentForMonth()
    {
        return $this->getCountWithdrawal(['filterByMonth' => true]);
    }

    public function getCountWithdrawalCurrentForDay()
    {
        return $this->getCountWithdrawal(['filterByDay' => true]);
    }

    public function getTopSale()
    {
        $data = self::find()
            ->alias('ut')
            ->select(['ut.*', 'tour_core.title', 'COUNT(*) as count', 'SUM(ut.amount) as sum_amount'])
            ->leftJoin('order', 'order.id = ut.order_id')
            ->leftJoin('tour_core', 'tour_core.id = order.tour_core_id')
            ->where(['AND',
                ['ut.type' => self::TYPE_ORDER],
                ['ut.status' => self::STATUS_PAID],
                ['ut.partner_id' => Yii::$app->user->id],
                ['>=', 'ut.created_at', new Expression('UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY))')]
            ])
            ->groupBy('tour_core.id')
            ->orderBy(['count' => SORT_DESC])
            ->limit(5)
            ->asArray()
            ->all();

        $result = [];
        foreach ($data as $item) {
            $result[] =[
                'name' => $item['title'],
                'costTour' => Yii::$app->formatter->asCurrency($item['amount'], 'USD'),
                'earned' => Yii::$app->formatter->asCurrency($item['sum_amount'], 'USD'),
            ];
        }

        return $result;
    }

    public function getCountCarts(array $filters = [], $timestamp = false)
    {
        $request = Order::find()
            ->leftJoin('tour_core', 'tour_core.id = order.tour_core_id')
            ->where(['order.status' => Order::STATUS_WAIT_MODERATOR ,'tour_core.partner_id' => \Yii::$app->user->id]);

        $this->filterTime($request, $filters, $timestamp, 'order');

        return $request->count();
    }

    public function getCountCartsAllMonth()
    {
        $year = date('Y');

        $result = [
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 1, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 2, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 3, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 4, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 5, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 6, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 7, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 8, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 9, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 10, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 11, 1, $year)),
            $this->getCountCarts(['filterByMonth' => true], mktime(0, 0, 0, 12, 1, $year)),
        ];

        return json_encode($result);
    }

    protected function filterTime(&$request, array $filters = [], $timestamp = false, $table = null)
    {
        $columCreatedAt = !empty($table) ? "$table.created_at" : 'created_at';

        if (!empty($filters['filterByYear'])) {
            $time = date('Y');
            if ($timestamp) {
                $time = date('Y', $timestamp);
            }
            $request->andWhere(["FROM_UNIXTIME($columCreatedAt,  '%Y')" => $time]);
        } elseif (!empty($filters['filterByMonth'])) {
            $time = date('Ym');
            if ($timestamp) {
                $time = date('Ym', $timestamp);
            }
            $request->andWhere(["FROM_UNIXTIME($columCreatedAt,  '%Y%m')" => $time]);
        } elseif (!empty($filters['filterByDay'])) {
            $time = date('Ymd');
            if ($timestamp) {
                $time = date('Ymd', $timestamp);
            }
            $request->andWhere(["FROM_UNIXTIME($columCreatedAt,  '%Y%m%d')" => $time]);
        }
    }
}

