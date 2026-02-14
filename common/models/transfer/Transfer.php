<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\agent\AgentBonus;
use common\models\Options;
use common\models\Order;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * This is the model class for table "transfer".
 *
 * @property int $id
 * @property string $title
 * @property int $place_count
 * @property float $price
 * @property float $guideAmount
 * @property int $agent_type_price
 * @property float $agent_fix_price
 * @property int $agent_percent_price
 * @property integer|null $is_deleted
 * @property string $transfer_order_desc
 * @property string $transfer_order_notation
 *
 * @property TransferBasketInfoAdvantage[] $transferBasketInfoAdvantages
 * @property TransferBasketInfoExtra[] $transferBasketInfoExtra
 */
class Transfer extends \yii\db\ActiveRecord
{
    const OPTION_NAME_GUIDE_AMOUNT = 'guide_price';
    const TYPE_AGENT_PRICE_PERCENT = 0;
    const TYPE_AGENT_PRICE_FIX = 1;

    const IS_DELETED = 1;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    private $linkFile = 'uploads/transfer';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer';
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
            [['title', 'place_count', 'price'], 'required'],
            [['place_count', 'agent_type_price', 'agent_percent_price', 'is_deleted'], 'integer'],
            [['price', 'agent_fix_price'], 'number'],
            [['title'], 'string', 'max' => 255],
            [['transfer_order_desc', 'transfer_order_notation'], 'string'],
            [['title'], 'unique'],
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
            'place_count' => 'Количество мест',
            'price' => 'Цена',
            'agent_type_price' => 'Тип выплат агенту',
            'agent_fix_price' => 'Фиксированая стоимость агенту',
            'agent_percent_price' => 'Процент агенту',
            'transfer_order_desc' => 'Описание для страницы заказа',
            'transfer_order_notation' => 'Пометка для страницы заказа',
            'img' => 'Картинка'
        ];
    }

    public function afterFind()
    {
        parent::afterFind();

        if (empty($this->transferBasketInfoAdvantages)) {
            $data = [
                ['title' => 'Быстро'],
                ['title' => 'Не дорого'],
                ['title' => 'Удобно'],
                ['title' => 'Большой автопарк'],
                ['title' => 'Получение скидки на другие услуги'],
            ];

            foreach ($data as $item) {
                $model = new transferBasketInfoAdvantage([
                    'transfer_id' => $this->id,
                    'title' => $item['title'],
                    'type' => transferBasketInfoAdvantage::TYPE_ADVANTAGES,
                ]);

                $model->save();

                $this->refresh();
            }
        }

        if (empty($this->transferBasketInfoExtra)) {
            $data = [
                ['title' => 'Поддержка'],
                ['title' => 'Страховка'],
                ['title' => 'Возможность выбрать транспорт'],
                ['title' => 'Встреча в удобном для вас месте'],
                ['title' => 'Водитель говорит на разных языках'],
            ];

            foreach ($data as $item) {
                $model = new transferBasketInfoExtra([
                    'transfer_id' => $this->id,
                    'title' => $item['title'],
                    'type' => transferBasketInfoExtra::TYPE_EXTRA,
                ]);

                $model->save();

                $this->refresh();
            }
        }
    }

    public function getGuideAmount()
    {
        $result = Options::findOne(['name' => self::OPTION_NAME_GUIDE_AMOUNT]);
        return $result->value;
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasOne(Order::class, ['transfer_id' => 'id'])->inverseOf('user');
    }

    /**
     * Gets query for [[TransferBasketInfoAdvantage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransferBasketInfoAdvantages()
    {
        return $this->hasMany(TransferBasketInfoAdvantage::class, ['transfer_id' => 'id'])
            ->where(['type' => TransferBasketInfo::TYPE_ADVANTAGES]);
    }

    /**
     * Gets query for [[TransferBasketInfoExtra]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransferBasketInfoExtra()
    {
        return $this->hasMany(TransferBasketInfoExtra::class, ['transfer_id' => 'id'])
            ->where(['type' => TransferBasketInfo::TYPE_EXTRA]);
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown(array $type = [])
    {
        $query = self::find()
            ->alias('t')
            ->select(['t.title', 't.id'])
            ->indexBy('id')
            ->asArray();

        return ArrayHelper::getColumn($query->all(), 'title');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdownWithoutDeleted(array $type = [])
    {
        $query = self::find()
            ->alias('t')
            ->select(['t.title', 't.id'])
            ->andWhere(['is', 't.is_deleted', new \yii\db\Expression('null')])
            ->indexBy('id')
            ->asArray();

        return ArrayHelper::getColumn($query->all(), 'title');
    }

    /**
     * @param float $price
     *
     * @return float|int
     */
    public function getAgentEarn(float $price, $user = false)
    {
        $modelAgentBonus = AgentBonus::getAgentBonus(AgentBonus::TYPE_TRANSFER, $user);
        $agentPercentPrice = $this->agent_percent_price;
        $agentFixPrice = $this->agent_fix_price;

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
        $folder = Yii::getAlias('@frontend/web/uploads/transfer/main/' . $this->id);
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
