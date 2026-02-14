<?php

namespace common\models\blog\query;

use common\models\blog\BlogArticleCategory;

/**
 * This is the ActiveQuery class for [[\common\models\blog\BlogArticle]].
 *
 * @see \common\models\blog\BlogArticle
 */
class BlogArticleQuery extends \yii\db\ActiveQuery
{
    public function filterCategory($slug): BlogArticleQuery
    {
        if ($slug) {
            $slug = trim($slug, '/');
            return $this->joinWith(['articleCategory'])
                ->joinWith('articleCategory.category ac')
                ->andWhere(['ac.slug' => $slug]);
        }

        return $this;
    }

    public function filterTag($slug): BlogArticleQuery
    {
        if ($slug) {
            $slug = trim($slug, '/');
            return $this->joinWith(['articleTag'])
                ->joinWith('articleTag.tag at')
                ->andWhere(['at.slug' => $slug]);
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     * @return \common\models\blog\BlogArticle[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\blog\BlogArticle|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
