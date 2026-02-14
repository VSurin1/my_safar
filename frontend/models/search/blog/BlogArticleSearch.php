<?php

namespace frontend\models\search\blog;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\blog\BlogArticle;

/**
 * BlogArticleSearch represents the model behind the search form of `common\models\blog\BlogArticle`.
 */
class BlogArticleSearch extends BlogArticle
{
    public ?string $category = null;

    public ?string $tag = null;

    public int $page = 0;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'page', 'created_at', 'updated_at'], 'integer'],
            [['title', 'category', 'tag', 'page'], 'safe'],
            [['category', 'tag'], 'string'],
        ];
    }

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
        $query = BlogArticle::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        $this->load($params, '');

        $dataProvider->pagination->page = $this->page;

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->filterCategory($this->category);
        $query->filterTag($this->tag);

        return $dataProvider;
    }
}
