<?php
/**
 * Страница «Цены». Данные — из прейскурантов ООО «Касимовские Зори», действующих до 30 декабря 2026 года.
 */
get_header();

// Программы 01.06–30.12.2026 (данные — inc/treatment-data.php): [программа, 1 чел. одноместный стандарт, 2 чел. двухместный стандарт, 2 чел. с видом на Оку, полулюкс 2 чел., люкс 2 чел., ребёнок 3–14 доп. место].
$programs      = array();
$programs_kids = array();
foreach ( sz_treatment_programs() as $tp ) {
	if ( 'kids' === $tp['audience'] ) {
		$programs_kids[] = array( $tp['table_name'], $tp['prices'][0], $tp['prices'][1] );
	} else {
		$programs[] = array_merge( array( $tp['table_name'] ), $tp['prices'] );
	}
}
// Номера с завтраком, ноябрь–декабрь 2026.
$rooms = sz_stay_room_prices();
// Коттеджи: [№, гостей, осень будни, осень выходные, зима будни, зима выходные] — каждая цена [1 сутки, от 2 суток].
$cottages = sz_stay_cottage_prices();
$cot_cell = function ( $p ) {
	return '<td class="num">' . esc_html( sz_fmt( $p[0] ) ) . '<small>от 2 суток ' . esc_html( sz_fmt( $p[1] ) ) . '</small></td>';
};
?>

<section class="page-head">
	<div class="wrap">
		<h1>Цены</h1>
		<p>Цены санатория «Касимовские Зори» до 30 декабря 2026 года. Менеджер подберёт вариант под ваши даты и рассчитает точную стоимость.</p>
		<nav class="jump" aria-label="Разделы цен">
			<a class="hot" href="<?php echo esc_url( home_url( '/novyj-god/#ceny' ) ); ?>">Новый год</a>
			<a href="#programmy">Лечебные программы</a>
			<a href="#nomera">Номера</a>
			<a href="#kottedzhi">Коттеджи</a>
			<a href="#procedury">Процедуры</a>
			<a href="#banya">Баня и СПА</a>
			<a href="#sport-ceny">Спорт и прокат</a>
			<a href="#meropriyatiya-ceny">Мероприятия</a>
			<a href="#drugoe">Другие услуги</a>
		</nav>
		<div class="ny-strip">
			<p>С 31 декабря по 10 января — <b>новогодние цены</b>: номера с завтраком от 5 100 ₽ в сутки, коттеджи от 12 150 ₽.</p>
			<a class="btn btn--sun btn--sm" href="<?php echo esc_url( home_url( '/novyj-god/#ceny' ) ); ?>">Новогодние цены</a>
		</div>
	</div>
</section>

<section class="price-sec" id="programmy">
	<div class="wrap">
		<h2>Лечебные программы</h2>
		<p class="table-sub">1 июня — 30 декабря 2026 года. Цена за номер в сутки: проживание и процедуры по назначению врача. Нужна санаторно-курортная карта.</p>
		<div class="table-wrap"><table class="prices">
			<thead><tr><th>Программа</th><th class="num">1 человек, одноместный стандарт</th><th class="num">2 человека, двухместный стандарт</th><th class="num">2 человека, вид на Оку</th><th class="num">Полулюкс, 2 человека</th><th class="num">Люкс, 2 человека</th><th class="num">Ребёнок 3–14 лет, доп. место</th></tr></thead>
			<tbody>
			<?php foreach ( $programs as $p ) : ?>
				<tr><td><?php echo esc_html( $p[0] ); ?></td><?php for ( $i = 1; $i <= 6; $i++ ) : ?><td class="num"><?php echo esc_html( sz_fmt( $p[ $i ] ) ); ?></td><?php endfor; ?></tr>
			<?php endforeach; ?>
			</tbody>
		</table></div>
		<h3 class="table-title" style="margin-top:32px">Программы для детей 3–14 лет</h3>
		<p class="table-sub">Цена за ребёнка в сутки.</p>
		<?php echo sz_simple_table( array( 'Программа', 'Основное место', 'Дополнительное место' ), $programs_kids ); // phpcs:ignore ?>
		<p class="note">Одного человека в двухместном номере и трёхместные номера менеджер рассчитает отдельно. Имеются противопоказания, необходима консультация специалиста.</p>
	</div>
</section>

<section class="price-sec" id="nomera">
	<div class="wrap">
		<h2>Номера с завтраком</h2>
		<p class="table-sub">Ноябрь — декабрь 2026 года, корпус №1. Цена за номер в сутки.</p>
		<?php echo sz_room_table( $rooms ); // phpcs:ignore ?>
	</div>
</section>

<section class="price-sec" id="kottedzhi">
	<div class="wrap">
		<h2>Коттеджи</h2>
		<p class="table-sub">Без питания, цена за весь дом в сутки. При заезде от 2 суток — дешевле. Дополнительное место — 2 000 ₽ в сутки. Заезд в 14:00, выезд в 12:00.</p>
		<div class="table-wrap"><table class="prices">
			<thead><tr><th>Коттедж</th><th class="num">Гостей</th><th class="num">Ноябрь, будни</th><th class="num">Ноябрь, выходные</th><th class="num">Декабрь, будни</th><th class="num">Декабрь, выходные</th></tr></thead>
			<tbody>
			<?php foreach ( $cottages as $c ) : ?>
				<tr><td>№<?php echo (int) $c[0]; ?></td><td class="num"><?php echo (int) $c[1]; ?></td><?php echo $cot_cell( $c[2] ) . $cot_cell( $c[3] ) . $cot_cell( $c[4] ) . $cot_cell( $c[5] ); // phpcs:ignore ?></tr>
			<?php endforeach; ?>
			</tbody>
		</table></div>
		<p class="note">Цены декабря действуют до 29 декабря. Что есть в каждом коттедже — на странице <a href="<?php echo esc_url( home_url( '/prozhivanie/#kottedzhi' ) ); ?>">«Проживание»</a>.</p>
	</div>
</section>

<section class="price-sec" id="procedury">
	<div class="wrap">
		<h2>Отдельные процедуры</h2>
		<p class="table-sub">Прейскурант с 1 февраля 2026 года, цена за одну процедуру в рублях. Курс назначает врач санатория. Два прайса: «по лечебной путёвке» — для проживающих по лечебным путёвкам, «без лечебной программы» — для гостей без лечебной программы. Что в каких прайсах есть и как найти процедуру — на странице <a href="<?php echo esc_url( home_url( '/lechenie/#katalog' ) ); ?>">«Лечение»</a>.</p>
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
