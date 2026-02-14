<?php

namespace common\models\favicon;

use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "favicon_items".
 *
 * @property int $id
 * @property string $favicon
 * @property string $title
 */
class FaviconItems extends ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $faviconImg;

    private $pathFile = '../../frontend/web/uploads/favicon-items';

    private $linkFile = 'uploads/favicon-items';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'favicon_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['favicon', 'title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'favicon' => 'Иконка',
            'title' => 'Заголовок для этой иконки',
        ];
    }

    public function upload()
    {
        $folder = __DIR__ . '/../' . $this->pathFile;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->faviconImg->baseName) . '__' . time() . '.' . $this->faviconImg->extension;
        $this->faviconImg->saveAs($folder . '/' . $fileName);
        $this->favicon = $fileName;
    }

    public function deleteFavicon()
    {
        $path = __DIR__ . '/../' . $this->getFaviconPath();
        if (file_exists($path)) {
            FileHelper::unlink($path);
        }
    }

    public function getFaviconLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->favicon;
    }

    public function getFaviconPath()
    {
        return $this->pathFile . '/' . $this->favicon;
    }
}