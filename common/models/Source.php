<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "source".
 *
 * @property int $id
 * @property int $sletat_id Sletat.ru ID
 * @property string $name Name
 * @property int|null $comission Comission, %
 */
class Source extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'source';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sletat_id', 'name'], 'required', 'message' => 'Значение не может быть пустым'],
            [['sletat_id', 'comission'], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'sletat_id' => Yii::t('app', 'Sletat.ru ID'),
            'name' => Yii::t('app', 'Name'),
            'comission' => Yii::t('app', 'Comission, %'),
        ];
    }

    public static function getAll()
    {
        return Yii::$app->cache->getOrSet('sources', function () {
            $sources = self::find()->all();
            return ArrayHelper::map($sources, 'sletat_id', 'comission');
        }, 600);
    }
}
