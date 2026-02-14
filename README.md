Мультиязычность
---------------

1. В файл конфигурации `common/config/translate.php` добавьте таблицы и столбцы, 
   которые требуется перевести для реализации мультиязычности. 
   Для этого используйте ключ `'translateTables'` 
   и укажите соответствующие таблицы и столбцы.


2. Для осуществления перевода также необходимо добавить поведение к модели. 
   В методе `behaviors()` укажите поведение для перевода. 
   Обратите внимание, что имя таблицы в методе `tableName()` необходимо указывать 
   без префикса "{{%}}".
   
   ### Пример:      
   ```
    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

3. Для автоматического перевода всего содержимого сайта запустите скрипт, 
   добавив его выполнение в крон, чтобы он выполнялся каждую минуту:
   ```bash
   php yii translate/translate-run-use-gpt/run-in-cron
   
4. Для ручного запуска скрипта перевода всего сайта используйте следующую команду:
   ```bash
   php yii translate/translate-run-use-gpt/run
   
5. В файле .env находится настройка для OPENAI_API. 
   Ключ можно получить по ссылке https://platform.openai.com/api-keys
```
   - TRANSLATE_OPENAI_API_KEY=Ключ OPENAI
   - TRANSLATE_OPENAI_MODEL=gpt-3.5-turbo-0125 // Модель AI
   - TRANSLATE_OPENAI_ROLE=system // Тип пользователя 
   - TRANSLATE_OPENAI_LINK = 'https://api.openai.com/v1/chat/completions' // Ссылка на API
   - TRANSLATE_OPENAI_PROMPT = 'Инструкция для AI. Пример Переведи на: %s     ' // Prompt