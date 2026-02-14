<?php

namespace partners\frontend\models\search;

use yii\data\ActiveDataProvider;
use common\models\partners\PaUserTransaction;

/**
 * PaUserTransaction represents the model behind the search form of `common\models\partners\PaUserTransaction`.
 */
class PaUserTransactionSearch extends PaUserTransaction
{
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = PaUserTransaction::find()->where(['partner_id' => \Yii::$app->user->id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {            
            return $dataProvider;
        }

        return $dataProvider;
    }
}
