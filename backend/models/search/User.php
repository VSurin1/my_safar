<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\User as UserModel;

/**
 * User represents the model behind the search form of `common\models\User`.
 */
class User extends UserModel
{
    public $full_name;
    public $phone;
    public $role;
    public $percent;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status', 'percent'], 'integer'],
            [['username', 'email', 'full_name', 'phone', 'role'], 'safe'],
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
        $query = UserModel::find()->joinWith(['userDetail', 'roles', 'agentGeneralInformation']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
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
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['OR',
                ['like', '{{%user_detail}}.full_name', $this->full_name],
                ['like', '{{%user_detail}}.first_name', $this->full_name],
                ['like', '{{%user_detail}}.last_name', $this->full_name],
                ['like', '{{%user_detail}}.middle_name', $this->full_name],
            ])
            ->andFilterWhere(['like', '{{%user_detail}}.phone', $this->phone])
            ->andFilterWhere(['like', '{{%agent_general_information}}.agent_percentage', $this->percent])
            ->andFilterWhere(['like', '{{%auth_item}}.name', $this->role])
            ->andFilterWhere(['like', 'email', $this->email]);

        return $dataProvider;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchAgent(array $params): ActiveDataProvider
    {
        $query = UserModel::find()->joinWith(['userDetail', 'roles', 'agentGeneralInformation']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['OR',
            ['like', '{{%user_detail}}.full_name', $this->full_name],
            ['like', '{{%user_detail}}.first_name', $this->full_name],
            ['like', '{{%user_detail}}.last_name', $this->full_name],
            ['like', '{{%user_detail}}.middle_name', $this->full_name],
        ])
            ->andFilterWhere(['like', '{{%user_detail}}.phone', $this->phone])
            ->andFilterWhere(['like', '{{%agent_general_information}}.agent_percentage', $this->percent])
            ->andFilterWhere(['like', '{{%auth_item}}.name', $this->role])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['auth_assignment.item_name' => ['agent', 'sub-agent']]);

        return $dataProvider;
    }
}
