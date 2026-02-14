<?php
namespace console\controllers;

use yii\helpers\Json;
use yii\console\Controller;
use common\models\Country;
use common\models\City;

class SeedcityController extends Controller
{
    public function actionIndex()
    {
        $json = file_get_contents(dirname(__FILE__) . '/../seeddata/departureCities.json');

        foreach (Json::decode($json) as $city) {

            $existsCity = City::findOne(['title' => $city['name']]);

            if ($existsCity) {
                $existsCity->sletat_id = $city['id'];
                $existsCity->update();
            } else {

                $country = Country::findOne(['sletat_id' => $city['countryId']]);

                $newCity = new City();
                $newCity->country_id = $country->id;
                $newCity->title = $city['name'];
                $newCity->sletat_id = $city['id'];
                $newCity->insert();
            }
        }
    }
}