<?php
/**
 * Страница «Мероприятия»: афиша недели (формат, без дат), экскурсии, как записаться, праздники и залы.
 * Данные — inc/events-data.php; цены залов — из inc/leisure-data.php (те же, что на странице «Цены»).
 */
get_header();

$afisha = sz_events_afisha();
$excurs = sz_events_excursions();
$steps  = sz_events_steps();
$celebr = sz_events_celebrations();
$zaly   = sz_leisure_rows( 'zaly' );
$px     = sz_show_extra_prices(); // цены залов и экскурсий — только с галочкой в «Настроить»
?>

<section class="page-head">
	<div class="wrap">
		<h1>Мероприятия</h1>
		<p>В санатории каждую неделю есть вечерние программы, занятия и экскурсии, а ещё можно устроить свой праздник: свадьбу, юбилей, семейный сбор или конференцию. Расписание меняется, поэтому смотрите афишу на месте или спрашивайте по телефону.</p>
		<nav class="jump" aria-label="Разделы страницы">
			<a href="#afisha">Афиша недели</a>
			<a href="#ekskursii">Экскурсии</a>
			<a href="#zapis">Как записаться</a>
			<a href="#prazdniki">Свой праздник</a>
			<a class="hot" href="#zayavka">Задать вопрос</a>
		</nav>
	</div>
</section>

<section class="sec" id="afisha">
	<div class="wrap">
		<div class="sec__head">
			<h2>Афиша недели</h2>
			<p>Афиша обновляется каждую неделю и висит на досках в корпусе. Вот что в ней бывает.</p>
		</div>
		<div class="fam-grid">
			<?php foreach ( $afisha as $a ) : ?>
				<article class="fam">
					<h3><?php echo esc_html( $a[1] ); ?></h3>
					<p><?php echo esc_html( $a[2] ); ?></p>
					<p class="fam__where"><?php echo esc_html( $a[3] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="note">Дни и время событий меняются от недели к неделе. Точное расписание на ваши даты подскажет администратор.</p>
	</div>
</section>

<section class="sec sec--white" id="ekskursii">
	<div class="wrap">
		<div class="sec__head">
			<h2>Экскурсии</h2>
			<p>Экскурсии платные. В ноябре 2026 года они проходили в субботу и воскресенье в 14:00, в Касимов гостей возят от корпуса № 1.</p>
		</div>
		<div class="fam-grid">
			<?php foreach ( $excurs as $e ) : ?>
				<article class="fam">
					<h3><?php echo esc_html( $e[0] ); ?></h3>
					<p><?php echo esc_html( $e[1] ); ?></p>
					<?php if ( $e[2] && ( $px || false === strpos( $e[2], '₽' ) ) ) : ?>
						<p class="fam__price"><?php echo esc_html( $e[2] ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="note">Цену экскурсии и время отъезда смотрите в афише или уточняйте у администратора. Тропа Кудеяра: <a href="<?php echo esc_url( home_url( '/chem-zanyatsya/#tropa' ) ); ?>">схема и описание точек</a>.</p>
	</div>
</section>

<section class="sec" id="zapis">
	<div class="wrap">
		<div class="sec__head">
			<h2>Как записаться</h2>
			<p>На экскурсии и мероприятия записывают в корпусе, лично.</p>
		</div>
		<ol class="steps">
			<?php foreach ( $steps as $s ) : ?>
				<li>
					<div>
						<h3><?php echo esc_html( $s[0] ); ?></h3>
						<p><?php echo esc_html( $s[1] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<div class="cta-row">
			<a class="btn btn--sun" href="#zayavka">Спросить об экскурсии</a>
		</div>
	</div>
</section>

<section class="sec sec--white" id="prazdniki">
	<div class="wrap">
		<div class="sec__head">
			<h2>Свой праздник или конференция</h2>
			<p>Организуем событие и разместим гостей на территории санатория.</p>
		</div>
		<div class="events">
			<?php foreach ( $celebr as $i => $c ) : ?>
				<div class="event<?php echo ( 0 === $i || 3 === $i ) ? ' event--wide' : ''; ?>">
					<?php echo sz_img( $c[0], $c[1] ); // phpcs:ignore ?>
					<div class="event__card"><h3><?php echo esc_html( $c[1] ); ?></h3><p><?php echo esc_html( $c[2] ); ?></p></div>
				</div>
			<?php endforeach; ?>
		</div>
		<h3 class="table-title" style="margin-top:36px">Залы и площадки</h3>
		<div class="panel">
			<ul class="lines<?php echo $px ? ' lines--price' : ''; ?>">
				<?php foreach ( $zaly as $r ) : ?>
					<li><span><?php echo esc_html( $r[0] ); ?></span><?php if ( $px || false === strpos( $r[1], '₽' ) ) : ?><b><?php echo esc_html( $r[1] ); ?></b><?php endif; ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<p class="note"><?php echo $px ? 'Цены на 2026 год.' : 'Стоимость подскажет администратор.'; ?> Меню банкета и условия бронирования зала обсуждаются отдельно. На Новый год у нас своя <a href="<?php echo esc_url( home_url( '/novyj-god/' ) ); ?>">программа</a>.</p>
		<div class="cta-row"><a class="btn btn--green" href="#zayavka">Обсудить мероприятие</a></div>
	</div>
</section>

<!-- Заявка -->
<section class="sec" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Вопрос о мероприятии</h2>
			<p class="muted">Напишите, что планируете и на какие даты. Администратор перезвонит. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Мероприятия (страница «Мероприятия»)',
				'fields' => array( 'name', 'phone', 'comment' ),
				'button' => 'Отправить вопрос',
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
