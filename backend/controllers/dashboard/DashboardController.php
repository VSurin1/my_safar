<?php

namespace backend\controllers\dashboard;

use common\helpers\tour\TourPriceHelper;
use common\models\hotel\HotelOrder;
use common\models\service\additional_service\OrdersAddServiceTrain;
use Yii;
use common\models\Order;
use common\models\chat\Chat;
use common\models\chat\ChatGuest;
use common\models\mailing\Mailing;
use common\models\referral\Referral;
use common\models\transfer\TransferOrder;
use common\models\User;
use common\models\visa\VisaOrder;
use common\models\avia\AviaTicketOrder;
use yii\web\Controller;
use yii\filters\AccessControl;
use common\models\RBAC;
use common\components\SubscriptionCheckBehavior;

class DashboardController extends Controller
{
    private $dateFrom;
    private $dateTo;
    private $timeTodayStart;
    private $timeTodayEnd;
    private $timeYesterdayStart;
    private $timeYesterdayEnd;
    private $timeMonthStart;
    private $timeMonthEnd;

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

    public function init()
    {
        $this->dateFrom = Yii::$app->request->get('from') ?? date('1.m.Y');
        $this->dateTo = Yii::$app->request->get('to') ?? date('t.m.Y');

        $this->timeTodayStart = strtotime($this->dateFrom);
        $this->timeTodayEnd = strtotime(date($this->dateTo . ' 23:59:59'));
        $this->timeYesterdayStart = strtotime('-1 day', strtotime(date($this->dateFrom . ' 00:00:00')));
        $this->timeYesterdayEnd = strtotime('-1 day', strtotime(date($this->dateTo . '23:59:59')));
        $this->timeMonthStart = strtotime(date($this->dateFrom . ' 00:00:00'));
        $this->timeMonthEnd = strtotime(date($this->dateTo . ' 23:59:59'));

        parent::init();
    }

    public function actionIndex()
    {
        $this->layout = 'dashboard/main';

        return $this->render('index', [
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
            'statisticTours' => $this->getStatisitcTour(),
            'statisticVisa' => $this->getStatisticVisa(),
            'statisticTransfer' => $this->getStatisticTransfer(),
            'statisticHotel' => $this->getStatisticHotel(),
            'statisticAvia' => $this->getStatisticAvia(),
            'registrationToDay' => $this->getRegistrationToDay(),
            'authorizationToDay' => $this->getAuthorizationToDay(),
            'notConfirmToDay' => $this->getNotConfirmToDay(),
            'resetPasswordToDay' => $this->getresetPasswordToDay(),
            'supportToDay' => $this->getSupportToDay(),
            'sendEmailToDay' => $this->getSendEmailToDay(),
            'waitPaidOrderToDay' => $this->getWaitPaidOrderToDay(),
            'referralToDay' => $this->getReferralToDay(),
            'priceTourInMonth' => $this->getPriceTourInMonth(),
            'priceVisaInMonth' => $this->getPriceVisaInMonth(),
            'priceTransferInMonth' => $this->getPriceTransferInMonth(),
            'priceHotelInMonth' => $this->getPriceHotelInMonth(),
            'priceAviaInMonth' => $this->getPriceAviaInMonth(),
            'chatRequest' => $this->getChatRequest(),
        ]);
    }

    private function getRegistrationToDay()
    {
        $user = User::find()
            ->where(['between', 'created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'status', [User::STATUS_ACTIVE]])
            ->all();

        $oldUser = User::find()
            ->where(['between', 'created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'status', [User::STATUS_ACTIVE]])
            ->all();

        $countOldUser = count($oldUser);
        $countUser = count($user);

        $percent = '100';
        if ($countOldUser > 0) {
            $percent = round(($countUser - $countOldUser) / $countOldUser * 100);
        } elseif ($countOldUser == 0 && $countUser == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $countUser,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getReferralToDay()
    {
        $countReferral = Referral::find()
            ->where(['between', 'created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['is_referral' => Referral::TYPE_USER_REGISTER])
            ->count();

        $countOldReferral = Referral::find()
            ->where(['between', 'created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['is_referral' => Referral::TYPE_USER_REGISTER])
            ->count();

        $percent = '100';
        if ($countOldReferral > 0) {
            $percent = round(($countReferral - $countOldReferral) / $countOldReferral * 100);
        } elseif ($countOldReferral == 0 && $countReferral == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $countReferral,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getSendEmailToDay()
    {
        $countMailing = Mailing::find()
            ->where(['between', 'created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->count();

        $countOldMailing = Mailing::find()
            ->where(['between', 'created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->count();

        $percent = '100';
        if ($countOldMailing > 0) {
            $percent = round(($countMailing - $countOldMailing) / $countOldMailing * 100);
        } elseif ($countOldMailing == 0 && $countMailing == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $countMailing,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getWaitPaidOrderToDay()
    {
        $orderCount = Order::find()
            ->innerJoinWith('user')
            ->where(['between', 'order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'order.status', [Order::STATUS_WAIT_PAID]])
            ->count();

        $visaOrderCount = VisaOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'visa_order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'visa_order.status', [VisaOrder::STATUS_WAIT_PAID]])
            ->count();

        $transferOrderCount = TransferOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'transfer_order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'transfer_order.status', [TransferOrder::STATUS_WAIT_PAID]])
            ->count();

        $oldOrderCount = Order::find()
            ->innerJoinWith('user')
            ->where(['between', 'order.created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'order.status', [Order::STATUS_WAIT_PAID]])
            ->count();

        $oldVisaOrderCount = VisaOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'visa_order.created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'visa_order.status', [VisaOrder::STATUS_WAIT_PAID]])
            ->count();

        $oldTransferOrderCount = TransferOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'transfer_order.created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'transfer_order.status', [TransferOrder::STATUS_WAIT_PAID]])
            ->count();

        $sumOrder = $orderCount + $visaOrderCount + $transferOrderCount;
        $sumOldOrder = $oldOrderCount + $oldVisaOrderCount + $oldTransferOrderCount;

        $percent = '100';
        if ($sumOldOrder > 0) {
            $percent = round(($sumOrder - $sumOldOrder) / $sumOldOrder * 100);
        } elseif ($sumOldOrder == 0 && $sumOrder == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $sumOrder,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getSupportToDay()
    {
        $countChat = Chat::find()
            ->where(['between', 'created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'status', [Chat::STATUS_ACTIVE]])
            ->count();

        $countOldChat = Chat::find()
            ->where(['between', 'created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'status', [Chat::STATUS_ACTIVE]])
            ->count();

        $countChatGuest = ChatGuest::find()
            ->where(['between', 'created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'status', [Chat::STATUS_ACTIVE]])
            ->count();

        $countOldChatGuest = ChatGuest::find()
            ->where(['between', 'created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'status', [Chat::STATUS_ACTIVE]])
            ->count();

        $countChat += $countChatGuest;
        $countOldChat += $countOldChatGuest;

        $percent = '100';
        if ($countOldChat > 0) {
            $percent = round(($countChat - $countOldChat) / $countOldChat * 100);
        } elseif ($countOldChat == 0 && $countChat == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $countChat,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getNotConfirmToDay()
    {
        $user = User::find()
            ->where(['between', 'created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'status', [User::STATUS_INACTIVE]])
            ->all();

        $oldUser = User::find()
            ->where(['between', 'created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'status', [User::STATUS_INACTIVE]])
            ->all();

        $countOldUser = count($oldUser);
        $countUser = count($user);

        $percent = '100';
        if ($countOldUser > 0) {
            $percent = round(($countUser - $countOldUser) / $countOldUser * 100);
        } elseif ($countOldUser == 0 && $countUser == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $countUser,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getResetPasswordToDay()
    {
        $user = User::find()
            ->where(['between', 'reset_password_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'status', [User::STATUS_ACTIVE]])
            ->all();

        $oldUser = User::find()
            ->where(['between', 'reset_password_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'status', [User::STATUS_ACTIVE]])
            ->all();

        $countOldUser = count($oldUser);
        $countUser = count($user);

        $percent = '100';
        if ($countOldUser > 0) {
            $percent = round(($countUser - $countOldUser) / $countOldUser * 100);
        } elseif ($countOldUser == 0 && $countUser == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $countUser,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getAuthorizationToDay()
    {
        $user = User::find()
            ->where(['between', 'autherization_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'status', [User::STATUS_ACTIVE]])
            ->all();

        $oldUser = User::find()
            ->where(['between', 'autherization_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'status', [User::STATUS_ACTIVE]])
            ->all();

        $countOldUser = count($oldUser);
        $countUser = count($user);

        $percent = '100';
        if ($countOldUser > 0) {
            $percent = round(($countUser - $countOldUser) / $countOldUser * 100);
        } elseif ($countOldUser == 0 && $countUser == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'count' => $countUser,
            'percent' => $percent . '%',
            'type' => $type,
        ];
    }

    private function getStatisticVisa()
    {
        $visaOrder = VisaOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'visa_order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'visa_order.status', [VisaOrder::STATUS_PAID, VisaOrder::STATUS_CONFIRMED, VisaOrder::STATUS_PAID, VisaOrder::STATUS_DONE]])
            ->all();

        $oldVisaOrder = VisaOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'visa_order.created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'visa_order.status', [VisaOrder::STATUS_PAID, VisaOrder::STATUS_CONFIRMED, VisaOrder::STATUS_PAID, VisaOrder::STATUS_DONE]])
            ->all();

        $visaAwaitingPayment = VisaOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'visa_order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'visa_order.status', [VisaOrder::STATUS_WAIT_PAID]])
            ->count();

        $price = 0;
        foreach ($visaOrder as $item) {
            $price += $item->fullPrice;
        }

        $oldPrice = 0;
        foreach ($oldVisaOrder as $item) {
            $oldPrice += $item->fullPrice;
        }

        $percent = '100';
        if ($oldPrice > 0) {
            $percent = round(($price - $oldPrice) / $oldPrice * 100);
        } elseif ($oldPrice == 0 && $price == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'price' => '$' . $price,
            'percent' => $percent . '%',
            'awaitingPayment' => $visaAwaitingPayment,
            'type' => $type,
        ];
    }

    private function getStatisticTransfer()
    {
        $transferOrder = TransferOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'transfer_order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'transfer_order.status', [TransferOrder::STATUS_CONFIRMED, TransferOrder::STATUS_PAID, TransferOrder::STATUS_DONE]])
            ->all();

        $oldTransferOrder = TransferOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'transfer_order.created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'transfer_order.status', [TransferOrder::STATUS_CONFIRMED, TransferOrder::STATUS_PAID, TransferOrder::STATUS_DONE]])
            ->all();

        $transferAwaitingPayment = TransferOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'transfer_order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'transfer_order.status', [TransferOrder::STATUS_WAIT_PAID]])
            ->count();

        $price = 0;
        foreach ($transferOrder as $item) {
            $price += $item->price;
        }

        $oldPrice = 0;
        foreach ($oldTransferOrder as $item) {
            $oldPrice += $item->price;
        }

        $percent = '100';
        if ($oldPrice > 0) {
            $percent = round(($price - $oldPrice) / $oldPrice * 100);
        } elseif ($oldPrice == 0 && $price == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'price' => '$' . $price,
            'percent' => $percent . '%',
            'awaitingPayment' => $transferAwaitingPayment,
            'type' => $type,
        ];
    }

    private function getStatisitcTour()
    {
        $order = Order::find()
            ->innerJoinWith('user')
            ->where(['between', 'order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'order.status', [Order::STATUS_DONE, Order::STATUS_PAID, Order::STATUS_CONFIRMED]])
            ->all();

        $oldOrder = Order::find()
            ->innerJoinWith('user')
            ->where(['between', 'order.created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'order.status', [Order::STATUS_DONE, Order::STATUS_PAID, Order::STATUS_CONFIRMED]])
            ->all();

        $orderAwaitingPayment = Order::find()
            ->innerJoinWith('user')
            ->where(['between', 'order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'order.status', [Order::STATUS_WAIT_PAID]])
            ->count();

        $price = 0;
        foreach ($order as $item) {
            $modelTourPriceHelper = new TourPriceHelper(current($item->orderItems)->model->modelTour, [
                'countAdults' => current($item->orderItems)->model->prepareDataForOrder['number_of_adults'],
                'countChildren' => current($item->orderItems)->model->prepareDataForOrder['number_of_children'],
                'countBaby' => current($item->orderItems)->model->prepareDataForOrder['number_of_baby'],
                'idRoomTypePlacement' => current($item->orderPackage)->types_room,
                'visaId' => current($item->orderItems)->model->tour_visa_id ?? 1,
                'foodId' => current($item->orderItems)->model->tour_food_id ?? 1,
            ]);

            if ($item->user !== null && ($item->user->isAgent() || $item->user->isSubAgent())) {
                $price += $modelTourPriceHelper->calculatePriceForAgent($item->user)->getPrice();
            } else {
                $price += $modelTourPriceHelper->calculateSalePrice()->getPrice();
            }

            $price += $item->priceAdditionalService;
        }

        $oldPrice = 0;
        foreach ($oldOrder as $item) {
            $modelTourPriceHelper = new TourPriceHelper(current($item->orderItems)->model->modelTour, [
                'countAdults' => current($item->orderItems)->model->prepareDataForOrder['number_of_adults'],
                'countChildren' => current($item->orderItems)->model->prepareDataForOrder['number_of_children'],
                'countBaby' => current($item->orderItems)->model->prepareDataForOrder['number_of_baby'],
                'idRoomTypePlacement' => current($item->orderPackage)->types_room,
                'visaId' => current($item->orderItems)->model->tour_visa_id ?? 1,
                'foodId' => current($item->orderItems)->model->tour_food_id ?? 1,
            ]);

            if ($item->user !== null && ($item->user->isAgent() || $item->user->isSubAgent())) {
                $oldPrice += $modelTourPriceHelper->calculatePriceForAgent($item->user)->getPrice();
            } else {
                $oldPrice += $modelTourPriceHelper->calculateSalePrice()->getPrice();
            }

            $oldPrice += $item->priceAdditionalService;
        }

        $percent = '100';
        if ($oldPrice > 0) {
            $percent = round(($price - $oldPrice) / $oldPrice * 100);
        } elseif ($oldPrice == 0 && $price == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'price' => '$' . $price,
            'percent' => $percent . '%',
            'awaitingPayment' => $orderAwaitingPayment,
            'type' => $type,
        ];
    }

    private function getStatisticHotel()
    {
        $order = HotelOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'hotel_order.created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'hotel_order.status', [HotelOrder::STATUS_DONE, HotelOrder::STATUS_PAID, HotelOrder::STATUS_CONFIRMED]])
            ->all();

        $oldOrder = HotelOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'hotel_order.created_at', $this->timeYesterdayStart, $this->timeYesterdayEnd])
            ->andWhere(['in', 'hotel_order.status', [HotelOrder::STATUS_DONE, HotelOrder::STATUS_PAID, HotelOrder::STATUS_CONFIRMED]])
            ->all();

        $orderAwaitingPayment = HotelOrder::find()
            ->where(['between', 'created_at', $this->timeTodayStart, $this->timeTodayEnd])
            ->andWhere(['in', 'status', [HotelOrder::STATUS_WAIT_PAID]])
            ->count();

        $price = 0;
        foreach ($order as $item) {
            $price += $item->price;
        }

        $oldPrice = 0;
        foreach ($oldOrder as $item) {
            $oldPrice += $item->price;
        }

        $percent = '100';
        if ($oldPrice > 0) {
            $percent = round(($price - $oldPrice) / $oldPrice * 100);
        } elseif ($oldPrice == 0 && $price == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'price' => '$' . $price,
            'percent' => $percent . '%',
            'awaitingPayment' => $orderAwaitingPayment,
            'type' => $type,
        ];
    }

    private function getStatisticAvia()
    {
        $timeTodayStart = date('Y-m-d H:i:s', $this->timeTodayStart);
        $timeTodayEnd = date('Y-m-d H:i:s', $this->timeTodayEnd);
        $timeYesterdayStart = date('Y-m-d H:i:s', $this->timeYesterdayStart);
        $timeYesterdayEnd = date('Y-m-d H:i:s', $this->timeYesterdayEnd);

        $order = AviaTicketOrder::find()
            ->where(['between', 'created_at', $timeTodayStart, $timeTodayEnd])
            ->andWhere(['in', 'status', [AviaTicketOrder::STATUS_DONE, AviaTicketOrder::STATUS_PAID, AviaTicketOrder::STATUS_CONFIRMED]])
            ->all();

        $oldOrder = AviaTicketOrder::find()
            ->where(['between', 'created_at', $timeYesterdayStart, $timeYesterdayEnd])
            ->andWhere(['in', 'status', [AviaTicketOrder::STATUS_DONE, AviaTicketOrder::STATUS_PAID, AviaTicketOrder::STATUS_CONFIRMED]])
            ->all();

        $orderAwaitingPayment = AviaTicketOrder::find()
            ->where(['between', 'created_at', $timeTodayStart, $timeTodayEnd])
            ->andWhere(['in', 'status', [AviaTicketOrder::STATUS_WAIT_PAID]])
            ->count();

        $price = 0;
        foreach ($order as $item) {
            if ($item->user->isAgent() || $item->user->isSubAgent()) {
                $price = $item->aviaTicket->getAgentPrice($item->aviaTicketBack, $item->user->id);
            } else {
                if (($item->priceWithSale < $item->price) && $item->priceWithSale > 0) {
                    $price = $item->priceWithSale + $item->getPriceAdditionalService();
                } else {
                    $price = $item->price + $item->getPriceAdditionalService();
                }
            }
        }

        $oldPrice = 0;
        foreach ($oldOrder as $item) {
            $oldPrice += $item->price;
        }

        $percent = '100';
        if ($oldPrice > 0) {
            $percent = round(($price - $oldPrice) / $oldPrice * 100);
        } elseif ($oldPrice == 0 && $price == 0) {
            $percent = '0';
        }

        $type = 'zeero';
        if ($percent > 0) {
            $type = 'success';
        } elseif($percent < 0) {
            $type = 'danger';
        }

        return [
            'price' => '$' . $price,
            'percent' => $percent . '%',
            'awaitingPayment' => $orderAwaitingPayment,
            'type' => $type,
        ];
    }

    private function getPriceTourInMonth()
    {
        $order = Order::find()
            ->innerJoinWith('user')
            ->where(['between', 'order.created_at', $this->timeMonthStart, $this->timeMonthEnd])
            ->andWhere(['in', 'order.status', [Order::STATUS_DONE, Order::STATUS_PAID, Order::STATUS_CONFIRMED]])
            ->all();

        $price = 0;
        foreach ($order as $item) {
            $modelTourPriceHelper = new TourPriceHelper(current($item->orderItems)->model->modelTour, [
                'countAdults' => current($item->orderItems)->model->prepareDataForOrder['number_of_adults'],
                'countChildren' => current($item->orderItems)->model->prepareDataForOrder['number_of_children'],
                'countBaby' => current($item->orderItems)->model->prepareDataForOrder['number_of_baby'],
                'idRoomTypePlacement' => current($item->orderPackage)->types_room,
                'visaId' => current($item->orderItems)->model->tour_visa_id ?? 1,
                'foodId' => current($item->orderItems)->model->tour_food_id ?? 1,
            ]);

            if ($item->user !== null && ($item->user->isAgent() || $item->user->isSubAgent())) {
                $price += $modelTourPriceHelper->calculatePriceForAgent($item->user)->getPrice();
            } else {
                $price += $modelTourPriceHelper->calculateSalePrice()->getPrice();
            }

            $price += $item->priceAdditionalService;
        }

        return '$' . $price;
    }

    private function getPriceVisaInMonth()
    {
        $visaOrder = VisaOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'visa_order.created_at', $this->timeMonthStart, $this->timeMonthEnd])
            ->andWhere(['in', 'visa_order.status', [VisaOrder::STATUS_PAID, VisaOrder::STATUS_CONFIRMED, VisaOrder::STATUS_PAID, VisaOrder::STATUS_DONE]])
            ->all();

        $price = 0;
        foreach ($visaOrder as $item) {
            $price += $item->fullPrice;
        }

        return '$' . $price;
    }

    private function getPriceTransferInMonth()
    {
        $transferOrder = TransferOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'transfer_order.created_at', $this->timeMonthStart, $this->timeMonthEnd])
            ->andWhere(['in', 'transfer_order.status', [TransferOrder::STATUS_CONFIRMED, TransferOrder::STATUS_PAID, TransferOrder::STATUS_DONE]])
            ->all();

        $price = 0;
        foreach ($transferOrder as $item) {
            $price += $item->price;
        }

        return '$' . $price;
    }

    private function getPriceHotelInMonth()
    {
        $order = HotelOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'hotel_order.created_at', $this->timeMonthStart, $this->timeMonthEnd])
            ->andWhere(['in', 'hotel_order.status', [HotelOrder::STATUS_DONE, HotelOrder::STATUS_PAID, HotelOrder::STATUS_CONFIRMED]])
            ->all();

        $price = 0;
        foreach ($order as $item) {
            $price += $item->price;
        }

        return '$' . $price;
    }

    private function getPriceAviaInMonth()
    {
        $timeTodayStart = date('Y-m-d H:i:s', $this->timeTodayStart);
        $timeMonthEnd = date('Y-m-d H:i:s', $this->timeMonthEnd);

        $order = AviaTicketOrder::find()
            ->innerJoinWith('user')
            ->where(['between', 'avia_ticket_orders.created_at', $timeTodayStart, $timeMonthEnd])
            ->andWhere(['in', 'avia_ticket_orders.status', [AviaTicketOrder::STATUS_DONE, AviaTicketOrder::STATUS_PAID, AviaTicketOrder::STATUS_CONFIRMED]])
            ->all();

        $price = 0;
        foreach ($order as $item) {
            if ($item->user->isAgent() || $item->user->isSubAgent()) {
                $price = $item->aviaTicket->getAgentPrice($item->aviaTicketBack);
            } else {
                if (($item->priceWithSale < $item->price) && $item->priceWithSale > 0) {
                    $price += $item->priceWithSale + $item->getPriceAdditionalService();
                } else {
                    $price += $item->price + $item->getPriceAdditionalService();
                }
            }
        }

        return '$' . $price;
    }

    private function getChatRequest()
    {
        $messages = Yii::$app->db->createCommand('
            SELECT cm1.created_at, cm1.message, ud.full_name, ud.img FROM `chat_message` AS cm1 
            INNER JOIN `chat` ON cm1.`chat_id` = `chat`.`id` 
            LEFT JOIN `user_detail` ud ON ud.user_id = cm1.creator_id 
            WHERE `chat`.`status`= 1 AND cm1.`created_at` = (
                SELECT max(cm2.`created_at`)
                FROM `chat_message` AS cm2
                WHERE cm2.chat_id = cm1.chat_id
            )
            GROUP BY `chat`.id
        ')->queryAll();

        $result = [];
        foreach ($messages as $item) {
            $result[] = [
                'fio' => $item['full_name'],
                'message' => $item['message'],
                'time' => Yii::$app->formatter->asDate($item['created_at'], 'long'),
                'img' => Yii::$app->params['frontSite'] .'/uploads/users/' . $item['img'],
            ];
        }

        return $result;
    }
}