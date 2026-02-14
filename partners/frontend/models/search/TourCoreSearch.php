<?php

namespace partners\frontend\models\search;

use yii;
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
    public function search($params)
    {
        $query = TourCore::find()->where(['AND',
            ['partner_id' => yii::$app->user->identity->id],
            ['not in', 'status', self::STATUS_DELETED],
            ['is', 'is_deleted', new \yii\db\Expression('null')],
        ]);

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
