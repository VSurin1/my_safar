<?php

namespace backend\models\search;

use common\models\Faq;
use common\models\News;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class NewsSearch extends News
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['title', 'small_desc'], 'safe'],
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
        $query = News::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);



       $this->type = Yii::$app->request->get('type') ?? 1;
       $this->id = Yii::$app->request->get('NewsSearch')['id'];
       $this->small_desc = Yii::$app->request->get('NewsSearch')['small_desc'];
       $this->title = Yii::$app->request->get('NewsSearch')['title'];

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id
        ]);


        $query->andFilterWhere([
            'type' => $this->type
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'small_desc', $this->small_desc]);

        return $dataProvider;
    }
}