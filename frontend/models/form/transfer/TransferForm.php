<?php

namespace frontend\models\form\transfer;

use common\models\City;
use common\models\CityType;
use common\models\transfer\TransferOrder;
use Yii;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use common\models\transfer\TransferCountry;
use common\models\transfer\TransferAirport;
use common\models\transfer\Transfer;
use common\models\transfer\TransferRoute;

/**
 * Class TransferForm
 *
 * @property Transfer $transferModel
 * @property TransferRoute $transferRouteModel
 */
class TransferForm extends TransferOrder
{
    public $from_city;

    public $to_city;

    public $airport;

    public $count_people;

    public $transfer;

    public $date;

    public $guide_is;

    public $route;

    public $route_name;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['from_city', 'to_city', 'airport', 'number_of_adults', 'count_people', 'transfer', 'date', 'route', 'route_name'],
                'required'
            ],
            [
                ['from_city', 'to_city', 'airport', 'number_of_adults', 'count_people', 'transfer', 'guide_is', 'route'],
                'integer'
            ],
            ['route_name', 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'from_city' => 'Город отправления',
            'to_city' => 'Город прибытия',
            'Airport' => 'Аэропорт',
            'count_people' => 'Количество человек',
            'transfer' => 'Вид трансфера',
        ];
    }

    /**
     * @return array|string[]
     */
    public static function getCountriesForDropdown()
    {
        $result =
            ArrayHelper::map(
                TransferCountry::find()
                    ->select(['title', 'id'])
                    ->indexBy('id')
                    ->groupBy('id')
                    ->all(),
                'id',
                'title'
            );

        if (!empty($result)) {
            $result = [0 => 'Не выбрано'] + $result;
        }

        return $result;
    }

    /**
     * @param $cityId
     * @return array|string[]
     */
    public static function getCitiesForDropdown($cityId)
    {
        $modelCity = City::findOne($cityId);
        $result =
            ArrayHelper::map(
                City::find()
                    ->alias('c')
                    ->select(['c.title', 'c.id'])
                    ->joinWith(['cityType'])
                    ->indexBy('id')
                    ->where(['c.country_id' => $modelCity->country_id])
                    ->groupBy('c.id')
                    ->all(),
                'id',
                'title'
            );

        if (!empty($result)) {
            $result = [0 => 'Не выбрано'] + $result;
        }

        return $result;
    }

    /**
     * @param $cityId
     * @return array|string[]
     */
    public static function getAirportsForDropdown($cityId)
    {
        return
            ArrayHelper::map(
                TransferAirport::find()
                    ->select(['title', 'id'])
                    ->indexBy('id')
                    ->where(['city_id' => $cityId])
                    ->groupBy('id')
                    ->all(),
                'id',
                'title'
            );
    }

    /**
     * @return array|string[]
     */
    public static function getTransfersForDropdown($withDeleted = true)
    {
        $request = Transfer::find()
            ->select(['title', 'id'])
            ->indexBy('id')
            ->groupBy('id');

        if (!$withDeleted) {
            $request->where(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        return
            ArrayHelper::map(
                $request->all(),
                'id',
                'title'
            );
    }

    /**
     * Gets query for [[Transfer]].
     *
     * @return ActiveQuery
     */
    public function getTransferModel()
    {
        return Transfer::find()->where(['id' => $this->transfer]);
    }

    public function getTransferRouteModel()
    {
        return TransferRoute::find()->where(['id' => $this->route]);
    }

    public function getDate()
    {
        $date = Yii::$app->request->get('transfer-date');
        $date = $this->convertDate($date);

        return $date;
    }

    public function convertDate($inputDate)
    {
        $monthMap = [
            'янв.' => '01',
            'февр.' => '02',
            'март' => '03',
            'апр.' => '04',
            'май' => '05',
            'июнь' => '06',
            'июля' => '07',
            'авг.' => '08',
            'сент.' => '09',
            'окт.' => '10',
            'нояб.' => '11',
            'дек.' => '12',
        ];

        $dateParts = explode(' ', $inputDate);
        $dateParts = array_filter($dateParts);
        $dateParts = array_values($dateParts);

        $day = (int)trim($dateParts[1]);
        $month = trim($dateParts[2]);
        $year = date('Y');

        if (isset($monthMap[$month])) {
            $month = $monthMap[$month];
        } else {
            return date('d.m.Y');
        }

        $formattedDate = date('d.m.Y', strtotime($year . '-' . $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));

        return $formattedDate;
    }
}