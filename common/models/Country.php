<?php

namespace common\models;


use common\behaviors\translator\TranslateChatGtpBehavior;
use PDO;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/**
 * This is the model class for table "{{%country}}".
 *
 * @property int $id
 * @property string $title
 * @property string $language_id
 * @property string $exchange_rate_id
 * @property integer|null $is_deleted
 *
 * @property City[] $cities
 * @property Language $language
 * @property ExchangeRate $exchangeRate
 * @property CountryType[] $countryType
 */
class Country extends ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'country';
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
            [['title'], 'required', 'message' => 'Значение не может быть пустым'],
            [['is_deleted'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['title'], 'unique'],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Language::class, 'targetAttribute' => ['language_id' => 'id']],
            [['exchange_rate_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExchangeRate::class, 'targetAttribute' => ['exchange_rate_id' => 'id']],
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
            'language_id' => 'Язык',
            'exchange_rate_id' => 'Валюта',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCities()
    {
        return $this->hasMany(City::class, ['country_id' => 'id'])->inverseOf('country');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Language::class, ['id' => 'language_id'])->inverseOf('countries');
    }

    public function getExchangeRate()
    {
        return $this->hasOne(ExchangeRate::class, ['id' => 'exchange_rate_id'])->inverseOf('countries');
    }

    /**
     * @param array $type
     * @param bool $withDeleted Default get all items
     * @return array
     */
    public static function getArrayForDropdown(array $type = [], $withDeleted = true)
    {
        $query = self::find()
            ->alias('c')
            ->select(['c.title', 'c.id'])
            ->joinWith(['countryType'])
            ->indexBy('id');

        if ($type) {
            $query->andFilterWhere(['{{%country_type}}.type' => $type]);
        }

        if ($withDeleted === false) {
            $query->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        return ArrayHelper::getColumn($query->all(), 'title');
    }

    /**
     * @return array
     */
    public static function getDepartureCountriesForDropdown()
    {
        return ArrayHelper::map(
            self::find()
                ->select(['`country`.`title`', '`country`.`id`'])
                ->innerJoin('city', '`city`.`country_id` = `country`.`id`')
                ->indexBy('`country`.`id`')
                ->where(['IS NOT', '`city`.`sletat_id`', null])
                ->groupBy('`country`.`id`')
                ->createCommand()
                ->queryAll(), 'id', 'title');
    }

    public static function getArrivalCountriesForDropdown($type)
    {
        return [0 => 'Не выбрано'] + ArrayHelper::map(
                self::find()
                    ->select(['title', 'id'])
                    ->indexBy('id')
                    ->where(['IS NOT', 'sletat_id', null])
                    ->andWhere([$type => '1'])
                    ->groupBy('id')
                    ->createCommand()
                    ->queryAll(), 'id', 'title');
    }

    public static function getArrivalCountriesForDropdownByIds($ids)
    {
        return ArrayHelper::map(
            self::find()
                ->select(['title', 'id'])
                ->indexBy('id')
                ->where(['IN', 'id', $ids])
                ->createCommand()
                ->queryAll(), 'id', 'title');
    }

    public static function getCountiesForSelectGeo()
    {
        $countries = Country::find()
            ->select(['title'])
            ->createCommand()
            ->queryAll(PDO::FETCH_KEY_PAIR);

        $items = [];
        foreach ($countries as $country) {
            $items[] = [
                'label' => $country,
                'url' => Url::toRoute(['geo/change']),
                'linkOptions' => [
                    'data-method' => 'post',
                    'data-params' => [
                        'CountryForm[returnURL]' => Yii::$app->request->url,
                    ],
                ],
            ];
        }

        return [
            'label' => Yii::$app->geo->countryName,
            'items' => $items,
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountryType()
    {
        return $this->hasMany(CountryType::class, ['country_id' => 'id'])->inverseOf('country');
    }

    public static function getCountryTitle($country_id)
    {
        $title = '';
        if ($country_id) {
            $country = Country::findOne($country_id);

            if ($country->title) {
                $title = $country->title;
            }
        }

        return $title;
    }

    public static function getSortedCountries()
    {
        $allCountries = self::getArrayForDropdown();

        $cisNames = [
            'Кыргызстан', 'Узбекистан', 'Таджикистан', 'Азербайджан', 'Казахстан', 'Беларусь', 'Украина',
            'Армения', 'Молдавия',
        ];

        $cisCountries = array_filter($allCountries, function($name) use ($cisNames) {
            return in_array($name, $cisNames, true);
        });

        $otherCountries = array_diff_key($allCountries, $cisCountries);

        return $cisCountries + $otherCountries;
    }
}
