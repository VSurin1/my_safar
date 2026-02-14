<?php

namespace common\models\site\query;

/**
 * This is the ActiveQuery class for [[\common\models\site\SiteTemplate]].
 *
 * @see \common\models\site\SiteTemplate
 */
class SiteTemplateQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \common\models\site\SiteTemplate[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\site\SiteTemplate|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}