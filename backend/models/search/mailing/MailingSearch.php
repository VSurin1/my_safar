<?php

namespace backend\models\search\mailing;

use yii\data\ActiveDataProvider;
use common\models\mailing\Mailing;

/**
 * MailingSearch represents the model behind the search form of `common\models\mailing\Mailing`.
 */
class MailingSearch extends Mailing
{
    public $searchField;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['searchField'], 'string'],
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @return ActiveDataProvider
     */
    public function search($categoryId = false, $params = false)
    {
        $query = Mailing::find()->where(['category' => $categoryId]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => array('pageSize' => 5),
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'title' => $this->searchField,
        ]);

        return $dataProvider;
    }
}
