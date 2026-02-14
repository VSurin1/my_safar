<?php

namespace common\models\user;

use common\models\User;

/**
 * This is the model class for table "user_notice".
 *
 * @property int $id
 * @property int $user_id
 * @property int $object_id
 * @property int $type
 * @property int $status
 *
 * @property User $user
 */
class UserNotice extends \yii\db\ActiveRecord
{
    const TYPE_NOTICE_NEW_ORDER = 1;
    const TYPE_NOTICE_NEW_ORDER_TRANSFER = 2;
    const TYPE_NOTICE_NEW_ORDER_VISA = 3;
    const TYPE_NOTICE_NEW_MESSAGE = 4;
    const TYPE_NOTICE_NEW_ORDER_HOTEL = 5;

    const TYPE_NOTICE_NEW_ORDER_AVIA_TICKET = 6;

    const STATUS_ON = 1;
    const STATUS_OF = 0;

    const MESSAGE_NEW_ORDER = 'Новый заказ';
    const MESSAGE_NEW_ORDER_TRANSFER = 'Новый заказ';
    const MESSAGE_NEW_ORDER_VISA = 'Новый заказ';
    const MESSAGE_NEW_MESSAGE = 'Новое сообщение';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_notice';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'object_id', 'type', 'status'], 'required'],
            [['user_id', 'object_id', 'type', 'status'], 'integer'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'object_id' => 'Object ID',
            'type' => 'Type',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @param User $user
     * @param int $orderId
     *
     * @return void
     */
    public static function newOrder(User $user, int $orderId)
    {
        $model = new self([
            'user_id' => $user->id,
            'object_id' => $orderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER,
            'status' => self::STATUS_ON
        ]);

        $model->save();
    }

    /**
     * @param User $user
     * @param int $orderId
     *
     * @return void
     */
    public static function checkOrder(User $user, int $orderId)
    {
        $model = self::find()->where([
            'user_id' => $user->id,
            'object_id' => $orderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER,
            'status' => self::STATUS_ON
        ])->one();

        if ($model) {
            $model->status = self::STATUS_OF;
            $model->save();
        }
    }

    /**
     * @param User $user
     *
     * @return void
     */
    public static function newUserMessage($user_id, $message_id)
    {
        $model = new self([
            'user_id' => $user_id,
            'object_id' => $message_id,
            'type' => self::TYPE_NOTICE_NEW_MESSAGE,
            'status' => self::STATUS_ON
        ]);

        $model->save();
    }

    /**
     * @param User $user
     * @param int $orderId
     *
     * @return void
     */
    public static function checkMessage(User $user)
    {
        self::deleteAll([
            'user_id' => $user->id,
            'type' => self::TYPE_NOTICE_NEW_MESSAGE,
        ]);
    }

    public static function getNoticeIsNewOrder(?User $user)
    {
        if (empty($user)) {
            return 0;
        }

        $noticeCount = self::find()->where([
            'user_id' => $user->id,
            'type' => self::TYPE_NOTICE_NEW_ORDER,
            'status' => self::STATUS_ON,
        ])->count();

        return $noticeCount > 0 ? self::MESSAGE_NEW_ORDER : false;
    }

    public static function getNoticeIsNewMessage(?User $user)
    {
        if (empty($user)) {
            return 0;
        }
        
        $noticeCount = self::find()->where([
            'user_id' => $user->id,
            'type' => self::TYPE_NOTICE_NEW_MESSAGE,
            'status' => self::STATUS_ON,
        ])->count();

        return $noticeCount > 0 ? self::MESSAGE_NEW_MESSAGE : false;
    }

    /**
     * @param User $user
     * @param int $transferOrderId
     *
     * @return void
     */
    public static function newOrderTransfer(User $user, int $transferOrderId)
    {
        $model = new self([
            'user_id' => $user->id,
            'object_id' => $transferOrderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER_TRANSFER,
            'status' => self::STATUS_ON
        ]);

        $model->save();
    }

    /**
     * @param User $user
     * @param $transferOrderId
     * @return false|string
     */
    public static function getNoticeIsNewOrderTransfer(User $user, $transferOrderId = null)
    {
        $noticeCount = self::find()
            ->where([
                'user_id' => $user->id,
                'type' => self::TYPE_NOTICE_NEW_ORDER_TRANSFER,
                'status' => self::STATUS_ON,
            ])
            ->andfilterWhere([
                'object_id' => $transferOrderId
            ])
            ->count();

        return $noticeCount > 0 ? self::MESSAGE_NEW_ORDER_TRANSFER : false;
    }

    /**
     * @param User $user
     * @param int $transferOrderId
     *
     * @return void
     */
    public static function checkOrderTransfer(User $user, int $transferOrderId)
    {
        $model = self::find()->where([
            'user_id' => $user->id,
            'object_id' => $transferOrderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER_TRANSFER,
            'status' => self::STATUS_ON
        ])->one();

        if ($model) {
            $model->status = self::STATUS_OF;
            $model->save();
        }
    }

    /**
     * @param User $user
     * @param int $orderId
     *
     * @return void
     */
    public static function newOrderVisa(User $user, int $visaOrderId)
    {
        try {
            $model = new self([
                'user_id' => $user->id,
                'object_id' => $visaOrderId,
                'type' => self::TYPE_NOTICE_NEW_ORDER_VISA,
                'status' => self::STATUS_ON
            ]);

            $model->save();
        } catch (\Exception $e) {

        }
    }

    /**
     * @param User $user
     * @param $visaOrderId
     *
     * @return false|string
     */
    public static function getNoticeIsNewOrderVisa(User $user, $visaOrderId = null)
    {
        $noticeCount = self::find()
            ->where([
                'user_id' => $user->id,
                'type' => self::TYPE_NOTICE_NEW_ORDER_VISA,
                'status' => self::STATUS_ON,
            ])
            ->andfilterWhere([
                'object_id' => $visaOrderId
            ])
            ->count();

        return $noticeCount > 0 ? self::MESSAGE_NEW_ORDER_VISA : false;
    }

    /**
     * @param User $user
     * @param int $visaOrderId
     *
     * @return void
     */
    public static function checkOrderVisa(User $user, int $visaOrderId)
    {
        $model = self::find()->where([
            'user_id' => $user->id,
            'object_id' => $visaOrderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER_VISA,
            'status' => self::STATUS_ON
        ])->one();

        if ($model) {
            $model->status = self::STATUS_OF;
            $model->save();
        }
    }



    /**
     * @param User $user
     * @param int $orderId
     *
     * @return void
     */
    public static function newOrderHotel(User $user, int $hotelOrderId)
    {
        $model = new self([
            'user_id' => $user->id,
            'object_id' => $hotelOrderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER_HOTEL,
            'status' => self::STATUS_ON
        ]);

        $model->save();
    }

    /**
     * @param User $user
     * @param $visaOrderId
     *
     * @return false|string
     */
    public static function getNoticeIsNewOrderHotel(User $user, $hotelOrderId = null)
    {
        $noticeCount = self::find()
            ->where([
                'user_id' => $user->id,
                'type' => self::TYPE_NOTICE_NEW_ORDER_HOTEL,
                'status' => self::STATUS_ON,
            ])
            ->andfilterWhere([
                'object_id' => $hotelOrderId
            ])
            ->count();

        return $noticeCount > 0 ? self::TYPE_NOTICE_NEW_ORDER_HOTEL : false;
    }

    /**
     * @param User $user
     * @param int $visaOrderId
     *
     * @return void
     */
    public static function checkOrderHotel(User $user, int $hotelOrderId)
    {
        $model = self::find()->where([
            'user_id' => $user->id,
            'object_id' => $hotelOrderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER_HOTEL,
            'status' => self::STATUS_ON
        ])->one();

        if ($model) {
            $model->status = self::STATUS_OF;
            $model->save();
        }
    }

    /**
     * @param User $user
     * @param $orderId
     * @return false|string
     */
    public static function getNoticeIsNewAviaTicketOrder(User $user, $orderId = null)
    {
        $noticeCount = self::find()
            ->where([
                'user_id' => $user->id,
                'type' => self::TYPE_NOTICE_NEW_ORDER_AVIA_TICKET,
                'status' => self::STATUS_ON,
            ])
            ->andfilterWhere([
                'object_id' => $orderId
            ])
            ->count();

        return $noticeCount > 0 ? self::TYPE_NOTICE_NEW_ORDER_AVIA_TICKET : false;
    }

    /**
     * @param User $user
     * @param int $orderId
     *
     * @return void
     */
    public static function checkAviaTicketOrder(User $user, int $orderId)
    {
        $model = self::find()->where([
            'user_id' => $user->id,
            'object_id' => $orderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER_AVIA_TICKET,
            'status' => self::STATUS_ON
        ])->one();

        if ($model) {
            $model->status = self::STATUS_OF;
            $model->save();
        }
    }


    /**
     * @param User $user
     * @param int $orderId
     *
     * @return void
     */
    public static function newAviaTicketOrder(User $user, int $orderId)
    {
        $model = new self([
            'user_id' => $user->id,
            'object_id' => $orderId,
            'type' => self::TYPE_NOTICE_NEW_ORDER_AVIA_TICKET,
            'status' => self::STATUS_ON
        ]);

        $model->save();
    }
}
