<?php

namespace common\models\transfer;

use common\models\transfer\TransferOrder;
use yii\web\UploadedFile;

/**
 * This is the model class for table "transfer_order_file".
 *
 * @property int $id
 * @property int $transfer_order_id
 * @property string $file
 * @property string $title
 * @property string $link
 * @property string $desc
 */
class TransferOrderFile extends \yii\db\ActiveRecord
{
    const FILE_ORDER_PATH = '../../frontend/web/uploads/transfer/order_files/';

    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_order_file';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['transfer_order_id', 'title', 'desc'], 'required'],
            [['transfer_order_id'], 'integer'],
            [['file'], 'string', 'max' => 50],
            [['title'], 'string', 'max' => 150],
            [['desc'], 'string'],
            [['imageFile'], 'file', 'skipOnEmpty' => false],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'transfer_order_id' => 'Transfer Order ID',
            'file' => 'File',
            'imageFile' => 'Файл',
            'title' => 'Заголовок для файл',
            'desc' => 'Описание для файла',
        ];
    }

    /**
     * Gets query for [[Order]].
     *
     * @return ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(TransferOrder::class, ['id' => 'transfer_order_id']);
    }

    public function afterDelete()
    {
        parent::afterDelete();
        unlink(self::FILE_ORDER_PATH . $this->transfer_order_id . '/' . $this->file);
     }

    public function upload()
    {
        if ($this->validate()) {
            $folder = self::FILE_ORDER_PATH . $this->transfer_order_id;
            if (!is_dir($folder)) {
                mkdir($folder);
            }

            $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($folder . '/' . $fileName);
            $this->file = $fileName;
            return true;
        }

        return false;
    }
}
