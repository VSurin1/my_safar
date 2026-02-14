<?php

namespace backend\models;

use Exception;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\rbac\Item;

/**
 * This is the model class for table "{{%auth_item}}".
 *
 * @property string $name
 * @property int $type
 * @property string|null $description
 * @property string|null $rule_name
 * @property resource|null $data
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class AuthItem extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%auth_item}}';
    }

    public function save($runValidation = true, $attributeNames = null)
    {
        throw new Exception('This model is read-only!');
    }

    public static function getAllRoles()
    {
        return ArrayHelper::map(self::find()->where(['type' => Item::TYPE_ROLE])->select(['name', 'description'])->asArray()->all(), 'name', 'description');
    }
}
