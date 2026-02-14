<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;
use \yii\db\ActiveRecord;

/**
 * This is the model class for table "partner".
 *
 * @property int $id
 * @property string $img
 * @property string $alt
 *
 * @property-read string $imageFullPath
 * @property-read string $imagePath
 */
class Partner extends ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    const UPLOAD_DIR = '/web/img/partners/';
    const IMG_DIR = '/img/partners/';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'partner';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['img', 'alt'], 'required', 'message' => 'Значение не может быть пустым'],
            [['img'], 'string', 'max' => 50],
            [['alt'], 'string', 'max' => 150],
            [['imageFile'], 'file', 'skipOnEmpty' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'img' => 'Лого',
            'imageFile' => 'Лого',
            'alt' => 'Alt',
        ];
    }

    public function loadImg()
    {
        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');
        $this->img = md5($this->imageFile->baseName . time()) . '.' . $this->imageFile->extension;

        if ($this->validate() && !empty($this->imageFile)) {
            $this->imageFile->saveAs($this->imageFullPath);
            return true;
        }

        return !empty($this->img) ? true : false;
    }

    /**
     * @return string
     */
    public function getImageFullPath()
    {
        return Yii::getAlias('@frontend' . self::UPLOAD_DIR . $this->img);
    }

    /**
     * @return string
     */
    public function getImagePath()
    {
        return Yii::$app->params['frontSite'] . '/' . Yii::getAlias(self::IMG_DIR . $this->img);
    }
}
