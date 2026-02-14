<?php

namespace console\controllers\translate;

use common\models\translate\Translations;
use Yii;
use yii\console\Controller;
use yii\db\Exception;

/**
 * Проходит по все базе и соберает данные для перевода
 *
 * Запуск скрипта - php yii translate/translate-init/run
 */
class TranslateInitController extends Controller
{
    const LANG = 1;

    /**
     * Метод для выполнения перевода данных из указанных таблиц и столбцов
     *
     * @throws Exception
     */
    public function actionRun()
    {
        $tables = Yii::$app->params['translateTables'];

        foreach ($tables as $table => $columns) {
            foreach ($columns as $column) {
                $this->translateTableColumn([
                    'table' => $table,
                    'column' => $column
                ]);
            }
        }
    }

    /**
     * Переводит данные из указанного столбца таблицы, если запись не существует
     *
     * @param array $params Параметры для перевода
     *                      Включает в себя: table, column
     * @throws Exception
     */
    private function translateTableColumn(array $params)
    {
        $rows = Yii::$app->db->createCommand("SELECT id, `{$params['column']}` FROM `{$params['table']}`")->queryAll();

        foreach ($rows as $row) {
            // Проверяем наличие записи
            if (!$this->translationExists([
                'objectId' => $row['id'],
                'table' => $params['table'],
                'column' => $params['column']
            ])) {
                // Создаем новую запись в таблице translations
                $this->createTranslation([
                    'objectId' => $row['id'],
                    'table' => $params['table'],
                    'column' => $params['column'],
                    'value' => $row[$params['column']]
                ]);
            }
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
                'lang_id' => self::LANG,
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
            $translation->lang_id = self::LANG;
            $translation->object_id = $data['objectId'];
            $translation->table = $data['table'];
            $translation->column = $data['column'];
            $translation->value = $data['value'];
            $isSave = $translation->save();

            echo 'Синхронизация перевода:  object_id: ' . $data['objectId'] . ", table: " . $data['table']
                . ", column: " . $data['column'] . ", lang: " . self::LANG . ", isSave: " . var_dump($isSave) . "\n";
        } catch (\yii\db\Exception $e) {
            Yii::error("Ошибка при вставке перевода в базу данных: " . $e->getMessage());
        }
    }
}
