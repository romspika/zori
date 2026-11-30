<?php
/**
 * Страница «Цены». Прайсы корпуса № 1 (путёвка «Лайт», лечебные программы) и коттеджей — из inc/price-data.php:
 * там же сроки действия, после которых таблица сама пропадает. Для корпусов № 2 и № 3 цен нет.
 * Цены доп. услуг и отдельных процедур — только с галочкой «Показывать цены доп. услуг…» в «Настроить» (по умолчанию нет).
 */
get_header();

$lite  = sz_price_lite_active();
$ny    = sz_price_ny();
$tr    = sz_price_treatment();
$cot   = sz_price_cottages();
$extra = sz_show_extra_prices();
$month = (int) current_time( 'n' );
?>

<section class="page-head">
	<div class="wrap">
		<h1>Цены</h1>
		<p>Цены на проживание и путёвки санатория «Касимовские Зори». Менеджер подберёт вариант под ваши даты и рассчитает точную стоимость.</p>
		<nav class="jump" aria-label="Разделы цен">
			<?php if ( sz_price_active( $ny['to'] ) ) : ?><a class="hot" href="<?php echo esc_url( home_url( '/novyj-god/#ceny' ) ); ?>">Новый год</a><?php endif; ?>
			<a href="#lait">Путёвка «Лайт»</a>
			<a href="#programmy">Лечебные программы</a>
			<a href="#kottedzhi">Коттеджи</a>
			<a href="#korpus-2">Корпус № 2</a>
			<a href="#dop">Дополнительные услуги</a>
		</nav>
		<?php if ( sz_price_active( $ny['to'] ) ) : ?>
		<div class="ny-strip">
			<p>С 31 декабря по 10 января — <b>новогодние цены</b> на номера, путёвки и коттеджи.</p>
			<a class="btn btn--sun btn--sm" href="<?php echo esc_url( home_url( '/novyj-god/#ceny' ) ); ?>">Новогодние цены</a>
		</div>
		<?php endif; ?>
	</div>
</section>

<section class="price-sec" id="korpus-1">
	<div class="wrap">
		<h2>Корпус № 1 (санаторий)</h2>
		<p class="table-sub">Путёвки с трёхразовым питанием «шведский стол»: завтрак, обед и ужин. Цены в рублях за сутки: за номер — при одно-, двух- и трёхместном размещении, за ребёнка — на основном и дополнительном месте.</p>

		<h3 class="table-title" id="lait">Оздоровительная путёвка «Лайт»</h3>
		<p class="table-sub">Без лечения: проживание, питание, бассейн корпуса № 1 и скандинавская ходьба. Бронирование от 2 суток. Санаторно-курортная карта не нужна.<?php if ( $lite ) : ?> Прайс <?php echo esc_html( sz_price_dates_list( $lite ) ); ?>.<?php endif; ?></p>
		<?php echo sz_price_lite_table(); // phpcs:ignore ?>

		<h3 class="table-title" id="programmy" style="margin-top:40px">Лечебные программы</h3>
		<p class="table-sub">Проживание, питание и процедуры по назначению врача. Нужна санаторно-курортная карта. Цена за номер в сутки, в детских программах — за ребёнка. Прайс <?php echo esc_html( sz_price_dates( $tr['from'], $tr['to'] ) ); ?>.</p>
		<?php if ( sz_price_active( $tr['to'] ) ) : ?>
			<?php echo sz_price_treatment_table( $tr ); // phpcs:ignore ?>
			<p class="note">Имеются противопоказания, необходима консультация специалиста. Что входит в программы — на странице <a href="<?php echo esc_url( home_url( '/lechenie/#programmy' ) ); ?>">«Лечение»</a>.</p>
		<?php else : ?>
			<?php echo sz_price_expired_note(); // phpcs:ignore ?>
		<?php endif; ?>
	</div>
</section>

<section class="price-sec" id="kottedzhi">
	<div class="wrap">
		<h2>Коттеджи</h2>
		<p class="table-sub">Без питания, цена за весь дом в сутки. При заезде от 2 суток — дешевле. Дополнительное место — <?php echo esc_html( sz_fmt( $cot['extra'] ) ); ?>&nbsp;₽ в сутки. Заезд в 14:00, выезд в 12:00. Прайс <?php echo esc_html( sz_price_dates( $cot['from'], $cot['to'] ) ); ?>.</p>
		<?php if ( sz_price_active( $cot['to'] ) ) : ?>
			<div class="acc">
				<?php foreach ( $cot['seasons'] as $si => $season ) : ?>
					<details<?php echo in_array( $month, $season[2], true ) ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $season[0] ); ?><span><?php echo esc_html( $season[1] ); ?></span></summary>
						<div class="table-wrap"><table class="prices">
							<thead><tr><th>Коттедж</th><th class="num">Гостей</th><th class="num">Будни, 1&nbsp;сутки</th><th class="num">Будни, от 2&nbsp;суток</th><th class="num">Выходные, 1&nbsp;сутки</th><th class="num">Выходные, от 2&nbsp;суток</th></tr></thead>
							<tbody>
							<?php foreach ( $cot['rows'] as $c ) : ?>
								<tr><td>№<?php echo (int) $c[0]; ?></td><td class="num"><?php echo (int) $c[1]; ?></td><?php foreach ( $c[ $si + 2 ] as $v ) : ?><td class="num"><?php echo esc_html( sz_price_cell( $v ) ); ?></td><?php endforeach; ?></tr>
							<?php endforeach; ?>
							</tbody>
						</table></div>
					</details>
				<?php endforeach; ?>
			</div>
			<p class="note">Что есть в каждом коттедже — на странице <a href="<?php echo esc_url( home_url( '/prozhivanie/#kottedzhi' ) ); ?>">«Проживание»</a>.</p>
		<?php else : ?>
			<?php echo sz_price_expired_note(); // phpcs:ignore ?>
		<?php endif; ?>
	</div>
</section>

<section class="price-sec" id="korpus-2">
	<div class="wrap">
		<h2>Корпус № 2</h2>
		<p class="table-sub">18 номеров повышенной комфортности в отдельном здании, со своим бассейном, сауной и хамамом. Цены на номера корпуса № 2 подскажет менеджер.</p>
		<div class="btn-row">
			<a class="btn btn--green btn--sm" href="#zayavka">Узнать цену на даты</a>
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/prozhivanie/#korpus-2' ) ); ?>">О корпусе № 2</a>
		</div>
	</div>
</section>

<section class="price-sec" id="dop">
	<div class="wrap">
		<h2>Дополнительные услуги</h2>
		<?php if ( ! $extra ) : ?>
			<p class="table-sub">Бани и СПА, прокат, спортзал и боулинг, залы и зона барбекю, отдельные процедуры и питание для гостей коттеджей оплачиваются отдельно. Стоимость подскажет администратор.</p>
			<div class="btn-row">
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/spa/' ) ); ?>">СПА: бассейн и бани</a>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/chem-zanyatsya/' ) ); ?>">Чем заняться</a>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/meropriyatiya/' ) ); ?>">Мероприятия</a>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/lechenie/#katalog' ) ); ?>">Процедуры</a>
			</div>
		<?php else : ?>
			<p class="table-sub">Цены дополнительных услуг и отдельных процедур — ниже.</p>
		<?php endif; ?>
	</div>
</section>

<?php if ( $extra ) : ?>
<section class="price-sec" id="procedury">
	<div class="wrap">
		<h2>Отдельные процедуры</h2>
		<p class="table-sub">Прейскурант с 1 февраля 2026 года, цена за одну процедуру в рублях. Курс назначает врач санатория. <?php if ( sz_treatment_open_list() ) : ?>Два прайса: «по лечебной путёвке» — для проживающих по лечебным путёвкам, «без лечебной программы» — для гостей без лечебной программы. Что в каких прайсах есть и как найти процедуру<?php else : ?>Цены — для проживающих по лечебным путёвкам. Поиск по процедурам<?php endif; ?> — на странице <a href="<?php echo esc_url( home_url( '/lechenie/#katalog' ) ); ?>">«Лечение»</a>.</p>
		<div class="acc">
			<?php foreach ( sz_treatment_groups() as $group ) : ?>
				<details>
					<summary><?php echo esc_html( $group['title'] ); ?><span><?php echo (int) count( $group['items'] ); ?></span></summary>
					<?php echo sz_treatment_table( $group['items'] ); // phpcs:ignore ?>
				</details>
			<?php endforeach; ?>
		</div>
		<div class="cta-row"><a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/lechenie/#katalog' ) ); ?>">Поиск по процедурам</a></div>
	</div>
</section>

<section class="price-sec" id="banya">
	<div class="wrap">
		<h2>Баня и СПА</h2>
		<p class="table-sub">Простыню и полотенце выдают. Цены в рублях.</p>
		<?php
		$bani = array();
		foreach ( sz_leisure_bani() as $b ) {
			$bani[] = array( $b[1] . ', ' . $b[2], $b[3], $b[4], $b[5] );
		}
		echo sz_simple_table( // phpcs:ignore
			array( 'Услуга', 'До 6 человек', 'Каждый следующий гость', 'Каждый следующий час' ),
			$bani
		);
		?>
		<p class="note">СПА-капсула и соляная пещера — в разделе «Отдельные процедуры».</p>
	</div>
</section>

<section class="price-sec" id="sport-ceny">
	<div class="wrap">
		<h2>Спорт и прокат</h2>
		<?php
		echo sz_simple_table( // phpcs:ignore
			array( 'Спорт', 'Цена' ),
			sz_leisure_rows( 'sport' )
		);
		?>
		<h3 class="table-title" style="margin-top:32px">Прокат зимой</h3>
		<?php
		echo sz_simple_table( // phpcs:ignore
			array( 'Что', 'Цена' ),
			sz_leisure_rows( 'zima' )
		);
		?>
		<h3 class="table-title" style="margin-top:32px">Прокат летом</h3>
		<?php
		echo sz_simple_table( // phpcs:ignore
			array( 'Что', 'Цена' ),
			sz_leisure_rows( 'leto' )
		);
		?>
	</div>
</section>

<section class="price-sec" id="meropriyatiya-ceny">
	<div class="wrap">
		<h2>Мероприятия</h2>
		<?php
		echo sz_simple_table( // phpcs:ignore
			array( 'Услуга', 'Цена' ),
			sz_leisure_rows( 'zaly' )
		);
		?>
	</div>
</section>

<section class="price-sec" id="drugoe">
	<div class="wrap">
		<h2>Другие услуги</h2>
		<h3 class="table-title">Питание отдельно</h3>
		<?php echo sz_simple_table( array( 'Приём пищи', 'Цена' ), sz_leisure_rows( 'pitanie' ) ); // phpcs:ignore ?>
		<h3 class="table-title" style="margin-top:32px">Прочее</h3>
		<?php
		echo sz_simple_table( // phpcs:ignore
			array( 'Услуга', 'Цена' ),
			sz_leisure_rows( 'drugoe' )
		);
		?>
	</div>
</section>

<?php endif; ?>

<section class="sec" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Рассчитать стоимость</h2>
			<p class="muted">Напишите даты и состав гостей — менеджер подберёт вариант и назовёт точную цену.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Расчёт стоимости (страница цен)',
				'fields' => array( 'name', 'phone', 'interest', 'comment' ),
				'button' => 'Рассчитать',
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
