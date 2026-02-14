<?php

namespace managers\frontend\models\search;

use Yii;
use yii\data\ActiveDataProvider;
use managers\frontend\models\PaUserTransaction;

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
        $query = PaUserTransaction::find();

        if (Yii::$app->user->identity->isManager()) {
            $query->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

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

    /**
     * Creates data provider instance with search waiting confirm query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchWaitingConfirm($params)
    {
        $query = PaUserTransaction::find()->where([
            'type' => self::TYPE_WITHDRAW,
            'status' => [self::STATUS_WAITING_CONFIRM, self::STATUS_CONFIRM],
        ]);

        if (Yii::$app->user->identity->isManager()) {
            $query->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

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
