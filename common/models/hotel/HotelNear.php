<?php
namespace common\models\hotel;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\Hotel;
use yii\db\ActiveRecord;
use Yii;


/*
 * This is the model class for table "hotel_near".
 * @property int $id
 * @property int $hotel_id
 * @property string $title
 *
 */
class HotelNear extends ActiveRecord
{
    public static function tableName()
    {
        return 'hotel_near';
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
            [['hotel_id', 'title'], 'required'],
            [['hotel_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['hotel_id'], 'exist', 'skipOnError' => true, 'targetClass' => Hotel::className(), 'targetAttribute' => ['hotel_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'title' => 'Заголовок',
            'hotel_id' => 'Hotel ID',
            'near_id' => 'Near ID',
        ];
    }

    public function getHotel()
    {
        return $this->hasOne(Hotel::className(), ['id' => 'hotel_id']);
    }

//    public function getItems()
//    {
//        return $this->hasMany(HotelNearItem::className(), ['id' => 'near_id']);
//    }

    public function getItems()
    {
        return $this->hasMany(HotelNearItem::class, ['near_id' => 'id']);
    }
}