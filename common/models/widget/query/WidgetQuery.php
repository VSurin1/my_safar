<?php

namespace common\models\widget\query;

/**
 * This is the ActiveQuery class for [[\common\models\widget\Widget]].
 *
 * @see \common\models\widget\Widget
 */
class WidgetQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \common\models\widget\Widget[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\widget\Widget|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
