<?php

namespace common\models\hotel\room;

use common\models\hotel\Param;
use yii\db\ActiveRecord;

/**
 * @property Param $param
 */
class RoomAboutParam extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'room_about_params';
    }

    /**
     * {@inheritdoc}
     */
    public function getParam()
    {
        return $this->hasOne(Param::class, ['id' => 'param_id']);
    }

}