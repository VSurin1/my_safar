<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "language".
 *
 * @property int $id
 * @property string $code
 * @property string $title
 * @property int|null $default_lang
 *
 * @property Country $countries
 */
class Language extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'language';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'title'], 'required', 'message' => 'Значение не может быть пустым'],
            [['code'], 'string', 'max' => 5],
            [['code', 'title'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Код',
            'title' => 'Название',
        ];
    }

    public function beforeSave($insert)
    {
        if (!$insert && $this->oldAttributes['default_lang'] == 1) {
            Yii::$app->session->setFlash('error', ['title' => 'Ошибка', 'body' => 'Невозможно изменить основной язык.']);
            return false;
        }
        return parent::beforeSave($insert);
    }

    public function beforeDelete()
    {
        if ($this->default_lang == 1) {
            Yii::$app->session->setFlash('error', 'Невозможно удалить основной язык.');
            return false;
        }
        return parent::beforeDelete();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountries()
    {
        return $this->hasMany(Country::class, ['language_id' => 'id'])->inverseOf('language');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }
}
