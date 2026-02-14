<?php

namespace frontend\models\search;

use common\models\avia\AviaTicket;
use Yii;
use yii\data\ActiveDataProvider;
use common\models\avia\AviaTicketOrder;

class AviaOrderSearch extends AviaTicketOrder
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'status'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = AviaTicketOrder::find()->joinWith('aviaTicket');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 1000,
            ],
            'sort'=> ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => Yii::$app->user->identity->id,
        ]);

        $query->andWhere(['is', 'avia_ticket_orders.deleted_at', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}