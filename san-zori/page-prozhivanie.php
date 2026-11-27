<?php
/**
 * Страница «Проживание»: номера корпуса №1, коттеджи, корпус №2, питание, услуги.
 * Цены и описания — в inc/stay-data.php.
 */
get_header();

$rooms     = sz_stay_room_prices();
$cottages  = sz_stay_cottage_prices();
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
		<div class="hero__facts"><span>Номера от <?php echo esc_html( sz_fmt( sz_stay_room_from( $rooms[0] ) ) ); ?> ₽ в сутки</span><span>11 коттеджей на 4–14 гостей</span><span>Корпус №2 повышенной комфортности</span></div>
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
			<p>С 31 декабря по 10 января — <b>новогодние цены</b>: номера с завтраком от 5 100 ₽ в сутки, коттеджи от 12 150 ₽.</p>
			<a class="btn btn--sun btn--sm" href="<?php echo $url_ny; // phpcs:ignore ?>">Новогодние предложения</a>
		</div>
	</div>
</section>

<!-- Номера -->
<section class="sec" id="nomera">
	<div class="wrap">
		<div class="sec__head">
			<h2>Номера в корпусе №1</h2>
			<p>Одноместные, двухместные, трёхместные, полулюкс и люкс. В каждом номере — ванная с душевой кабиной, кондиционер, телевизор и холодильник.</p>
		</div>
		<div class="stay-grid">
			<?php foreach ( $types as $t ) : ?>
				<div class="stay">
					<?php if ( sz_has_img( $t[0] ) ) : ?><div class="ph"><?php echo sz_img( $t[0], $t[1] . ' в корпусе №1' ); // phpcs:ignore ?></div><?php endif; ?>
					<div class="stay__body">
						<h3><?php echo esc_html( $t[1] ); ?></h3>
						<p><?php echo esc_html( $t[2] ); ?></p>
						<p class="price">от <b><?php echo esc_html( sz_fmt( sz_stay_room_from( $rooms[ $t[3][0] ] ) ) ); ?></b> ₽ за номер в сутки<?php
						if ( isset( $t[3][1] ) ) :
							?><br>С видом на Оку — от <?php echo esc_html( sz_fmt( sz_stay_room_from( $rooms[ $t[3][1] ] ) ) ); ?> ₽<?php
						endif;
						?></p>
						<a class="btn btn--ghost btn--sm" href="#zayavka">Узнать цену на даты</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<h3 class="table-title" id="ceny-nomera">Цены на номера с завтраком</h3>
		<p class="table-sub">Ноябрь — декабрь 2026 года. Цена за номер в сутки, завтрак «шведский стол» включён.</p>
		<?php echo sz_room_table( $rooms ); // phpcs:ignore ?>
		<p class="note">Цены на другие месяцы — на странице <a href="<?php echo $url_ceny; // phpcs:ignore ?>#nomera">«Цены»</a>, на новогодние каникулы — на странице <a href="<?php echo $url_ny; // phpcs:ignore ?>#ceny">«Новый год»</a>.</p>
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
				<li>Коммунальные услуги — в стоимости</li>
				<li>Смена белья и полотенец каждые 4 дня</li>
			</ul>
			<p class="muted small">Рядом: деревянная баня на воде с купелью, бесплатная крытая стоянка, магазин, яблоневый сад и спортивный комплекс.</p>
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
				$slot = 'cottage-' . $n;
				?>
				<article class="cot" id="kottedzh-<?php echo $n; // phpcs:ignore ?>" data-guests="<?php echo (int) $c[1]; ?>">
					<?php if ( sz_has_img( $slot ) ) : ?><div class="ph"><?php echo sz_img( $slot, 'Коттедж №' . $n ); // phpcs:ignore ?></div><?php endif; ?>
					<div class="cot__body">
						<h3>Коттедж №<?php echo $n; // phpcs:ignore ?></h3>
						<p class="cot__meta"><span>до <?php echo (int) $c[1]; ?> гостей</span><?php if ( $info[0] ) : ?><span><?php echo (int) $info[0]; ?> м²</span><?php endif; ?></p>
						<p><?php echo esc_html( $info[1] ); ?></p>
						<p class="price">от <b><?php echo esc_html( sz_fmt( $c[4][1] ) ); ?></b> ₽ в сутки за дом</p>
						<a class="btn btn--ghost btn--sm" href="#zayavka">Узнать цену на даты</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="note">Цена — за весь дом без питания, в будни зимнего сезона при заезде от 2 суток, до 29 декабря 2026 года. В выходные и на другие даты цена выше, при заезде на одни сутки тоже. Заезд в 14:00, выезд в 12:00. Дополнительное место — 2 000 ₽ в сутки. Полный прейскурант — на странице <a href="<?php echo $url_ceny; // phpcs:ignore ?>#kottedzhi">«Цены»</a>.</p>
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
				<p>18 просторных номеров в отдельном корпусе: <?php echo esc_html( implode( ', ', $vip_rooms ) ); ?>. Гостям доступны все услуги и лечебные программы санатория.</p>
				<p>Стоимость зависит от номера и дат — менеджер подберёт вариант и назовёт цену.</p>
				<a class="btn btn--ghost-light" style="align-self:flex-start;border-color:#FFC21A" href="#zayavka">Узнать подробности</a>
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
				<p style="color:var(--green-dd);max-width:62ch">Трёхразовое, по системе «шведский стол». В цену номеров на странице входит завтрак, коттеджи — без питания. Если выбрали тариф без питания, его можно добавить — цену подскажет администратор. На новогодние каникулы есть путёвка «Лайт»: проживание, трёхразовое питание и бассейн.</p>
			</div>
			<a class="btn btn--green" href="<?php echo $url_ny; // phpcs:ignore ?>#ceny-lait">Цены на путёвку «Лайт»</a>
		</div>

		<div class="sec__head" id="uslugi" style="margin-top:72px">
			<h2>Услуги при проживании</h2>
			<p>Часть услуг бесплатна для всех гостей, остальные — по прейскуранту.</p>
		</div>
		<div class="flex">
			<div class="panel" style="flex:1 1 320px">
				<h3 class="h3">Бесплатно</h3>
				<ul class="lines">
					<li>Автостоянка — круглосуточно</li>
					<li>Wi-Fi — круглосуточно</li>
					<li>Гладильная комната — круглосуточно</li>
					<li>Детская комната</li>
					<li>Шезлонги — днём, по требованию</li>
					<li>Настольные игры</li>
				</ul>
			</div>
			<div class="panel" style="flex:1 1 320px">
				<h3 class="h3">За отдельную плату</h3>
				<ul class="lines lines--price">
					<li><span>Дополнительное место для ребёнка 3–14 лет в номере</span><b>2 300 ₽ в сутки</b></li>
					<li><span>Дополнительное место в коттедже</span><b>2 000 ₽ в сутки</b></li>
					<li><span>Проживание с домашним животным в коттедже</span><b>650 ₽ в сутки</b></li>
					<li><span>Стирка белья, загрузка до 5 кг</span><b>250 ₽</b></li>
					<li><span>Стоянка моторных лодок (авто) без проживания</span><b>500 ₽ в сутки</b></li>
					<li><span>Слипование лодок и катера без проживания</span><b>750 ₽</b></li>
				</ul>
			</div>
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
				<p>В коттедже — да, это стоит 650 ₽ в сутки. Для номеров корпуса условия уточняйте у менеджера при бронировании.</p>
			</details>
			<details>
				<summary>Сколько стоит проживание ребёнка?</summary>
				<p>Для детей 3–14 лет в номере с завтраком: на основном месте 2 500 ₽ в сутки, на дополнительном — 2 300 ₽ (ноябрь — декабрь 2026 года). Цены на другие даты — на странице <a href="<?php echo $url_ceny; // phpcs:ignore ?>#nomera">«Цены»</a>.</p>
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
