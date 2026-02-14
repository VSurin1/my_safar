<?php

namespace common\models\tour;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

/**
 * This is the model class for table "tour_nearest".
 *
 * @property int $id
 * @property string $date
 * @property string $title
 * @property string $desc
 * @property string $dateFormat
 */
class TourNearest extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_nearest';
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
            [['date', 'title', 'desc'], 'required'],
            [['date'], 'safe'],
            [['desc'], 'string'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'date' => 'Дата',
            'dateFormat' => 'Дата',
            'title' => 'Заголовок',
            'desc' => 'Описание',
        ];
    }

    public function beforeSave($insert) {
        $this->date = Yii::$app->formatter->asDate($this->date, 'yyyy-MM-dd');

        return parent::beforeSave($insert);
    }

    public function getDateFormat()
    {
        return !empty($this->date) ? Yii::$app->formatter->asDate($this->date, 'dd.MM.yyyy') : '';
    }
}
