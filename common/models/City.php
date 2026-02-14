<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\tour\TourCoreCityFrom;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\db\Query;
use Yii;

/**
 * This is the model class for table "{{%city}}".
 *
 * @property int $id
 * @property int $country_id
 * @property string $title
 * @property string $letter
 * @property integer|null $is_deleted
 *
 * @property Country $country
 * @property Hotel[] $hotels
 * @property Airport[] $airports
 * @property CityType[] $cityType
 */
class City extends ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'city';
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
            [['country_id', 'title'], 'required', 'message' => 'Значение не может быть пустым'],
            [['country_id', 'sletat_id', 'is_deleted'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['title'], 'unique'],
            [['letter'], 'string', 'max' => 5],
            [['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'country_id' => 'Страна',
            'title' => 'Название',
            'letter' => 'Буква города',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id'])->inverseOf('cities');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAirports()
    {
        return $this->hasMany(Airport::class, ['city_id' => 'id'])->inverseOf('city');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotels()
    {
        return $this->hasMany(Hotel::class, ['city_id' => 'id'])->inverseOf('city');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCityType()
    {
        return $this->hasMany(CityType::class, ['city_id' => 'id'])->inverseOf('city');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown(array $type = [])
    {
        $citiesRequest = self::find()
            ->select(['{{%city}}.id', '{{%city}}.title'])
            ->joinWith(['cityType'])
            ->indexBy('id');

        if ($type) {
            $citiesRequest->filterWhere(['{{%city_type}}.type' => $type]);
        }

        $cities = $citiesRequest->all();

        return ArrayHelper::map($cities, 'id', 'title');
    }

    /**
     * @param $countryId integer
     * @return array
     */
    public static function getArrayForDropdownForCountry($countryId)
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->where(['country_id' => $countryId])->asArray()->all(), 'title');
    }

    /**
     * @param array $countryIds
     * @param bool $withDeleted Default get all items
     * @return array|ActiveRecord[]
     */
    public static function getArrayForDropdownForCountries($countryIds, $withDeleted = true)
    {
        $request = self::find()
            ->select(['title as name', 'id'])
            ->indexBy('id')
            ->where(['country_id' => $countryIds])
            ->asArray();

        if ($withDeleted === false) {
            $request->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        return $request->all();
    }

    /**
     * @param $countryId integer
     * @return array
     */
    public static function getArrayDeparturesForDropdown($countryId)
    {
        return ArrayHelper::getColumn(
            self::find()
                ->select(['title', 'id'])
                ->indexBy('id')
                ->asArray()
                ->all(), 'title');
    }

    /**
     * @return array
     */
    public static function getArrayDeparturesAllForDropdown()
    {
        return ArrayHelper::map(self::find()
            ->alias('c')
            ->select(["CONCAT(`c`.`title`) AS title", 'c.id'])
            ->rightJoin('{{%tour_core_city}} AS `tcc`', 'tcc.city_id = c.id')
            ->where(['tcc.type' => TourCoreCityFrom::TYPE_FROM])
            ->all(), 'id', 'title');
    }

    /**
     * @param $countryId integer
     * @return array
     */
    public static function getArrayArrivalsForDropdown($countryId)
    {
        return ArrayHelper::getColumn(
            self::find()
                ->select(['title', 'id'])
                ->indexBy('id')
                ->where(['country_id' => $countryId, 'is_arrival' => true])
                ->asArray()
                ->all(), 'title');
    }

    /**
     * @return array
     */
    public static function getArrayArrivalsAllForDropdown()
    {
        return ArrayHelper::map(
            self::find()
                ->alias('c')
                ->select(["CONCAT(`c`.`title`) AS title", 'c.id', 'c.country_id'])
                ->rightJoin('{{%tour_core_city}} AS `tcc`', 'tcc.city_id = c.id')
                ->where(['tcc.type' => TourCoreCityFrom::TYPE_TO])
                ->all(), 'id', 'title');
    }

    public static function getCityTitle($city_id)
    {
        $title = '';
        if ($city_id) {
            $city = City::findOne($city_id);
            if ($city->title) {
                $title = $city->title;
            }
        }

        return $title;
    }

    /**
     * Получить масив городов в зависимости от типа услуг
     *
     * @param $type
     * @return array|ActiveRecord[]
     */
    public static function getCitiesByType($type): array
    {
        return self::find()
            ->innerJoinWith('cityType')
            ->where(['city_type.type' => $type])
            ->all();
    }

    /**
     * Получить список городочв для афиабилетов
     *
     * @param $type ('departure' or 'arrival')
     * @return array
     */
    public static function getCitiesForAvia($type): array
    {
        $subQueryDeparture = (new Query())
            ->select('city_departure_id')
            ->from('avia_directions');

        $subQueryArrival = (new Query())
            ->select('city_arrival_id')
            ->from('avia_directions');

        $query = self::find()
            ->innerJoinWith('cityType')
            ->where(['city_type.type' => CityType::TYPE_AVIA]);

        if ($type === 'departure') {
            $query->andWhere(['IN', 'city.id', $subQueryDeparture]);
        } elseif ($type === 'arrival') {
            $query->andWhere(['IN', 'city.id', $subQueryArrival]);
        }

        return $query->all();
    }
}
