<?php
/**
 * Страница «Проживание»: номера корпуса №1, коттеджи, корпус №2, питание, услуги.
 * Описания — в inc/stay-data.php. Цен здесь нет: кнопки «Подробнее» ведут на нужный блок страницы «Цены» (inc/price-data.php).
 */
get_header();

$cottages  = sz_price_cottages()['rows'];
$cot_info  = sz_stay_cottage_info();
$types     = sz_stay_room_types();
$url_ceny  = esc_url( home_url( '/ceny/' ) );
$url_ny    = esc_url( home_url( '/novyj-god/' ) );
$vip_rooms = array( '201–206', '301–306', '401–406' );
?>

<section class="hero hero--page" aria-label="Проживание в санатории «Касимовские Зори»">
	<div class="hero__img"><?php echo sz_img( 'prozhivanie-hero', 'Проживание в санатории «Касимовские Зори» на берегу Оки', true ); // phpcs:ignore ?></div>
	<div class="wrap hero__in">
		<p class="hero__kicker">Санаторий «Касимовские Зори», берег Оки</p>
		<h1>Проживание</h1>
		<p class="hero__lead">Номера пяти категорий в корпусе №1, 11 коттеджей и корпус №2 повышенной комфортности — всего 450 мест. Из многих номеров видна Ока.</p>
		<div class="hero__facts"><span>Номера пяти категорий</span><span>11 коттеджей на 4–14 гостей</span><span>Корпус №2 повышенной комфортности</span></div>
		<div class="hero__btns">
			<a class="btn btn--sun" href="#zayavka">Забронировать</a>
			<a class="btn btn--ghost-light" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
		</div>
	</div>
</section>

<section class="page-head" style="padding-top:32px">
	<div class="wrap">
		<nav class="jump" style="margin-top:0" aria-label="Разделы страницы">
			<a href="#nomera">Номера</a>
			<a href="#kottedzhi">Коттеджи</a>
			<a href="#korpus-2">Корпус №2</a>
			<a href="#pitanie">Питание</a>
			<a href="#uslugi">Услуги</a>
			<a href="#voprosy">Вопросы</a>
			<a href="<?php echo $url_ceny; // phpcs:ignore ?>">Все цены</a>
		</nav>
		<div class="ny-strip">
			<p>С 31 декабря по 10 января — <b>новогодние цены</b> на номера, путёвки и коттеджи.</p>
			<a class="btn btn--sun btn--sm" href="<?php echo $url_ny; // phpcs:ignore ?>">Новогодние предложения</a>
		</div>
	</div>
</section>

<!-- Номера -->
<section class="sec" id="nomera">
	<div class="wrap">
		<div class="sec__head">
			<h2>Номера в корпусе №1 (санаторий)</h2>
			<p>В каждом номере есть санузел с душем, кондиционер, телевизор, холодильник и посуда. В стандартах и полулюксе также есть раскладной диван, шкаф, телефон, полотенца и туалетные принадлежности.</p>
		</div>
		<div class="stay-grid">
			<?php foreach ( $types as $cover => $room ) : ?>
				<div class="stay">
					<?php get_template_part( 'template-parts/room-gallery', null, array( 'title' => $room['name'], 'slots' => sz_stay_room_photos( $cover, $room ) ) ); ?>
					<div class="stay__body">
						<h3><?php echo esc_html( $room['name'] ); ?></h3>
						<p><?php echo esc_html( $room['description'] ); ?></p>
						<a class="btn btn--ghost btn--sm" href="<?php echo $url_ceny; // phpcs:ignore ?>#korpus-1">Подробнее</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<p class="note">В номерах корпуса №1 живут по путёвке «Лайт» (без лечения, с бассейном) или по лечебной программе — обе с трёхразовым питанием «шведский стол». Цены — на странице <a href="<?php echo $url_ceny; // phpcs:ignore ?>#korpus-1">«Цены»</a>, на новогодние каникулы — на странице <a href="<?php echo $url_ny; // phpcs:ignore ?>#ceny">«Новый год»</a>.</p>
		<div class="cta-row"><a class="btn btn--green" href="#zayavka">Забронировать номер</a></div>
	</div>
</section>

<!-- Коттеджи -->
<section class="sec sec--white" id="kottedzhi">
	<div class="wrap">
		<div class="sec__head">
			<h2>Коттеджи</h2>
			<p>11 домов на 4–14 гостей на берегу Оки в окружении хвойного и лиственного леса. Из окон видна река, у входа — кованая лавочка. Подойдут и для долгого отдыха, и для выходных или праздников.</p>
		</div>
		<div class="panel" style="margin-bottom:28px">
			<h3 class="h3">Во всех коттеджах</h3>
			<ul class="tags">
				<li>Wi-Fi</li>
				<li>Зона барбекю</li>
			</ul>
			<p class="muted small">Рядом: деревянная баня на воде с купелью, бесплатная крытая стоянка, яблоневый сад и спортивный комплекс.</p>
		</div>
		<div class="cot-filter" id="cot-filter" role="group" aria-label="Сколько вас приедет" hidden>
			<span class="cot-filter__lbl">Сколько вас приедет:</span>
			<button type="button" class="is-on" aria-pressed="true" data-min="0" data-max="99">Любое число</button>
			<button type="button" aria-pressed="false" data-min="0" data-max="5">До 5 гостей</button>
			<button type="button" aria-pressed="false" data-min="6" data-max="10">6–10 гостей</button>
			<button type="button" aria-pressed="false" data-min="11" data-max="99">11–14 гостей</button>
			<span class="cot-filter__cnt" id="cot-count" aria-live="polite"></span>
		</div>
		<div class="cot-grid">
			<?php
			foreach ( $cottages as $c ) :
				$n    = (int) $c[0];
				$info = isset( $cot_info[ $n ] ) ? $cot_info[ $n ] : array( 0, '' );
				?>
				<article class="cot" id="kottedzh-<?php echo $n; // phpcs:ignore ?>" data-guests="<?php echo (int) $c[1]; ?>">
					<?php get_template_part( 'template-parts/room-gallery', null, array( 'title' => 'Коттедж №' . $n, 'slots' => sz_stay_cottage_photos( $n ) ) ); ?>
					<div class="cot__body">
						<h3>Коттедж №<?php echo $n; // phpcs:ignore ?></h3>
						<p class="cot__meta"><span>до <?php echo (int) $c[1]; ?> гостей</span><?php if ( $info[0] ) : ?><span><?php echo (int) $info[0]; ?> м²</span><?php endif; ?></p>
						<p><?php echo esc_html( $info[1] ); ?></p>
						<a class="btn btn--ghost btn--sm" href="<?php echo $url_ceny; // phpcs:ignore ?>#kottedzhi">Подробнее</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="note">Цена — за весь дом без питания и зависит от сезона, дней недели и срока: при заезде от 2 суток дешевле. Заезд в 14:00, выезд в 12:00. Прейскурант — на странице <a href="<?php echo $url_ceny; // phpcs:ignore ?>#kottedzhi">«Цены»</a>.</p>
		<div class="cta-row"><a class="btn btn--green" href="#zayavka">Выбрать коттедж</a></div>
	</div>
</section>

<!-- Корпус №2 -->
<section class="sec" id="korpus-2">
	<div class="wrap">
		<div class="hall">
			<?php if ( sz_has_img( 'stay-korpus2' ) ) : ?><div class="ph ph--green"><?php echo sz_img( 'stay-korpus2', 'Номер корпуса №2' ); // phpcs:ignore ?></div><?php endif; ?>
			<div class="hall__txt">
				<p class="label-sun">Отдельный корпус</p>
				<h3>Корпус №2 повышенной комфортности</h3>
				<p>18 просторных номеров в отдельном корпусе: <?php echo esc_html( implode( ', ', $vip_rooms ) ); ?>. Свой бассейн с сауной и хамамом, своя парковка. Гостям доступны все услуги и лечебные программы санатория.</p>
				<p>Стоимость зависит от номера и дат — менеджер подберёт вариант и назовёт цену.</p>
				<a class="btn btn--ghost-light" style="align-self:flex-start;border-color:#FFC21A" href="<?php echo $url_ceny; // phpcs:ignore ?>#korpus-2">Подробнее</a>
			</div>
		</div>
	</div>
</section>

<!-- Питание и услуги -->
<section class="sec sec--white" id="pitanie">
	<div class="wrap">
		<div class="band band--mint">
			<div style="flex:1 1 420px;display:flex;flex-direction:column;gap:10px">
				<h3>Питание</h3>
				<p style="color:var(--green-dd);max-width:62ch">Трёхразовое, по системе «шведский стол»: завтрак, обед и ужин входят в путёвку «Лайт» и в лечебные программы корпуса №1. В коттеджах питания нет — его можно добавить за отдельную плату.</p>
			</div>
			<a class="btn btn--green" href="<?php echo $url_ceny; // phpcs:ignore ?>">Цены</a>
		</div>

		<div class="band" id="uslugi" style="margin-top:28px;background:var(--bg)">
			<div style="flex:1 1 420px;display:flex;flex-direction:column;gap:10px">
				<h3>Услуги при проживании</h3>
				<p class="muted" style="max-width:62ch">Бесплатные и платные услуги санатория: стоянка, Wi-Fi, прачечная, бани, прокат, спорткомплекс и другие.</p>
			</div>
			<a class="btn btn--ghost" href="<?php echo $url_ceny; // phpcs:ignore ?>#dop">Дополнительные услуги</a>
		</div>
	</div>
</section>

<!-- Вопросы -->
<section class="sec" id="voprosy">
	<div class="wrap" style="max-width:900px">
		<h2 style="font-size:clamp(32px,3.4vw,44px);margin-bottom:28px">Частые вопросы о проживании</h2>
		<div class="faq">
			<details open>
				<summary>Во сколько заезд и выезд?</summary>
				<p>В коттеджах заезд с 14:00, выезд до 12:00. В номерах корпуса расчётный час — 12:00 по московскому времени, точное время заселения менеджер подтвердит при бронировании.</p>
			</details>
			<details>
				<summary>Как забронировать?</summary>
				<p>Оставьте заявку внизу страницы или позвоните по телефону <a href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a> (<?php echo esc_html( sz_hours() ); ?>). Менеджер проверит свободные номера на ваши даты и рассчитает стоимость.</p>
			</details>
			<details>
				<summary>Нужна ли санаторно-курортная карта?</summary>
				<p>Для проживания без лечения — нет. Карта нужна только для лечебных программ.</p>
			</details>
			<details>
				<summary>Можно ли приехать с животными?</summary>
				<p>В коттедже — да, за дополнительную плату. Для номеров корпуса условия уточняйте у менеджера при бронировании.</p>
			</details>
			<details>
				<summary>Сколько стоит проживание ребёнка?</summary>
				<p>Для детей 3–14 лет есть основное и дополнительное место, цена зависит от путёвки и номера — она указана в таблицах на странице <a href="<?php echo $url_ceny; // phpcs:ignore ?>#korpus-1">«Цены»</a>.</p>
			</details>
		</div>
	</div>
</section>

<!-- Заявка -->
<section class="sec sec--white" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Подберём номер или коттедж</h2>
			<p class="muted">Укажите даты и число гостей — менеджер перезвонит и назовёт цену. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Проживание (страница «Проживание»)',
				'fields' => array( 'checkin', 'checkout', 'guests', 'name', 'phone', 'comment' ),
				'button' => 'Узнать цену',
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

<?php
get_footer();
