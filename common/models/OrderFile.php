<?php

namespace common\models;

use common\models\Order;
use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "order_file".
 *
 * @property int $id
 * @property int $order_id
 * @property string $file
 * @property string $title
 * @property string $link
 * @property string $desc
 */
class OrderFile extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    private $pathFile = '../../frontend/web/uploads/orders/';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_file';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'title', 'desc'], 'required', 'message' => 'Значение не может быть пустым'],
            [['order_id'], 'integer'],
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
            'order_id' => 'Order ID',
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
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    public function afterDelete()
    {
        parent::afterDelete();
        unlink($this->pathFile . $this->order_id . '/' . $this->file);
    }

    public function upload()
    {
        if ($this->validate()) {
            $folder = $this->pathFile . $this->order_id;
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
