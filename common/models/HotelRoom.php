<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\helpers\CurrencyHelper;
use common\helpers\ParamsHelper;
use common\models\hotel\HotelOrder;
use common\models\hotel\HotelOrderRooms;
use common\models\hotel\room\RoomAboutParam;
use common\models\hotel\room\RoomAdviceItem;
use common\models\hotel\room\RoomBed;
use common\models\hotel\room\RoomDaysRange;
use common\models\hotel\room\RoomImage;
use common\models\hotel\room\RoomNear;
use common\models\hotel\room\RoomQa;
use frontend\models\form\HotelForm;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\Inflector;
use yii\db\Expression;

/**
 * This is the model class for table "{{%hotel_room}}".
 *
 * @property int $id
 * @property int $hotel_id
 * @property string $title
 * @property int $room_count
 * @property float $price
 * @property float $price_person
 * @property int $place_count
 * @property int $child_place_count
 * @property int $nutrition_id
 * @property integer|null $is_deleted
 *
 * @property Hotel $hotel
 * @property Nutrition $nutrition
 * @property RoomBed[] $beds
 * @property RoomAboutParam[] $aboutParams
 */
class HotelRoom extends ActiveRecord
{
    const IS_DELETED = 1;

    private ?HotelOrder $modelHotelOrder;
    private $hotelOrderRooms;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel_room';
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
            [
                [
                    'hotel_id', 'title', 'price', 'price_person',  'advice_title', 'advice_description', 'slogan',
                    'room_size', 'place_count', 'about_title', 'about_description'
                ],
                'required', 'message' => 'Значение не может быть пустым',
            ],
            [['hotel_id', 'room_count', 'type_placement', 'is_deleted'], 'integer'],
            [['price', 'price_person'], 'number'],
            [
                [
                    'title', 'slogan', 'about_title', 'about_description', 'reviews_title', 'advice_title',
                    'advice_description', 'qa_title', 'qa_description', 'room_size'
                ], 'string', 'max' => 255
            ],
            [['reviews_description'], 'string', 'max' => 1000],
            [['hotel_id'], 'exist', 'skipOnError' => true, 'targetClass' => Hotel::class, 'targetAttribute' => ['hotel_id' => 'id']],
            [['nutrition_id'], 'exist', 'skipOnError' => true, 'targetClass' => Nutrition::class, 'targetAttribute' => ['nutrition_id' => 'id']],
            [['place_count'], 'integer', 'min' => 1],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'hotel_id' => 'Отель',
            'title' => 'Название',
            'slogan' => 'Слоган',
            'room_count' => 'Кол-во номеров',
            'price' => 'Цена',
            'price_person' => 'Цена за доп персон',
            'place_count' => 'Количество мест для взрослых',
            'child_place_count' => 'Количество мест для детей',
            'nutrition_id' => 'Вид питания',
            'type_placement' => 'Тип размещение',
            'advice_title' => 'Заголовок блока советы',
            'advice_description' => 'Описание блока советы',
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getHotel()
    {
        return $this->hasOne(Hotel::class, ['id' => 'hotel_id'])->inverseOf('hotelRooms');
    }

    /**
     * Gets query for [[Nutrition]].
     *
     * @return ActiveQuery
     */
    public function getNutrition()
    {
        return $this->hasOne(Nutrition::class, ['id' => 'nutrition_id'])->inverseOf('hotelRooms');
    }

    public function getDaysRange()
    {
        return $this->hasMany(RoomDaysRange::class, ['room_id' => 'id']);
    }

    public function getQa()
    {
        return $this->hasMany(RoomQa::class, ['room_id' => 'id']);
    }

    public function getNear()
    {
        return $this->hasMany(RoomNear::class, ['room_id' => 'id']);
    }

    public function getAdviceItems()
    {
        return $this->hasMany(RoomAdviceItem::class, ['room_id' => 'id']);
    }

    public function getAboutParams()
    {
        return $this->hasMany(RoomAboutParam::class, ['room_id' => 'id']);
    }

    public function getRoomImages()
    {
        return $this->hasMany(RoomImage::class, ['room_id' => 'id']);
    }

    public function getBeds()
    {
        return $this->hasMany(RoomBed::class, ['room_id' => 'id']);
    }

    /**
     * @return ActiveQuery
     */
    public static function getQuery()
    {
        return HotelRoom::find()
            ->select([
                '{{%hotel_room}}.*', // Вибираємо всі поля таблиці hotel_room
                'MIN({{%hotel_room}}.price) AS price', // Знаходимо мінімальну ціну для кожного готелю
                'SUM({{%hotel_room}}.place_count) AS sum_place_count', // Количество мест
                'SUM({{%hotel_room}}.room_count) AS sum_room_count', // Количество комнат,
                'SUM(hotel_room.place_count * hotel_room.room_count) AS sum_capacity_in_hotel', // Вместительность отеля
            ])
            ->with(['nutrition'])
            ->joinWith(['hotel' => function (ActiveQuery $query) {
                $query->with('city');
            }])
            ->andWhere(['is', '{{%hotel_room}}.is_deleted', new \yii\db\Expression('null')])
            ->groupBy('{{%hotel_room}}.hotel_id'); // Групуємо за ідентифікатором готелю
    }

    /**
     * @param $hotelId integer
     * @return array
     */
    public static function getArrayForDropdownForHotel($hotelId)
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->where(['hotel_id' => $hotelId])->asArray()->all(), 'title');
    }

    public function getImage()
    {
        return $this->main_photo ? Yii::$app->params['frontSite'] . '/uploads/hotels/'. $this->hotel_id .'/rooms/' . $this->id . '/' . $this->main_photo : null;
    }

    public function getPriceByDay($date, HotelOrder $order = null)
    {
        $this->modelHotelOrder = $order;
        if ($order) {
            $this->hotelOrderRooms = $order->hotelOrderRooms;
        }

        $this->hasMany(RoomDaysRange::class, ['room_id' => 'id'])->where(['<=', 'date_from', $date])->andWhere(['>=', 'date_to', $date])->one();
        return $this->getPrice();
    }

    public function getPrice()
    {
        $searchHotelForm = Yii::$app->session->get(HotelForm::SESSION_HOTEL_FORM);
        $price = $this->price;

        if ($this->modelHotelOrder) {
            $searchHotelForm['adults'] = $this->modelHotelOrder->adults;
            $searchHotelForm['childrens'] = $this->modelHotelOrder->childrens;
            $searchHotelForm['babies'] = $this->modelHotelOrder->babies;

            $countRoom = $this->hotelOrderRooms[$this->id]['person'] ?? 1;
            $price = $price * $countRoom;
        } elseif ($searchHotelForm) {
            $price = CurrencyHelper::getHotelRoomPrice([
                'modelHotelRoom' => $this,
                'adults' => $searchHotelForm['adults'] ?? 1,
                'childrens' => $searchHotelForm['childrens'] ?? 0,
                'babies' => $searchHotelForm['babies'] ?? 0,
                'numberOfNights' => $searchHotelForm['numberOfNights'] ?? 1
            ]);
        }

        return $price;
    }

    public function getPriceFormat()
    {
        return CurrencyHelper::convertToCurrentCurrency($this->price);
    }

    /**
     * @return false|string[]
     */
    public function getImageLinks()
    {
        $result = $this->hasMany(RoomImage::class, ['room_id' => 'id'])->all();
        if (!$result) {
            return false;
        }

        $result = ArrayHelper::getColumn($result, 'link');

        $result = array_map(function ($link) {
            return Yii::$app->params['frontSite'] . '/uploads/hotels/'. $this->hotel_id .'/rooms/' . $this->id . '/gallery/' . $link;
        }, $result);

        return $result;
    }


    public function upload($file)
    {
        if ($this->validate() && !empty($file)) {
            $path = '../../frontend/web/uploads/hotels/'. $this->hotel_id .'/rooms/' . $this->id;

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $file = $file[0];
            $fileName = $file . '__' . md5($file->baseName) . '__' . time() . '.' . $file->extension;

            $file->saveAs($path . '/' . $fileName);

            $this->main_photo = $fileName;
            $this->save();

            return true;
        }
        return false;
    }

    private function rrmdir($src) {
        $dir = opendir($src);
        while (false !== ( $file = readdir($dir)) ) {
            if (( $file != '.' ) && ( $file != '..' )) {
                $full = $src . '/' . $file;
                if ( is_dir($full) ) {
                    $this->rrmdir($full);
                }
                else {
                    unlink($full);
                }
            }
        }
        closedir($dir);
        rmdir($src);
    }


    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert || isset($changedAttributes['title'])) {
            // Генерація slug зі значенням title
            $slug = Inflector::slug($this->title); // Транслітерація title в slug

            // Перевірка унікальності slug
            $model = self::findOne(['slug' => $slug]);
            $counter = 1;

            while ($model !== null && $model->id !== $this->id) {
                $newSlug = $slug . '-' . $counter; // Додавання числа до slug, якщо поточний не є унікальним
                $model = self::findOne(['slug' => $newSlug]);
                $counter++;
            }

            // Оновлення значення slug у моделі
            if($model !== null ) {
                $model->slug = ($model !== null && $model->id !== $this->id) ? $newSlug : $slug;
                $model->save(false);
            } else {
                $this->slug = ($model !== null && $model->id !== $this->id) ? $newSlug : $slug;
                $this->save(false);
            }

        }
    }

    public function getBedsCountFormatted()
    {
        $singleBedCount = 0;
        $doubleBedCount = 0;

        foreach ($this->beds as $bed) {
            $capacity = $bed->bed->capacity;
            if ($capacity > 1) {
                $doubleBedCount++;
            } else {
                $singleBedCount++;
            }
        }

        $bedsFormatted = [];

        if ($singleBedCount > 1) {
            $bedsFormatted[] = $singleBedCount . ' ' . Yii::t('app', 'односпальные кровати');
        } elseif ($singleBedCount == 1) {
            $bedsFormatted[] = '1 ' . Yii::t('app', 'односпальная кровать');
        }

        if ($doubleBedCount > 1) {
            $bedsFormatted[] = $doubleBedCount . ' ' . Yii::t('app', 'двуспальные кровати');
        } elseif ($doubleBedCount == 1) {
            $bedsFormatted[] = '1 ' . Yii::t('app', 'двуспальная кровать');
        }

        return implode(' + ', $bedsFormatted);
    }

    public function isFreeWifi()
    {
        return (bool) RoomAboutParam::find()
        ->innerJoin('params', 'room_about_params.param_id = params.id')
        ->where([
            'room_about_params.room_id' => $this->id,
            'params.key' => ParamsHelper::WIFI_KEY,
        ])
        ->one();
    }

    public function getFreeCount($dateRange)
    {
        $dates = explode('-', $dateRange);
        $dateFrom = date('Y-m-d', strtotime($dates[0]));
        $dateTo = date('Y-m-d', strtotime($dates[1]));

        $countRooms = (new yii\db\Query())
            ->select([
                'hr.id',
                'hr.title',
                'hr.room_count',
                'SUM(hor.person) AS ordered_room',
                '(hr.room_count - SUM(hor.person)) AS room_available',
                'ho.date_from',
                'ho.date_to',
            ])
            ->from(['ho' => 'hotel_order'])
            ->innerJoin('hotel_order_rooms AS hor', 'hor.hotel_order_id = ho.id')
            ->innerJoin('hotel_room AS hr', 'hr.id = hor.hotel_room_id')
            ->where([
                'and',
                ['<=', 'ho.date_from', $dateTo],
                ['>=', 'ho.date_to', $dateFrom],
                ['hr.id' => $this->id],
            ])
            ->groupBy(['hr.id'])
            ->one();

        return $countRooms['room_available'] ?? $this->room_count;
    }

}
