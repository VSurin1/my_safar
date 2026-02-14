<?php

namespace partners\frontend\models\search;

use common\models\tour\TourCoreCity;
use yii\data\ActiveDataProvider;
use common\models\Tour;

/**
 * Tour represents the model behind the search form of `common\models\Tour`.
 */
class TourSearch extends Tour
{
    public string $from_city;
    public string $form_tour_id;
    public string $number_of_nights;
    public string $is_only_partners;
    public string $is_flight;
    public string $types_room;

    public function rules()
    {
        return [
            [[
                'from_city', 'form_tour_id', 'number_of_nights', 'is_only_partners', 'is_flight', 'types_room',
            ], 'required', 'message' => 'Необходимо заполнить'],
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search(array $params): ActiveDataProvider
    {
        $query = Tour::find()
            ->joinWith([
                'tourCore',
                'tourCore.tourCoreTransferRoutes.transfer',
            ])
            ->where(['>', 'tour_core.partner_id', 0])
            ->orderBy(['id' => \Yii::$app->request->get('sort') === 'new' ? SORT_DESC : SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, 'TourForm');

        if ($this->from_city) {
            $query->innerJoinWith(['tourCore.tourCoreCity AS tccf' => function ($query) {
                $query->andFilterWhere([
                    'tccf.city_id' => $this->from_city,
                    'tccf.type' => TourCoreCity::TYPE_FROM,
                ]);
            }]);
        }

        $start_date = '';
        if ($this->start_date) {
            $start_date = date('Y-m-d', strtotime($this->start_date));
        }

        $query->andFilterWhere([
            'tour_core.number_of_nights' => $this->number_of_nights,
            'tour.start_date' => $start_date,
        ]);
        $query->andFilterWhere(['>=', 'tour.start_date', date('Y-m-d')]);

        if ($this->is_only_partners) {
            $query->andFilterWhere(['>', 'tour_core.partner_id', 0]);
        }

        if (isset($this->is_flight)) {
            $query->andFilterWhere(['tour_core.is_flight' => $this->is_flight]);
        }

        return $dataProvider;
    }
}
