<?php

namespace common\models\hotel;

use common\models\hotel\HotelOrder;
use yii\web\UploadedFile;

/**
 * This is the model class for table "hotel_order_file".
 *
 * @property int $id
 * @property int $hotel_order_id
 * @property string $file
 * @property string $title
 * @property string $link
 * @property string $desc
 */
class HotelOrderFile extends \yii\db\ActiveRecord
{
    const FILE_ORDER_PATH = '../../frontend/web/uploads/hotel/order_files/';

    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel_order_file';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['hotel_order_id', 'title', 'desc'], 'required'],
            [['hotel_order_id'], 'integer'],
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
            'hotel_order_id' => 'Hotel Order ID',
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
        return $this->hasOne(HotelOrder::class, ['id' => 'hotel_order_id']);
    }

    public function afterDelete()
    {
        parent::afterDelete();
        unlink(self::FILE_ORDER_PATH . $this->hotel_order_id . '/' . $this->file);
    }

    public function upload()
    {
        if ($this->validate()) {
            $folder = self::FILE_ORDER_PATH . $this->hotel_order_id;
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($folder . '/' . $fileName);
            $this->file = $fileName;
            return true;
        }

        return false;
    }
}
