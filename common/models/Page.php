<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "{{%page}}".
 *
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string $content
 * @property string $pdf_content
 * @property int $is_pdf_content
 * @property int $enable
 * @property int $deletable
 * @property int $editable
 * @property string|null $template
 */
class Page extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'page';
    }

    public function behaviors()
    {
        return [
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
            [['slug', 'title'], 'required', 'message' => 'Значение не может быть пустым'],
            [['content', 'pdf_content'], 'string'],
            [['enable', 'is_pdf_content'], 'boolean'],
            [['slug', 'title'], 'string', 'max' => 255],
            [['slug'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'slug' => 'URL',
            'title' => 'Заголовок',
            'content' => 'Контент',
            'enable' => 'Активна',
            'is_pdf_content' => 'Страница как pdf контент',
            'pdf_content' => 'PDF контент',
        ];
    }

    public static function getIdBySlug($slug)
    {
        $document = self::find()->where(['slug' => $slug])->one();
        return $document ? $document->id : null;
    }

    public function getPdf()
    {
        return $this->is_pdf_content ? Yii::$app->params['frontSite']  . '/uploads/page/' . $this->id . '/' . $this->pdf_content : null;
    }
}
