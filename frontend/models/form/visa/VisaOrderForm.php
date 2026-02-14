<?php

namespace frontend\models\form\visa;

use common\models\Country;
use common\models\CountryType;
use Yii;
use yii\helpers\ArrayHelper;
use common\models\visa\VisaOrder;
use common\models\visa\VisaView;

/**
 * Class VisaOrderForm
 */
class VisaOrderForm extends VisaOrder
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_id', 'visa_view_id', 'people_count', 'date'], 'required',  'message' => 'Нужно заполнить'],
            [['transfer', 'id'], 'integer'],
        ];
    }

    /**
     * @return array|string[]
     */
    public static function getCountriesForDropdown()
    {
        return
            ArrayHelper::map(
                Country::find()
                    ->alias('c')
                    ->select(['c.title', 'c.id'])
                    ->joinWith(['countryType'])
                    ->andFilterWhere(['{{%country_type}}.type' => CountryType::TYPE_VISA])
                    ->groupBy('c.id')
                    ->indexBy('id')
                    ->all(),
                'id',
                'title'
            );
    }


    /**
     * @param $countryId
     * @return array|string[]
     */
    public static function getVisaViewForDropdown($countryId)
    {
        return
            ArrayHelper::map(
                VisaView::find()
                    ->joinWith('countries', false)
                    ->select(['{{%visa_view}}.title', '{{%visa_view}}.id'])
                    ->where(['{{%visa_view_country}}.visa_country_id' => $countryId])
                    ->all(),
                'id',
                'title'
            );
    }

    public function getDate()
    {
        $date = Yii::$app->request->get('visa-date');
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