<?php

namespace common\models\widget\search;

use yii\data\ActiveDataProvider;
use common\models\widget\Widget;

/**
 * WidgetSearch represents the model behind the search form of `common\models\widget\Widget`.
 */
class WidgetSearch extends Widget
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'pa_user_id'], 'integer'],
            [['name', 'site', 'status', 'type', 'code'], 'safe'],
        ];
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
        $query = Widget::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'pa_user_id' => \Yii::$app->user->identity->id,
        ]);

        return $dataProvider;
    }


    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function managerSearch($params)
    {
        $query = Widget::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        return $dataProvider;
    }
}
