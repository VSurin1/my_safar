<?php

namespace common\models\modules;

use yii\base\Model;

class ToggleModuleForm extends Model
{
    public $options;

    public function rules()
    {
        return [
            [['options'], 'required'],
            [['options'], 'in', 'range' => ['0', '1']],
        ];
    }
}