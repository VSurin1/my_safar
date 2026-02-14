<?php

namespace common\helpers\FileHelper;

class ImageValidator
{
    public static function isImageByExtension($fileName): bool
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        return in_array($extension, $allowedExtensions);
    }

}