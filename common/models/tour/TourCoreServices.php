<?php

namespace common\models\tour;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\TourCore;
use Yii;

/**
 * This is the model class for table "tour_core_services".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property string $title
 */
class TourCoreServices extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'tour_core_services';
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
            [['tour_core_id', 'title'], 'required', 'message' => 'Значение не может быть пустым'],
            [['tour_core_id'], 'integer'],
            [['title'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_core_id' => 'Tour Core ID',
            'title' => 'Атрибут',
        ];
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_core_id']);
    }
}
