<?php
   /* @var $this \yii\web\View */
   
   /* @var $dataProvider \yii\data\ActiveDataProvider */
   
   use frontend\widgets\Loader;
   use sjaakp\loadmore\LoadMorePager;
   use yii\bootstrap4\Html;
   use yii\widgets\ListView;
   
   $this->title = 'Акции';
   ?>
<link rel="stylesheet" href="/nfile/css/dop/layout.css" media="all">
<link rel="stylesheet" href="/nfile/css/dop/home.css">
<main class="content">
   <section class="content__blog content__blog_m">
      <div class="content__blog__intro">
      <div class="content__blog__container">
         <div class="content__blog__intro__content text-center">
            <h3 class="rf-heading rf-40">Горящие туры по направлениям</h3>
            <p class="rf-descr rf-14 rf-medium blueGray blueGrays mmb"> Выгодные предложения — международный
               опыт и долгосрочное сотрудничество с партнерами позволяют предлагать вам специальные
               предложения из Алматы, Нур-Султана, Шымкента, Караганды и других городов Казахстана по
               привлекательным ценам.
            </p>
         </div>
      </div>
      <div class="content__blog__container">
         <div class="content__blog-cards-wrap">
            <ul class="content__blog-cards content__blog-cards--branding active sm-hidden">
               <li class="content__blog-card">
                  <a class="content__blog-card__link"
                     href="/#ordert">
                     <figure class="content__blog-card__pic-wrap" data-category="ЕГИПЕТ"><img
                        class="content__blog-card__pic lozad webp-lazy fade-img" alt="ШАРМ-ЭШ-ШЕЙХ"
                        src="/nfile/img/400_200_85_f98e6735086b68e19533cb2b4068b3d1.jpg"
                        data-loaded="true"></figure>
                     <div class="content__blog-card__info">
                        <h5 class="rf-descr rf-18 secondaryExtraDark">ШАРМ-ЭШ-ШЕЙХ</h5>
                        <p>Навстречу ласковому морю и сокровищам древней цивилизации!</p>
                     </div>
                  </a>
               </li>
               <li class="content__blog-card">
                  <a class="content__blog-card__link"
                     href="/#ordert">
                     <figure class="content__blog-card__pic-wrap" data-category="МАЛЬДИВЫ"><img
                        class="content__blog-card__pic lozad webp-lazy fade-img" alt="МАЛЬДИВЫ"
                        src="/nfile/img/400_200_85_1d5bddaa44bd164bcf4a53f0b46aa39b.jpg"
                        data-loaded="true"></figure>
                     <div class="content__blog-card__info">
                        <h5 class="rf-descr rf-18 secondaryExtraDark">МАЛЬДИВЫ</h5>
                        <p>Увидеть изумительные коралловые рифы лазурных вод, и влюбиться!</p>
                     </div>
                  </a>
               </li>
               <li class="content__blog-card">
                  <a class="content__blog-card__link"
                     href="/#ordert">
                     <figure class="content__blog-card__pic-wrap" data-category="ОАЭ"><img
                        class="content__blog-card__pic lozad webp-lazy fade-img"
                        alt="УММ-ЭЛЬ-КАЙВАЙН"
                        src="/nfile/img/400_200_85_cd222915f7d1919aa3458483668bf037.jpg"
                        data-loaded="true"></figure>
                     <div class="content__blog-card__info">
                        <h5 class="rf-descr rf-18 secondaryExtraDark">УММ-ЭЛЬ-КАЙВАЙН</h5>
                        <p> Насладитесь шумом волн и спокойствием арабских вечеров вдали от суеты</p>
                     </div>
                  </a>
               </li>
            </ul>
         </div>
         <a class="rf-btn blue rf-40 sm-hidden" href="/#ordert">Выбрать тур по акции</a><a
            class="rf-btn blue rf-40 lg-hidden" aria-hidden="true" tabindex="-1"
            href="/#ordert">Выбрать тур
         по акции</a>
      </div>
   </section>
</main>
<style>
   .content__blog-cards.sm-hidden{
      display: flex;
   }
   @media only screen and (max-width:1200px) {
   .content__blog-cards.sm-hidden {
    display: flex;
    flex-direction: column;
}
}

</style>
<!-- <section class="stocks-wrapper inner-page-wrapper">
   <div class="">
       <div class="container">
           <div class="row">
               <div class="stocks-top-banner">
                   <div class="stocks-top-banner__inner" style="background-image: url('/img/stocks-banner-img.jpg');">
   
                   </div>
               </div>
               <div class="position-relative">
                   <?= Loader::widget(['id' => 'hotel-list-view-loader']); ?>
                   <?= ListView::widget([
      'dataProvider' => $dataProvider,
      'itemView' => '_item',
      'pager' => [
          'id' => 'hotel-load-more',
          'class' => LoadMorePager::class,
          'label' => 'Ещё' . Html::tag('br') . Html::img('/img/items-pages-icons/icon-2.png'),
          'indicator' => '#hotel-list-view-loader',
          'options' => [
              'class' => 'results-wrapper__show-more',
          ]
      ],
      'sorter' => [
          'linkOptions' => [
              'class' => 'nav-link',
          ],
          'options' => [
              'itemOptions' => [
                  'class' => 'nav-item',
              ],
              'class' => 'nav'
          ],
      ],
      'layout' => "<div class='stocks-list'>{items}</div>\n{pager}",
      'summary' => '<div class="summary results-wrapper__count results-wrapper__count-number mb-1">Показано {begin, number}-<span class="summary-end">{end, number}</span>.</div>',
      ]); ?>
               </div>
           </div>
       </div>
   </div>
   </section> -->