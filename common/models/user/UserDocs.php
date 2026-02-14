<?php

namespace common\models\user;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "user_docs".
 *
 * @property int $id
 * @property int $user_id
 * @property int $user_created_id
 * @property string $file_name
 * @property string $file_desc
 * @property string $file
 * @property int $type
 * @property int $order_id
 * @property string $order_type
 */
class UserDocs extends \yii\db\ActiveRecord
{
    const TYPE_TICKET = 1;
    const TYPE_VOUCHER = 2;
    const TYPE_NOTE = 3;
    const TYPE_DOP_MATERIAL = 4;

    const TYPE_VISA = 5;

    /**
     * @var UploadedFile
     */
    public $userFile;

    private static $dirFilePath = '/web/uploads/user/docs';
    private static $pathFile = '/uploads/user/docs';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_docs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'user_created_id', 'file_name', 'file_desc', 'type', 'userFile', 'order_id', 'order_type'], 'required'],
            [['user_id', 'user_created_id', 'type', 'order_id'], 'integer'],
            [['file_desc', 'order_type'], 'string'],
            [['file_name', 'file'], 'string', 'max' => 255],
            [['userFile'], 'file'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'user_created_id' => 'User Created ID',
            'file_name' => 'Название документа',
            'file_desc' => 'File Desc',
            'file' => 'File',
            'type' => 'Type',
        ];
    }

    public static function getPathUserDoc()
    {
        return Yii::getAlias('@frontend') . self::$dirFilePath;
    }

    public static function getPathUserDocFile($user_id)
    {
        return Yii::getAlias('@frontend') . self::$dirFilePath . '/' . $user_id;
    }

    public function getFullPathFile()
    {
        return self::$pathFile . '/' . $this->user_id . '/' . $this->file;
    }

    public function upload()
    {
        if ($this->validate()) {
            $path = self::getPathUserDocFile($this->user_id);
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
                chmod($path, 0777);
            }

            $fileName = md5($this->userFile->baseName) . '__' . time() . '.' . $this->userFile->extension;

            $this->userFile->saveAs(self::getPathUserDocFile($this->user_id) . '/' . $fileName);

            $this->file = $fileName;
            return true;
        } else {
            return false;
        }
    }
}
