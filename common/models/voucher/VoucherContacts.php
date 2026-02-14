<?php

namespace common\models\voucher;

use Yii;

/**
 * This is the model class for table "voucher_contacts".
 *
 * @property int $id
 * @property string|null $contacts_info
 */
class VoucherContacts extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'voucher_contacts';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['contacts_info'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'contacts_info' => 'Контактные данные',
        ];
    }
}