<?php
/**
 * Страница «Как добраться»: адрес для навигатора, карта, на машине, автобусом до Касимова.
 */
get_header();

$routes = array(
	array( 'Из Москвы', 'Автобус от автовокзала «Щёлковский» до автовокзала Касимова', '+7 (499) 748-80-29' ),
	array( 'Из Рязани', 'Автобус от автовокзала «Приокский» до автовокзала Касимова', '+7 (4912) 28-17-19' ),
	array( 'Из Мурома', 'Автобус от автовокзала Мурома до автовокзала Касимова', '+7 (49234) 3-24-65' ),
	array( 'Из Нижнего Новгорода', 'Автобус от ТПУ «Канавинский» до автовокзала Касимова', '+7 (831) 211-31-93' ),
);
?>

<section class="page-head">
	<div class="wrap">
		<h1>Как добраться</h1>
		<p>Санаторий стоит на берегу Оки в селе Телебукино Касимовского округа Рязанской области. Приезжайте на машине или автобусом до Касимова.</p>
		<div class="cta-row">
			<a class="btn btn--green" href="<?php echo esc_url( sz_map_link() ); ?>" target="_blank" rel="noopener">Построить маршрут</a>
			<a class="btn btn--ghost" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
		</div>
	</div>
</section>

<!-- Адрес и карта -->
<section class="sec" id="adres">
	<div class="wrap">
		<div class="sec__head">
			<h2>Адрес</h2>
			<p>Для навигатора введите: село Телебукино, 7Е, Касимовский округ.</p>
		</div>
		<p class="addr-big">Село Телебукино, 7Е</p>
		<p class="addr-addr muted"><?php echo esc_html( sz_address() ); ?></p>
		<div class="cta-row" style="margin-bottom:28px">
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( sz_map_link() ); ?>" target="_blank" rel="noopener">Открыть в Яндекс Картах</a>
		</div>
		<?php echo sz_map_embed( 460 ); // phpcs:ignore ?>
	</div>
</section>

<!-- На машине -->
<section class="sec sec--white" id="na-mashine">
	<div class="wrap">
		<div class="sec__head">
			<h2>На машине</h2>
			<p>От Москвы около 6 часов в пути.</p>
		</div>
		<div class="info-grid">
			<div class="panel">
				<h3 class="h3">В навигаторе</h3>
				<p>Село Телебукино, 7Е, Касимовский округ Рязанской области. Если навигатор не находит дом, введите «санаторий Касимовские Зори».</p>
			</div>
			<div class="panel">
				<h3 class="h3">Парковка</h3>
				<p>Автостоянка для гостей бесплатная, круглосуточная.</p>
			</div>
			<div class="panel">
				<h3 class="h3">Не нашли дорогу?</h3>
				<p>Позвоните — подскажем маршрут:</p>
				<a class="big-link" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
			</div>
		</div>
	</div>
</section>

<!-- Автобусом -->
<section class="sec" id="avtobus">
	<div class="wrap" style="max-width:900px">
		<div class="sec__head">
			<h2>Автобусом до Касимова</h2>
			<p>Рейсы идут до автовокзала Касимова. Расписание и билеты — по телефонам автовокзалов.</p>
		</div>
		<div>
			<?php foreach ( $routes as $r ) : ?>
				<div class="route">
					<b><?php echo esc_html( $r[0] ); ?></b>
					<span><?php echo esc_html( $r[1] ); ?>, <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $r[2] ) ); ?>"><?php echo esc_html( $r[2] ); ?></a></span>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="muted" style="margin-top:20px">Как добраться от автовокзала Касимова до санатория, подскажет администратор при бронировании: <a href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>, <?php echo esc_html( sz_hours() ); ?>.</p>
	</div>
</section>

<!-- Заявка -->
<section class="sec sec--white" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Вам перезвонить?</h2>
			<p class="muted">Подскажем маршрут, поможем выбрать даты и номер. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Обратный звонок (как добраться)',
				'fields' => array( 'name', 'phone', 'comment' ),
				'button' => 'Перезвоните мне',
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
