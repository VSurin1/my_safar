<?php

namespace common\models\voucher;

use common\helpers\TextHelper;
use Yii;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "voucher_logo".
 *
 * @property int $id
 * @property string $phone
 * @property string|null $logo
 */
class VoucherLogo extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile|string|null
     */
    public $logoFile = null;

    private $pathLogo;
    private $linkLogo = 'uploads/voucher-logo';

    public function __construct($config = [])
    {
        parent::__construct($config);

        $this->pathLogo = Yii::getAlias('@frontend/web/uploads/voucher-logo');
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'voucher_logo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['logo'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'required'],
            [['logoFile'], 'file', 'skipOnEmpty' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'logoFile' => 'Логотип вашей компании',
            'phone' => 'Телефон компании'
        ];
    }

    public function upload(): VoucherLogo
    {
        $this->logoFile = UploadedFile::getInstance($this, 'logoFile');

        if ($this->logoFile && $this->validate()) {
            $path = $this->pathLogo;
            FileHelper::createDirectory($path);

            $this->logo = TextHelper::generateSlug($this->logoFile->baseName) . '-' . time();
            $this->logo = $this->logo . '.' . $this->logoFile->extension;
            $this->logoFile->saveAs($path . '/' . $this->logo, false);
        }

        return $this;
    }

    public function getVoucherLogo()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkLogo . '/' . $this->logo;
    }
}