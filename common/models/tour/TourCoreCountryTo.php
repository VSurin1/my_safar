<?php

namespace common\models\tour;


class TourCoreCountryTo extends TourCoreCountry
{
    public function init()
    {
        $this->type = self::TYPE_TO;
    }
}
