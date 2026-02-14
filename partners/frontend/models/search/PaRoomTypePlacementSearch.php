<?php

namespace partners\frontend\models\search;

use yii\data\ActiveDataProvider;
use common\models\PaRoomTypePlacement;

/**
 * PaRoomTypePlacementSearch represents the model behind the search form of `common\models\PaRoomTypePlacement`.
 */
class PaRoomTypePlacementSearch extends PaRoomTypePlacement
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
        $query = PaRoomTypePlacement::find()
            ->where(['partner_id' => \Yii::$app->user->identity->id])
            ->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        return $dataProvider;
    }
}
