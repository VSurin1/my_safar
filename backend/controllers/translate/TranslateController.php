<?php

namespace backend\controllers\translate;

use backend\models\translation\TranslationsStatus;
use common\models\translate\Translations;
use Yii;
use yii\web\Response;
use yii\web\Controller;

class TranslateController extends Controller
{
    public function actionIndex()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        /* @var $modelTranslationsStatus TranslationsStatus */
        $modelTranslationsStatus = TranslationsStatus::find()->where([
            'status' => TranslationsStatus::STATUS_TRANSLATING,
        ])->one();

        $translations = Translations::find()
            ->alias('t')
            ->joinWith('lang l')
            ->select('t.id, t.column, t.created_at, l.title')
            ->where(['>=', 'created_at', $modelTranslationsStatus->created_at])
            ->orderBy(['id' => SORT_DESC])
            ->asArray()
            ->all();

        $messages = '';
        foreach ($translations as $translation) {
            $column = $translation['column'];

            switch ($translation['column']) {
                case "title":
                    $column = 'Заголовок';
                    break;
                case "desc":
                    $column = 'Описание';
                    break;
                case "condition":
                    $column = 'Условие';
                    break;
            }

            $messages .= $this->renderAjax('/translate/message', [
                'message' => $column,
                'language' => $translation['title']
            ]);
        }

        if (empty($translations)) {
            $messages = $this->renderAjax('/translate/finish-message', [
                'message' => $column,
                'language' => $translation['title']
            ]);
        }

        return [
            'action' => empty($translations) ? 'hidden' : 'show',
            'messages' => $messages,
        ];
    }
}