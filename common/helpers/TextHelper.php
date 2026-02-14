<?php

namespace common\helpers;

use yii\helpers\Inflector;

class TextHelper
{
    public static function generateSlug($text): string
    {
        $text = self::transliterate($text);
        return Inflector::slug($text);
    }

    public static function transliterate($string)
    {
        $map = [
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo',
            'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm',
            'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
            'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch',
            'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ё' => 'Yo',
            'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I', 'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M',
            'Н' => 'N', 'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U',
            'Ф' => 'F', 'Х' => 'Kh', 'Ц' => 'Ts', 'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Shch',
            'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
        ];

        $string = mb_strtolower($string, 'UTF-8');
        $string = str_replace(array_keys($map), array_values($map), $string);

        return preg_replace('/[^a-zA-Z0-9\-]/', '-', $string);
    }

    public static function pluralization($count, $data)
    {
        $count = abs($count);
        $lastDigit = $count % 10;
        $secondLastDigit = ($count / 10) % 10;

        if ($lastDigit === 1 && $secondLastDigit !== 1) {
            return $data[0];  // Форма для одного
        } elseif ($lastDigit >= 2 && $lastDigit <= 4 && ($secondLastDigit !== 1 || $secondLastDigit === 0)) {
            return $data[1];  // Форма для 2-4
        } else {
            return $data[2];  // Форма для 5 і більше
        }
    }

    /**
     * Склонение
     * Пример: echo getWordForm(1, 'гость', 'гостя', 'гостей');
     *
     * @param $n
     * @param $one
     * @param $few
     * @param $many
     * @param bool $withCount
     * @return mixed|string
     */
    public static function formatWordByCount ($n, $one, $few, $many, bool $withCount = true) {
        $nOrigin = $n;
        $n = abs($n) % 100;
        $nX = $n % 10;

        if ($n > 10 && $n < 20)
            return $withCount ? "{$nOrigin} {$many}" : $many;
        if ($nX > 1 && $nX < 5)
            return $withCount ? "{$nOrigin} {$few}" : $few;
        if ($nX === 1)
            return $withCount ? "{$nOrigin} {$one}" : $one;

        return $withCount ? "{$nOrigin} {$many}" : $many;
    }
}