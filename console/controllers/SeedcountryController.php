<?php
namespace console\controllers;

use yii\helpers\Json;
use yii\console\Controller;
use common\models\Country;

class SeedcountryController extends Controller
{
    public function actionIndex()
    {
        $json = file_get_contents(dirname(__FILE__) . '/../seeddata/countries.json');

        foreach (Json::decode($json) as $country) {

            $existsCountry = Country::findOne(['title' => $country['name']]);

            if ($existsCountry) {
                $existsCountry->sletat_id = $country['id'];
                $existsCountry->update();
            } else {
                $newCountry = new Country();
                $newCountry->title = $country['name'];
                $newCountry->sletat_id = $country['id'];
                $newCountry->insert();
            }
        }
    }
}