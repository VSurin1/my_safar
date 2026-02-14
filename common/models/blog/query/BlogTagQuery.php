<?php

namespace common\models\blog\query;

use common\models\blog\BlogTag;

/**
 * This is the ActiveQuery class for [[BlogTag]].
 *
 * @see BlogTag
 */
class BlogTagQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return BlogTag[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return BlogTag|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
