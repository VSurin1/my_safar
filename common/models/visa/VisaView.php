<?php

namespace common\models\visa;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\agent\AgentBonus;
use common\models\Country;
use common\models\CountryType;
use yii\helpers\ArrayHelper;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * This is the model class for table "visa_view".
 *
 * @property int $id
 * @property string $title
 * @property float $price
 * @property array $allCountries
 * @property array $selectedCountries
 * @property int $agent_type_price
 * @property float $agent_fix_price
 * @property int $agent_percent_price
 * @property integer|null $is_deleted
 * @property string $visa_order_desc
 * @property string $visa_order_notation
 *
 * @property VisaViewInfo[] $visaViewInfo
 * @property VisaViewInfoAdvantage[] $visaViewInfoAdvantages
 * @property VisaViewInfoExtra[] $visaViewInfoExtra
 * @property VisaViewInfoPopup[] $visaViewInfoPopup
 * @property VisaViewCountry[] $countries
 */
class VisaView extends \yii\db\ActiveRecord
{
    const TYPE_AGENT_PRICE_PERCENT = 0;
    const TYPE_AGENT_PRICE_FIX = 1;

    const IS_DELETED = 1;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    private $linkFile = 'uploads/visa';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visa_view';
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
            [['title', 'price'], 'required'],
            [['agent_type_price', 'agent_percent_price', 'is_deleted'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['visa_order_desc', 'visa_order_notation'], 'string'],
            [['title'], 'unique'],
            [['price', 'agent_fix_price'], 'number'],
            [['img'], 'file'],
            [['agent_fix_price', 'agent_type_price'], 'default', 'value' => 0],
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
            'price' => 'Цена',
            'agent_type_price' => 'Тип выплат агенту',
            'agent_fix_price' => 'Фиксированая стоимость агенту',
            'agent_percent_price' => 'Процент агенту',
            'visa_order_desc' => 'Описание для страницы заказа',
            'visa_order_notation' => 'Пометка для страницы заказа',
            'img' => 'Картинка'
        ];
    }

    public function afterFind()
    {
        parent::afterFind();

        if (empty($this->visaViewInfoAdvantages)) {
            $data = [
                ['title' => 'Быстро'],
                ['title' => 'Не дорого'],
            ];

            foreach ($data as $item) {
                $model = new visaViewInfoAdvantage([
                    'visa_view_id' => $this->id,
                    'title' => $item['title'],
                    'type' => visaViewInfoAdvantage::TYPE_ADVANTAGES,
                ]);

                $model->save();

                $this->refresh();
            }
        }

        if (empty($this->visaViewInfoExtra)) {
            $data = [
                ['title' => 'Поддержка'],
                ['title' => 'Страховка'],
            ];

            foreach ($data as $item) {
                $model = new VisaViewInfoExtra([
                    'visa_view_id' => $this->id,
                    'title' => $item['title'],
                    'type' => VisaViewInfoExtra::TYPE_EXTRA,
                ]);

                $model->save();

                $this->refresh();
            }
        }

        if (empty($this->visaViewInfoPopup)) {
            $data = [
                ['title' => 'Информация по визе', 'desc' => 'Здесь будет пояснение'],
            ];

            foreach ($data as $item) {
                $model = new VisaViewInfoPopup([
                    'visa_view_id' => $this->id,
                    'title' => $item['title'],
                    'desc' => $item['desc'],
                    'type' => VisaViewInfoPopup::TYPE_POPUP,
                ]);

                $model->save();

                $this->refresh();
            }
        }
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }

    /**
     * Gets query for [[VisaOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVisaOrder()
    {
        return $this->hasOne(VisaOrder::class, ['user_id' => 'id'])->inverseOf('user');
    }

    /**
     * Gets query for [[VisaViewInfo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVisaViewInfo()
    {
        return $this->hasMany(VisaViewInfo::class, ['visa_view_info' => 'id']);
    }

    /**
     * Gets query for [[VisaViewInfoAdvantage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVisaViewInfoAdvantages()
    {
        return $this->hasMany(VisaViewInfoAdvantage::class, ['visa_view_id' => 'id'])
            ->where(['type' => VisaViewInfo::TYPE_ADVANTAGES]);
    }

    /**
     * Gets query for [[VisaViewInfo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVisaViewInfoExtra()
    {
        return $this->hasMany(VisaViewInfoExtra::class, ['visa_view_id' => 'id'])
            ->where(['type' => VisaViewInfo::TYPE_EXTRA]);
    }

    /**
     * Gets query for [[VisaViewInfo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVisaViewInfoPopup()
    {
        return $this->hasMany(VisaViewInfoPopup::class, ['visa_view_id' => 'id'])
            ->where(['type' => VisaViewInfo::TYPE_POPUP]);
    }

    public function getSelectedCountries()
    {
        return ArrayHelper::getColumn(
            $this->hasMany(
                VisaViewCountry::class,
                ['visa_view_id' => 'id']
            )->indexBy('visa_country_id')->select(['visa_country_id'])->indexBy('visa_country_id')->asArray()->all(), 'visa_country_id');
    }

    public function getCountries()
    {
        return $this->hasMany(VisaViewCountry::class, ['visa_view_id' => 'id']);
    }

    public function getAllCountries()
    {
        $countries = Country::find()
            ->joinWith(['countryType'])
            ->andFilterWhere(['{{%country_type}}.type' => CountryType::TYPE_VISA])
            ->indexBy('id')
            ->all();
        return ArrayHelper::getColumn($countries, 'title');
    }

    /**
     * @param float $price
     * @param $userId
     * @return float|int|mixed
     */
    public function getAgentEarn(float $price, $userId = false)
    {
        $modelAgentBonus = AgentBonus::getAgentBonus(AgentBonus::TYPE_VISA, $userId);
        $agentPercentPrice = $modelAgentBonus['agent_percent_price'] ?? $this->agent_percent_price;
        $agentFixPrice = $modelAgentBonus['agent_fix_price'] ?? $this->agent_fix_price;

        if (!empty($modelAgentBonus['agent_percent_price']) || !empty($modelAgentBonus['agent_fix_price'])) {
            $agentPercentPrice = $modelAgentBonus['agent_percent_price'] ?? $this->agent_percent_price;
            $agentFixPrice = $modelAgentBonus['agent_fix_price'] ?? $this->agent_fix_price;
            $this->agent_type_price = $modelAgentBonus['agent_type_price'] ?? $this->agent_type_price;
        }

        $result = 0;
        if ($this->agent_type_price == self::TYPE_AGENT_PRICE_PERCENT) {
            $agentAmountPercent = $price * ($agentPercentPrice / 100);
            $result += $agentAmountPercent;
        } elseif($this->agent_type_price == self::TYPE_AGENT_PRICE_FIX) {
            $result += $agentFixPrice;
        }

        return $result;
    }

    public function upload()
    {
        $folder = Yii::getAlias('@frontend/web/uploads/visa/main/' . $this->id);
        FileHelper::createDirectory($folder);

        $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($folder . '/' . $fileName);
        $this->img = $fileName;
    }

    public function getImgLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/main/' . $this->id . '/' . $this->img;
    }
}
