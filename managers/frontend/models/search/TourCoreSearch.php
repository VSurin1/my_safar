<?php

namespace managers\frontend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\TourCore;

/**
 * TourCore represents the model behind the search form of `common\models\TourCore`.
 */
class TourCoreSearch extends TourCore
{
    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $onlyStatus = false)
    {
        $query = TourCore::find()->where(['not', ['partner_id' => null]]);
        $query->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        if ($onlyStatus) {
            $query->andFilterWhere(['status' => $onlyStatus]);
        }

        if (Yii::$app->user->identity->isManager()) {
            $query->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {            
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'title', $this->title]);

        return $dataProvider;
    }
}
