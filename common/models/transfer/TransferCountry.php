<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "transfer_country".
 *
 * @property int $id
 * @property string $title
 * @property string|null $code ISO-3166 alpha-2
 */
class TransferCountry extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_country';
    }

    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['title'], 'string', 'max' => 255],
            [['code'], 'string', 'max' => 2],
            [['title'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'code' => 'Код (ISO-3166 alpha-2)',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCities()
    {
        return $this->hasMany(TransferCity::class, ['country_id' => 'id'])->inverseOf('country');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }
}
