<?php

namespace frontend\models\search;

use common\models\transfer\Transfer;
use Yii;
use yii\data\ActiveDataProvider;
use common\models\transfer\TransferOrder;

class TransferOrderSearch extends TransferOrder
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
        $query = TransferOrder::find()->joinWith('transfer');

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
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['OR',
            ['AND', [
                'transfer.is_deleted' => Transfer::IS_DELETED],
                ['transfer_order.status' => [TransferOrder::STATUS_PAID, TransferOrder::STATUS_DONE]]
            ],
            ['AND', ['is', 'transfer.is_deleted', new \yii\db\Expression('null')]],
        ]);

        return $dataProvider;
    }
}