<?php

namespace common\models;


use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%tour_transfer}}".
 *
 * @property int $id
 * @property int $tour_id
 * @property int $transfer_id
 * @property int $tour_core_transfer_route_id
 * @property string $date
 * @property string $dateStr
 * @property string $time
 *
 * @property Tour $tour
 * @property TourCoreTransferRoute $tourCoreTransferRoute
 * @property Transfer $transfer
 */
class TourTransfer extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tour_transfer}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['transfer_id', 'date', 'time'], 'required', 'message' => 'Значение не может быть пустым'],
            [['tour_id', 'transfer_id'], 'integer'],
            [['date', 'time'], 'safe'],
            [['tour_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tour::class, 'targetAttribute' => ['tour_id' => 'id']],
            [['transfer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Transfer::class, 'targetAttribute' => ['transfer_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Tour ID',
            'type' => 'Тип',
            'transfer_id' => 'Трансфер',
            'date' => 'Дата',
            'dateStr' => 'Дата',
            'time' => 'Время',
        ];
    }

    /**
     * Gets query for [[Tour]].
     *
     * @return ActiveQuery
     */
    public function getTour()
    {
        return $this->hasOne(Tour::class, ['id' => 'tour_id'])->inverseOf('tourTransfers');
    }

    /**
     * Gets query for [[Transfer]].
     *
     * @return ActiveQuery
     */
    public function getTransfer()
    {
        return $this->hasOne(Transfer::class, ['id' => 'transfer_id']);
    }

    /**
     * Gets query for [[TourCoreTransferRoute]].
     *
     * @return ActiveQuery
     */
    public function getTourCoreTransferRoute()
    {
        return $this->hasOne(TourCoreTransferRoute::class, ['id' => 'tour_core_transfer_route_id']);
    }

    /**
     * @return string
     */
    public function getDateStr()
    {
        return ($this->date ? date('d.m.Y', strtotime($this->date)) : '');
    }

    /**
     * @param string $date
     */
    public function setDateStr($date)
    {
        $this->date = date('Y-m-d', strtotime($date));
    }
}
