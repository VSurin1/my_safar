<?php

namespace managers\frontend\models;

use common\models\Order;
use common\models\RBAC;
use common\models\TourCore;
use Yii;
use yii\db\Expression;

class PaUserTransaction extends \common\models\partners\PaUserTransaction
{
    public function getAmount(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where(['AND',
            ['type' => self::TYPE_ORDER],
            ['status' => self::STATUS_PAID],
        ]);

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $this->filterTime($request, $filters, $timestamp);

        return (float)$request->sum('amount');
    }

    public function getBalance(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where(['AND',
            ['type' => self::TYPE_ORDER],
            ['status' => self::STATUS_PAID],
        ]);

        $request2 = self::find()->where(['AND',
            ['type' => self::TYPE_WITHDRAW],
            ['not in', 'status', [self::STATUS_CANCEL]],
        ]);

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
            $request2->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $this->filterTime($request, $filters, $timestamp);
        $this->filterTime($request2, $filters, $timestamp);

        return (float)$request->sum('amount') - (float)$request2->sum('amount');
    }

    public function getEarned(array $filters = [], $timestamp = false, $partnerIds = null)
    {
        $request = self::find()->where(['AND',
            ['type' => self::TYPE_ORDER],
            ['status' => self::STATUS_PAID],
        ])->andFilterWhere(['partner_id' => $partnerIds]);

        $request2 = self::find()->where(['AND',
            ['type' => self::TYPE_WITHDRAW],
            ['status' => self::STATUS_PAID],
        ])->andFilterWhere(['partner_id' => $partnerIds]);

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
            $request2->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $this->filterTime($request, $filters, $timestamp);
        $this->filterTime($request2, $filters, $timestamp);

        return (float)$request->sum('amount') - (float)$request2->sum('amount');
    }

    public function getCountSales(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where([
            'type' => self::TYPE_ORDER,
        ]);

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $this->filterTime($request, $filters, $timestamp);

        return $request->count();
    }

    public function getCountWithdrawal(array $filters = [], $timestamp = false)
    {
        $request = self::find()->where([
            'type' => self::TYPE_WITHDRAW,
            'status' => [
                self::STATUS_CONFIRM,
                self::STATUS_WAITING_CONFIRM
            ]
        ]);

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $this->filterTime($request, $filters, $timestamp);

        return $request->count();
    }

    public function getCountTourWaitPayment(array $filters = [], $timestamp = false)
    {
        $request = Order::find()
            ->leftJoin('tour_core', 'tour_core.id = order.tour_core_id')
            ->where(['AND',
                ['order.status' => Order::STATUS_WAIT_PAID],
                ['IS NOT', 'partner_id', null]
            ]);

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $this->filterTime($request, $filters, $timestamp, 'order');

        return $request->count();
    }

    public function getTopSale()
    {
        $data = self::find()
            ->alias('ut')
            ->select(['ut.*', 'tour_core.title', 'ut.partner_id', 'pa_user.name', 'pa_user.lastname', 'COUNT(*) as count', 'SUM(ut.amount) as sum_amount'])
            ->leftJoin('order', 'order.id = ut.order_id')
            ->leftJoin('tour_core', 'tour_core.id = order.tour_core_id')
            ->leftJoin('pa_user', 'pa_user.id = ut.partner_id')
            ->where(['AND',
                ['ut.type' => self::TYPE_ORDER],
                ['ut.status' => self::STATUS_PAID],
                ['>=', 'ut.created_at', new Expression('UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY))')]
            ])
            ->andfilterWhere(['ut.partner_id' => Yii::$app->user->identity->getManagerPartners()])
            ->groupBy('tour_core.id')
            ->orderBy(['count' => SORT_DESC])
            ->limit(5)
            ->asArray()
            ->all();

        $result = [];
        foreach ($data as $item) {
            $earnedToday = $this->getEarned(['filterByDay' => true], false, [$item['partner_id']]);
            $earnedToday = Yii::$app->formatter->asCurrency($earnedToday, 'USD');

            $result[] =[
                'name' => $item['lastname'] . ' ' . $item['name'],
                'earnedToday' => $earnedToday,
                'earned' => Yii::$app->formatter->asCurrency($item['sum_amount'], 'USD'),
            ];
        }

        return $result;
    }

    public function getCountCarts(array $filters = [], $timestamp = false)
    {
        $request = Order::find()
            ->leftJoin('tour_core', 'tour_core.id = order.tour_core_id')
            ->where(['order.status' => Order::STATUS_WAIT_MODERATOR]);

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $this->filterTime($request, $filters, $timestamp, 'order');

        return $request->count();
    }

    public function getCountTour(int $status, bool $currentMont = false)
    {
        $request = TourCore::find()
            ->where([
                'status' => $status
            ]);

        if ($currentMont) {
            $request->andWhere(["FROM_UNIXTIME(created_at,  '%Y%m')" => date('Ym')]);
        }

        if (Yii::$app->user->identity->isManager()) {
            $request->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        return $request->count();
    }

    /**
     * @return bool|int|string|null
     */
    public function getCountEmployees()
    {
        if (Yii::$app->user->identity->isTopManager()) {
            return Yii::$app->user->identity->getCountUserByRole(RBAC::ROLE_MANAGER);
        }

        if (Yii::$app->user->identity->isManager()) {
            return (new MaManagerPartner)->getCountManagerPartners();
        }

        return false;
    }
}

