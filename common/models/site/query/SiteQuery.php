<?php

namespace common\models\site\query;

/**
 * This is the ActiveQuery class for [[\common\models\site\Site]].
 *
 * @see \common\models\site\Site
 */
class SiteQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \common\models\site\Site[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\site\Site|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
