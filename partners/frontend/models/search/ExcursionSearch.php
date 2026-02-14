<?php

namespace partners\frontend\models\search;

use yii\data\ActiveDataProvider;
use common\models\Excursion;

/**
 * Excursion represents the model behind the search form of `common\models\Excursion`.
 *
 * @property string $sort
 */
class ExcursionSearch extends Excursion
{
    public string $sort = 'new';

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search(array $params): ActiveDataProvider
    {
        $query = Excursion::find()->orderBy(['id' => \Yii::$app->request->get('sort') === 'new' ? SORT_DESC : SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        $query->andFilterWhere(['city_id' => $this->city_id]);

        return $dataProvider;
    }
}
