<?php

namespace common\models\tour;

use common\models\TourCore;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use Yii;

/**
 * This is the model class for table "tour_core_gallery".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property string $src
 *
 * @property TourCore $tourCore
 */
class TourCoreGallery extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @var UploadedFile[]
     */
    public $imageFiles;

    private $pathFile = '../../frontend/web/uploads/tour_core';

    private $linkFile = 'uploads/tour_core';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_core_gallery';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_core_id'], 'required'],
            [['tour_core_id'], 'integer'],
            [['src'], 'string', 'max' => 255],
            [['tour_core_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::className(), 'targetAttribute' => ['tour_core_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_core_id' => 'Tour Core ID',
            'src' => 'Src',
        ];
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::className(), ['id' => 'tour_core_id']);
    }

    public function upload()
    {
        $folder = __DIR__ . '/../' . $this->pathFile . '/' . $this->tour_core_id;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($folder . '/' . $fileName);
        $this->src = $fileName;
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
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->tour_core_id . '/' . $this->src;
    }

    public function getImgPath()
    {
        return $this->pathFile . '/' . $this->tour_core_id . '/' . $this->src;
    }
}
