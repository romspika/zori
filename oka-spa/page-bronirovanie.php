<?php
/**
 * Бронирование: модуль Bnovo (когда указан UID) или форма заявки, условия заезда, питание.
 */
get_header();
$ok_room = isset( $_GET['nomer'] ) ? (int) $_GET['nomer'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
$ok_room = ok_room( $ok_room ) ? $ok_room : 0;
$ok_on   = ok_bnovo_on();
?>
<section class="head">
	<div class="wrap">
		<h1><?php echo esc_html( ok_book_label() ); ?></h1>
		<?php if ( $ok_on ) : ?>
			<p class="head__lead">Выберите даты и&nbsp;номер. Питание и&nbsp;SPA уже в&nbsp;цене.</p>
		<?php else : ?>
			<p class="head__lead">Укажите даты и&nbsp;телефон: менеджер проверит свободные номера и&nbsp;рассчитает стоимость. Питание и&nbsp;SPA входят в&nbsp;цену.</p>
		<?php endif; ?>
		<?php if ( ok_prices()['rows'] ) : ?><a class="more head__more" href="#ceny"><?php echo esc_html( ok_prices()['title'] ); ?><?php echo ok_icon( 'out' ); // phpcs:ignore ?></a><?php endif; ?>
	</div>
</section>
<?php if ( $ok_on ) : ?>
<section class="wrap"><?php echo ok_bnovo_module(); // phpcs:ignore ?></section>
<?php else : ?>
<section class="wrap book">
	<div class="book__form">
		<?php echo ok_form( array( 'anchor' => 'zayavka', 'topic' => 'Бронирование', 'fields' => array( 'dates', 'guests', 'room', 'name', 'phone', 'comment' ), 'button' => 'Отправить заявку', 'room' => $ok_room ) ); // phpcs:ignore ?>
	</div>
	<div class="book__call">
		<p>Или позвоните</p>
		<a class="book__tel" href="<?php echo esc_attr( ok_phone_href() ); ?>"><?php echo esc_html( ok_phone() ); ?></a>
		<?php if ( ok_mod( 'ok_hours' ) ) : ?><p><?php echo esc_html( ok_mod( 'ok_hours' ) ); ?></p><?php endif; ?>
		<p><a href="mailto:<?php echo esc_attr( ok_email() ); ?>"><?php echo esc_html( ok_email() ); ?></a></p>
	</div>
</section>
<?php endif; ?>
<?php $ok_pr = ok_prices(); ?>
<?php if ( $ok_pr['rows'] ) : ?>
<section class="wrap prices" id="ceny">
	<div class="prices__head">
		<h2><?php echo esc_html( $ok_pr['title'] ); ?></h2>
		<p>За&nbsp;человека в&nbsp;сутки. Трёхразовое питание и&nbsp;SPA в&nbsp;корпусе уже в&nbsp;цене.</p>
	</div>
	<div class="prices__box">
		<table class="ptable">
			<thead><tr><th scope="col">Категория</th><?php foreach ( $ok_pr['seasons'] as $x ) : ?><th scope="col"><?php echo esc_html( $x ); ?></th><?php endforeach; ?></tr></thead>
			<tbody>
				<?php foreach ( $ok_pr['rows'] as $cat => $vals ) : ?>
					<?php $ok_n = array_keys( wp_list_filter( ok_rooms(), array( 'cat' => $cat ) ) ); ?>
					<tr><th scope="row"><?php echo esc_html( $cat ); ?><span><?php echo esc_html( count( $ok_n ) > 3 ? count( $ok_n ) . ' номеров' : ( count( $ok_n ) > 1 ? 'Номера ' : 'Номер ' ) . implode( ' и ', $ok_n ) ); ?></span></th><?php foreach ( $vals as $i => $v ) : ?><td data-s="<?php echo esc_attr( $ok_pr['seasons'][ $i ] ); ?>"><?php echo esc_html( ok_rub( $v ) ); ?></td><?php endforeach; ?></tr>
				<?php endforeach; ?>
				<?php if ( $ok_pr['extra'] ) : ?><tr class="ptable__extra"><th scope="row">Дополнительное место<span><?php $ok_x = array_keys( wp_list_filter( ok_rooms(), array( 'guests' => 3 ) ) ); echo esc_html( 'На диване, в номерах ' . implode( ', ', array_slice( $ok_x, 0, -1 ) ) . ' и ' . end( $ok_x ) ); ?></span></th><?php foreach ( $ok_pr['extra'] as $i => $v ) : ?><td data-s="<?php echo esc_attr( $ok_pr['seasons'][ $i ] ); ?>"><?php echo esc_html( ok_rub( $v ) ); ?></td><?php endforeach; ?></tr><?php endif; ?>
			</tbody>
		</table>
	</div>
	<ul class="plain prices__notes"><?php foreach ( $ok_pr['notes'] as $x ) : ?><li><?php ok_e( $x ); ?></li><?php endforeach; ?></ul>
</section>
<?php endif; ?>
<section class="incl"><div class="wrap">
	<h2>Входит в&nbsp;стоимость</h2>
	<div class="incl__grid"><?php foreach ( ok_included() as $x ) : ?><div><h3><?php ok_e( $x[0] ); ?></h3><p><?php ok_e( $x[1] ); ?></p></div><?php endforeach; ?></div>
</div></section>
<section class="wrap rules">
	<div>
		<h2>Заезд и&nbsp;выезд</h2>
		<dl class="facts">
			<div><dt>Заезд</dt><dd>к&nbsp;13:00, к&nbsp;обеду</dd></div>
			<div><dt>Выезд</dt><dd>до&nbsp;11:00, после завтрака</dd></div>
		</dl>
		<p>Расчётный час не&nbsp;переносится. Можно приехать позже, но&nbsp;пропущенное питание не&nbsp;переносится и&nbsp;не&nbsp;возмещается. Поздний выезд возможен с&nbsp;оплатой дополнительного питания.</p>
	</div>
	<div id="pitanie">
		<h2>Питание</h2>
		<table class="meals">
			<thead><tr><th scope="col">Когда</th><th scope="col">Время</th><th scope="col">Если брать дополнительно</th></tr></thead>
			<tbody><?php foreach ( ok_meals() as $m ) : ?><tr><th scope="row"><?php echo esc_html( $m[0] ); ?></th><td><?php echo esc_html( $m[1] ); ?></td><td><?php ok_e( $m[2] ); ?></td></tr><?php endforeach; ?></tbody>
		</table>
	</div>
</section>
<?php $ok_food = array_filter( array( 'pitanie-stol', 'pitanie-okno', 'pitanie-vypechka' ), 'ok_has_photo' ); ?>
<?php if ( $ok_food ) : ?>
<section class="wrap food" data-zoom-group>
	<?php foreach ( $ok_food as $s ) : ?><figure><?php echo ok_zoom( $s, '(max-width:640px) 92vw, 440px' ); // phpcs:ignore ?></figure><?php endforeach; ?>
</section>
<?php endif; ?>
<?php
get_footer();
