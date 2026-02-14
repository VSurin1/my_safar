<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "usermeta".
 *
 * @property int $id
 * @property string|null $meta_key
 * @property string|null $meta_value
 */
class UserMeta extends \yii\db\ActiveRecord
{
    const TYPE_TERMS_OF_CORP = 'terms_of_cooperation';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_meta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['meta_value'], 'string'],
            [['meta_key'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meta_key' => 'Meta Key',
            'meta_value' => 'Meta Value',
        ];
    }
}
