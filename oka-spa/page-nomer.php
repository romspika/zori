<?php
/**
 * Страница одного номера (/nomera/nomer-302/). Данные — inc/rooms-data.php, фото — inc/photos.csv.
 */
get_header();
$n     = ok_current_room();
$r     = ok_room( $n );
$pics  = ok_room_photos( $n );
$alts  = ok_photo_alts();
$GLOBALS['ok_viewer'] = true;
$keys  = array_keys( ok_rooms() );
$i     = array_search( $n, $keys, true );
$prev  = $keys[ ( $i + count( $keys ) - 1 ) % count( $keys ) ];
$next  = $keys[ ( $i + 1 ) % count( $keys ) ];
$facts = array(
	'Площадь' => $r['area'] . ' м²',
	'Кровать' => ok_bed_label( $r['bed'] ),
	'Вид'     => preg_replace( '/^Вид /u', '', ok_view_label( $r['view'] ) ),
	'Балкон'  => $r['balcony'] ? ( 'Балкон' === $r['balcony'] ? 'есть' : preg_replace( array( '/^Балкон, /u', '/ балкон$/u' ), '', $r['balcony'] ) ) : 'нет',
	'Диван'   => $r['sofa'] ? $r['sofa'] : 'нет',
	'Гостей'  => 3 === $r['guests'] ? '2 и дополнительное место на диване' : '2',
);
?>
<article class="one">
	<div class="wrap one__head">
		<p class="crumb"><a href="<?php echo esc_url( home_url( '/nomera/' ) ); ?>">Все номера</a></p>
		<h1>Номер <?php echo (int) $n; ?></h1>
		<p class="one__cat"><?php echo esc_html( $r['cat'] ); ?></p>
	</div>
	<div class="wrap one__grid">
		<div class="gal" data-gallery>
			<?php if ( $pics ) : ?>
				<button type="button" class="gal__main" data-open="0" aria-label="Открыть фото крупно"><?php echo ok_photo( $pics[0], '(max-width:1000px) 92vw, 860px', true ); // phpcs:ignore ?></button>
				<?php if ( count( $pics ) > 1 ) : ?>
				<div class="gal__row" style="--k:<?php echo (int) max( 7, count( $pics ) ); ?>">
					<?php foreach ( $pics as $k => $s ) : ?><button type="button" data-show="<?php echo (int) $k; ?>" data-src="<?php echo esc_url( ok_photo_url( $s ) ); ?>" data-full="<?php echo esc_url( ok_photo_url( $s, true ) ); ?>"<?php echo $k ? '' : ' aria-current="true"'; ?> aria-label="<?php echo esc_attr( $alts[ $s ] ); ?>"><?php echo ok_photo( $s, '160px', false, '' ); // phpcs:ignore ?></button><?php endforeach; ?>
				</div>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( ok_room_videos( $n ) ) : ?><div class="vbtns"><?php foreach ( ok_room_videos( $n ) as $t => $u ) { echo ok_video_btn( $u, $t ); } // phpcs:ignore ?></div><?php endif; ?>
		</div>
		<div class="one__side">
			<p class="one__lead"><?php ok_e( ok_room_lead( $r ) ); ?></p>
			<dl class="facts">
				<?php foreach ( $facts as $k => $v ) : ?><div><dt><?php echo esc_html( $k ); ?></dt><dd><?php ok_e( $v ); ?></dd></div><?php endforeach; ?>
			</dl>
			<div class="one__book">
				<?php $ok_p = ok_room_prices( $r ); ?>
				<?php if ( $ok_p ) : ?>
					<p class="one__price"><?php echo esc_html( $r['price'] ); ?> <small>за&nbsp;человека в&nbsp;сутки, питание и&nbsp;SPA включены</small></p>
					<dl class="seasons"><?php foreach ( $ok_p as $k => $v ) : ?><div><dt><?php echo esc_html( $k ); ?></dt><dd><?php echo esc_html( ok_rub( $v ) ); ?></dd></div><?php endforeach; ?></dl>
					<a class="more" href="<?php echo esc_url( home_url( '/bronirovanie/#ceny' ) ); ?>">Все цены и&nbsp;скидки для детей<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
				<?php else : ?>
					<p class="one__price"><?php echo ok_bnovo_on() ? 'Цена зависит от дат' : 'Цену на ваши даты подскажет менеджер'; ?></p>
				<?php endif; ?>
				<a class="btn btn--terra btn--big" href="<?php echo esc_url( ok_book_url( $n ) ); ?>">Забронировать</a>
				<a class="one__tel" href="<?php echo esc_attr( ok_phone_href() ); ?>"><?php echo esc_html( ok_phone() ); ?></a>
			</div>
		</div>
	</div>
	<div class="wrap lists">
		<?php $ok_in = $r['in']; ?>
		<?php if ( $ok_in ) : ?><div><h2>В&nbsp;этом номере</h2><ul class="plain"><?php foreach ( $ok_in as $x ) : ?><li><?php ok_e( $x ); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
		<div><h2>Есть в&nbsp;каждом номере</h2><ul class="plain"><?php foreach ( ok_room_common() as $x ) : ?><li><?php ok_e( $x ); ?></li><?php endforeach; ?></ul></div>
		<div><h2>Санузел</h2><ul class="plain"><?php foreach ( ok_room_bath( $r ) as $x ) : ?><li><?php ok_e( $x ); ?></li><?php endforeach; ?></ul></div>
	</div>
	<div class="incl"><div class="wrap">
		<h2>Входит в&nbsp;стоимость</h2>
		<div class="incl__grid"><?php foreach ( ok_included() as $x ) : ?><div><h3><?php ok_e( $x[0] ); ?></h3><p><?php ok_e( $x[1] ); ?></p></div><?php endforeach; ?></div>
	</div></div>
	<nav class="wrap pn" aria-label="Другие номера">
		<a href="<?php echo esc_url( ok_room_url( $prev ) ); ?>"><?php echo ok_icon( 'prev' ); // phpcs:ignore ?>Номер <?php echo (int) $prev; ?></a>
		<a href="<?php echo esc_url( ok_room_url( $next ) ); ?>">Номер <?php echo (int) $next; ?><?php echo ok_icon( 'next' ); // phpcs:ignore ?></a>
	</nav>
</article>
<?php
get_footer();
