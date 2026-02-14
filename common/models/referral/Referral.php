<?php

namespace common\models\referral;

use common\models\User;
use common\models\UserTransaction;
use pheme\settings\models\BaseSetting;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "referral".
 *
 * @property int $id
 * @property int $user_id
 * @property int $ref_id
 * @property int $user_transaction_id
 * @property int $is_referral
 *
 * @property User $user
 * @property UserTransaction $userTransaction
 */
class Referral extends \yii\db\ActiveRecord
{
    const BONUS_KEY = 'referral_bonus';

    const TYPE_USER_REGISTER = 0;
    const TYPE_USER_REFERRAL = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'referral';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'ref_id', 'user_transaction_id'], 'required'],
            [['user_id', 'ref_id', 'user_transaction_id', 'is_referral'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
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
            'ref_id' => 'Ref ID',
            'user_transaction_id' => 'User Transaction Id',
        ];
    }

    public static function getReferralLink()
    {
        return Yii::$app->params['frontSite'] . '/user/' . 'referral-add/?key=' . Yii::$app->user->identity->ref_link;
    }

    public static function findByKey($key)
    {
        return empty($key) ? false : User::findOne(['ref_link' => $key]);
    }

    public static function isCurrentReferrer(User $modelUser)
    {
        return $modelUser->id === Yii::$app->user->identity->id;
    }

    public static function hasBonus(User $modelUser)
    {
        $countReferral = Referral::find()->where([
            'user_id' => Yii::$app->user->identity,
            'ref_id' => $modelUser->id,
        ])->count();

        return $countReferral > 0;
    }

    public static function addBonus()
    {
        $session = Yii::$app->session;
        $refLink = $session->get('ref_link');

        $modelUser = Referral::findByKey($refLink);
        if ($modelUser && !self::hasBonus($modelUser) && !self::isCurrentReferrer($modelUser)) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $modelUserTransaction = new UserTransaction([
                    'user_id' => Yii::$app->user->identity->id,
                    'type' => UserTransaction::TYPE_REFERRAL,
                    'amount' => self::getBonus(),
                ]);

                $modelUserTransaction->save();

                $modelReferral = new self([
                    'user_id' => Yii::$app->user->identity->id,
                    'ref_id' => $modelUser->id,
                    'user_transaction_id' => $modelUserTransaction->id
                ]);

                $modelReferral->save();

                $modelReferralTransaction = new UserTransaction([
                    'user_id' => $modelUser->id,
                    'type' => UserTransaction::TYPE_REFERRAL,
                    'amount' => self::getBonus(),
                ]);

                $modelReferralTransaction->save();

                $modelReferral = new self([
                    'user_id' => $modelUser->id,
                    'ref_id' => Yii::$app->user->identity->id,
                    'user_transaction_id' => $modelReferralTransaction->id,
                    'is_referral' => self::TYPE_USER_REFERRAL,
                ]);

                $modelReferral->save();

                $session->set('ref_link', '');
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getUserTransaction()
    {
        return $this->hasOne(UserTransaction::class, ['id' => 'user_transaction_id']);
    }

    public static function getBonus()
    {
        $model = BaseSetting::findOne(['key' => self::BONUS_KEY]);
        if ($model) {
            return $model->value;
        }

        return 0;
    }
}
