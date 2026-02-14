<?php

namespace managers\frontend\models;

use partners\frontend\models\User AS PaUser;

/**
 * This is the model class for table "ma_manager_partner".
 *
 * @property int $id
 * @property int $manager_id
 * @property int $partner_id
 *
 * @property PaUser $partner
 * @property User $manager
 */
class MaManagerPartner extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ma_manager_partner';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['manager_id', 'partner_id'], 'required', 'message' => '{attribute} не может быть пустым'],
            [['manager_id', 'partner_id'], 'integer'],
            [['manager_id', 'partner_id'], 'unique', 'targetAttribute' => ['manager_id', 'partner_id']],
            [['partner_id'], 'exist', 'skipOnError' => true, 'targetClass' => PaUser::className(), 'targetAttribute' => ['partner_id' => 'id']],
            [['manager_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['manager_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'manager_id' => 'Manager ID',
            'partner_id' => 'Partner ID',
        ];
    }

    /**
     * Gets query for [[Partner]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPartner()
    {
        return $this->hasOne(PaUser::className(), ['id' => 'partner_id']);
    }

    /**
     * Gets query for [[Manager]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManager()
    {
        return $this->hasOne(User::className(), ['id' => 'manager_id']);
    }

    /**
     * Количество партнеров авторизированного менеджера
     *
     * @return bool|int|string|null
     */
    public function getCountManagerPartners()
    {
        return self::find()->where(['manager_id' => \Yii::$app->user->identity->id])->count();
    }
}
