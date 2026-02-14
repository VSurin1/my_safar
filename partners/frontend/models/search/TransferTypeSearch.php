<?php

namespace partners\frontend\models\search;

use yii\data\ActiveDataProvider;
use common\models\TransferType;

/**
 * TransferType represents the model behind the search form of `common\models\TransferType`.
 */
class TransferTypeSearch extends TransferType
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
        $query = TransferType::find()
            ->where(['partner_id' => \Yii::$app->user->identity->id])
            ->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        return $dataProvider;
    }
}
