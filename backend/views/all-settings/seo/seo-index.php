<?php

use common\models\News;
use common\models\Page;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\widgets\Pjax;

/* @var $this yii\web\View */

$this->title = 'SEO для сайта';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-seo-index">

    <h3><?= Html::encode($this->title) ?></h3>

    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link load-edit-seo-page-form-btn" aria-current="page" href="javascript:void(0);" data-type="home">Мета теги для главной страницы</a>
        </li>
        <li class="nav-item">
            <a class="nav-link load-edit-seo-page-form-btn" href="javascript:void(0);" data-type="about-us">Мета теги для страницы о нас</a>
        </li>
        <li class="nav-item">
            <a class="nav-link load-edit-seo-page-form-btn" href="javascript:void(0);" data-type="installment">Мета теги для страницы рассрочки</a>
        </li>
        <li class="nav-item">
            <a class="nav-link load-edit-seo-page-form-btn" href="javascript:void(0);" data-type="agent">Мета теги для страницы агентам</a>
        </li>
        <li class="nav-item">
            <a class="nav-link load-edit-seo-page-form-btn" href="javascript:void(0);" data-type="head">SEO контент в теге head</a>
        </li>
        <li class="nav-item">
            <a class="nav-link load-edit-seo-page-form-btn" href="javascript:void(0);" data-type="body">SEO контент в теге body</a>
        </li>
        <li class="nav-item">
            <a class="nav-link load-favicon-page-form-btn" href="javascript:void(0);">Favicon</a>
        </li>
    </ul>

    <div id="seo-form-container" class="mt-3"></div>
</div>

<style>
    .page-seo-index .nav-tabs {
        display: flex;
        flex-wrap: wrap;
    }
    #seo-form-container {
        margin-top: 10px;
    }
    .nav-tabs > li > .load-edit-seo-page-form-btn,
    .nav-tabs > li > .load-favicon-page-form-btn {
        padding: 3px 0px;
        border: 0px;
        margin-right: 20px;
        margin-bottom: 10px;
    }
    .nav-item .load-edit-seo-page-form-btn.active,
    .nav-item .load-favicon-page-form-btn.active {
        border-bottom: 2px solid #007bff !important;
    }
    .nav-item .load-edit-seo-page-form-btn.active,
    .nav-item .load-edit-seo-page-form-btn.active:hover,
    .nav-item .load-edit-seo-page-form-btn.active:focus,
    .nav-item .load-favicon-page-form-btn.active,
    .nav-item .load-favicon-page-form-btn.active:hover,
    .nav-item .load-favicon-page-form-btn.active:focus {
        color: #555555;
        cursor: default;
        background-color: #fff;
    }
</style>