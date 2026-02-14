<?php
   /**
    * @var $this View
    * @var $model Page
    */
   
   use common\models\Page;
   use frontend\assets\ForAgenciesAsset;
   use yii\bootstrap4\Html;
   use yii\web\View;
   
   $this->title = $model->title;
   
   ?>
<link rel="stylesheet" href="/nfile/css/dop/layout.css" media="all">
<link rel="stylesheet" href="/nfile/css/dop/home.css">
<section class="rf-logomaker-hero rf-logomaker-heros">
   <div class="rf-container text-center">
      <h1 class="rf-heading rf-35 secondaryExtraDark">Агентствам</h1>
      <h2 class="rf-descr blueGray">
         Одно из крупнейших турагентств «КУПИТУР» всегда рада сотрудничеству с разными агентствами
         <p class="text_bold">Все дело в преимуществах, с которыми не поспоришь.</p>
      </h2>
      <button class="scroll-btn" id="scrollButton" aria-hidden="true"></button>
   </div>
</section>
<section class="rf-logo-guidelines">
   <img class="guidline-img top-left" src="/nfile/img/background-mockup.svg"
      alt="guidlines background"><img class="guidline-img top-right" src="/nfile/img/background-mockup.svg"
      alt="guidlines background">
   <div class="rf-container">
      <h2 class="rf-heading rf-40 secondaryExtraDark text-center">Почему Агенства любят КУПИТУР?</h2>
      <div class="rf-content-wrap">
         <div class="content-wrap">
            <figure class="rf-options-img-wrap"><img src="/nfile/img/logo.png" alt="guidlines image">
            </figure>
            <div class="rf-content-text">
               <p class="rf-descr rf-14 secondarySemiDark">У нас Вы найдете интересные туристические предложения, разнообразие которых удовлетворит любой вкус и возможности. Мы с радостью удовлетворительным все Ваши желания и подберем для Вас тур, который будет полностью соответствовать Вашим критериям.</p> 
            </div>
         </div>
      </div>
      <div class="rf-content-wrap">
         <div class="content-wrap row-reverse">
            <figure class="rf-options-img-wrap"><img src="/nfile/img/mockup-image2_1.png"
               alt="guidlines image"></figure>
            <div class="rf-content-text">
               <p class="rf-descr rf-14 secondarySemiDark">Путешествия дешевле на 30%-50%. При выполнении условий партнерской программы- бесплатно. </p> 
            </div>
         </div>
      </div>
      <div class="rf-content-wrap">
         <div class="content-wrap">
            <figure class="rf-options-img-wrap"><img src="/nfile/img/mockup-image3_1.png"
               alt="guidlines image"></figure>
            <div class="rf-content-text">
               <p class="rf-descr rf-14 secondarySemiDark">Самый популярный туристический сайт. Мы собираем актуальные цены десятков туроператоров в одних результатах поиска, в реальном времени сравнивая цены и показывая вам самые дешевые. Сотни турфирм в крупных городах готовы продать вам любой из этих туров — настоящий рай для покупателя!</p> 
            </div>
         </div>
      </div>
      <div class="btn-wrap">
         <div class="btn-animatable">
            <div class="btn-layer-medium orange"><a class="rf-btn rf-50 orange text-center ru"
               href="/#ordert">Начать поиск</a></div>
         </div>
      </div>
   </div>
   <img class="guidline-img bottom-left" src="/nfile/img/background-mockup.svg"
      alt="guidlines background"><img class="guidline-img bottom-right" src="/nfile/img/background-mockup.svg"
      alt="guidlines background">
</section>
<section class="why-rf-logomaker">
   <div class="rf-container">
      <h2 class="rf-heading rf-40 white text-center">Преимущества</h2>
      <ul class="rf-presentation-boxes">
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/acorn.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold">Профессионалы</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium">Специалисты высокого уровня</p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/safety.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold">Без риска</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium">Все риски мы берем на себя</p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/pen.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold">Простой и интуитивный</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium">Нашим сервисом удобно пользоваться всем</p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/clock.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold">Экономия времени</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium">Быстрый и комфортный поиск - это наш принцип</p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/star.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold">Высокого качества</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium">Все туры проверены и высокого качества</p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/crown.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold">Быстрая скорость</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium">Нет никаких отвлекающих мелочей при заказе</p>
         </li>
      </ul>
   </div>
</section>
<section class="rf-logomaker-steps blue">
   <div class="rf-container text-center">
      <p class="rf-descr rf-20 white rf-medium">Больше, чем</p>
      <h2 class="rf-heading rf-60 white">1.000</h2>
      <p class="rf-descr rf-20 white rf-medium">Агенств нам доверяют</p>
      <p class="rf-descr rf-14 white rf-medium description">Как начать сотрудничество?</p>
      <ul class="rf-logomaker-step-boxes">
         <li class="rf-logomaker-step-box">
            <div class="rf-logomaker-step-dot white" aria-hidden="true"></div>
            <p class="rf-descr rf-14 white rf-medium">Напишите менеджеру</p>
         </li>
         <li class="rf-logomaker-step-box white-line">
            <div class="rf-logomaker-step-dot white" aria-hidden="true">
               <div class="rf-logomaker-step-line white"></div>
            </div>
            <p class="rf-descr rf-14 white rf-medium">Получите предложение</p>
         </li>
         <li class="rf-logomaker-step-box">
            <div class="rf-logomaker-step-dot white" aria-hidden="true"></div>
            <p class="rf-descr rf-14 white rf-medium">Начнем сотрудничество</p>
         </li>
      </ul>
   </div>
</section>