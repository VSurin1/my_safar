<?php

namespace common\helpers\tour;

use common\models\Order;
use common\helpers\DateHelper;

class OrderHelper
{
    public static function getTimeExpired($order, $type = 'text')
    {
        if ($order->status !== Order::STATUS_WAIT_PAID) {
            return false;
        }

        $tourCore = current($order->orderItems)->model->tourCore;
        $tour = current($order->orderItems)->model->modelTour;
        $tourAirline = !empty(current($tour->tourAirline)->time_departure) ? current($tour->tourAirline)->time_departure : false;

        if ($tourCore->is_flight !== 1 && !$tourAirline) {
            $timeHour = 30;
        } else {
            $diffAirlineDay = DateHelper::getDiffBetweenDates($tourAirline, date('Y-m-d H:i', time()));

            if ($diffAirlineDay >= 5) {
                $timeHour = 30;
            } else if ($diffAirlineDay < 5 && $diffAirlineDay >= 2) {
                $timeHour = 10;
            } else {
                $timeHour = 2;
            }
        }

        $timeHour -= DateHelper::getDiffBetweenDates(date('Y-m-d H:i', $order->created_at), date('Y-m-d H:i', time()), 'h');

        return $timeHour >= 0 ? $timeHour : false;
    }
}