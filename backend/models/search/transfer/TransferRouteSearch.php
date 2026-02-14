<?php

namespace backend\models\search\transfer;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\transfer\TransferRoute;

/**
 * TransferSearch represents the model behind the search form of `common\models\transfer\TransferRoute`.
 */
class TransferRouteSearch extends TransferRoute
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['place_departure', 'place_arrival'], 'safe'],
            [['price'], 'number'],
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
        $query = TransferRoute::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'price' => $this->price,
        ]);

        $query->andFilterWhere(['like', 'place_departure', $this->place_departure]);
        $query->andFilterWhere(['like', 'place_arrival', $this->place_arrival]);

        $query->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}
