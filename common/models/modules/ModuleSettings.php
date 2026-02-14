<?php

namespace common\models\modules;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "module_settings".
 *
 * @property int $id
 * @property int $module_id
 * @property string $key
 * @property string $value
 */
class ModuleSettings extends ActiveRecord
{
    public $label;
    public static function tableName()
    {
        return '{{%module_settings}}';
    }

    public function rules()
    {
        return [
            [['module_id', 'key', 'value'], 'required', 'message' => 'Поле обязательное к заполнению'],
            [['module_id'], 'integer'],
            [['key', 'value'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'module_id' => 'Module ID',
            'key' => 'Key',
            'value' => 'Value',
        ];
    }

    public static function getValuesByKeys($moduleId, array $keys)
    {
        $settings = self::find()
            ->select(['key', 'value'])
            ->where(['module_id' => $moduleId])
            ->andWhere(['in', 'key', $keys])
            ->asArray()
            ->all();

        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['key']] = $setting['value'];
        }

        return $result;
    }

    /**
     * Retrieves settings filtered by the given module_id.
     * @param int $moduleId
     * @return ModuleSettings[]
     */
    public static function findByModuleId($moduleId)
    {
        return self::find()->where(['module_id' => $moduleId])->all();
    }
}