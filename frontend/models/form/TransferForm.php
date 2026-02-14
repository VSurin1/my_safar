<?php


namespace frontend\models\form;


use common\models\transfer\TransferAirport;
use common\models\Station;
use common\models\Transfer;
use common\models\TransferRoute;
use common\models\TransferStation;
use common\models\TransferType;
use frontend\widgets\Price;
use PDO;
use yii\base\Model;
use yii\db\Exception;
use yii\db\Query;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

/**
 * Class TransferForm
 * @property string $from
 * @property string $to
 * @property-read TransferPointForm[] $transferPoints
 */
class TransferForm extends Model
{
    private const ALIAS_TEMPLATE_TRANSFER = 'transfer_';

    private $fromPointType = null;
    private $fromPointId = null;
    private $toPointId = null;
    private $toPointType = null;

    public $date = null;
    public $time = null;
    public $numberOfPassengers = 1;
    public $transferType = null;

    public $from_country;
    public $from_city;
    public $airport;
    public $number_of_adults = 1;
    public $number_of_children = 0;
    public $number_of_baby = 0;
    public $transfer_type;

    /**
     * @var TransferPointForm[]
     */
    private $_transferPoints = [];

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['from', 'to', 'date', 'time', 'numberOfPassengers', 'transferType', 'from_country', 'from_city', 'airport', 'number_of_adults', 'number_of_children', 'age_of_children', 'transfer_type'], 'required'],
            [['from', 'to'], 'match', 'pattern' => '/^\d+|\d+$/'],
            [['date'], 'date', 'format' => 'php:d.m.Y', 'min' => date('d.m.Y')],
            [['time'], 'time', 'format' => 'php:H:i'],
            [['numberOfPassengers'], 'integer', 'min' => 1],
            [['transferType'], 'exist', 'skipOnError' => true, 'targetClass' => TransferType::class, 'targetAttribute' => ['transferType' => 'id']],
        ];
    }

    /**
     * @param TransferPointForm[] $transferPoints
     * @return array|null
     * @throws Exception
     * @throws \yii\base\InvalidConfigException
     */
    public function getBuyBtn($transferPoints)
    {
        $this->_transferPoints = $transferPoints;
        $firstTransferAlias = self::ALIAS_TEMPLATE_TRANSFER . 0;
        $query = self::getQuery($firstTransferAlias);
        $select = [$firstTransferAlias . '.id'];
        $prevTransferAlias = $firstTransferAlias;
        $lastTransferAlias = $firstTransferAlias;

        $query->andWhere([
            $firstTransferAlias . '.from_' . TransferStation::TYPES[$this->fromPointType] . '_id' => $this->fromPointId,
            $firstTransferAlias . '.transfer_type_id' => $this->transferType,
        ]);

        for ($i = 1; $i <= count($transferPoints); $i++) {
            $transferAlias = self::ALIAS_TEMPLATE_TRANSFER . $i;
            $lastTransferAlias = $transferAlias;
            $select[] = $transferAlias . '.id';
            $currentHotelId = $transferPoints[$i - 1]->hotelId;

            $query->andWhere([
                $prevTransferAlias . '.to_hotel_id' => $currentHotelId,
                $transferAlias . '.from_hotel_id' => $currentHotelId,
                $transferAlias . '.transfer_type_id' => $this->transferType,
            ]);
            $query->join('LEFT JOIN', [$transferAlias => Transfer::tableName()], "{$prevTransferAlias}.to_hotel_id = {$transferAlias}.from_hotel_id");
            $prevTransferAlias = $transferAlias;
        }

        $query->andWhere([
            $lastTransferAlias . '.to_' . TransferStation::TYPES[$this->toPointType] . '_id' => $this->toPointId,
        ]);


        $query->select($select);

        $ids = $query->createCommand()->queryOne(PDO::FETCH_NUM);

        if (!$ids) {
            return null;
        }
        $uIds = array_unique($ids, SORT_NUMERIC);
        $models = Transfer::find()->where(['id' => $uIds])->indexBy('id')->all();

        foreach ($ids as &$id) {
            $id = $models[$id];
        }
        $transferRoute = TransferRoute::createFromTransferModels($ids, $this);

        return [
            'data' => Json::encode($transferRoute->dataForBasket),
            'price' => Price::widget(['price' => $transferRoute->price]),
        ];
    }

    /**
     * @param $firstTransferAlias string
     * @return Query
     */
    private static function getQuery($firstTransferAlias)
    {
        return (new Query())->from([$firstTransferAlias => Transfer::tableName()]);
    }

    /**
     * @return string
     */
    public function getFrom()
    {
        return ($this->fromPointId !== null ? $this->fromPointType . '|' . $this->fromPointId : null);
    }

    /**
     * @param string $from
     */
    public function setFrom($from)
    {
        $from = explode('|', $from);
        $this->fromPointType = $from[0];
        $this->fromPointId = $from[1];
    }

    /**
     * @return string
     */
    public function getTo()
    {
        return ($this->toPointId !== null ? $this->toPointType . '|' . $this->toPointId : null);
    }

    /**
     * @param string $to
     */
    public function setTo($to)
    {
        $to = explode('|', $to);
        $this->toPointType = $to[0];
        $this->toPointId = $to[1];
    }

    public function attributeLabels()
    {
        return [
            'from' => 'Название',
            'to' => 'Название',
            'date' => 'Дата прилёта',
            'time' => 'Время прилёта',
            'numberOfPassengers' => 'Количество пассажиров',
            'transferType' => 'Вид транспорта',
        ];
    }

    public static function getFromArrayForDropdown()
    {
        $columnName = 'from_' . TransferStation::TYPES[TransferStation::TYPE_AIRPORT] . '_id';
        $fromAirports = ArrayHelper::map(Transfer::find()
            ->where(['not', [$columnName => null]])
            ->select([
                'id' => 'CONCAT(\'' . TransferStation::TYPE_AIRPORT . '\', \'|\', ' . $columnName . ')',
                'title' => 'CONCAT(\'Аэропорт \', `title`)',
            ])
            ->join('LEFT JOIN', TransferAirport::tableName(), $columnName . ' = ' . TransferAirport::tableName() . '.id')
            ->asArray()
            ->groupBy($columnName)
            ->all(), 'id', 'title');

        $columnName = 'from_' . TransferStation::TYPES[TransferStation::TYPE_STATION] . '_id';
        $fromStations = ArrayHelper::map(Transfer::find()
            ->where(['not', [$columnName => null]])
            ->select([
                'id' => 'CONCAT(\'' . TransferStation::TYPE_STATION . '\', \'|\', ' . $columnName . ')',
                'title' => 'CONCAT(\'Вокзал \', `title`)',
            ])
            ->join('LEFT JOIN', Station::tableName(), $columnName . ' = ' . Station::tableName() . '.id')
            ->asArray()
            ->groupBy($columnName)
            ->all(), 'id', 'title');

        return [
            'Аэропорты' => $fromAirports,
            'Вокзалы' => $fromStations,
        ];
    }

    public static function getToArrayForDropdown()
    {
        $columnName = 'to_' . TransferStation::TYPES[TransferStation::TYPE_AIRPORT] . '_id';
        $fromAirports = ArrayHelper::map(Transfer::find()
            ->where(['not', [$columnName => null]])
            ->select([
                'id' => 'CONCAT(\'' . TransferStation::TYPE_AIRPORT . '\', \'|\', ' . $columnName . ')',
                'title' => 'CONCAT(\'Аэропорт \', `title`)',
            ])
            ->join('LEFT JOIN', TransferAirport::tableName(), $columnName . ' = ' . TransferAirport::tableName() . '.id')
            ->asArray()
            ->groupBy($columnName)
            ->all(), 'id', 'title');

        $columnName = 'to_' . TransferStation::TYPES[TransferStation::TYPE_STATION] . '_id';
        $fromStations = ArrayHelper::map(Transfer::find()
            ->where(['not', [$columnName => null]])
            ->select([
                'id' => 'CONCAT(\'' . TransferStation::TYPE_STATION . '\', \'|\', ' . $columnName . ')',
                'title' => 'CONCAT(\'Вокзал \', `title`)',
            ])
            ->join('LEFT JOIN', Station::tableName(), $columnName . ' = ' . Station::tableName() . '.id')
            ->asArray()
            ->groupBy($columnName)
            ->all(), 'id', 'title');

        return [
            'Аэропорты' => $fromAirports,
            'Вокзалы' => $fromStations,
        ];
    }

    /**
     * @return TransferPointForm[]
     */
    public function getTransferPoints()
    {
        return $this->_transferPoints;
    }
}