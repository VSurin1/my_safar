<?php

namespace backend\models\form\tour;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

/**
 * ImportForm is the model behind the upload form.
 */
class ImportForm extends Model
{
    /**
     * @var UploadedFile file attribute
     */
    public $excelFile;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['excelFile'], 'file'],
        ];
    }

    public function upload()
    {
        $this->excelFile = UploadedFile::getInstance($this, 'excelFile');

        if ($this->validate()) {
            $fullPath = Yii::getAlias('@backend') . '/web/uploads/excel/tour/import/' . $this->excelFile->baseName . '.' . $this->excelFile->extension;
            $this->excelFile->saveAs($fullPath);

            return $fullPath;
        }

        return false;
    }
}