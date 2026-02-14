<?php

namespace common\models\ns;

use yii\db\ActiveRecord;

class NsForm extends ActiveRecord
{
    public static function tableName()
    {
        return 'ns_settings';
    }

    public function rules()
    {
        return [
            [['domain'], 'required'],
            [['domain', 'ns1', 'ns2'], 'string', 'max' => 255],
        ];
    }
}