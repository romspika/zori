<?php
/** «Бассейн и хамам». */
get_header();
$ys_pool = ys_pool_text();
echo ys_page_hero( 'Бассейн и хамам', 'хамам', $ys_pool['lead'], 'bassejn', 'Крытый бассейн лагеря «Ясенок»' ); // phpcs:ignore
echo ys_stats_band( array( array( 'wave', '18 × 6 м', 'крытый бассейн' ), array( 'heart', 'Хамам', 'входит в стоимость путёвки' ), array( 'people', 'Тренажёрный зал', 'есть в санатории' ) ) ); // phpcs:ignore

ob_start();
echo ys_title( 'Плавать можно в любую погоду', array( 'rays' => true ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_pool['more'] ); ?></p>
<p><?php ys_e( 'Бассейн и хамам уже включены в стоимость путёвки — отдельно платить за них не нужно.' ); ?></p>
<p class="more"><a href="<?php echo esc_url( ys_url( 'smeny-i-ceny', 'vklyucheno' ) ); ?>">Что ещё входит в стоимость <?php echo ys_icon( 'go', 18 ); // phpcs:ignore ?></a></p>
<?php
echo ys_tip( 'pool' ); // phpcs:ignore
echo ys_split( '<div data-zoom-group>' . ys_polaroid( 'bassejn', 'Крытый бассейн 18 × 6 м', 'green', 'l' ) . '</div>', ob_get_clean() ); // phpcs:ignore

echo ys_cta_block(); // phpcs:ignore
get_footer();
