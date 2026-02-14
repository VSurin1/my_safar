<?php

namespace common\behaviors\translator;

use backend\models\translation\TranslationsStatus;
use common\models\Language;
use common\models\translate\Translations;
use Yii;
use yii\base\Behavior;
use yii\db\BaseActiveRecord;
use yii\helpers\ArrayHelper;

class TranslateChatGtpBehavior extends Behavior
{
    public $attributes;

    private $defaultLang = 1;
    private $currentLangId = 2;
    private $langCode = 'ru';
    private $translationsCache = [];
    private $updateDataAttributes = [];
    private $languages = [];

    public function __construct($attributes = [])
    {
        $this->initLanguage();
        $this->attributes = $attributes['attributes'];
    }

    public function events()
    {
        if (Yii::$app->request->csrfParam === '_csrf-frontend') {
            return [
                BaseActiveRecord::EVENT_AFTER_FIND => 'afterFind',
            ];
        }

        return [
            BaseActiveRecord::EVENT_AFTER_UPDATE => 'afterUpdate',
            BaseActiveRecord::EVENT_BEFORE_UPDATE => 'beforeUpdate',
            BaseActiveRecord::EVENT_AFTER_INSERT => 'afterInsert',
        ];
    }

    public function afterFind($event)
    {
        $model = $event->sender;
        $tableName = $model->tableName();

        if ($this->currentLangId === $this->defaultLang) {
            return true;
        }

        $cacheKey = "{$this->currentLangId}_{$model->id}_{$tableName}";

        if (!isset($this->translationsCache[$cacheKey])) {
            $modelTranslations = Translations::find()->where([
                'lang_id' => $this->currentLangId,
                'object_id' => $model->id,
                'table' => $tableName,
                'column' => $this->attributes
            ])->all();

            $this->translationsCache[$cacheKey] = $modelTranslations;
        }

        foreach ($this->translationsCache[$cacheKey] as $modelTranslation) {
            $model->setAttribute($modelTranslation->column, $modelTranslation->value);
        }
    }

    public function afterUpdate($event)
    {
        $model = $event->sender;
        $tableName = $model->tableName();

        foreach ($this->attributes as $attribute) {
            $data['lang_id'] = $this->defaultLang;
            $data['object_id'] = $model->id;
            $data['table'] = $tableName;
            $data['column'] = $attribute;
            $data['value'] = $model->getAttribute($attribute);
            $this->insertTranslate($data);
        }

        foreach ($this->updateDataAttributes as $tableName => $updateDataAttributes) {
            foreach ($updateDataAttributes as $id => $attributes) {
                foreach ($attributes as $attribute => $value) {
                    Translations::deleteAll([
                        'object_id' => $id,
                        'table' => $tableName,
                        'column' => $attribute
                    ]);

                    $data['lang_id'] = $this->defaultLang;
                    $data['object_id'] = $model->id;
                    $data['table'] = $tableName;
                    $data['column'] = $attribute;
                    $data['value'] = $model->getAttribute($attribute);
                    $this->insertTranslate($data);
                }
            }
        }

        $hasTranslateStatus = $this->hasTranslateStatus($tableName);
        if (!$hasTranslateStatus) {
            $modelTranslationsStatus = new TranslationsStatus([
                'status' => TranslationsStatus::STATUS_NEED_TRANSLATE,
                'table' => $tableName,
            ]);
            $modelTranslationsStatus->save();
        }
    }

    public function beforeUpdate($event)
    {
        $model = $event->sender;
        $tableName = $model->tableName();

        foreach ($this->attributes as $attribute) {
            if ($model->isAttributeChanged($attribute)) {
                $this->updateDataAttributes[$tableName][$model->id][$attribute] = $model->getOldAttribute($attribute);
            }
        }
    }

    public function afterInsert($event)
    {
        $model = $event->sender;
        $tableName = $model->tableName();

        foreach ($this->attributes as $attribute) {
            $data['lang_id'] = $this->defaultLang;
            $data['object_id'] = $model->id;
            $data['table'] = $tableName;
            $data['column'] = $attribute;
            $data['value'] = $model->getAttribute($attribute);
            $this->insertTranslate($data);
        }

        $hasTranslateStatus = $this->hasTranslateStatus($tableName);
        if (!$hasTranslateStatus) {
            $modelTranslationsStatus = new TranslationsStatus([
                'status' => TranslationsStatus::STATUS_NEED_TRANSLATE,
                'table' => $tableName,
            ]);
            $modelTranslationsStatus->save();
        }
    }

    /**
     * @param $data array Масив где нужно заменить значение атрибутов
     * @param $objClass object Объект где ищем переводы
     * @param $foreignAttribute string Колонка по которой можно найти связанное значение
     * @param $attributes array Атрибуты которые нужно перевести
     * @return array|bool
     */
    public static function translateArray(array $data, object $objClass, string $foreignAttribute, array $attributes = [], $log = false)
    {
        $attributes = !empty($attributes) ? $attributes : Yii::$app->params['translateTables'][$objClass::tableName()];
        if (empty($attributes)) {
            return false;
        }

        $ids = ArrayHelper::getColumn($data, $foreignAttribute, $foreignAttribute);
        $models = $objClass::find()
            ->select(array_merge(['id'], $attributes))
            ->where(['id' => $ids])
            ->indexBy('id')
            ->all();

        foreach ($data as &$item) {
            if (isset($models[$item[$foreignAttribute]])) {
                foreach ($attributes as $attribute) {
                    $item[$attribute] = $models[$item[$foreignAttribute]][$attribute];
                }
            }
        }

        return $data;
    }

    private function insertTranslate(array $data)
    {
        try {
            $translation = new Translations();
            $translation->lang_id = $data['lang_id'];
            $translation->object_id = $data['object_id'];
            $translation->table = $data['table'];
            $translation->column = $data['column'];
            $translation->value = $data['value'];
            $translation->save();
        } catch (\yii\db\Exception $e) {
            Yii::error("Ошибка при вставке перевода в базу данных: " . $e->getMessage());
        }
    }

    private function hasTranslateStatus(string $tableName): bool
    {
        return TranslationsStatus::find()->where([
            'status' => TranslationsStatus::STATUS_NEED_TRANSLATE,
            'table' => $tableName,
        ])->exists();
    }

    /**
     * @return void
     */
    private function initLanguage()
    {
        $session = Yii::$app->session;

        $this->languages = $session->get('languages');

        if (!$this->languages) {
            $this->languages = Language::find()->asArray()->indexBy('code')->all();
            $session->set('languages', $this->languages);

            $this->langCode = !empty($this->languages[$session->get('lang')]['code'])
                ? $this->languages[$session->get('lang')]['code']
                : $this->langCode;

            $session->set('lang', $this->langCode);
            Yii::$app->language = $this->langCode . '-' . strtoupper($this->langCode);
        }

        $this->currentLangId = $this->languages[$session->get('lang')] ?? $this->defaultLang;
    }
}