<?php

namespace common\models\visa;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "visa_country".
 *
 * @property int $id
 * @property string $title
 * @property string|null $code ISO-3166 alpha-2
 * @property VisaOrder $visaOrder
 */
class VisaCountry extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visa_country';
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
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }

    /**
     * Gets query for [[VisaOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVisaOrder()
    {
        return $this->hasOne(VisaOrder::class, ['user_id' => 'id'])->inverseOf('user');
    }
}
