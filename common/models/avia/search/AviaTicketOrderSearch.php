<?php

namespace common\models\avia\search;

use common\models\avia\AviaTicketOrder;
use common\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * AviaTicketOrderSearch represents the model behind the search form of `common\models\transfer\TransferOrder`.
 */
class AviaTicketOrderSearch extends AviaTicketOrder
{
    public $email;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'avia_ticket_id'], 'integer'],
            ['email', 'string']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search by users query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchUsers($params)
    {
        $query = AviaTicketOrder::find()
            ->joinWith(['user', 'user.userDetail'], false)
            ->groupBy(['{{%user}}.email'])
            ->where(['{{%user}}.status' => User::STATUS_ACTIVE])
            ->orderBy(['id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['AND',
            ['=', '{{%user}}.id', $this->id],
            ['like', '{{%user}}.email', !empty($this->email) ? $this->email : null],
            ['like', '{{%user_detail}}.full_name', !empty($this->user->userDetail->full_name) ? $this->user->userDetail->full_name : ''],
        ]);

        $query->andWhere(['is', 'deleted_at', new \yii\db\Expression('null')]);

        return $dataProvider;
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
        $query = AviaTicketOrder::find()->joinWith('user');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user.email' => $this->email,
        ]);

        $query->andWhere(['is', 'deleted_at', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}
