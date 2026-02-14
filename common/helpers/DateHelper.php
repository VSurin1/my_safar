<?php

namespace common\helpers;

use DateTime;

class DateHelper
{
    public static function getDiffBetweenDates($firstDate, $secondDate, $type = 'days')
    {
        $firstDate = new DateTime($firstDate);
        $secondDate = new DateTime($secondDate);

        $interval = $firstDate->diff($secondDate);

        if ($type === 'h') {
            return ($interval->days * 24) + $interval->h;
        }

        return $interval->$type;
    }

    public static function shiftDate($date, $shift)
    {
        $shiftedDate = date('Y-m-d', strtotime($date . ' + ' . $shift . ' days'));
        return $shiftedDate;
    }

    public static function pluralization($count)
    {
        $forms = array(
            \Yii::t('app', 'ночь'),
            \Yii::t('app', 'ночи'),
            \Yii::t('app', 'ночей')
        );
        $count = abs($count);
        $lastDigit = $count % 10;
        $secondLastDigit = ($count / 10) % 10;

        if ($lastDigit === 1 && $secondLastDigit !== 1) {
            return $forms[0];  // Форма для одного
        } elseif ($lastDigit >= 2 && $lastDigit <= 4 && ($secondLastDigit !== 1 || $secondLastDigit === 0)) {
            return $forms[1];  // Форма для 2-4
        } else {
            return $forms[2];  // Форма для 5 і більше
        }
    }

    public static function getDaysUntil(string $date): int
    {
        $date = date('Y-m-d', strtotime($date));
        $targetDate = new DateTime($date);
        $currentDate = new DateTime(date('Y-m-d'));

        if ($targetDate < $currentDate) {
            return 0;
        }

        $interval = $currentDate->diff($targetDate);

        return (int)$interval->format('%a');
    }

    /**
     * Convert a date to Y-m-d H:i:s format
     *
     * @param string $date The date string to convert
     * @return string|null The formatted date string or null if invalid
     */
    public static function convertFlightDateToDbDateTime($date)
    {
        if (empty($date)) {
            return null;
        }

        $formats = [
            'd.m.Y H:i:s',
            'd.m.Y H:i',
            'Y-m-d H:i:s',
            'Y-m-d H:i',
            'Y/m/d H:i:s',
            'Y/m/d H:i',
            'm/d/Y H:i:s',
            'm/d/Y H:i',
            'd-m-Y H:i:s',
            'd-m-Y H:i',
            'Y-m-d',
            'd.m.Y',
            'd-m-Y',
        ];

        foreach ($formats as $format) {
            $datetime = \DateTime::createFromFormat($format, $date);
            if ($datetime) {
                return $datetime->format('Y-m-d H:i:s');
            }
        }

        return null;
    }
}