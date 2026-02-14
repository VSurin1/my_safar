<?php

namespace backend\models\search;

use yii\base\Model;
use yii\db\Expression;
use yii\data\ActiveDataProvider;
use common\models\Order as OrderModel;

/**
 * Order represents the model behind the search form of `common\models\Order`.
 */
class Order extends OrderModel
{
    public $isGuest = null;
    public $full_name;

    /**
     * Do not delete
     * redefinition parent
     * @inheritDoc
     */
    public function behaviors()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['isGuest'], 'boolean'],
            [['id', 'status', 'created_at', 'updated_at', 'user_id'], 'integer'],
            [['email', 'verification_token', 'token', 'currency', 'comment', 'full_name'], 'safe'],
            [['price_source', 'price', 'rate'], 'number'],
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
    public function search($params, $type = false)
    {
        $query = OrderModel::find()->joinWith(['user', 'orderItems'], false)->orderBy(['id' => SORT_DESC]);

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

        $tableName = self::tableName();

        // grid filtering conditions
        $query->andFilterWhere([
            '{{%order}}.id' => $this->id,
            'user_id' => $this->user_id,
            $tableName . '.status' => $this->status,
            'price_source' => $this->price_source,
            'price' => $this->price,
            'rate' => $this->rate,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'verification_token', $this->verification_token])
            ->andFilterWhere(['like', 'token', $this->token])
            ->andFilterWhere(['like', 'currency', $this->currency])
            ->andFilterWhere(['like', 'comment', $this->comment])
            ->andFilterWhere(['OR',
                ['like', '{{%order}}.email', $this->email],
                ['like', '{{%user}}.email', $this->email],
            ]);

        if (isset($type) && $type !== 0) {
            $query->andFilterWhere(['like', 'data', '"type_tour":"'.$type.'"']);
        }

        if ($this->isGuest !== null && $this->isGuest !== '') {
            $query->andFilterWhere([($this->isGuest ? 'is' : 'is not'), 'user_id', new Expression('null')]);
        }

        return $dataProvider;
    }

    /**
     * Creates data provider instance with search by users query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchUsers($params, $type = false)
    {
        $query = OrderModel::find()
            ->innerJoin('user', 'user.id = order.user_id')
            ->leftJoin('user_detail', 'user_detail.user_id = user.id')
            ->leftJoin('order_item', 'order_item.order_id = order.id')
            ->where(['user.status' => \common\models\User::STATUS_ACTIVE])
            ->groupBy(['{{%user}}.email'])
            ->orderBy(['id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if (isset($type) && $type !== 0) {
            $query->andFilterWhere(['like', 'data', '"type_tour":"'.$type.'"']);
        }

        $query->andFilterWhere(['AND',
            ['=', '{{%user}}.id', $this->id],
            ['like', '{{%user}}.email', $this->email],
            ['like', '{{%user_detail}}.full_name', $this->full_name],
        ]);

        return $dataProvider;
    }
}
