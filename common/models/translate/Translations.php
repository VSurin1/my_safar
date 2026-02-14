<?php

namespace common\models\translate;

use common\models\Language;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "translations".
 *
 * @property int $id
 * @property int $lang_id
 * @property int $object_id
 * @property string $table
 * @property string $column
 * @property string $value
 *
 * @property Language $lang
 */
class Translations extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'translations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang_id', 'object_id', 'table', 'column', 'value'], 'required'],
            [['lang_id', 'object_id'], 'integer'],
            [['value'], 'string'],
            [['table', 'column'], 'string', 'max' => 255],
            [['lang_id', 'object_id', 'table', 'column'], 'unique', 'targetAttribute' => ['lang_id', 'object_id', 'table', 'column']],
            [['lang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Language::className(), 'targetAttribute' => ['lang_id' => 'id']],
        ];
    }

    /**
     * Gets query for [[Lang]].
     *
     * @return ActiveQuery
     */
    public function getLang(): ActiveQuery
    {
        return $this->hasOne(Language::className(), ['id' => 'lang_id']);
    }
}
