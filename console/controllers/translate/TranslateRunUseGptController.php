<?php

namespace console\controllers\translate;

use Throwable;
use Yii;
use common\models\translate\Translations;
use backend\models\translation\TranslationsStatus;
use common\models\modules\ModuleSettings;
use yii\console\Controller;
use yii\db\Exception;

/**
 * Запуск скрипта всех переводов - php yii translate/translate-run-use-gpt/run
 * Запуск скрипта в кроне - php yii translate/translate-run-use-gpt/run-in-cron
 */
class TranslateRunUseGptController extends Controller
{
    private $prompt;
    private $link;
    private $openAiApiKey;
    private $model;
    private $role;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);

        $keysForModuleTranslations = ['gpt'];
        $valuesForModuleTranslations = ModuleSettings::getValuesByKeys(2, $keysForModuleTranslations);

        //$this->openAiApiKey = getenv('TRANSLATE_OPENAI_API_KEY');
        $this->openAiApiKey = $valuesForModuleTranslations['gpt'];
        $this->model = getenv('TRANSLATE_OPENAI_MODEL') ?? 'gpt-3.5-turbo-0125';
        $this->role = getenv('TRANSLATE_OPENAI_ROLE') ?? 'system';
        $this->link = getenv('TRANSLATE_OPENAI_LINK') ?? 'https://api.openai.com/v1/chat/completions';

        if (!$this->openAiApiKey) {
            die('API ключ OpenAI не найден.');
        }
    }

    /**
     * Запустить сохранение переводов
     *
     * @return void
     * @throws Exception
     * @throws Throwable
     */
    public function actionRun()
    {
        $rows = Yii::$app->db->createCommand("SELECT * FROM `translations` WHERE `lang_id` = 1")->queryAll();
        $languages = Yii::$app->db->createCommand("SELECT * FROM `language` WHERE `code` != 'ru'")->queryAll();

        $modelTranslationsStatus = new TranslationsStatus(['status' => TranslationsStatus::STATUS_TRANSLATING]);
        $modelTranslationsStatus->save();

        foreach ($languages as $language) {
            foreach ($rows as $row) {
                // Проверяем наличие записи
                if (!$this->translationExists([
                    'langId' => $language['id'],
                    'objectId' => $row['object_id'],
                    'table' => $row['table'],
                    'column' => $row['column']
                ])) {
                    echo 'Идет перевод на ' . $language['title'] . ",    object_id: " . $row['object_id'] . ",  table: " . $row['table'] . ",  column: " . $row['column'] . "\n";

                    $this->setPrompt(sprintf(getenv('TRANSLATE_OPENAI_PROMPT'), $language['title']));

                    $response = $this->translate($row['value']);

                    if ($response === null) {
                        echo "Ошибка при выполнении перевода.\n";
                    }

                    // Создаем новую запись в таблице translations
                    $this->createTranslation([
                        'langId' => $language['id'],
                        'objectId' => $row['object_id'],
                        'table' => $row['table'],
                        'column' => $row['column'],
                        'value' => trim($response)
                    ]);
                }
            }
        }

        $modelTranslationsStatus->delete();
    }

    /**
     * Запустить сохранение переводов в кроне
     *
     * @return void
     * @throws Exception
     * @throws Throwable
     */
    public function actionRunInCron()
    {
        /* @var $modelTranslationsStatus TranslationsStatus */
        $modelTranslationsStatus = TranslationsStatus::find()
            ->where(['status' => TranslationsStatus::STATUS_NEED_TRANSLATE])->one();

        if ($modelTranslationsStatus) {
            $modelTranslationsStatus->delete();
            $this->actionRun();
        }
    }

    /**
     * Проверяет наличие перевода для указанного объекта, таблицы и столбца
     *
     * @param array $params Параметры для проверки наличия перевода
     *                      Включает в себя: objectId, table, column
     * @return bool
     */
    private function translationExists(array $params): bool
    {
        return Translations::find()
            ->where([
                'lang_id' => $params['langId'],
                'object_id' => $params['objectId'],
                'table' => $params['table'],
                'column' => $params['column'],
            ])
            ->exists();
    }

    /**
     * Создает новую запись перевода
     *
     * @param array $data Массив данных для создания записи перевода
     *                    Включает в себя: objectId, table, column, value
     */
    private function createTranslation(array $data)
    {
        try {
            $translation = new Translations();
            $translation->lang_id = $data['langId'];
            $translation->object_id = $data['objectId'];
            $translation->table = $data['table'];
            $translation->column = $data['column'];
            $translation->value = $data['value'];
            $translation->save();
        } catch (\yii\db\Exception $e) {
            Yii::error("Ошибка при вставке перевода в базу данных: " . $e->getMessage());
        }
    }

    private function setPrompt(string $prompt){
        $this->prompt = $prompt;
    }

    /**
     * Получить перевод по API GPT
     *
     * @param string $message
     * @return mixed
     */
    private function translate(string $message)
    {
        $prompt = $this->prompt;
        $prompt .= $message;

        $data = array(
            "model" => $this->model,
            "messages" => array(
                array(
                    "role" => $this->role,
                    "content" => $prompt
                )
            ),

        );

        $data_string = json_encode($data);

        $ch = curl_init($this->link);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->openAiApiKey,
                'Content-Length: ' . strlen($data_string))
        );

        $result = curl_exec($ch);
        curl_close($ch);

        $resultJson = json_decode($result, true);
        return $resultJson['choices'][0]['message']['content'];
    }
}