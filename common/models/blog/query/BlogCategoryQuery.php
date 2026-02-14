<?php

namespace common\models\blog\query;

use common\models\blog\BlogCategory;

/**
 * This is the ActiveQuery class for [[BlogCategory]].
 *
 * @see BlogCategory
 */
class BlogCategoryQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return BlogCategory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return BlogCategory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
