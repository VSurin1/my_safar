<?php

namespace common\models\avia\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\avia\AviaDirection;

/**
 * AviaDirectionSearch represents the model behind the search form of `common\models\avia\AviaDirection`.
 */
class AviaDirectionSearch extends AviaDirection
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'country_departure_id', 'city_departure_id', 'country_arrival_id', 'city_arrival_id'], 'integer'],
            [['desc_for_order_page', 'note_for_order_page', 'voucher_call_center', 'voucher_address', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = AviaDirection::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'country_departure_id' => $this->country_departure_id,
            'city_departure_id' => $this->city_departure_id,
            'country_arrival_id' => $this->country_arrival_id,
            'city_arrival_id' => $this->city_arrival_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ]);

        $query->andFilterWhere(['like', 'desc_for_order_page', $this->desc_for_order_page])
            ->andFilterWhere(['like', 'note_for_order_page', $this->note_for_order_page])
            ->andFilterWhere(['like', 'voucher_call_center', $this->voucher_call_center])
            ->andFilterWhere(['like', 'voucher_address', $this->voucher_address]);

        return $dataProvider;
    }
}
