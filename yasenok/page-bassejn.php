<?php
/** «Бассейн и хамам». */
get_header();
$ys_pool = ys_pool_text();
echo ys_page_hero( 'Бассейн и хамам', 'хамам', $ys_pool['lead'], 'bassejn', 'Крытый бассейн лагеря «Ясенок»' ); // phpcs:ignore
echo ys_stats_band( array( array( 'wave', '14 × 4 м', 'крытый бассейн' ), array( 'heart', 'Хамам', 'входит в стоимость путёвки' ), array( 'people', 'Тренажёрный зал', 'есть в санатории' ) ) ); // phpcs:ignore

ob_start();
echo ys_title( 'Плавать можно в любую погоду', array( 'rays' => true ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_pool['more'] ); ?></p>
<p><?php ys_e( 'Бассейн и хамам уже включены в стоимость путёвки — отдельно платить за них не нужно.' ); ?></p>
<p class="more"><a href="<?php echo esc_url( ys_url( 'smeny-i-ceny', 'vklyucheno' ) ); ?>">Что ещё входит в стоимость <?php echo ys_icon( 'go', 18 ); // phpcs:ignore ?></a></p>
<?php
echo ys_tip( 'pool' ); // phpcs:ignore
echo ys_split( '<div data-zoom-group>' . ys_polaroid( ys_pick( 'bassejn-2', 'bassejn' ), 'Крытый бассейн 14 × 4 м', 'green', 'l' ) . '</div>', ob_get_clean() ); // phpcs:ignore

if ( ys_has_photo( 'hamam' ) || ys_has_photo( 'trenazher' ) ) {
	ob_start();
	echo ys_title( 'Хамам и тренажёрный зал', array( 'leaf' => true ) ); // phpcs:ignore
	?>
	<p class="lead"><?php ys_e( 'Хамам, как и бассейн, уже входит в стоимость путёвки.' ); ?></p>
	<p><?php ys_e( 'В санатории есть тренажёрный зал.' ); ?></p>
	<?php
	echo ys_split( '<div data-zoom-group>' . ys_polaroid( ys_pick( 'hamam', 'trenazher' ), null, 'yellow', 'r' ) . '</div>', ob_get_clean(), true ); // phpcs:ignore
}
echo ys_gallery_block( 'Фото бассейна и хамама', array( 'bassejn', 'bassejn-2', 'hamam', 'trenazher' ) ); // phpcs:ignore

echo ys_cta_block(); // phpcs:ignore
get_footer();
