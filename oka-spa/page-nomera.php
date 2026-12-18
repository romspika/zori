<?php
/**
 * Все номера корпуса с отбором.
 */
get_header();
$ok_filters = array( 'all' => 'Все', 'komfort' => 'Комфорт', 'oka' => 'Вид на Оку', 'balkon' => 'С балконом', 'twin' => 'Две кровати', 'sofa' => 'Диван раскладывается' );
?>
<section class="head">
	<div class="wrap">
		<h1>Номера</h1>
		<p class="head__lead">18 номеров на втором, третьем и&nbsp;четвёртом этажах, в&nbsp;корпусе есть лифт. У&nbsp;каждого своя планировка, мебель и&nbsp;цвет стен.</p>
		<div class="chips" role="group" aria-label="Отобрать номера" data-filter hidden>
			<?php foreach ( $ok_filters as $k => $t ) : ?><button type="button" data-f="<?php echo esc_attr( $k ); ?>" aria-pressed="<?php echo 'all' === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $t ); ?></button><?php endforeach; ?>
		</div>
		<p class="sr" role="status" data-filter-status></p>
	</div>
</section>
<section class="wrap rooms" data-rooms>
	<?php foreach ( array( 2 => 'Второй этаж', 3 => 'Третий этаж', 4 => 'Четвёртый этаж, мансарда' ) as $floor => $title ) : ?>
		<div class="floor" data-floor>
			<h2 class="floor__t"><?php echo esc_html( $title ); ?></h2>
			<div class="grid">
				<?php
				foreach ( ok_rooms() as $n => $r ) :
					if ( $floor !== $r['floor'] ) {
						continue;
					}
					$tags = array_filter( array( 0 === strpos( $r['cat'], 'Комфорт' ) ? 'komfort' : '', 'oka' === $r['view'] ? 'oka' : '', $r['balcony'] ? 'balkon' : '', 'twin' === $r['bed'] ? 'twin' : '', false !== strpos( $r['sofa'], ', раскладывается' ) ? 'sofa' : '' ) );
					?>
					<a class="room" href="<?php echo esc_url( ok_room_url( $n ) ); ?>" data-tags="<?php echo esc_attr( implode( ' ', $tags ) ); ?>">
						<span class="room__pic"><?php echo ok_photo( 'room-' . $n . '-1', '(max-width:640px) 92vw, (max-width:1000px) 46vw, 430px' ); // phpcs:ignore ?></span>
						<span class="room__cap">
							<b>№&nbsp;<?php echo (int) $n; ?></b><span class="room__cat"><?php echo esc_html( $r['cat'] ); ?>, <?php echo (int) $r['area']; ?>&nbsp;м²</span>
							<span class="room__facts"><?php ok_e( ok_view_label( $r['view'] ) . '. ' . ok_bed_label( $r['bed'] ) . ( $r['balcony'] ? '. ' . ( false !== strpos( $r['balcony'], 'общий' ) ? 'Балкон на два номера' : $r['balcony'] ) : '' ) . ( $r['kitchen'] ? '. Кухонная зона' : '' ) . '.' ); ?></span>
							<?php if ( $r['price'] ) : ?><span class="room__price"><?php echo esc_html( $r['price'] ); ?> <small>за&nbsp;человека в&nbsp;сутки</small></span><?php endif; ?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endforeach; ?>
</section>
<section class="wrap tohome">
	<a class="more" href="<?php echo esc_url( home_url( '/o-korpuse/' ) ); ?>">О&nbsp;корпусе: холлы, фонтан, лифт<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
</section>
<?php
get_footer();
