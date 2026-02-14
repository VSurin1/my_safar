<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "{{%discount_page}}".
 *
 * @property int $id
 * @property string $title
 * @property string $image
 * @property string $date
 * @property string $content
 * @property int $enable
 *
 * @property-read string $imageFullPath
 * @property-read string $imageUrl
 */
class DiscountPage extends ActiveRecord
{
    public $imageFile;
    const UPLOAD_DIR = '/uploads/discount/';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%discount_page}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'date', 'content'], 'required', 'message' => 'Значение не может быть пустым'],
            [['date'], 'date', 'format' => 'php:Y-m-d'],
            [['content'], 'string'],
            [['enable'], 'boolean'],
            [['title'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'extensions' => 'png, jpg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Заголовок',
            'image' => 'Картинка',
            'imageFile' => 'Картинка',
            'date' => 'Дата',
            'content' => 'Контент',
            'enable' => 'Активна',
        ];
    }


    public function upload()
    {
        self::createDirIfNotExist();
        $name = Yii::$app->security->generateRandomString() . '_' . time();
        $this->image = $name . '.' . $this->imageFile->extension;
        return $this->imageFile->saveAs($this->imageFullPath);
    }

    public static function createDirIfNotExist()
    {
        FileHelper::createDirectory(Yii::getAlias('@webroot' . self::UPLOAD_DIR));
    }

    /**
     * @return string
     */
    public function getImageFullPath()
    {
        return Yii::getAlias('@webroot' . self::UPLOAD_DIR . $this->image);
    }

    /**
     * @return string
     */
    public function getImageUrl()
    {
        return self::UPLOAD_DIR . $this->image;
    }
}
