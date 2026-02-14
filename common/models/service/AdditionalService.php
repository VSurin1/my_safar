<?php

namespace common\models\service;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\Order;
use common\models\service\additional_service\OrdersAddServiceStandard;
use common\models\service\additional_service\OrdersAddServiceTrain;
use common\models\service\additional_service\OrdersAddServiceTransfer;
use common\models\service\AdditionalServiceGallery;
use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "additional_service".
 *
 * @property int $id
 * @property string $name
 * @property string|null $desc
 * @property string|null $sub_desc
 * @property int $type
 * @property float $price
 * @property float $price_business
 * @property int|null $enabled_in_tour
 * @property int|null $enabled_in_transfer
 * @property int|null $enabled_in_visa
 * @property int|null $enabled_in_avia_ticket
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 *
 * @property OrdersAddServiceStandard $modelOrdersAddServiceStandard
 * @property OrdersAddServiceTrain $modelOrdersAddServiceTrain
 * @property OrdersAddServiceTransfer $modelOrdersAddServiceTransfer
 *
 * @property AdditionalServiceGallery[] $additionalServiceGallery
 */
class AdditionalService extends ActiveRecord
{
    const TYPE_TRANSFER = 1;

    const TYPE_TRAIN = 2;

    CONST TYPE_STANDARD = 3;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'additional_service';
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
            [['name', 'type', 'price'], 'required'],
            [
                [
                    'type', 'enabled_in_tour', 'enabled_in_transfer', 'enabled_in_visa', 'enabled_in_hotel',
                    'enabled_in_avia_ticket'
                ],
                'integer'
            ],
            [['price', 'price_business'], 'number'],
            [['price_business'], 'default', 'value' => 0],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['desc'], 'string'],
            [['name', 'sub_desc'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Название',
            'desc' => 'Описание',
            'sub_desc' => 'Пометка',
            'type' => 'Тип',
            'price' => 'Цена (Эконом)',
            'price_business' => 'Цена (Бизнес)',
            'enabled_in_tour' => 'Выводить в туре',
            'enabled_in_transfer' => 'Выводить в трансфере',
            'enabled_in_visa' => 'Выводить в визе',
            'enabled_in_hotel' => 'Выводить в отеле',
            'enabled_in_avia_ticket' => 'Выводить в авиобилетах',
        ];
    }

    /**
     * {@inheritdoc}
     * @return \common\models\service\query\AdditionalServiceQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\service\query\AdditionalServiceQuery(get_called_class());
    }

    public function getTypes()
    {
        return [
            self::TYPE_TRANSFER => 'Трансфер',
            self::TYPE_TRAIN => 'Поезд',
            self::TYPE_STANDARD => 'Стандартная услуга',
        ];
    }

    public function getModelOrdersAddServiceStandard(): OrdersAddServiceStandard
    {
        return new OrdersAddServiceStandard();
    }

    public function getModelOrdersAddServiceTrain(): OrdersAddServiceTrain
    {
        return new OrdersAddServiceTrain();
    }

    public function getModelOrdersAddServiceTransfer(): OrdersAddServiceTransfer
    {
        return new OrdersAddServiceTransfer();
    }
    public function createOrder($orderId, $type)
    {
        $post = $_REQUEST;

        if (!empty($post['OrdersAddServiceTrain'])) {
            foreach ($post['OrdersAddServiceTrain'] as $item) {
                if ($item['is_submit'] == 'false') {
                    continue;
                }

                $modelOrdersAddServiceTrain = new OrdersAddServiceTrain();
                $modelOrdersAddServiceTrain->load($item, '');
                $modelOrdersAddServiceTrain->order_id = $orderId;
                $modelOrdersAddServiceTrain->order_type = $type;
                $modelOrdersAddServiceTrain->save();
            }
        }

        if (!empty($post['OrdersAddServiceTransfer'])) {
            foreach ($post['OrdersAddServiceTransfer'] as $item) {
                if ($item['is_submit'] == 'false') {
                    continue;
                }

                $modelOrdersAddServiceTransfer = new OrdersAddServiceTransfer();
                $modelOrdersAddServiceTransfer->load($item, '');
                $modelOrdersAddServiceTransfer->order_id = $orderId;
                $modelOrdersAddServiceTransfer->order_type = $type;
                $modelOrdersAddServiceTransfer->save();
            }
        }

        if (!empty($post['OrdersAddServiceStandard'])) {
            foreach ($post['OrdersAddServiceStandard'] as $item) {
                if ($item['is_submit'] == 'false') {
                    continue;
                }

                $modelOrdersAddServiceStandard = new OrdersAddServiceStandard();
                $modelOrdersAddServiceStandard->load($item, '');
                $modelOrdersAddServiceStandard->order_id = $orderId;
                $modelOrdersAddServiceStandard->order_type = $type;
                $modelOrdersAddServiceStandard->save();
            }
        }
    }

    public function getOrdersAddServiceStandard($type, $orderId)
    {
        return OrdersAddServiceStandard::find()->where(['order_id' => $orderId, 'order_type' => $type])->all();
    }

    public function getOrdersAddServiceTrain($type, $orderId)
    {
        return OrdersAddServiceTrain::find()->where(['order_id' => $orderId, 'order_type' => $type])->all();
    }

    public function getOrdersAddServiceTransfer($type, $orderId)
    {
        return OrdersAddServiceTransfer::find()->where(['order_id' => $orderId, 'order_type' => $type])->all();
    }

    public function getOrderPrice($type, $orderId)
    {
        $price = 0;

        $modelOrder = Order::findOne($orderId);
        if (!$modelOrder) {
            return 0;
        }
        $modelOrderTourist = $modelOrder->orderTourist;

        $models = $this->getOrdersAddServiceStandard($type, $orderId);
        foreach ($models as $model) {
            $price += $model->additionalService->price;
        }

        $models = $this->getOrdersAddServiceTrain($type, $orderId);
        foreach ($models as $model) {
            if ($model->service == 0) {
                $price += $model->additionalService->price_business;
            } else {
                $price += $model->additionalService->price;
            }

            if ($model->is_return == 1) {
                if ($model->service_return == 0) {
                    $price += $model->additionalService->price_business;
                } else {
                    $price += $model->additionalService->price;
                }
            }
        }

        $models = $this->getOrdersAddServiceTransfer($type, $orderId);
        foreach ($models as $model) {
            $price += $model->additionalService->price;
        }

        return $price * (!empty($modelOrderTourist) ? count($modelOrderTourist) : 0);
    }

    public function getOrderTrainPrice($order)
    {
        $price = 0;

        if ($order->service == 0) {
            $price += $this->price_business;
        } else {
            $price += $this->price;
        }

        if ($order->is_return == 1) {
            if ($order->service_return == 0) {
                $price += $this->price_business;
            } else {
                $price += $this->price;
            }
        }

        return $price;
    }

    /**
     * Получить настройки дополнительных услуг для тура
     *
     * @param int $tourCoreId
     * @return array|ActiveRecord|null
     */
    public function getTourCoreAdditionalService(int $tourCoreId)
    {
        return TourCoreAdditionalService::find()
            ->where(['additional_service_id' => $this->id, 'tour_core_id' => $tourCoreId])
            ->one();
    }

    /**
     * Gets query for [[TourCoreProgram]]
     *
     * @return ActiveQuery
     */
    public function getAdditionalServiceGallery()
    {
        return $this->hasMany(AdditionalServiceGallery::class, ['additional_service_id' => 'id']);
    }
}
