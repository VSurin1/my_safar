<?php

namespace common\models\widget;

use Yii;
use common\models\widget\query\WidgetQuery;
use common\models\widget\traits\WidgetConstTrait;
use partners\frontend\models\User as PaUser;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "{{%widget}}".
 *
 * @property int $id
 * @property int $pa_user_id
 * @property string $name
 * @property string $site
 * @property string $status
 * @property string $code
 *
 * @property string $statusText
 * @property int $countSell
 * @method array getTypes()
 */
class Widget extends \yii\db\ActiveRecord
{
    use WidgetConstTrait;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%widget}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pa_user_id', 'name', 'site', 'code', 'type'], 'required', 'message' => 'Не может быть пустым'],
            [['created_at', 'updated_at'], 'safe'],
            [['pa_user_id'], 'integer'],
            [['status', 'code', 'type'], 'string'],
            [['name', 'site'], 'string', 'max' => 255],
            ['status', 'in', 'range' => [
                self::$status_connecting, self::$status_disconnected, self::$status_not_serviced,
                self::$status_working, self::$status_deleted
            ]],
            ['type', 'in', 'range' => [
                self::$type_tour, self::$type_hotel, self::$type_excursion, self::$type_vise,
                self::$type_transfer, self::$type_all
            ]],
            [['pa_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => PaUser::className(), 'targetAttribute' => ['pa_user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'pa_user_id' => 'Pa User ID',
            'name' => 'Название',
            'site' => 'Сайт',
            'status' => 'Статус',
            'code' => 'Код виджета',
        ];
    }

    public function beforeValidate(): bool
    {
        if (parent::beforeValidate()) {
            $site = Yii::$app->params['widgetSiteUrl'];

            $this->status = (string)self::$status_working;
            $this->pa_user_id = Yii::$app->user->identity->id;
            $this->code = "
                <script>
                    const widgetPartnerSite_5ef9b197c865f = '".$site."';
                    const widgetUserSite_5ef9b197c865f = '".$this->site."';
                </script>
                <script async type=\"text/javascript\" src=\"".$site."/js/pages/widget/common/export.js\"></script>
             
                <div 
                    id=\"widget-container-5ef9b197c865f\" 
                    class=\"widget-container-wrapper--5ef9b197c865f\" 
                    data-site=\"".$site."\"                    
                ></div>
            ";

            return true;
        }

        return false;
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
            case self::$status_disconnected:
                return '
                    <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3">
                        <i class="bx bxs-circle me-1"></i>Сайт не подключен
                    </div>
                ';
            case self::$status_not_serviced:
                return '
                    <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3">
                        <i class="bx bxs-circle me-1"></i>Сайт не обслуживается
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
     * @return int
     */
    public function getCountSell(): int
    {
        return 123123132;
    }

    /**
     * Названия типов виджета
     *
     * @return string[]
     */
    public static function getTypes(): array
    {
        return [
            self::$type_tour => 'Туры',
        ];
    }

    /**
     * {@inheritdoc}
     * @return WidgetQuery the active query used by this AR class.
     */
    public static function find(): WidgetQuery
    {
        return new WidgetQuery(get_called_class());
    }
}
