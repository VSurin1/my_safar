<?php

namespace common\helpers;

class DirectoryHelper {
    public static function copy($from, $to, $rewrite = true) {
        if (is_dir($from)) {
            @mkdir($to);
            $d = dir($from);
            while (false !== ($entry = $d->read())) {
                if ($entry == "." || $entry == "..") continue;
                self::copy("$from/$entry", "$to/$entry", $rewrite);
            }
            $d->close();
        } else {
            if (!file_exists($to) || $rewrite)
                copy($from, $to);
        }
    }
}