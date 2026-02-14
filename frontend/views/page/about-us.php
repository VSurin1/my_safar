<?php
   use common\models\Page;
   use yii\web\View;
   
   /**
    * @var $this View
    * @var $model Page
    */
   
   $this->title = 'О компании'
   ?>
<link rel="stylesheet" href="/nfile/css/dop/layout.css" media="all">
<link rel="stylesheet" href="/nfile/css/dop/home.css">
<section class="rf-logomaker-hero">
		<div class="ellipse-box left" aria-hidden="true">
			<div class="ellipse_path-wrap lg"><img class="ellipse_path lg" src="/nfile/img/circle_1.png" alt="">
			</div>
			<div class="ellipse_path-wrap md"><img class="ellipse_path md" src="/nfile/img/circle_2.png" alt="">
			</div>
			<div class="ellipse_path-wrap sm"><img class="ellipse_path sm" src="/nfile/img/circle_3.png" alt="">
			</div>
		</div>
		<div class="rf-container text-center">
			<h1 class="rf-heading rf-35 secondaryExtraDark">О нас</h1>
			<h2 class="rf-descr blueGray">
				Одно из крупнейших турагентств «КУПИТУР» с блестящим опытом в сфере туризма ежегодно отправляет на отдых
				сотни туристов, которые при планировании своих последующих отпусков обращаются к нам вновь, не забывая
				при этом рекомендовать друзьям и близким.
				<p class="text_bold">Все дело в преимуществах, с которыми не поспоришь.</p>

			</h2> <button class="scroll-btn" id="scrollButton" aria-hidden="true"></button>
		</div>
		<div class="ellipse-box right" aria-hidden="true">
			<div class="ellipse_path-wrap lg"><img class="ellipse_path lg" src="/nfile/img/circle_4.png" alt="">
			</div>
			<div class="ellipse_path-wrap md"><img class="ellipse_path md" src="/nfile/img/circle_5.png" alt="">
			</div>
			<div class="ellipse_path-wrap sm"><img class="ellipse_path sm" src="/nfile/img/circle_6.png" alt="">
			</div>
		</div>
	</section>
	<section class="rf-logo-options" id="logo-options">
		<div class="rf-container">
			<div class="rf-pencil-wrap"><img class="rf-pencil" src="/nfile/img/rf-pencil.svg" alt="pencil"></div>
			<h2 class="rf-heading rf-40 bluewood text-center title">Почему нам доверяют?</h2>
			<div class="rf-options-wrap row">
				<div class="rf-options-img-wrap">
					<div class="rf-animation-scale icon first-block">
						<div class="rf-icon1 icon" aria-hidden="true"><img class="lozad options-img fade-img" alt=""
								src="https://kupitur24.ru/nfile/img/logo.png" data-loaded="true">
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" alt=""
									src="/nfile/img/a-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon2 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" alt=""
									src="/nfile/img/card A-min.png" data-loaded="true"></div>
							<div class="img-shadow" aria-hidden="true"><img class="lozad rf-shadow fade-img" alt=""
									src="/nfile/img/drop-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon3 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" alt=""
									src="/nfile/img/400_200_85_1d5bddaa44bd164bcf4a53f0b46aa39b.jpg"
									data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/holios-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon4 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" alt=""
									src="/nfile/img/400_200_85_f98e6735086b68e19533cb2b4068b3d1.jpg"
									data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/cinema-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon5 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" alt=""
									src="/nfile/img/400_200_85_5bb8babf3c32df24f8ddac383ed6e40e.jpg"
									data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/reisen-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon6 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/icon1.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon7 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/icon2.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon8 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/icon 3-min.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div><img class="lozad options-img fade-img" 
							alt="option-image" src="/nfile/img/background.png" data-loaded="true">
					</div>
					<div class="rf-background-circle yellow first"></div>
				</div>
				<div class="content-wrap">
					<div class="rf-options-content">
						<h3 class="rf-heading rf-40 bluewood">Мы работаем по разным направлениям</h3>
						<p class="rf-descr rf-14 blueGray content-descr purple-line"> Продажа туров на основе чартерных
							рейсов (Турция, Таиланд, ОАЭ, о. Хайнань (Китай), Египет, Малайзия);.</p>
						<p class="rf-descr rf-14 blueGray content-descr purple-line"> Подбор индивидуальных туров (о.
							Бали, о. Маврикий, Мальдивы, Малайзия, Индия, Шри-Ланка, Сейшелы, Израиль, Куба, Доминикана,
							Чехия, Хорватия, Черногория, Болгария, Италия, Испания, Франция, Греция, Италия и др.);</p>
						<p class="rf-descr rf-14 blueGray content-descr purple-line"> Продажа авиа и железнодорожных
							билетов в любом направлении по доступной цене;
						</p>
					</div>
					<div class="btn-animatable blue">
						<div class="btn-layer-medium blue"><a class="rf-btn blue rf-50" href="#">Начать поиск</a></div>
					</div>
				</div>
			</div>
			<div class="rf-options-wrap row-reverse">
				<div class="rf-options-img-wrap">
					<div class="rf-animation-scale icon second-block">
						<div class="rf-icon1 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/arcey.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/arceys-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon2 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/solutions.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/solutions-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon3 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/winpo.png" data-loaded="true"></div>
							<div class="img-shadow winpo-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/winpo-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon4 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/icon4.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon5 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" 
									alt="" src="/nfile/img/icon5.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div><img class="lozad options-img fade-img" alt="logo-image" src="https://kupitur24.ru/nfile/img/back-2.png"
							data-loaded="true">
					</div>
					<div class="rf-background-circle blue"></div>
				</div>
				<div class="content-wrap">
					<div class="rf-background-circle"></div>
					<div class="rf-options-content">
						<h3 class="rf-heading rf-40 bluewood">Нам доверяют серьезные бренды</h3>
						<p class="rf-descr rf-14 blueGray content-descr blue-line"> Корпоративный туризм (проведение
							выездных мероприятий), включающий ивент-консалтинг, групповые перелеты, размещение в отелях,
							транспортное обслуживание в ходе мероприятий;
						</p>
					</div>
					<div class="btn-animatable purple">
						<div class="btn-layer-medium purple"><a class="rf-btn purple rf-50"
								href="/#ordert">Хочу найти тур</a></div>
					</div>
				</div>
			</div>
			<div class="rf-options-wrap row-reverse">
				<div class="rf-options-img-wrap">
					<div class="rf-animation-scale icon forth-block">
						<div class="rf-icon1 icon" aria-hidden="true">
							<div class="options-img-wrap img-wraps"><img class="lozad options-img fade-img " 
									alt="" src="/nfile/img/logo.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img" 
									alt="" src="/nfile/img/rabbito-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon3 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" alt=""
									src="/nfile/img/400_200_85_1f6cb66963be29ea40628ea500387824.jpg"
									data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img"
									alt="" src="/nfile/img/grays-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon4 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img" alt=""
									src="/nfile/img/400_200_85_cc6a13bd57d538aee31af31b3ec89c4d.jpg"
									data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img"
									alt="" src="/nfile/img/paths-shadow-image.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon5 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="options-img"
									src="/nfile/img/400_200_85_0fccdf70074f68f3047e5c46007fdac7.jpg"
									alt=""></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img"
									alt="" src="/nfile/img/brainstorm-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon6 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img"
									alt="" src="/nfile/img/icon8.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img"
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon7 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img"
									alt="" src="/nfile/img/icon9.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img"
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div>
						<div class="rf-icon8 icon" aria-hidden="true">
							<div class="options-img-wrap"><img class="lozad options-img fade-img"
									alt="" src="/nfile/img/icon10.png" data-loaded="true"></div>
							<div class="img-shadow"><img class="lozad rf-shadow fade-img"
									alt="" src="/nfile/img/icon-shadow.png" data-loaded="true"></div>
						</div><img class="lozad options-img fade-img"
							alt="logo-image" src="/nfile/img/background-4.png" data-loaded="true">
					</div>
					<div class="rf-background-circle blue"></div>
				</div>
				<div class="content-wrap">
					<div class="rf-background-circle"></div>
					<div class="rf-options-content">
						<h3 class="rf-heading rf-40 bluewood">Доступные разные страны</h3>
						<p class="rf-descr rf-14 blueGray content-descr purple-line"> Наша миссия — открыть и показать
							каждому клиенту самые интересные уголки нашего удивительного мира, влюбив его тем самым в
							незабываемые путешествия.

						</p>
					</div>
					<div class="btn-animatable purple">
						<div class="btn-layer-medium purple"><a class="rf-btn purple rf-50"
								href="/#ordert">Начать искать</a></div>
					</div>
				</div>
			</div>
		</div>
	</section>