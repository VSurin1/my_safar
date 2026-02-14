<?php
namespace console\controllers;

use yii\helpers\Json;
use yii\console\Controller;
use common\models\Source;

class SeedsourceController extends Controller
{
    public function actionIndex()
    {
        $json = file_get_contents(dirname(__FILE__) . '/../seeddata/sources.json');

        foreach (Json::decode($json) as $item) {

            $existsItem = Source::findOne(['name' => $item['name']]);

            if ($existsItem) {
                $existsItem->sletat_id = $item['id'];
                $existsItem->update();
            } else {
                $newItem = new Source();
                $newItem->name = $item['name'];
                $newItem->sletat_id = $item['id'];
                $newItem->insert();
            }
        }
    }
}