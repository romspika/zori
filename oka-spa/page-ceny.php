<?php
/**
 * Цены. Таблица — ok_prices() в inc/stay-data.php, номера по категориям — inc/rooms-data.php.
 */
get_header();
$ok_pr = ok_prices();
?>
<section class="head">
	<div class="wrap">
		<h1><?php echo esc_html( $ok_pr['title'] ? $ok_pr['title'] : 'Цены' ); ?></h1>
		<p class="head__lead">За&nbsp;человека в&nbsp;сутки. Трёхразовое питание и&nbsp;SPA в&nbsp;корпусе уже в&nbsp;цене.</p>
	</div>
</section>
<?php if ( $ok_pr['rows'] ) : ?>
<section class="wrap prices" id="ceny">
	<table class="ptable">
		<thead><tr><th scope="col">Категория</th><?php foreach ( $ok_pr['seasons'] as $x ) : ?><th scope="col"><?php echo esc_html( $x ); ?></th><?php endforeach; ?></tr></thead>
		<tbody>
			<?php foreach ( $ok_pr['rows'] as $cat => $vals ) : ?>
				<?php $ok_n = array_keys( wp_list_filter( ok_rooms(), array( 'cat' => $cat ) ) ); ?>
				<tr><th scope="row"><?php echo esc_html( $cat ); ?><span><?php echo ok_room_links( $ok_n ); // phpcs:ignore ?></span></th><?php foreach ( $vals as $i => $v ) : ?><td data-s="<?php echo esc_attr( $ok_pr['seasons'][ $i ] ); ?>"><?php echo esc_html( ok_rub( $v ) ); ?></td><?php endforeach; ?></tr>
			<?php endforeach; ?>
			<?php if ( $ok_pr['extra'] ) : ?><tr class="ptable__extra"><th scope="row">Дополнительное место<span><?php $ok_x = array_keys( wp_list_filter( ok_rooms(), array( 'guests' => 3 ) ) ); echo esc_html( 'На диване, в номерах ' . implode( ', ', array_slice( $ok_x, 0, -1 ) ) . ' и ' . end( $ok_x ) ); ?></span></th><?php foreach ( $ok_pr['extra'] as $i => $v ) : ?><td data-s="<?php echo esc_attr( $ok_pr['seasons'][ $i ] ); ?>"><?php echo esc_html( ok_rub( $v ) ); ?></td><?php endforeach; ?></tr><?php endif; ?>
		</tbody>
	</table>
	<ul class="plain prices__notes"><?php foreach ( $ok_pr['notes'] as $x ) : ?><li><?php ok_e( $x ); ?></li><?php endforeach; ?></ul>
	<div class="row"><a class="btn btn--terra btn--big" href="<?php echo esc_url( ok_book_url() ); ?>">Забронировать</a><a class="btn btn--line btn--big" href="<?php echo esc_url( home_url( '/nomera/' ) ); ?>">Выбрать номер</a></div>
</section>
<?php else : ?>
<section class="wrap prices"><p>Цены на&nbsp;ваши даты подскажет менеджер: <a href="<?php echo esc_attr( ok_phone_href() ); ?>"><?php echo esc_html( ok_phone() ); ?></a>.</p></section>
<?php endif; ?>
<section class="incl"><div class="wrap">
	<h2>Входит в&nbsp;стоимость</h2>
	<div class="incl__grid"><?php foreach ( ok_included() as $x ) : ?><div><h3><?php ok_e( $x[0] ); ?></h3><p><?php ok_e( $x[1] ); ?></p></div><?php endforeach; ?></div>
</div></section>
<section class="wrap rules">
	<div>
		<h2>Питание сверх включённого</h2>
		<p>Например, обед, если выезжаете после 11:00.</p>
	</div>
	<div>
		<table class="meals">
			<thead><tr><th scope="col">Когда</th><th scope="col">Время</th><th scope="col">Стоимость</th></tr></thead>
			<tbody><?php foreach ( ok_meals() as $m ) : ?><tr><th scope="row"><?php echo esc_html( $m[0] ); ?></th><td><?php echo esc_html( $m[1] ); ?></td><td><?php ok_e( $m[2] ); ?></td></tr><?php endforeach; ?></tbody>
		</table>
		<a class="more head__more" href="<?php echo esc_url( home_url( '/bronirovanie/#pitanie' ) ); ?>">Заезд, выезд и&nbsp;время питания<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
	</div>
</section>
<?php
get_footer();
