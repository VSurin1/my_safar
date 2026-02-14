<?php
   use common\models\Page;
   use frontend\widgets\ContactForm;
   use yii\web\View;
   
   /**
    * @var $this View
    * @var $model Page
    */
   
   $this->title = 'Наши контакты'
   ?>

<div class="mob-menu">
    <div class="mob-menu__bg">
    </div>
    <div class="container mob-menu__container">
        <div class="mob-menu__top"></div>
        <div class="mob-menu__content"></div>
    </div>
</div>
<link rel="stylesheet" href="/nfile/css/dop/layout.css" media="all">
<link rel="stylesheet" href="/nfile/css/dop/home.css">
<section class="rf-logomaker-hero rf-logomaker-heross">
   <div class="rf-container text-center">
      <h1 class="rf-heading rf-35 secondaryExtraDark">Контакты</h1>
      <h2 class="rf-descr blueGray">
          Варианты коммуникации с нами.
         <p class="text_bold">
            С нами легко связатся!
         </p>
      </h2>
      <button class="scroll-btn" id="scrollButton" aria-hidden="true"></button>
   </div>
</section>
<section class="why-rf-logomaker why-rf-logomakers contacts">
   <div class="rf-container">
      <ul class="rf-presentation-boxes">
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/star.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold title">Номер телефона:</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium"><a href="tel:+996312901424">+ (996) 312 901424</a></p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/star.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold title">E-mail:</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium"><a href="mailito:info@ourtest.wts.online">info@ourtest.wts.online</a></p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/star.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold title">Представительство в Кыргызстане: <br>Бишкек ул. Ахунбаева 195</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium"><a href="tel:+996312901424">+ (996) 312 901424</a><a href="tel:+996509061122">+ (996) 509061122</a></p>
         </li>
         <li class="rf-presentation-box">
            <div class="rf-presentation-box__logo-wrap" aria-hidden="true"><img
               class="rf-presentation-box__logo" src="/nfile/img/star.svg" alt=""></div>
            <h4 class="rf-descr rf-20 secondaryExtraDark rf-bold title">Представительство в Кыргызстане: <br> г. Ош ул. Масалиева 28/20</h4>
            <p class="rf-descr rf-14 secondarySemiDark rf-medium"><a href="tel:+996322245858">+ (996) 3222 45858</a><a href="tel:+996554045858">+ (996) 554045858</a></p>
         </li>
      </ul>
      <div class="rf-presentation__map">
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2925.374243183998!2d74.57797291547166!3d42.843830379157374!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x389ec9c4bfa26c65%3A0x93044c369bbe36f8!2zMTk1INGD0LsuINCQ0YXRg9C90LHQsNC10LLQsCwg0JHQuNGI0LrQtdC6LCDQmtC40YDQs9C40LfQuNGP!5e0!3m2!1sru!2sua!4v1617013294628!5m2!1sru!2sua" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>
   </div>
</section>
<!-- <section class="contacts-wrapper inner-page-wrapper">
   <div class="container">
       <div class="contacts-topline">
           <div class="row">
               <div class="col-lg-4 p-lg-0 col-12">
   
                   <h3 class="contacts-info__title">
                       Контактная информация
                   </h3>
                   <div class="contacts-info__content">
                       <?= $model->content ?>
                   </div>
   
               </div>
               <div class="col-lg-8 col-12"><?= ContactForm::widget() ?></div>
           </div>
       </div>
   </div>
   <div class="contacts-map" style="background-image: url('/img/map-bg.jpg');"></div>
   </section> -->