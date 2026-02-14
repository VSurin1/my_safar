<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 *
 */

class InstallmentEmails extends ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%installment_email_requests}}';
    }

    public function rules()
    {
        return [
            [
                [
                    'email',
                ],
                'required',
                'message' => 'Значение не может быть пустым'
            ],
            [['email'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'email' => 'E-mail',
        ];
    }

}