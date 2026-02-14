<?php


namespace frontend\helpers;


class Time
{
    public static function secondsFromTime($time)
    {
        list($h, $m, $s) = explode(':', $time);
        return ($h * 3600) + ($m * 60) + $s;
    }
}