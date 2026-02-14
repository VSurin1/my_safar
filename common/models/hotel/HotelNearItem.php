<?php

namespace common\models\hotel;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveRecord;
use Yii;

/*
 * This is the model class for table "hotel_near_items".
 * @property int $id
 * @property int $near_id
 * @property string $title
 *
 */
class HotelNearItem extends ActiveRecord
{
    public static function tableName()
    {
        return 'hotel_near_items';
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

    public function rules()
    {
        return [
            [['near_id', 'title'], 'required'],
            [['near_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['near_id'], 'exist', 'skipOnError' => true, 'targetClass' => HotelNear::className(), 'targetAttribute' => ['near_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'near_id' => 'Near ID',
            'title' => 'Title',
        ];
    }

    public function getNear()
    {
        return $this->hasOne(HotelNear::className(), ['id' => 'near_id']);
    }
}