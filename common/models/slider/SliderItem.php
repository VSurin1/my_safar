<?php

namespace common\models\slider;

use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use Yii;

/**
 * This is the model class for table "slider_items".
 *
 * @property int $id
 * @property int $slider_id
 * @property string $link
 * @property string $img
 */
class SliderItem extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @var UploadedFile[]
     */
    public $imageFiles;

    private $pathFile = '../../frontend/web/uploads/slider';

    private $linkFile = 'uploads/slider';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'slider_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['img'], 'string', 'max' => 255],
            [['link'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'img' => 'Картинка',
            'link' => 'Ссылка',
        ];
    }

    public function upload()
    {
        $folder = __DIR__ . '/../' . $this->pathFile;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($folder . '/' . $fileName);
        $this->img = $fileName;
    }

    public function deleteImage()
    {
        $path = __DIR__ . '/../' . $this->getImgPath();
        if (file_exists($path)) {
            FileHelper::unlink($path);
        }
    }

    public function getImgLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->img;
    }

    public function getImgPath()
    {
        return $this->pathFile . '/' . $this->img;
    }
}
