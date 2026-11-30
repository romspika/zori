<?php
/**
 * Страница «Новый год 2027» — посадочная для рекламы.
 * Цены — inc/price-data.php (sz_price_ny), из прейскурантов ООО «Касимовские Зори» на «Новый год 2027».
 */
get_header();

$fmt = 'sz_fmt';

// Цены «Новый год 2027» — в inc/price-data.php (sz_price_ny), сверены с прейскурантами.
$ny_p            = sz_price_ny();
$rooms_breakfast = $ny_p['rooms_breakfast'];
$rooms_lite      = $ny_p['rooms_lite'];
$cottages        = $ny_p['cottages'];
?>

<section class="hero hero--page" aria-label="Новый год 2027">
	<div class="hero__img"><?php echo sz_img( 'ny-hero', 'Зимний лес и коттеджи санатория «Касимовские Зори»', true ); // phpcs:ignore ?></div>
	<div class="wrap hero__in">
		<p class="hero__kicker">Новый год 2027 в санатории «Касимовские Зори»</p>
		<h1>Новый год на Оке</h1>
		<p class="hero__lead">Встречайте 2027 год в лесу на берегу Оки: праздничный банкет и шоу-программа, баня на воде, бассейн, лыжи и коньки. Номера, коттеджи для компании и лечебные программы.</p>
		<div class="hero__facts"><span>31 декабря — 10 января</span><span>Номера, путёвки и коттеджи</span><span>Дети с 3 лет</span></div>
		<div class="hero__btns">
			<a class="btn btn--sun" href="#zayavka">Забронировать</a>
			<?php if ( sz_ny_pdf() ) : ?><a class="btn btn--ghost-light" href="<?php echo esc_url( sz_ny_pdf() ); ?>" target="_blank" rel="noopener">Новогодняя программа</a><?php endif; ?>
			<a class="btn btn--ghost-light" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
		</div>
	</div>
</section>

<section class="sec" id="predlozheniya">
	<div class="wrap">
		<div class="sec__head">
			<h2>Новогодние предложения</h2>
			<p>Выберите формат отдыха — менеджер проверит свободные номера на ваши даты и забронирует.</p>
		</div>
		<div class="offers">
			<div class="offer">
				<div class="ph"><?php echo sz_img( 'ny-rooms', 'Номер в корпусе №1' ); // phpcs:ignore ?></div>
				<div class="offer__body">
					<p class="offer__dates">31 декабря — 10 января</p>
					<h3>Номер с завтраком</h3>
					<p>Проживание в корпусе №1 и завтрак «шведский стол». Номера от одноместного стандарта до люкса.</p>
					<a class="btn btn--green btn--sm" href="#ceny-zavtrak">Все цены</a>
				</div>
			</div>
			<div class="offer">
				<div class="ph ph--sky"><?php echo sz_img( 'ny-lite', 'Бассейн санатория' ); // phpcs:ignore ?></div>
				<div class="offer__body">
					<p class="offer__dates">31 декабря — 10 января</p>
					<h3>Путёвка «Лайт»</h3>
					<p>Проживание, завтрак, обед, ужин и бассейн. Санаторно-курортная карта не нужна.</p>
					<a class="btn btn--green btn--sm" href="#ceny-lait">Все цены</a>
				</div>
			</div>
			<div class="offer">
				<div class="ph ph--cream"><?php echo sz_img( 'ny-cottages', 'Коттедж на берегу Оки' ); // phpcs:ignore ?></div>
				<div class="offer__body">
					<p class="offer__dates">31 декабря — 10 января</p>
					<h3>Коттедж для семьи или компании</h3>
					<p>Отдельный дом на 4–14 гостей с кухней и гостиной, без питания. В некоторых — камин, сауна или бильярд.</p>
					<a class="btn btn--green btn--sm" href="#ceny-kottedzhi">Все цены</a>
				</div>
			</div>
			<div class="offer">
				<div class="ph"><?php echo sz_img( 'ny-programs', 'Кабинет водолечения' ); // phpcs:ignore ?></div>
				<div class="offer__body">
					<p class="offer__dates">3 — 10 января</p>
					<h3>Лечебные программы</h3>
					<p>13 программ: позвоночник и суставы, сердце, дыхание, детская и другие. Проживание и процедуры по назначению врача.</p>
					<a class="btn btn--green btn--sm" href="#ceny-programmy">Все цены</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sec sec--white" id="prazdnik">
	<div class="wrap poster">
		<div class="ph"><?php echo sz_img( 'ny-poster', 'Афиша новогодней программы «Новогодние приключения в Касимовских Зорях»' ); // phpcs:ignore ?></div>
		<div class="poster__txt">
			<p class="label-sun" style="color:var(--blue-m)">31 декабря</p>
			<h2 style="font-size:clamp(32px,3.6vw,46px)">Новогодняя ночь</h2>
			<p>Праздничный банкет и развлекательная программа «Новогодние приключения в Касимовских Зорях». Меню и стоимость банкета уточняйте у администратора.</p>
			<h3 class="h3" style="margin-top:12px">Чем заняться на каникулах</h3>
			<ul class="lines">
				<li>Русская баня на воде, хамам и финская сауна с бассейном</li>
				<li>Бассейн и соляная пещера</li>
				<li>Лыжи, коньки, ватрушки и санки</li>
				<li>Боулинг, бильярд и настольный теннис</li>
				<li>Прогулки по зимнему лесу вдоль Оки</li>
			</ul>
			<?php if ( sz_ny_pdf() ) : ?><p>Программа на каникулы с 1 по 10 января — по дням, в отдельном файле.</p><?php endif; ?>
			<div class="btn-row" style="margin-top:8px">
				<a class="btn btn--sun" href="#zayavka">Забронировать</a>
				<?php if ( sz_ny_pdf() ) : ?><a class="btn btn--ghost" href="<?php echo esc_url( sz_ny_pdf() ); ?>" target="_blank" rel="noopener">Новогодняя программа</a><?php endif; ?>
			</div>
		</div>
	</div>
</section>

<section class="sec" id="ceny">
	<div class="wrap">
		<div class="sec__head" style="margin-bottom:0">
			<h2>Цены на Новый год</h2>
			<p>Цены в рублях за номер или коттедж в сутки. Дети до 3 лет без отдельного места — уточняйте у администратора.</p>
		</div>

		<?php if ( ! sz_price_active( $ny_p['to'] ) ) : ?>
			<?php echo sz_price_expired_note(); // phpcs:ignore ?>
		<?php else : ?>
		<h3 class="table-title" id="ceny-zavtrak">Номера с завтраком</h3>
		<p class="table-sub">31 декабря 2026 — 10 января 2027, корпус №1</p>
		<?php echo sz_room_table( $rooms_breakfast ); // phpcs:ignore ?>

		<h3 class="table-title" id="ceny-lait">Путёвка «Лайт»: проживание, трёхразовое питание и бассейн</h3>
		<p class="table-sub">31 декабря 2026 — 10 января 2027, корпус №1</p>
		<?php echo sz_room_table( $rooms_lite ); // phpcs:ignore ?>

		<h3 class="table-title" id="ceny-kottedzhi">Коттеджи, без питания</h3>
		<p class="table-sub">Цена за весь дом в сутки. Дополнительное место — <?php echo esc_html( sz_fmt( $ny_p['cottage_extra'] ) ); ?>&nbsp;₽ в сутки. Заезд в 14:00, выезд в 12:00.</p>
		<div class="table-wrap"><table class="prices">
			<thead><tr><th>Коттедж</th><th class="num">Гостей</th><th>Что в доме</th><th class="num">Новый год, 31.12–02.01</th><th class="num">Каникулы, 02.01–10.01</th></tr></thead>
			<tbody>
			<?php foreach ( $cottages as $c ) : ?>
				<tr><td>№<?php echo (int) $c[0]; ?></td><td class="num"><?php echo (int) $c[1]; ?></td><td><?php echo esc_html( $c[2] ); ?></td><td class="num"><?php echo esc_html( $fmt( $c[3] ) ); ?></td><td class="num"><?php echo esc_html( $fmt( $c[4] ) ); ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table></div>

		<h3 class="table-title" id="ceny-programmy">Лечебные программы</h3>
		<p class="table-sub">3 — 10 января 2027, корпус №1. Проживание, питание и процедуры по назначению врача. Нужна санаторно-курортная карта. Цена в рублях за номер в сутки, в детских программах — за ребёнка.</p>
		<?php echo sz_price_treatment_table( $ny_p['treatment'] ); // phpcs:ignore ?>
		<p class="note">Имеются противопоказания, необходима консультация специалиста. Цены до 30 декабря и с 10 января — на <a href="<?php echo esc_url( home_url( '/ceny/' ) ); ?>">странице цен</a>.</p>
		<?php endif; ?>
	</div>
</section>

<section class="sec sec--white">
	<div class="wrap">
		<div class="sec__head"><h2>Как забронировать</h2></div>
		<ol class="steps">
			<li><h3>Оставьте заявку</h3><p>Через форму ниже или по телефону <?php echo esc_html( sz_phone() ); ?>. <?php echo esc_html( sz_hours() ); ?>.</p></li>
			<li><h3>Менеджер подберёт номер</h3><p>Проверит свободные номера и коттеджи на ваши даты и рассчитает стоимость.</p></li>
			<li><h3>Подтвердите бронь</h3><p>Менеджер расскажет, как оплатить, и пришлёт подтверждение бронирования.</p></li>
		</ol>
	</div>
</section>

<section class="sec" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Забронировать Новый год</h2>
			<p class="muted">Новогодние даты разбирают быстро — оставьте заявку, и менеджер перезвонит.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Новый год 2027',
				'fields' => array( 'name', 'phone', 'ny_offer', 'guests', 'comment' ),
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
			<a class="btn btn--sun" style="align-self:flex-start;margin-top:auto" href="<?php echo esc_url( home_url( '/' ) ); ?>">О санатории</a>
		</div>
	</div>
</section>

<?php
get_footer();
