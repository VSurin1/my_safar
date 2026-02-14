<?php
namespace backend\models\search\guide;

use common\models\guide\Guide;
use yii\data\ActiveDataProvider;

class GuideSearch extends Guide
{

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status', 'verified'], 'integer'],
                [['leader_group'], 'safe'],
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
        $query = Guide::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {

            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'status' => $this->status,
            'verified' => $this->verified,
        ]);

        $query->andFilterWhere(['like', 'leader_group', $this->leader_group]);
        $query->andFilterWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}