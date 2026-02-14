<?php

namespace common\models\visa;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

/**
 * This is the model class for table "visa_view_info".
 *
 * @property int $id
 * @property int $visa_view_id
 * @property int $type
 * @property string $title
 * @property string $desc
 *
 * @property VisaView $visaView
 */
class VisaViewInfo extends \yii\db\ActiveRecord
{
    const TYPE_ADVANTAGES = 1;
    const TYPE_EXTRA = 2;
    const TYPE_POPUP = 3;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visa_view_info';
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
            [['visa_view_id', 'type', 'title'], 'required'],
            [['visa_view_id', 'type'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['desc'], 'string'],
            [['visa_view_id'], 'exist', 'skipOnError' => true, 'targetClass' => VisaView::className(), 'targetAttribute' => ['visa_view_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'visa_view_id' => 'Visa View ID',
            'type' => 'Type',
            'title' => 'Название',
            'desc' => 'Описание',
        ];
    }

    /**
     * Gets query for [[VisaView]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVisaView()
    {
        return $this->hasOne(VisaView::className(), ['id' => 'visa_view_id']);
    }
}
