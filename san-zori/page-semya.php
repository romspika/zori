<?php
/**
 * Страница «Отдых всей семьёй»: проживание с детьми, детская лечебная программа, чем занять ребёнка,
 * прокат летом и зимой, вопросы и ответы. Данные — inc/family-data.php и общие файлы inc/*.php.
 */
get_header();

$child  = sz_family_child_room();
$kid    = sz_treatment_program( 'dlya-detej' );
$kid_svo = sz_treatment_program( 'dlya-detej-svo' );
$cave_c = sz_treatment_find( 'Большая «Соляная пещера» — дети' );
$trail  = sz_leisure_trail();
$winter = sz_leisure_rows( 'zima' );
$summer = sz_family_rental( 'leto', array( 'Велосипед детский', 'Роликовые коньки', 'Самокат', 'Скейтборд', 'Ракетки для бадминтона' ) );
$url_ceny = esc_url( home_url( '/ceny/' ) );
$url_lech = esc_url( home_url( '/lechenie/' ) );
$url_leis = esc_url( home_url( '/chem-zanyatsya/' ) );
$url_stay = esc_url( home_url( '/prozhivanie/' ) );
?>
<section class="hero hero--page" aria-label="Отдых всей семьёй в санатории «Касимовские Зори»">
	<div class="hero__img"><?php echo sz_img( 'family-hero', 'Яблоневый сад на берегу Оки', true ); // phpcs:ignore ?></div>
	<div class="wrap hero__in">
		<p class="hero__kicker">Санаторий «Касимовские Зори», берег Оки</p>
		<h1>Отдых всей семьёй</h1>
		<p class="hero__lead">Детская лечебная программа с 3 лет, бассейн, боулинг, детская комната и площадка, лес и река рядом, а зимой — лыжи, коньки и ватрушки.</p>
		<div class="hero__facts"><span>Дети до 3 лет — без платы за проживание</span><span>Лечебная программа для детей 3–14 лет</span><span>Коттеджи до 14 гостей</span></div>
		<div class="hero__btns">
			<a class="btn btn--sun" href="#zhit">Проживание с детьми</a>
			<a class="btn btn--ghost-light" href="#zayavka">Узнать цену на даты</a>
		</div>
	</div>
</section>

<section class="page-head" style="padding-top:32px">
	<div class="wrap">
		<nav class="jump" style="margin-top:0" aria-label="Разделы страницы">
			<a class="hot" href="#zhit">Проживание</a>
			<a href="#lechenie-detej">Лечение детей</a>
			<a href="#dosug">Чем занять ребёнка</a>
			<a href="#sezon">Зимой и летом</a>
			<a href="#voprosy">Вопросы</a>
			<a href="#zayavka">Заявка</a>
		</nav>
	</div>
</section>

<!-- Проживание -->
<section class="sec" id="zhit">
	<div class="wrap">
		<div class="sec__head">
			<h2>Где жить с детьми</h2>
			<p>Номер в корпусе, коттедж для большой семьи или компании — выбирайте по составу семьи и бюджету.</p>
		</div>
		<div class="kinds">
			<div class="kind">
				<p class="kind__lbl">Номер в корпусе № 1</p>
				<h3>Ребёнок 3–14 лет</h3>
				<p>Место для ребёнка в номере с завтраком. Цены на ноябрь — декабрь 2026 года, на другие даты — в «<a href="<?php echo $url_ceny; // phpcs:ignore ?>#nomera">Ценах</a>».</p>
				<?php if ( $child[0] ) : ?>
					<ul class="lines lines--price">
						<li><span>Основное место</span><b><?php echo esc_html( sz_fmt( $child[0] ) ); ?>&nbsp;₽ в сутки</b></li>
						<li><span>Дополнительное место</span><b><?php echo esc_html( sz_fmt( $child[1] ) ); ?>&nbsp;₽ в сутки</b></li>
					</ul>
				<?php endif; ?>
			</div>
			<div class="kind">
				<p class="kind__lbl">Малыши</p>
				<h3>Дети до 3 лет</h3>
				<p>Плата за проживание не берётся, если ребёнок живёт с родителями в одном номере без отдельного места и питания. Детская кроватка с матрасом и бельём — бесплатно, по предварительной заявке.</p>
			</div>
			<div class="kind kind--help">
				<p class="kind__lbl">Большой семье</p>
				<h3>Коттедж</h3>
				<p>11 домов на 4–14 гостей. В коттедже № 1 на мансарде — игровая комната для детей.</p>
				<p class="price">от <b><?php echo esc_html( sz_fmt( sz_family_cottage_from() ) ); ?></b> ₽ в сутки за дом</p>
				<p class="small muted">Будни зимнего сезона, заезд от 2 суток.</p>
				<a class="btn btn--green btn--sm" href="<?php echo $url_stay; // phpcs:ignore ?>#kottedzhi">Все коттеджи</a>
			</div>
		</div>
	</div>
</section>

<!-- Лечение детей -->
<section class="sec sec--white" id="lechenie-detej">
	<div class="wrap">
		<div class="band band--sky cave">
			<div class="cave__txt">
				<p class="label-blue">Детская программа</p>
				<h2>Лечебно-оздоровительная программа для детей</h2>
				<?php if ( $kid ) : ?>
					<p><?php echo esc_html( $kid['lead'] ); ?></p>
					<?php if ( ! empty( $kid['indications'] ) ) : ?>
						<p class="prog__h">Показания</p>
						<ul class="bul"><?php foreach ( $kid['indications'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
					<?php endif; ?>
					<?php if ( ! empty( $kid['kinds'] ) ) : ?>
						<p class="prog__h">Виды лечения</p>
						<ul class="tags"><?php foreach ( $kid['kinds'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
					<?php endif; ?>
					<ul class="lines lines--price">
						<li><span>Основное место, в сутки</span><b><?php echo esc_html( sz_fmt( $kid['prices'][0] ) ); ?>&nbsp;₽</b></li>
						<li><span>Дополнительное место, в сутки</span><b><?php echo esc_html( sz_fmt( $kid['prices'][1] ) ); ?>&nbsp;₽</b></li>
						<?php if ( $kid_svo ) : ?>
							<li><span>Для детей участников СВО: основное / дополнительное место</span><b><?php echo esc_html( sz_fmt( $kid_svo['prices'][0] ) ); ?> / <?php echo esc_html( sz_fmt( $kid_svo['prices'][1] ) ); ?>&nbsp;₽</b></li>
						<?php endif; ?>
						<?php if ( $cave_c ) : ?>
							<li><span>Соляная пещера для ребёнка</span><b><?php echo sz_treatment_cell( $cave_c[1] ); // phpcs:ignore ?></b></li>
						<?php endif; ?>
					</ul>
					<p class="small muted">Рекомендуемый курс — <?php echo esc_html( $kid['course'] ); ?>. Цены — из прейскурантов санатория, состав процедур назначает лечащий врач.</p>
				<?php endif; ?>
				<div class="cta-row" style="margin-top:8px">
					<a class="btn btn--green" href="<?php echo $url_lech; // phpcs:ignore ?>#programmy">Все программы лечения</a>
					<a class="btn btn--ghost" href="<?php echo $url_lech; // phpcs:ignore ?>#karta">Санаторно-курортная карта</a>
				</div>
			</div>
			<?php if ( sz_has_img( 'lechenie-peshchera' ) ) : ?><div class="ph cave__ph"><?php echo sz_img( 'lechenie-peshchera', 'Соляная пещера' ); // phpcs:ignore ?></div><?php endif; ?>
		</div>
	</div>
</section>

<!-- Чем занять ребёнка -->
<section class="sec" id="dosug">
	<div class="wrap">
		<div class="sec__head">
			<h2>Чем занять ребёнка</h2>
			<p>Часть развлечений бесплатна, за остальные платят по прайсу на дополнительные услуги.</p>
		</div>
		<div class="fam-grid">
			<article class="fam">
				<h3>Детская комната и площадка</h3>
				<p>На территории есть детская площадка. Детская комната и настольные игры для гостей бесплатны.</p>
				<p class="fam__price">бесплатно</p>
			</article>
			<article class="fam">
				<h3>Бассейн</h3>
				<p>Входит в путёвку «Лайт» и в тариф с полным питанием. Подробности — на странице <a href="<?php echo esc_url( home_url( '/spa/#basseyn' ) ); ?>">«СПА и бани»</a>.</p>
				<p class="fam__price">в путёвке</p>
			</article>
			<article class="fam">
				<h3>Боулинг и бильярд</h3>
				<p>Боулинг-клуб на две дорожки, бильярд и настольный теннис.</p>
				<p class="fam__price">от 500 ₽ в час</p>
			</article>
			<article class="fam">
				<h3>Тропа Кудеяра</h3>
				<p>Лесной маршрут вдоль Оки с легендами о разбойнике Кудеяре: <?php echo esc_html( $trail['facts'][0][0] ); ?>, в пути <?php echo esc_html( $trail['facts'][1][0] ); ?> с остановками. Пройти её можно без специальной подготовки.</p>
				<p class="fam__price"><a href="<?php echo $url_leis; // phpcs:ignore ?>#tropa">О маршруте</a></p>
			</article>
			<article class="fam">
				<h3>Анимация и мастер-классы</h3>
				<p>В санатории проходят детская анимация, мастер-классы, встречи с артистами, кино и дискотеки. Расписание уточняйте у администратора.</p>
			</article>
			<article class="fam">
				<h3>Игры на воздухе</h3>
				<p>Яблоневый сад, лес и берег Оки. Летом можно взять напрокат велосипед, ролики или самокат.</p>
				<p class="fam__price"><a href="#sezon">Цены проката</a></p>
			</article>
		</div>
		<?php
		$gal = array();
		foreach ( array( array( 'terr-3', 'Яблоневый сад' ), array( 'fun-basseyn', 'Бассейн корпуса № 1' ), array( 'sport-winter', 'Зимний лес у санатория' ) ) as $g ) {
			if ( sz_has_img( $g[0] ) ) {
				$gal[] = $g;
			}
		}
		if ( $gal ) :
			?>
			<div class="spa-gal" style="margin-top:28px">
				<?php foreach ( $gal as $g ) : ?><div class="ph"><?php echo sz_img( $g[0], $g[1] ); // phpcs:ignore ?></div><?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- Зимой и летом -->
<section class="sec sec--white" id="sezon">
	<div class="wrap">
		<div class="sec__head">
			<h2>Прокат зимой и летом</h2>
			<p>Цены из прайса на дополнительные услуги, он действует <?php echo esc_html( sz_leisure_period() ); ?>.</p>
		</div>
		<div class="cols-2">
			<div class="panel">
				<h3>Зимой</h3>
				<ul class="lines lines--price">
					<?php foreach ( $winter as $r ) : ?><li><span><?php echo esc_html( $r[0] ); ?></span><b><?php echo esc_html( $r[1] ); ?></b></li><?php endforeach; ?>
				</ul>
			</div>
			<div class="panel">
				<h3>Летом</h3>
				<ul class="lines lines--price">
					<?php foreach ( $summer as $r ) : ?><li><span><?php echo esc_html( $r[0] ); ?></span><b><?php echo esc_html( $r[1] ); ?></b></li><?php endforeach; ?>
				</ul>
				<p class="small muted">Весь прокат, включая лодки и рыбалку, — на странице «<a href="<?php echo $url_leis; // phpcs:ignore ?>">Чем заняться</a>».</p>
			</div>
		</div>
	</div>
</section>

<!-- Вопросы -->
<section class="sec" id="voprosy">
	<div class="wrap">
		<div class="sec__head">
			<h2>Частые вопросы про детей</h2>
		</div>
		<div class="faq">
			<?php foreach ( sz_family_faq() as $i => $qa ) : ?>
				<details<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $qa[0] ); ?></summary>
					<p><?php echo esc_html( $qa[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Заявка -->
<section class="sec sec--white" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Поедем всей семьёй?</h2>
			<p class="muted">Укажите даты и состав семьи в комментарии — менеджер подберёт номер или коттедж и назовёт цену. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Отдых с детьми (страница «Отдых всей семьёй»)',
				'fields' => array( 'name', 'phone', 'checkin', 'checkout', 'family', 'comment' ),
				'button' => 'Отправить заявку',
			) );
			?>
		</div>
		<div class="contact__info">
			<p class="label-sun">Отдел бронирования</p>
			<a class="big" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
			<p><?php echo esc_html( sz_hours() ); ?></p>
			<a href="mailto:<?php echo esc_attr( sz_email() ); ?>"><?php echo esc_html( sz_email() ); ?></a>
			<p><?php echo esc_html( sz_address() ); ?></p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
