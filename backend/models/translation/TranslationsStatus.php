<?php

namespace backend\models\translation;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "translations_status".
 *
 * @property int $id
 * @property string|null $created_at
 */
class TranslationsStatus extends ActiveRecord
{
    const STATUS_TRANSLATING = 'translating';
    const STATUS_NEED_TRANSLATE = 'need_translate';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'translations_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status', 'table'], 'string'],
            [['created_at'], 'safe'],
        ];
    }
}
