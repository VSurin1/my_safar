<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "order_sletat".
 *
 * @property int $id
 * @property int $order_id
 * @property int $tickets_included
 * @property string $check_in_date
 * @property string $tour_name
 * @property string $hotel_name
 * @property string $original_town_name
 * @property string $original_star_name
 * @property int $nights
 * @property string $original_meal_name
 * @property int $adults
 * @property int $kids
 * @property float $price
 * @property float $raw_price
 * @property int $offer_id
 * @property string $tour_url
 * @property int|null $source_id
 * @property string|null $source_name
 * @property string|null $hotel_image_url
 * @property int|null $hotel_id
 */
class OrderSletat extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_sletat';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'order_id', 'tickets_included', 'check_in_date', 'tour_name', 'hotel_name', 'original_town_name',
                    'original_star_name', 'nights', 'original_meal_name', 'adults', 'kids', 'price', 'raw_price',
                    'offer_id', 'tour_url'
                ],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['order_id', 'tickets_included', 'nights', 'adults', 'kids', 'offer_id', 'source_id', 'hotel_id'], 'integer'],
            [['check_in_date'], 'safe'],
            [['price', 'raw_price'], 'number'],
            [['tour_name', 'hotel_name', 'original_town_name', 'original_star_name', 'original_meal_name', 'source_name'], 'string', 'max' => 255],
            [['tour_url', 'hotel_image_url'], 'string', 'max' => 1024],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'tickets_included' => 'Tickets Included',
            'check_in_date' => 'Check In Date',
            'tour_name' => 'Tour Name',
            'hotel_name' => 'Hotel Name',
            'original_town_name' => 'Original Town Name',
            'original_star_name' => 'Original Star Name',
            'nights' => 'Nights',
            'original_meal_name' => 'Original Meal Name',
            'adults' => 'Adults',
            'kids' => 'Kids',
            'price' => 'Price',
            'raw_price' => 'Raw Price',
            'offer_id' => 'Offer ID',
            'tour_url' => 'Tour Url',
            'source_id' => 'Source ID',
            'source_name' => 'Source Name',
            'hotel_image_url' => 'Hotel Image Url',
            'hotel_id' => 'Hotel ID',
        ];
    }
}
