<?php

namespace common\models\modules;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "module_currencies".
 *
 * @property int $id
 * @property string $currency
 * @property int $enable
 */
class ModuleCurrencies extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%module_currencies}}';
    }

    public function rules()
    {
        return [
            [['enable'], 'integer'],
            [['currency'], 'string', 'max' => 5],
        ];
    }
}