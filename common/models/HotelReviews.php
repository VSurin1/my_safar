<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use common\models\User;

/**
 * This is the model class for table "reviews".
 *
 * @property int $id
 * @property int $hotel_id
 * @property int $rate
 * @property string $desc
 * @property User $user
 *
 * @property int $amountBonus
 */
class HotelReviews extends \yii\db\ActiveRecord
{

    public $client_photo;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel_reviews';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['rate', 'desc', 'hotel_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['rate', 'hotel_id'], 'integer'],
            [['desc', 'client_name', 'client_photo'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Клиент',
            'rate' => 'Кол-во звезд',
            'desc' => 'Описание',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if($insert)
                $this->created_at = date('Y-m-d H:i:s');
            $this->updated_at = date('Y-m-d H:i:s');
            return true;
        } else {
            return false;
        }
    }


}
