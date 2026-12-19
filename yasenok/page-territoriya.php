<?php
/** «Территория». */
get_header();
$ys_terr = ys_territory_text();
echo ys_page_hero( 'Территория', 'Территория', 'Экологически чистый район Рязанской области, вдали от городской суеты. Территория 3 га огорожена забором и охраняется круглосуточно.', ys_pick( 'dvorik', 'korpus' ), 'Двор лагеря «Ясенок» с фонтаном' ); // phpcs:ignore
echo ys_stats_band( array( array( 'tree', '3 га', 'площадь территории' ), array( 'shield', '24/7', 'охрана и видеонаблюдение' ), array( 'pin', 'Село Ясенок', 'Ухоловский район' ) ) ); // phpcs:ignore

ob_start();
echo ys_title( 'Что есть на территории', array( 'leaf' => true ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_terr['lead'] ); ?></p>
<?php
echo ys_checklist( $ys_terr['list'], 'checks--2' ); // phpcs:ignore
echo ys_tip( 'park' ); // phpcs:ignore
echo ys_split( '<div data-zoom-group>' . ys_polaroid( ys_pick( 'sad', 'korpus' ), null, 'yellow', 'l' ) . '</div>', ob_get_clean() ); // phpcs:ignore

echo ys_gallery_block( 'Фото территории', array( 'alleya', 'besedka', 'cvety', 'sad-2', 'fontan', 'territoriya', 'korpus-3' ) ); // phpcs:ignore
echo ys_route_block(); // phpcs:ignore
echo ys_cta_block(); // phpcs:ignore
get_footer();
