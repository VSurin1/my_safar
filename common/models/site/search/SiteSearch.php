<?php

namespace common\models\site\search;

use yii\data\ActiveDataProvider;
use common\models\site\Site;

/**
 * SiteSearch represents the model behind the search form of `common\models\site\Site`.
 */
class SiteSearch extends Site
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'pa_user_id', 'template_id', 'created_at', 'updated_at'], 'integer'],
            [['name', 'host_info', 'dop_info', 'site', 'status'], 'safe'],
        ];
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
        $query = Site::find();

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
            'pa_user_id' => \Yii::$app->user->identity->id,
            'template_id' => $this->template_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'host_info', $this->host_info])
            ->andFilterWhere(['like', 'dop_info', $this->dop_info])
            ->andFilterWhere(['like', 'site', $this->site])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }


    /**
     * Creates data provider instance with search query applied
     *
     * @param $params
     * @param $status
     * @return ActiveDataProvider
     */
    public function managerSearch($params, $status = false)
    {
        $query = Site::find();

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

        if ($status) {
            $query->andFilterWhere(['status' => $status]);
        }

        return $dataProvider;
    }
}
