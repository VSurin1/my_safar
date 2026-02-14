<?php

namespace common\helpers\tour;

Class Weather
{
    public static function getTemperature ($city = null)
    {
        if (!$city) {
            return false;
        }

        $url = 'https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/'. $city .'?unitGroup=metric&key=E5ME28YTCEGU9DFSHFQJ3NBUS&contentType=json';

        $jsonTemperature = file_get_contents($url);

        if ($jsonTemperature !== false) {
            $weatherData = json_decode($jsonTemperature, true);

            if (isset($weatherData['days'])) {
                $temperature = $weatherData['days'];
            } else {
                return 'Temperature data not found.';
            }
        } else {
            return 'Failed to fetch weather data.';
        }

        return $temperature;
    }
}