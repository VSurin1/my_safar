<?php

namespace frontend\models\form;

use yii\base\Model;
use yii\web\UploadedFile;

class BasketUploadTouristDocForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $file;

    public function rules()
    {
        return [
            [['file'], 'file', 'skipOnEmpty' => false],
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $uploadPath = \Yii::getAlias('@frontend/web/uploads/temp/');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $uniqueName = uniqid(time() . '_') . '.' . $this->file->extension;

            if ($this->file->saveAs($uploadPath . $uniqueName)) {
                return '/uploads/temp/' . $uniqueName;
            }
        }

        return false;
    }
}
