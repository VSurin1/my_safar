<?php

namespace common\models\modules;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "module_translations".
 *
 * @property int $id
 * @property string $lang
 * @property int $enable
 */
class ModuleTranslations extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%module_translations}}';
    }

    public function rules()
    {
        return [
            [['enable'], 'integer'],
            [['lang'], 'string', 'max' => 5],
        ];
    }
}