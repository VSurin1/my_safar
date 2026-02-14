<?php


namespace frontend\models\form;

use common\models\Hotel;
use common\models\Transfer;
use common\models\TransferStation;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 *
 * @property-write TransferPointForm|TransferForm $previousModel
 */
class TransferPointForm extends Model
{
    public $id = null;
    public $hotelId = null;
    public $date = null;
    public $time = null;

    /**
     * @var null|self|TransferForm
     */
    private $_prevModel = null;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['hotelId', 'date', 'time'], 'required'],
            [['hotelId'], 'exist', 'skipOnError' => true, 'targetClass' => Transfer::class, 'targetAttribute' => ['hotelId' => 'to_hotel_id']],
            [['date'], 'date', 'format' => 'php:d.m.Y', 'min' => date('d.m.Y')],
            [['time'], 'time', 'format' => 'php:H:i'],
            ['date', 'checkDateTime', 'skipOnError' => false],
        ];
    }

    /**
     * @param $attribute string
     * @throws InvalidConfigException
     */
    public function checkDateTime($attribute)
    {
        if (!$this->_prevModel || (!($this->_prevModel instanceof self) && !($this->_prevModel instanceof TransferForm))) {
            throw new InvalidConfigException(self::class . '::previousModel must be set.');
        }
        $prevTime = strtotime($this->_prevModel->date . ' ' . $this->_prevModel->time);
        $currTime = strtotime($this->date . ' ' . $this->time);
        if ($prevTime >= $currTime) {
            $this->addError($attribute, 'Дата должна быть больше чем предыдущая.');
        }
    }

    public static function getArrayForDropdown()
    {
        $columnName = 'to_' . TransferStation::TYPES[TransferStation::TYPE_HOTEL] . '_id';
        return ArrayHelper::map(Transfer::find()
            ->where(['not', [$columnName => null]])
            ->select([
                'id' => $columnName,
                'title',
            ])
            ->join('LEFT JOIN', Hotel::tableName(), $columnName . ' = ' . Hotel::tableName() . '.id')
            ->asArray()
            ->groupBy($columnName)
            ->all(), 'id', 'title');
    }

    /**
     * @param $previous self|TransferForm
     */
    public function setPreviousModel($previous)
    {
        $this->_prevModel = $previous;
    }

    public function attributeLabels()
    {
        return [
            'hotelId' => 'Название',
            'date' => 'Дата',
            'time' => 'Время',
        ];
    }
}