<?php
/**
 * Страница «Чем заняться»: все дополнительные услуги санатория, Тропа Кудеяра и места рядом.
 * Данные — inc/leisure-data.php. Цены — только с галочкой «Показывать цены доп. услуг…» в «Настроить».
 */
get_header();

$px     = sz_show_extra_prices();
$groups = sz_leisure_price_groups();
$trail  = sz_leisure_trail();
$tone   = array( 'banya' => 'blue', 'hamam' => 'green', 'sauna' => 'navy' );
?>

<section class="page-head">
	<div class="wrap">
		<h1>Чем заняться</h1>
		<p>Бани и бассейн, спорт, прокат, залы для праздников — и то, что стоит посмотреть рядом: Тропа Кудеяра от порога санатория и достопримечательности Касимова. Цены на услуги действуют <?php echo esc_html( sz_leisure_period() ); ?>.</p>
		<nav class="jump" aria-label="Разделы страницы">
			<a href="#bani">Бани и сауна</a>
			<a href="#sport">Спорт и бильярд</a>
			<a href="#zima">Зимой</a>
			<a href="#leto">Летом</a>
			<a href="#besplatno">Бесплатно</a>
			<a href="#zaly">Залы и праздники</a>
			<a href="#prochee">Питание и другое</a>
			<a class="hot" href="#tropa">Тропа Кудеяра</a>
			<a class="hot" href="#kasimov">Что посмотреть в Касимове</a>
		</nav>
	</div>
</section>

<!-- Бани и сауна -->
<section class="sec" id="bani">
	<div class="wrap">
		<div class="sec__head">
			<h2>Бани и сауна</h2>
			<p>Простыню и полотенце выдают. <?php echo $px ? 'Цена — за компанию до 6 человек.' : 'Для компании до 6 человек, цены — на странице <a href="' . esc_url( home_url( '/ceny/#dop' ) ) . '">«Цены»</a>.'; ?> Бассейн корпуса №1 (санаторий) входит в путёвку «Лайт».</p>
		</div>
		<div class="svc-grid">
			<?php foreach ( sz_leisure_bani() as $b ) : ?>
				<?php list( $key, $name, $hours, $price, $guest, $hour, $text ) = $b; ?>
				<article class="svc tone-<?php echo esc_attr( $tone[ $key ] ); ?>">
					<span class="svc__ic"><?php echo sz_leisure_icon( 'banya' ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $name ); ?></h3>
					<p class="svc__time"><?php echo esc_html( $hours ); ?>, до 6 человек</p>
					<?php if ( $px ) : ?>
						<p class="svc__price"><?php echo esc_html( sz_fmt( $price ) ); ?> <small>₽</small></p>
						<ul class="svc__extra">
							<li>Каждый следующий гость <b>+<?php echo esc_html( sz_fmt( $guest ) ); ?> ₽</b></li>
							<li>Каждый следующий час <b>+<?php echo esc_html( sz_fmt( $hour ) ); ?> ₽</b></li>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="cta-row">
			<a class="btn btn--green" href="#zayavka">Забронировать время</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( sz_section_url( 'spa' ) ); ?>">СПА-комплекс и процедуры</a>
		</div>
	</div>
</section>

<!-- Спорт, боулинг, бильярд; прокат зимой и летом -->
<section class="sec sec--white" id="sport">
	<div class="wrap">
		<div class="sec__head">
			<h2>Спорт, боулинг и бильярд</h2>
			<p>Большой спортивный зал, тренажёрный зал, настольный теннис, боулинг-клуб на две дорожки и бильярд.</p>
		</div>
		<div class="cols-2">
			<div class="panel">
				<h3><?php echo esc_html( $groups['sport'][0] ); ?></h3>
				<ul class="lines<?php echo $px ? ' lines--price' : ''; ?>">
					<?php foreach ( $groups['sport'][1] as $r ) : ?>
						<li><span><?php echo esc_html( $px ? $r[0] : preg_replace( '/\s*\([^)]*₽[^)]*\)/u', '', $r[0] ) ); ?></span><?php if ( $px || false === strpos( $r[1], '₽' ) ) : ?><b><?php echo esc_html( $r[1] ); ?></b><?php endif; ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="panel" id="zima">
				<h3><?php echo esc_html( $groups['zima'][0] ); ?></h3>
				<ul class="lines<?php echo $px ? ' lines--price' : ''; ?>">
					<?php foreach ( $groups['zima'][1] as $r ) : ?>
						<li><span><?php echo esc_html( $px ? $r[0] : preg_replace( '/\s*\([^)]*₽[^)]*\)/u', '', $r[0] ) ); ?></span><?php if ( $px || false === strpos( $r[1], '₽' ) ) : ?><b><?php echo esc_html( $r[1] ); ?></b><?php endif; ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="sec" id="leto">
	<div class="wrap">
		<div class="sec__head">
			<h2>Прокат летом</h2>
			<p>Велосипеды, ролики, самокаты, лодки и снасти для рыбалки на берегу Оки.</p>
		</div>
		<div class="panel">
			<ul class="lines<?php echo $px ? ' lines--price' : ''; ?>">
				<?php foreach ( $groups['leto'][1] as $r ) : ?>
					<li><span><?php echo esc_html( $px ? $r[0] : preg_replace( '/\s*\([^)]*₽[^)]*\)/u', '', $r[0] ) ); ?></span><?php if ( $px || false === strpos( $r[1], '₽' ) ) : ?><b><?php echo esc_html( $r[1] ); ?></b><?php endif; ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<!-- Бесплатно -->
<section class="sec sec--white" id="besplatno">
	<div class="wrap">
		<div class="sec__head">
			<h2>Бесплатно для гостей</h2>
			<p>Эти услуги бесплатные.</p>
		</div>
		<ul class="free-grid">
			<?php foreach ( sz_leisure_free() as $f ) : ?>
				<li><span><?php echo esc_html( $f[0] ); ?><?php if ( $f[1] ) : ?><small><?php echo esc_html( $f[1] ); ?></small><?php endif; ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- Залы и праздники -->
<section class="sec" id="zaly">
	<div class="wrap">
		<div class="sec__head">
			<h2>Залы и праздники</h2>
			<p>Конференц-зал, банкетный зал в ресторане, зона барбекю и выездная регистрация. Как проходят мероприятия — в <a href="<?php echo esc_url( sz_section_url( 'meropriyatiya' ) ); ?>">разделе о мероприятиях</a>.</p>
		</div>
		<div class="panel">
			<ul class="lines<?php echo $px ? ' lines--price' : ''; ?>">
				<?php foreach ( $groups['zaly'][1] as $r ) : ?>
					<li><span><?php echo esc_html( $px ? $r[0] : preg_replace( '/\s*\([^)]*₽[^)]*\)/u', '', $r[0] ) ); ?></span><?php if ( $px || false === strpos( $r[1], '₽' ) ) : ?><b><?php echo esc_html( $r[1] ); ?></b><?php endif; ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<!-- Питание и другое -->
<section class="sec sec--white" id="prochee">
	<div class="wrap">
		<div class="sec__head">
			<h2>Питание и другие услуги</h2>
			<p>Питание отдельно — если в вашем размещении оно не включено. <?php echo $px ? 'Полный прейскурант — на странице <a href="' . esc_url( home_url( '/ceny/' ) ) . '">«Цены»</a>.' : 'Цены — на странице <a href="' . esc_url( home_url( '/ceny/#dop' ) ) . '">«Цены»</a>.'; // phpcs:ignore ?></p>
		</div>
		<div class="cols-2">
			<?php foreach ( array( 'pitanie', 'drugoe' ) as $k ) : ?>
				<div class="panel">
					<h3><?php echo esc_html( $groups[ $k ][0] ); ?></h3>
					<ul class="lines<?php echo $px ? ' lines--price' : ''; ?>">
						<?php foreach ( $groups[ $k ][1] as $r ) : ?>
							<li><span><?php echo esc_html( $px ? $r[0] : preg_replace( '/\s*\([^)]*₽[^)]*\)/u', '', $r[0] ) ); ?></span><?php if ( $px || false === strpos( $r[1], '₽' ) ) : ?><b><?php echo esc_html( $r[1] ); ?></b><?php endif; ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Тропа Кудеяра -->
<section class="sec" id="tropa">
	<div class="wrap">
		<div class="sec__head">
			<h2><?php echo esc_html( $trail['title'] ); ?></h2>
			<p>Пешеходный маршрут по лесным и прибрежным тропам Мещёры. Начало — у санатория «Касимовские Зори».</p>
		</div>
		<div class="trail trail--map">
			<div class="trail__main">
				<p><?php echo esc_html( $trail['lead'] ); ?></p>
				<div class="fun__facts">
					<?php foreach ( $trail['facts'] as $f ) : ?>
						<span><b><?php echo esc_html( $f[0] ); ?></b><small><?php echo esc_html( $f[1] ); ?></small></span>
					<?php endforeach; ?>
				</div>
				<p><?php echo esc_html( $trail['note'] ); ?></p>
				<p class="trail__credit"><?php echo esc_html( $trail['credit'] ); ?></p>
				<div class="cta-row">
					<a class="btn btn--sun" href="#zayavka">Спросить об экскурсии</a>
				</div>
			</div>
			<figure class="tmap">
				<div class="tmap__frame"><?php echo sz_trail_map(); // phpcs:ignore ?></div>
				<figcaption>Схема маршрута без масштаба: расстояния условные. Номера совпадают со списком, буквы — другие места по пути.</figcaption>
			</figure>
			<ol class="steps">
				<?php foreach ( $trail['points'] as $pt ) : ?>
					<li>
						<div>
							<h3><?php echo esc_html( $pt[0] ); ?></h3>
							<p><?php echo esc_html( $pt[1] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
				<?php foreach ( $trail['extras'] as $ex ) : ?>
					<li class="is-extra" data-k="<?php echo esc_attr( $ex[0] ); ?>">
						<div>
							<h3><?php echo esc_html( $ex[1] ); ?></h3>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<!-- Что посмотреть в Касимове -->
<section class="sec sec--white" id="kasimov">
	<div class="wrap">
		<div class="sec__head">
			<h2>Что посмотреть в Касимове</h2>
			<p>Древний город на Оке: мечеть XV века, музей самоваров, торговые ряды и татарская культура. Гости санатория бывают здесь на экскурсиях.</p>
		</div>
		<div class="sight-grid">
			<?php foreach ( sz_leisure_sights() as $v ) : ?>
				<?php list( $slot, $icon, $title, $tag, $text, $tn ) = $v; ?>
				<article class="sight tone-<?php echo esc_attr( $tn ); ?>">
					<div class="sight__top">
						<span class="sight__ic"><?php echo sz_leisure_icon( $icon ); // phpcs:ignore ?></span>
						<?php echo sz_img( $slot, $title ); // phpcs:ignore ?>
					</div>
					<div class="sight__body">
						<span class="sight__tag"><?php echo esc_html( $tag ); ?></span>
						<h3><?php echo esc_html( $title ); ?></h3>
						<p><?php echo esc_html( $text ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="cta-row">
			<a class="btn btn--green" href="<?php echo esc_url( home_url( '/kak-dobratsya/' ) ); ?>">Как добраться</a>
		</div>
	</div>
</section>

<!-- Заявка -->
<section class="sec" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Забронировать или спросить</h2>
			<p class="muted">Баня, боулинг, прокат, зал или экскурсия по тропе — напишите, что нужно и когда. Администратор ответит и подтвердит время.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Услуги и досуг (страница «Чем заняться»)',
				'fields' => array( 'name', 'phone', 'interest', 'comment' ),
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

<?php
get_footer();
