<?php

namespace common\models\widget\query;

/**
 * This is the ActiveQuery class for [[\common\models\widget\PaWidgetTourOrder]].
 *
 * @see \common\models\widget\PaWidgetTourOrder
 */
class PaWidgetTourOrderQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \common\models\widget\PaWidgetTourOrder[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\widget\PaWidgetTourOrder|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
