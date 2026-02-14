<?php

namespace common\models\tour;


class TourCoreCountryFrom extends TourCoreCountry
{
    public function init()
    {
        $this->type = self::TYPE_FROM;
    }
}
