<?php

namespace common\models\avia;

use Yii;
use yii\db\ActiveQuery;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "avia_ticket_order_files".
 *
 * @property int $id
 * @property int $avia_ticket_order_id
 * @property string $file
 * @property string $title
 * @property string $desc
 *
 * @property AviaTicketOrder $aviaTicketOrder
 */
class AviaTicketOrderFiles extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%avia_ticket_order_files}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_ticket_order_id', 'title', 'desc'], 'required'],
            [['avia_ticket_order_id'], 'integer'],
            [['file', 'title', 'desc'], 'string', 'max' => 255],
            [
                ['avia_ticket_order_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaTicketOrder::className(),
                'targetAttribute' => ['avia_ticket_order_id' => 'id']
            ],
            [['imageFile'], 'file', 'skipOnEmpty' => false],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'file' => 'Файл',
            'imageFile' => 'Файл',
            'title' => 'Заголовок для файл',
            'desc' => 'Описание для файла',
        ];
    }

    /**
     * Gets query for [[AviaTicketOrder]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicketOrder(): ActiveQuery
    {
        return $this->hasOne(AviaTicketOrder::className(), ['id' => 'avia_ticket_order_id']);
    }

    public function afterDelete()
    {
        parent::afterDelete();
        $path = $this->getOrderPath() . '/' . $this->file;
        unlink($path);
    }

    /**
     * Загружаем файлы на сервер
     *
     * @return bool
     */
    public function upload(): bool
    {
        if ($this->validate()) {
            $folder = $this->getOrderPath();

            FileHelper::createDirectory($folder);

            $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($folder . '/' . $fileName);
            $this->file = $fileName;
            return true;
        }

        return false;
    }

    /**
     * Возвращяет полный путь к файла директории заказа
     *
     * @return string
     */
    public function getOrderPath(): string
    {
        return Yii::getAlias('@frontend')
            . '/web/uploads/avia/orders/'
            . $this->avia_ticket_order_id
            . '_'
            . md5($this->avia_ticket_order_id);
    }
}
