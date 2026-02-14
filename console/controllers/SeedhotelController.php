<?php
namespace console\controllers;

use yii\helpers\Json;
use yii\console\Controller;
use common\models\Resort;
use common\models\Star;
use common\models\Hotel;

class SeedhotelController extends Controller
{
    public function actionIndex()
    {
        $json = file_get_contents(dirname(__FILE__) . '/../seeddata/hotels.json');

        $stars = [];

        foreach (Star::find()->asArray()->all() as $star) {

            $stars[$star['sletat_id']] = $star;
        }

        foreach (Json::decode($json) as $item) {

            $resort = Resort::findOne(['sletat_id' => $item['resortId']]);

            $existsItem = Hotel::findOne(['title' => $item['name']]);

            $star = $stars[$item['starId']];

            if ($existsItem) {
                $existsItem->sletat_id = $item['id'];
                $existsItem->resort_id = $resort->id;
                $existsItem->star_id = $star['id'];
                $existsItem->has_links = $item['hasLinks'];
                $existsItem->update();
            } else {
                $newItem = new Hotel();
                $newItem->title = $item['name'];
                $newItem->sletat_id = $item['id'];
                $newItem->resort_id = $resort->id;
                $newItem->star_id = $star['id'];
                $newItem->has_links = $item['hasLinks'];
                $newItem->city_id = 0;

                switch ($star['name']) {
                    case "1*":
                        $newItem->rate = 1;
                        break;
                    case "2*":
                        $newItem->rate = 2;
                        break;
                    case "3*":
                        $newItem->rate = 3;
                        break;
                    case "4*":
                        $newItem->rate = 4;
                        break;
                    case "5*":
                        $newItem->rate = 5;
                        break;
                    case "Apts":
                        $newItem->rate = 4;
                        break;
                    case "HV-1":
                        $newItem->rate = 4;
                        break;
                    case "HV-2":
                        $newItem->rate = 3;
                        break;
                    case "Villas":
                        $newItem->rate = 4;
                        break;
                }

                $newItem->insert(false);
            }
        }
    }
}