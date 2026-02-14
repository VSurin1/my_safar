<?php


namespace common\models;


use yii\base\InvalidConfigException;
use yii\base\Model;

/**
 * Class TransferBasket
 * @property-read integer $id
 * @property-read string $from
 * @property-read string $to
 * @property-read integer $fromType
 * @property-read integer $toType
 * @property-read float $price
 * @property-read integer $dateTimeAsTimestamp
 */
class TransferBasket extends Model
{
    /**
     * @var Transfer
     */
    private $_transferModel = null;
    private $_data = [];

    public $date = null;
    public $time = null;

    /**
     * @param $model Transfer
     * @param $date string d.m.Y
     * @param $time string H:i
     * @return TransferBasket
     * @throws InvalidConfigException
     */
    public static function createFromTransferModel($model, $date, $time)
    {
        if (!($model instanceof Transfer)) {
            throw new InvalidConfigException('model param must be ' . Transfer::class);
        }
        $obj = new self();
        $obj->date = $date;
        $obj->time = $time;
        $obj->_transferModel = $model;
        return $obj;
    }

    /**
     * @param $config array
     * @return TransferBasket
     */
    public static function createFromArray($config)
    {
        $obj = new self();
        $obj->_data = $config;
        $obj->date = $config['date'];
        $obj->time = $config['time'];
        return $obj;
    }

    /**
     * @return int
     */
    public function getId()
    {
        return ($this->_transferModel ? $this->_transferModel->id : $this->_data['id']);
    }

    /**
     * @return string
     */
    public function getFrom()
    {
        return ($this->_transferModel ? $this->_transferModel->from->title : $this->_data['from']);
    }

    /**
     * @return string
     */
    public function getTo()
    {
        return ($this->_transferModel ? $this->_transferModel->to->title : $this->_data['to']);
    }

    /**
     * @return int
     */
    public function getFromType()
    {
        return ($this->_transferModel ? $this->_transferModel->fromType : $this->_data['fromType']);
    }

    /**
     * @return int
     */
    public function getToType()
    {
        return ($this->_transferModel ? $this->_transferModel->toType : $this->_data['toType']);
    }

    /**
     * @return float
     */
    public function getPrice()
    {
        return ($this->_transferModel ? $this->_transferModel->price : $this->_data['price']);
    }

    /**
     * @return int
     */
    public function getDateTimeAsTimestamp()
    {
        return strtotime($this->date . ' ' . $this->time);
    }
}