<?php


namespace common\models;


use common\Interfaces\BasketItemInterface;
use Exception;
use frontend\models\form\TransferForm;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;

/**
 * Class TransferRoute
 * @property-read TransferBasket[] $transferBasketModels
 * @property-read TransferType $transferTypeModel
 * @property-read string $transferTypeAsString
 * @property integer $numberOfVehicles
 */
class TransferRoute extends BasketItem implements BasketItemInterface
{
    const TEMPLATE = 'transfer';
    /**
     * @var null|integer
     */
    public $transferType = null;
    /**
     * @var null|integer
     */
    public $numberOfPassengers = null;

    /**
     * @var TransferBasket[]
     */
    private $_transferBasketModels = [];
    private $_numberOfVehicles = null;
    private $_transferTypeAsString = null;

    /**
     * @param $models Transfer[]
     * @param $transferForm TransferForm
     * @return TransferRoute
     * @throws InvalidConfigException
     */
    public static function createFromTransferModels($models, $transferForm)
    {
        $obj = new self();
        $transferPoints = $transferForm->transferPoints;
        foreach ($models as $key => $model) {
            $date = ($key == 0 ? $transferForm->date : $transferPoints[$key - 1]->date);
            $time = ($key == 0 ? $transferForm->time : $transferPoints[$key - 1]->time);

            $obj->_transferBasketModels[] = TransferBasket::createFromTransferModel($model, $date, $time);
            $obj->transferType = $transferForm->transferType;
            $obj->numberOfPassengers = $transferForm->numberOfPassengers;
        }
        return $obj;
    }

    /**
     * @param $models TourTransfer[]
     * @param $quantityMultiplier integer
     * @return TransferRoute[]
     * @throws InvalidConfigException
     */
    public static function createFromTourTransferModels($models, $quantityMultiplier = 1)
    {
        $objects = [];

        foreach ($models as $model) {
            $obj = new self();
            $obj->_transferBasketModels[] = TransferBasket::createFromTransferModel($model->transfer, $model->dateStr, $model->time);
            $obj->transferType = $model->transfer->transfer_type_id;
            $obj->numberOfPassengers = ($model->tour->tourCore->totalNumberOfPassengers * $quantityMultiplier);
            $objects[] = $obj;
        }

        return $objects;
    }

    /**
     * @inheritDoc
     */
    public function getUid()
    {
        $ids = [];
        foreach ($this->_transferBasketModels as $transferBasketModel) {
            $ids[] = $transferBasketModel->id . '(' . $transferBasketModel->date . '-' . $transferBasketModel->time . ')';
        }
        return 'transfer:' . $this->transferType . '|' . implode('-', $ids);
    }

    /**
     * @inheritDoc
     */
    public function getPrice()
    {
        if ($this->numberOfPassengers === null) {
            throw new Exception(self::class . '::numberOfPassengers is required for count price');
        }
        return array_sum(ArrayHelper::getColumn($this->_transferBasketModels, 'price')) * $this->numberOfVehicles;
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForBasket()
    {
        return [
            'numberOfPassengers' => $this->numberOfPassengers,
            'data' => array_map(function ($transferBasketModel) {
                return [
                    'id' => $transferBasketModel->id,
                    'date' => $transferBasketModel->date,
                    'time' => $transferBasketModel->time,
                ];
            }, $this->_transferBasketModels),
        ];
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForOrder()
    {
        return [
            'numberOfPassengers' => $this->numberOfPassengers,
            'numberOfVehicles' => $this->numberOfVehicles,
            'transferTypeAsString' => $this->transferTypeAsString,
            'transferType' => $this->transferType,
            'data' => array_map(function ($transferBasketModel) {
                /** @var $transferBasketModel TransferBasket */
                return [
                    'id' => $transferBasketModel->id,
                    'from' => $transferBasketModel->from,
                    'to' => $transferBasketModel->to,
                    'fromType' => $transferBasketModel->fromType,
                    'toType' => $transferBasketModel->toType,
                    'price' => $transferBasketModel->price,
                    'date' => $transferBasketModel->date,
                    'time' => $transferBasketModel->time,
                ];
            }, $this->_transferBasketModels),
        ];
    }

    /**
     * @inheritDoc
     */
    public static function loadFromBasket($config, $id)
    {
        $model = new self();
        $model->_basketId = $id;
        $model->type = self::TYPE_BASKET;

        $ids = ArrayHelper::getColumn($config['data'], 'id');
        $uIds = array_unique($ids, SORT_NUMERIC);
        /**
         * @var $models Transfer[]
         */
        $models = Transfer::find()->where(['id' => $uIds])->indexBy('id')->all();
        foreach ($ids as $i => &$id) {
            $model->_transferBasketModels[] = TransferBasket::createFromTransferModel($models[$id], $config['data'][$i]['date'], $config['data'][$i]['time']);
        }
        $model->transferType = $models[$uIds[0]]->transfer_type_id;
        $model->numberOfPassengers = $config['numberOfPassengers'];
        return $model;
    }

    /**
     * @inheritDoc
     */
    public static function loadFromOrder($config, $id)
    {
        $model = new self();
        $model->_basketId = $id;
        $model->type = self::TYPE_ORDER;

        foreach ($config['data'] as $item) {
            $model->_transferBasketModels[] = TransferBasket::createFromArray($item);
        }

        $model->transferType = $config['transferType'];
        $model->numberOfPassengers = $config['numberOfPassengers'];
        $model->_numberOfVehicles = $config['numberOfVehicles'];
        $model->_transferTypeAsString = $config['transferTypeAsString'];
        return $model;
    }

    /**
     * @inheritDoc
     */
    public function book($orderId)
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function unbook($orderId)
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function merge($item)
    {
        $this->numberOfPassengers += $item->numberOfPassengers;
    }

    /**
     * @return TransferBasket[]
     */
    public function getTransferBasketModels()
    {
        return $this->_transferBasketModels;
    }

    /**
     * @return TransferType
     * @throws Exception
     */
    public function getTransferTypeModel()
    {
        if ($this->transferType === null) {
            throw new Exception(self::class . '::transferType is required for get ' . TransferType::class . ' Model.');
        }
        return TransferType::findOne(['id' => $this->transferType]);
    }

    /**
     * @return int
     */
    public function getNumberOfVehicles()
    {
        if (!$this->_numberOfVehicles) {
            $this->_numberOfVehicles = ceil($this->numberOfPassengers / $this->transferTypeModel->place_count);
        }
        return $this->_numberOfVehicles;
    }

    /**
     * @return string
     */
    public function getTransferTypeAsString()
    {
        return (!$this->_transferTypeAsString ? TransferType::getArrayForDropdown()[$this->transferType] : $this->_transferTypeAsString);
    }
}