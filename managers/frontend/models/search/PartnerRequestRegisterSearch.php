<?php

namespace managers\frontend\models\search;

use yii\data\ActiveDataProvider;
use partners\frontend\models\User;

/**
 * PaUserTransaction represents the model behind the search form of `common\models\managers\User`.
 */
class PartnerRequestRegisterSearch extends User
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
        $query = User::find()->where(['status' => User::STATUS_WAITING_PARTNER_REQUEST]);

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
