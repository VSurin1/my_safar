<?php

namespace common\models\service\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\service\AdditionalService;

/**
 * AdditionalServiceSearch represents the model behind the search form of `common\models\service\AdditionalService`.
 */
class AdditionalServiceSearch extends AdditionalService
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'type'], 'integer'],
            [['name', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['price', 'price_business'], 'number'],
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
        $query = AdditionalService::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'type' => $this->type,
            'price' => $this->price,
            'price_business' => $this->price_business,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }


    /**
     * Creates data provider instance with search query applied
     *
     * @return ActiveDataProvider
     */
    public function searchForTour()
    {
        $query = AdditionalService::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'enabled_in_tour' => 1,
        ]);

        return $dataProvider;
    }
}
