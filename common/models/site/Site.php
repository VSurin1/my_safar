<?php

namespace common\models\site;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use partners\frontend\models\User as PaUser;
use common\models\site\traits\SiteConstTrait;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "{{%site}}".
 *
 * @property int $id
 * @property int $pa_user_id
 * @property int $template_id
 * @property string $name
 * @property string $host_info
 * @property string|null $dop_info
 * @property string $site
 * @property string $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property PaUser $paUser
 * @property SiteTemplate $template
 * @property string $statusText
 * @method array getTemplates()
 */
class Site extends \yii\db\ActiveRecord
{
    use SiteConstTrait;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'site';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pa_user_id', 'template_id', 'name', 'host_info', 'site'], 'required', 'message' => 'Не может быть пустым'],
            [['pa_user_id', 'template_id', 'created_at', 'updated_at'], 'integer'],
            [['host_info', 'dop_info', 'status'], 'string'],
            [['name', 'site'], 'string', 'max' => 255],
            [['pa_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => PaUser::className(), 'targetAttribute' => ['pa_user_id' => 'id']],
            [['template_id'], 'exist', 'skipOnError' => true, 'targetClass' => SiteTemplate::className(), 'targetAttribute' => ['template_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Название',
            'host_info' => 'Доступы к хостинг аккаунту',
            'dop_info' => 'Дополнительная информация',
            'site' => 'Адрес сайта',
            'status' => 'Статус',
        ];
    }

    public function beforeValidate(): bool
    {
        if (parent::beforeValidate()) {
            if ($this->isNewRecord) {
                $this->pa_user_id = Yii::$app->user->identity->id;
            }

            return true;
        }

        return false;
    }

    /**
     * Gets query for [[PaUser]].
     *
     * @return \yii\db\ActiveQuery|\common\models\site\query\PaUserQuery
     */
    public function getPaUser()
    {
        return $this->hasOne(PaUser::className(), ['id' => 'pa_user_id']);
    }

    /**
     * Gets query for [[Template]].
     *
     * @return \yii\db\ActiveQuery|\common\models\site\query\SiteTemplateQuery
     */
    public function getTemplate()
    {
        return $this->hasOne(SiteTemplate::className(), ['id' => 'template_id']);
    }

    /**
     * @return int
     */
    public function getCountSell(): int
    {
        return 123123132;
    }

    public function getStatusText(): ?string
    {
        switch ($this->status) {
            case self::$status_connecting:
                return '
                    <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3"
                         style="color: #b9b9b9!important;">
                        <i class="bx bxs-circle me-1"></i> Идет подключение
                    </div>
                ';
            case self::$status_request_information:
                return '
                    <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3">
                        <i class="bx bxs-circle me-1"></i>Нужна дополнительная информация
                    </div>
                ';
            case self::$status_declined:
                return '
                    <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3">
                        <i class="bx bxs-circle me-1"></i>Отменен Администрацией
                    </div>
                ';
            case self::$status_working:
                return '
                    <div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3">
                        <i class="bx bxs-circle me-1"></i> В работе
                    </div>
                ';
            default:
                return false;
        }
    }

    /**
     * @return array|SiteTemplate[]
     */
    public static function getTemplates(): array
    {
        return SiteTemplate::find()->all();
    }

    /**
     * {@inheritdoc}
     * @return \common\models\site\query\SiteQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\site\query\SiteQuery(get_called_class());
    }
}
