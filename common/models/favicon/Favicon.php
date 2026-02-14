<?php

namespace common\models\favicon;

use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use yii\db\ActiveRecord;
use Yii;

class Favicon extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'favicon';
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'favicon_img' => 'Основной favicon',
        ];
    }

    public function getFaviconImg()
    {
        return $this->favicon_img ? Yii::$app->params['frontSite']  . '/uploads/favicon/' . $this->id . '/' . $this->favicon_img : null;
    }

    public function getFaviconLink()
    {
        if ($this->favicon_img) {
            return Yii::$app->params['frontSite'] . '/uploads/favicon/' . $this->id . '/' . $this->favicon_img;
        } else {
            return null;
        }
    }
}
