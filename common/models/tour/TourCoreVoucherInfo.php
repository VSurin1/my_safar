<?php

namespace common\models\tour;

use Yii;
use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\TourCore;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "tour_voucher_info".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property string $title
 * @property string $desc
 */
class TourCoreVoucherInfo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_voucher_info';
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
            [['tour_core_id', 'title', 'desc'], 'required'],
            [['tour_core_id'], 'integer'],
            [['desc'], 'string'],
            [['title'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_core_id' => 'Tour Core ID',
            'title' => 'Title',
            'desc' => 'Desc',
        ];
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_core_id'])->inverseOf('tourCoreVoucherInfo');
    }
}
