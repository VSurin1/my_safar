<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Country as CountryModel;

/**
 * Country represents the model behind the search form of `common\models\Country`.
 */
class Country extends CountryModel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['title'], 'safe'],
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
     * @param bool|array $andFilter
     *
     * @return ActiveDataProvider
     */
    public function search($params, $andFilter = false)
    {
        $query = CountryModel::find()->joinWith(['countryType']);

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
        ]);

        if ($andFilter) {
            $query->andFilterWhere($andFilter);
        }

        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}
