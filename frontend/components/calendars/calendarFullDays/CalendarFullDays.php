<?php

namespace frontend\components\calendars\calendarFullDays;

use yii\base\Widget;
use Yii;

class CalendarFullDays extends Widget
{
    public $name;

    public function init()
    {
        parent::init();

        Yii::setAlias('@calendarFullDays', __DIR__);
    }

    public function run()
    {
        return $this->render('calendar_init', ['name' => $this->name]);
    }
}