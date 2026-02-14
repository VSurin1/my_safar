<?php

namespace common\models\tour;

class TourCoreCityTo extends TourCoreCity
{
    public function init()
    {
        $this->type = self::TYPE_TO;
    }
}
