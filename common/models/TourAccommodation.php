<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "tour_accommodation".
 *
 * @property int $id
 * @property int $tour_id
 * @property string $city
 * @property string $name
 * @property string $check_in
 * @property string $check_out
 * @property string $meal
 * @property string $type_of_room
 * @property string $note
 * @property string $accommodation
 */
class TourAccommodation extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_accommodation';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (empty($this->check_in)) {
                $this->check_in = date('Y-m-d');
            }

            if (empty($this->check_out)) {
                $this->check_out = date('Y-m-d');
            }
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['tour_id'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['tour_id'], 'integer'],
            [['check_in', 'check_out', 'meal'], 'safe'],
            [['city', 'name', 'meal', 'type_of_room'], 'string', 'max' => 150],
            [['note', 'accommodation'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Tour ID',
            'city' => 'Город',
            'name' => 'Гостиница',
            'check_in' => 'Check In',
            'check_out' => 'Check Out',
            'meal' => 'Meal',
            'type_of_room' => 'Type Of Room',
            'note' => 'Пометка',
            'accommodation' => 'Размещение',
        ];
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(Tour::class, ['id' => 'tour_id'])->inverseOf('tourAccommodation');
    }
}
