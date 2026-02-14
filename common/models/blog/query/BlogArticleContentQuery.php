<?php

namespace common\models\blog\query;

/**
 * This is the ActiveQuery class for [[\common\models\blog\BlogArticleContent]].
 *
 * @see \common\models\blog\BlogArticleContent
 */
class BlogArticleContentQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \common\models\blog\BlogArticleContent[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\blog\BlogArticleContent|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
