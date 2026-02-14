<?php

namespace backend\models\search\transfer;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\transfer\Transfer;

/**
 * TransferSearch represents the model behind the search form of `common\models\transfer\Transfer`.
 */
class TransferSearch extends Transfer
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'place_count'], 'integer'],
            [['title'], 'safe'],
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
        $query = Transfer::find();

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
            'place_count' => $this->place_count,
            'price' => $this->price,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}
