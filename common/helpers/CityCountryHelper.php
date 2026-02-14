<?php

namespace common\helpers;

use common\models\Country;
use common\models\CountryType;

class CityCountryHelper
{
    public static function getHotelCountriesForDropdown()
    {
        $countryTypes = CountryType::find()->where(['type' => CountryType::TYPE_HOTEL])->all();

        $result = [];
        foreach ($countryTypes as $countryType) {
            $country = $countryType->country;
            foreach ($country->cities as $city) {
                $result[] = [
                    'city_id' => $city->id,
                    'city_title' => $city->title,
                    'country_id' => $country->id,
                    'country_title' => $country->title,
                ];
            }

        }

        return $result;
    }
}