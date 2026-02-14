<?php

namespace common\models\tour;
class TourCoreCityFrom extends TourCoreCity
{
    public function init()
    {
        $this->type = self::TYPE_FROM;
    }
}
