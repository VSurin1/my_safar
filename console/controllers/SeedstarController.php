<?php
namespace console\controllers;

use yii\helpers\Json;
use yii\console\Controller;
use common\models\Star;

class SeedstarController extends Controller
{
    public function actionIndex()
    {
        $json = file_get_contents(dirname(__FILE__) . '/../seeddata/stars.json');

        foreach (Json::decode($json) as $item) {

            $existsItem = Star::findOne(['name' => $item['name']]);

            if ($existsItem) {
                $existsItem->sletat_id = $item['id'];
                $existsItem->update();
            } else {
                $newItem = new Star();
                $newItem->name = $item['name'];
                $newItem->sletat_id = $item['id'];
                $newItem->insert();
            }
        }
    }
}