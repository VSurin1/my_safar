<?php

namespace partners\frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class MainAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plugins/Drag-And-Drop/dist/imageuploadify.min.css',
        'plugins/simplebar/css/simplebar.css',
        'plugins/perfect-scrollbar/css/perfect-scrollbar.css',
        'plugins/metismenu/css/metisMenu.min.css',
        'plugins/datatable/css/dataTables.bootstrap5.min.css',
        'plugins/select2/css/select2.min.css',
        'plugins/select2/css/select2-bootstrap4.css',
        'plugins/datetimepicker/css/classic.css',
        'datetimepicker/css/classic.time.css',
        'plugins/datetimepicker/css/classic.date.css',
        'plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.min.css',
        'https://fonts.googleapis.com/icon?family=Material+Icons',
        'plugins/fancy-file-uploader/fancy_fileupload.css',
        'plugins/smart-wizard/css/smart_wizard_all.min.css',
        'css/pace.min.css',
        'css/bootstrap.min.css',
        'css/app.css',
        'css/icons.css',
        'css/dark-theme.css',
        'css/semi-dark.css',
        'css/header-colors.css',
    ];
    public $js = [
        'js/bootstrap.bundle.min.js',
        'plugins/simplebar/js/simplebar.min.js',
        'plugins/metismenu/js/metisMenu.min.js',
        'plugins/perfect-scrollbar/js/perfect-scrollbar.js',
        'plugins/Drag-And-Drop/dist/imageuploadify.min.js',
        'plugins/smart-wizard/js/jquery.smartWizard.min.js',
        'plugins/apexcharts-bundle/js/apexcharts.min.js',
        'plugins/datetimepicker/js/legacy.js',
        'plugins/datetimepicker/js/picker.js',
        'plugins/datetimepicker/js/picker.time.js',
        'plugins/datetimepicker/js/picker.date.js',
        'plugins/bootstrap-material-datetimepicker/js/moment.min.js',
        'plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.min.js',
        'plugins/fancy-file-uploader/jquery.fancy-fileupload.js',
        'https://cdn.tiny.cloud/1/mva1c7cd0t1ddz9c67g1q39950hjcu497zaeivrvfiz24g4d/tinymce/6/tinymce.min.js',
        'plugins/datatable/js/jquery.dataTables.min.js',
        'plugins/datatable/js/dataTables.bootstrap5.min.js',
        'plugins/select2/js/select2.min.js',
        'ja/transaction-history.js',
        '/js/index.js',
        '/js/app.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
