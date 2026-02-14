<?php
namespace console\controllers;

use yii\helpers\Json;
use yii\console\Controller;
use common\models\Country;
use common\models\Resort;

class SeedresortController extends Controller
{
    public function actionIndex()
    {
        $json = file_get_contents(dirname(__FILE__) . '/../seeddata/resorts.json');

        $updatedCount = 0;
        $addedCount = 0;

        foreach (Json::decode($json) as $item) {

            $existsItem = Resort::findOne(['name' => $item['name']]);

            if ($existsItem && ($existsItem->sletat_id == null || $existsItem->sletat_id == $item['id'])) {
                $existsItem->sletat_id = $item['id'];
                $existsItem->update();
                $updatedCount++;
            } else {

                $country = Country::findOne(['sletat_id' => $item['countryId']]);

                $newItem = new Resort();
                $newItem->country_id = $country->id;
                $newItem->name = $item['name'];
                $newItem->sletat_id = $item['id'];
                $newItem->insert();
                $addedCount++;
            }
        }

        echo 'Updated: ' . $updatedCount . PHP_EOL;
        echo 'Added: ' . $addedCount . PHP_EOL;
    }
}