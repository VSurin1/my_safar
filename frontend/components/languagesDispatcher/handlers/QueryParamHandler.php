<?php

namespace frontend\components\languagesDispatcher\handlers;

use Yii;

/**
 * @inheritDoc
 */
class QueryParamHandler extends \cetver\LanguagesDispatcher\handlers\QueryParamHandler
{
    /**
     * @inheritdoc
     */
    public function getLanguages()
    {
        $lang = $this->request->getQueryParam($this->queryParam);
        $langFromCookie = Yii::$app->request->getCookies()->getValue('language');
        return [
            ($lang ? $lang : ($langFromCookie ? Yii::$app->params['defaultLanguage'] : Yii::$app->geo->countryLanguageCode)),
        ];
    }
}