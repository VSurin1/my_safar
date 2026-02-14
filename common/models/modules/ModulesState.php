<?php

namespace common\models\modules;

use Yii;
use yii\db\ActiveRecord;

class ModulesState extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%modules_state}}';
    }

    public static function getState($moduleId)
    {
        $state = self::findOne(['module_id' => $moduleId]);
        return $state ? $state->state : '';
    }

    public static function setState($moduleId, $state)
    {
        $moduleState = self::findOne(['module_id' => $moduleId]);
        if ($moduleState === null) {
            $moduleState = new self();
            $moduleState->module_id = $moduleId;
        }
        $moduleState->state = $state;
        $moduleState->save();
    }
}