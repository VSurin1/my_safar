<?php

namespace common\models\mailing;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\web\UploadedFile;

/**
 * This is the model class for table "mailing".
 *
 * @property int $id
 * @property int $category
 * @property int $title
 * @property int $text
 * @property string $recipient
 * @property string|null $file
 * @property int $created_at
 * @property int $updated_at
 */
class Mailing extends \yii\db\ActiveRecord
{
    const CATEGORY_SENT = 1;
    const CATEGORY_TRASH = 2;

    const RECIPIENT_ALL = 1;
    const RECIPIENT_AGENT = 2;
    const RECIPIENT_CUSTOMER = 3;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @var string
     */
    private $pathFile = '../../backend/web/uploads/mailing/';

    /**
     * @var string
     */
    private $linkFile = '/uploads/mailing/';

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
    public static function tableName()
    {
        return 'mailing';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category', 'recipient', 'title', 'text', 'recipient'], 'required'],
            [['category', 'recipient', 'created_at', 'updated_at'], 'integer'],
            [['file'], 'string', 'max' => 100],
            [['title'], 'string', 'max' => 255],
            [['text'], 'string'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'maxFiles' => 1],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category' => 'Категория',
            'title' => 'Тема',
            'text' => 'Текст',
            'recipient' => 'Кому',
            'file' => 'Файл',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Get Recipients
     *
     * @return string[]
     */
    public static function getRecipient()
    {
        return [
            self::RECIPIENT_ALL => 'Всем',
            self::RECIPIENT_AGENT => 'Агнентам',
            self::RECIPIENT_CUSTOMER => 'Клиентам',
        ];
    }

    public function getTimeSpent()
    {
        return Yii::$app->formatter->format($this->created_at, 'relativeTime');
    }

    /**
     * Upload file
     *
     * @return bool
     */
    public function upload()
    {
        if ($this->validate() && !empty($this->imageFile)) {
            $fileName = $this->imageFile->baseName . '-' . time() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($this->pathFile . $fileName);
            $this->file = $fileName;
        }

        return true;
    }

    /**
     * Get path to file
     */
    public function getPathToFile()
    {
        return $this->pathFile . $this->file;
    }

    /**
     * Get link to file
     */
    public function getLinkToFile()
    {
        return $this->linkFile . $this->file;
    }
}
