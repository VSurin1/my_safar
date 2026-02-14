<?php

namespace common\models;

use common\helpers\CurrencyHelper;
use common\models\avia\AviaTicketOrder;
use common\models\hotel\HotelOrder;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "order_invoices".
 *
 * @property int $id
 * @property int $object_id
 * @property int $number
 * @property string $type_order
 * @property string $type
 * @property string $status
 * @property float $amount
 * @property float $total_amount
 * @property float $amount_usd
 * @property float $total_amount_usd
 * @property string $file
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property object $order
 */
class OrderInvoices extends ActiveRecord
{
    const TYPE_ORDER_TOUR = 'tour',
          TYPE_ORDER_VISA = 'visa',
          TYPE_ORDER_TRANSFER = 'transfer',
          TYPE_ORDER_HOTEL = 'hotel',
          TYPE_ORDER_AVIA = 'avia';

    const STATUS_CONFIRMED = 'confirmed',
          STATUS_NOT_CONFIRMED = 'not_confirmed';

    const TYPE_FOR_PAY = 'for_pay',
          TYPE_PAID = 'paid';

    const FILE_PATH = '@frontend/web/uploads/invoices';
    const FILE_LINK = 'uploads/invoices';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_invoices';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['object_id', 'type_order', 'type'], 'required'],
            [['object_id', 'number'], 'integer'],
            [['type_order', 'type', 'status'], 'string'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['file'], 'string', 'max' => 255],
            [['amount', 'amount_usd'], 'number', 'min' => 0, 'max' => 9999999.99],
            [['total_amount', 'total_amount_usd'], 'number', 'min' => 0, 'max' => 9999999.99],
            [['object_id', 'type_order', 'type'], 'unique', 'targetAttribute' => ['object_id', 'type_order', 'type', 'number']],
        ];
    }

    public function getFileLink(): string
    {
        return sprintf(
            '%s/%s/%s/%s/%s',
            Yii::$app->params['frontSite'],
            self::FILE_LINK,
            $this->type_order,
            $this->object_id,
            $this->file
        );
    }

    public function getIconFileLink(): string
    {
        return sprintf(
            '%s/%s/%s/%s/%s',
            Yii::$app->params['frontSite'],
            self::FILE_LINK,
            $this->type_order,
            $this->object_id,
            $this->file
        );
    }

    /**
     * @throws InvalidConfigException
     */
    public function getOrder(): ActiveQuery
    {
        switch ($this->type_order) {
            case self::TYPE_ORDER_TOUR:
                return $this->hasOne(Order::className(), ['id' => 'object_id']);
            case self::TYPE_ORDER_VISA:
                return $this->hasOne(VisaOrder::className(), ['id' => 'object_id']);
            case self::TYPE_ORDER_TRANSFER:
                return $this->hasOne(TransferOrder::className(), ['id' => 'object_id']);
            case self::TYPE_ORDER_HOTEL:
                return $this->hasOne(HotelOrder::className(), ['id' => 'object_id']);
            case self::TYPE_ORDER_AVIA:
                return $this->hasOne(AviaTicketOrder::className(), ['id' => 'object_id']);
            default:
                throw new InvalidConfigException('Недопустимое значение type_order.');
        }
    }

    /**
     * @param array $data ['typeOrder', 'objectId', 'type']
     * @return array|OrderInvoices|ActiveRecord
     */
    /**
     * @param array $data ['typeOrder', 'objectId', 'type', 'number', 'lastNumber']
     * @return array|OrderInvoices|ActiveRecord
     */
    public static function getOrderInvoice(array $data)
    {
        $typeOrder = $data['typeOrder'];
        $objectId = $data['objectId'];
        $type = $data['type'];
        $number = $data['number'] ?? 1;
        $lastNumber = $data['lastNumber'] ?? false;

        $query = OrderInvoices::find()
            ->where(['type_order' => $typeOrder, 'object_id' => $objectId, 'type' => $type]);

        if ($lastNumber) {
            $query->orderBy(['number' => SORT_DESC])
                ->limit(1);
        } else {
            $query->andWhere(['number' => $number]);
        }

        $model = $query->one();

        return !empty($model)
            ? $model
            : new OrderInvoices(['type_order' => $typeOrder, 'object_id' => $objectId, 'type' => $type]);
    }

    public function getPaidOrderInvoice()
    {
        return OrderInvoices::find()
            ->where([
                'type_order' => $this->type_order,
                'object_id' => $this->object_id,
                'type' => self::TYPE_PAID,
                'number' => $this->number,
            ])
            ->one();
    }

    public function getNeedPay(): float
    {
        return $this->total_amount - $this->amount;
    }

    public function getCurrentAmount()
    {
        return CurrencyHelper::convertCurrency($this->amount_usd, 'usd', 'kgs');
    }

    public function getFormatAmount()
    {
        $amount = CurrencyHelper::convertCurrency($this->amount_usd, 'usd', 'kgs', true);
            return "$amount KGS  / ($this->amount_usd)";
    }
}
