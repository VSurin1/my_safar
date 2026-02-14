<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\helpers\ParamsHelper;
use common\models\hotel\HotelNear;
use common\models\hotel\HotelParams;
use common\models\hotel\HotelRestaurant;
use common\models\hotel\HotelSpa;
use common\models\hotel\HotelTopParams;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\Inflector;

/**
 * This is the model class for table "{{%hotel}}".
 *
 * @property int $id
 * @property int $country_id
 * @property int $city_id
 * @property string $title
 * @property int $rate
 * @property string|null $link
 * @property string|null $phone
 * @property string|null $desc
 * @property integer|null $is_deleted
 *
 * @property City $city
 * @property HotelRoom[] $hotelRooms
 * @property HotelRoom[] $hotelRooms2
 * @property Transfer[] $transfers
 * @property string[] $imageLinks
 */
class Hotel extends ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel';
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
            [['title', 'rate', 'city_id', 'country_id', 'address_string', 'about_big_desc', 'about_small_desc', 'main_features_desc',
                'link', 'phone', 'main_features_title'
                ], 'required', 'message' => 'Значение не может быть пустым'],
            [['city_id', 'country_id', 'rate', 'prepayment', 'is_deleted'], 'integer'],
            [['title', 'link', 'about_big_desc', 'address_string', 'slug', 'main_features_title'], 'string', 'max' => 255],
            [[ 'about_small_desc', 'main_features_desc'], 'string', 'max' => 1000],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
            [['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country_id' => 'id']],
            [['rate'], 'integer', 'min' => 1, 'max' => 5],
            [['desc'], 'string'],
            [['phone'], 'string', 'max' => 50],
            [['settlement_time', 'eviction_time'], 'date', 'format' => 'php:H:i']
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
            'country_id' => 'Страна',
            'city_id' => 'Город',
            'rate' => 'Рейтинг отеля',
            'desc' => 'Описание',
            'phone' => 'Номер телефон',
            'link' => 'Ссылка на карту',
            'date_start' => 'Дата начала',
            'date_end' => 'Дата начала',
            'slug' => 'Алиас',
            'address_string' => 'Адрес',
            'prepayment' => 'Предоплата',
            'settlement_time' => 'Время заселения',
            'eviction_time' => 'Время выселения',
            'main_features_title' => 'Заголовок основных возможностей',
            'main_features_desc' => 'Описание основных возможностей',
            'about_big_desc' => 'Описание полное',
            'about_small_desc' => 'Описание краткое',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotelRooms()
    {
        return $this->hasMany(HotelRoom::class, ['hotel_id' => 'id'])
            ->where(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->orderBy(['price' => SORT_ASC])
            ->inverseOf('hotel');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotelRooms2()
    {
        return $this->hasMany(HotelRoom::class, ['hotel_id' => 'id'])
            ->where(['is', '{{%hotel_room}}.is_deleted', new \yii\db\Expression('null')]);
    }

    public function getAvailableRooms($limit = null, $orderBy = null)
    {
        $query = HotelRoom::find()
            ->where(['hotel_id' => $this->id]);

        if ($orderBy) {
            $query->orderBy([$orderBy => SORT_DESC]);
        }

        if ($limit) {
            $query->limit($limit);
        }

        return $query->all();
    }

    public function getTopFourRooms()
    {
        return HotelRoom::find()
            ->where(['hotel_id' => $this->id])
            ->limit(4)
            ->all();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransfers()
    {
        return $this->hasMany(Transfer::class, ['hotel_id' => 'id'])->inverseOf('hotel');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::class, ['id' => 'city_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotelParams()
    {
        return $this->hasMany(HotelParams::class, ['hotel_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTopParams()
    {
        return $this->hasMany(HotelTopParams::class, ['hotel_id' => 'id']);
    }

    public function getHotelNear()
    {
        return $this->hasMany(HotelNear::class, ['hotel_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotelRestaurant()
    {
        return $this->hasOne(HotelRestaurant::class, ['hotel_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotelSpa()
    {
        return $this->hasOne(HotelSpa::class, ['hotel_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotelReviews()
    {
        return $this->hasMany(HotelReviews::class, ['hotel_id' => 'id']);
    }

    public function getAboutSmallImage()
    {
        return $this->about_small_image ? Yii::$app->params['frontSite'] . '/uploads/hotels/' . $this->id . '/' . $this->about_small_image : null;
    }

    public function getAboutBigImage()
    {
        return $this->about_big_image ? Yii::$app->params['frontSite']. '/uploads/hotels/' . $this->id . '/' . $this->about_big_image : null;
    }

    public function getMainImage()
    {
        return  $this->main_image ? Yii::$app->params['frontSite'] . '/uploads/hotels/' . $this->id . '/' . $this->main_image : null;
    }

    /**
     * @return string[]
     */
    public function getImageLinks()
    {
        $result = $this->hasMany(HotelImage::class, ['hotel_id' => 'id'])->all();
        if (!$result) {
            return [];
        }

        $result = ArrayHelper::getColumn($result, 'link');

        $result = array_map(function ($link) {
            return Yii::$app->params['frontSite'] . '/uploads/hotels/' . $this->id . '/gallery/' . $link;
        }, $result);

        return $result;
    }

    /**
     * @param bool $withDeleted Default get all items
     * @return array
     */
    public static function getArrayForDropdown($withDeleted = true)
    {
        $request = self::find()->select(['title', 'id'])->indexBy('id')->limit(100)->asArray();
        if ($withDeleted === false) {
            $request->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        return ArrayHelper::getColumn($request->all(), 'title');
    }


    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert || isset($changedAttributes['title'])) {
            $slug = Inflector::slug($this->title, '-', true);

            if (empty($slug)) {
                $slug = $this->transliterate($this->title);
                $slug = Inflector::slug($slug, '-', true);
            }

            $newSlug = $slug;

            $counter = 1;
            while (self::find()->where(['slug' => $newSlug])->andWhere(['!=', 'id', $this->id])->exists()) {
                $newSlug = $slug . '-' . $counter;
                $counter++;
            }

            if ($this->slug !== $newSlug) {
                $this->slug = $newSlug;
                $this->save(false);
            }
        }
    }
    /*
    * Autoupdate created_at and updated_at fields.
    */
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

    public function existRestaurant()
    {
        if ($this->hotelRestaurant->title && $this->hotelRestaurant->description && $this->hotelRestaurant->image) {
            return true;
        }
        return false;
    }

    public function existSpa()
    {
        if ($this->hotelSpa->title && $this->hotelSpa->description && $this->hotelSpa->image) {
            return true;
        }
        return false;
    }


    public function hasParking()
    {
        return (bool) HotelParams::find()
            ->innerJoin('params', 'hotel_params.param_id = params.id')
            ->where([
                'hotel_params.hotel_id' => $this->id,
                'params.key' => ParamsHelper::PARKING_KEY,
            ])
            ->one();
    }

    public function hasBreakfest()
    {
        return (bool) HotelParams::find()
            ->innerJoin('params', 'hotel_params.param_id = params.id')
            ->where([
                'hotel_params.hotel_id' => $this->id,
                'params.key' => ParamsHelper::BREAKFAST_KEY,
            ])
            ->one();
    }

    public function hasParam($key)
    {
        return (bool) HotelParams::find()
            ->innerJoin('params', 'hotel_params.param_id = params.id')
            ->where([
                'hotel_params.hotel_id' => $this->id,
                'params.key' => $key,
            ])
            ->one();
    }

    public function getAvgRating()
    {
        $sum = HotelReviews::find()
            ->where(['hotel_id' => $this->id])
            ->average('rate');

        if (!$sum){
            return 0;
        }

        return round($sum,2);
    }

    public function getRatingLabel()
    {
        $rating = $this->getAvgRating();

        if ($rating >= 0 && $rating < 2) {
            return 'Стандартно';
        } elseif($rating >= 2 && $rating < 4.5) {
            return 'Хорошо';
        } elseif($rating >= 4.5 && $rating <= 5) {
            return 'Отлично';
        }

        return 'Нет оценок';
    }

    protected function transliterate($string)
    {
        $transliterationTable = [
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
            'е' => 'e', 'ё' => 'yo', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
            'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
            'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
            'у' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch',
            'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D',
            'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I',
            'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N',
            'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T',
            'У' => 'U', 'Ф' => 'F', 'Х' => 'Kh', 'Ц' => 'Ts', 'Ч' => 'Ch',
            'Ш' => 'Sh', 'Щ' => 'Sch', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '',
            'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
        ];

        return strtr($string, $transliterationTable);
    }
}
