<?php
/** «Проживание и питание» — по одобренному макету внутренней страницы, тексты из КП. */
get_header();
$ys_rooms = ys_rooms_text();
$ys_food  = ys_food_text();
echo ys_page_hero( 'Проживание и питание', 'питание', 'Комнаты и столовая находятся в одном корпусе. Даже в дождь на завтрак можно идти без куртки.', ys_pick( 'korpus', 'dvorik' ), 'Спальный корпус лагеря «Ясенок» и фонтан' ); // phpcs:ignore
echo ys_stats_band( array( array( 'bed', '2–8 мест', 'в каждом номере' ), array( 'food', 'Питание', '5 раз в день' ), array( 'house', '200 мест', 'в столовой' ) ) ); // phpcs:ignore

ob_start();
echo ys_title( 'Где живут дети', array( 'rays' => true ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_rooms['lead'] ); ?></p>
<p><?php ys_e( $ys_rooms['size'] ); ?></p>
<p class="list-t">Все номера оснащены:</p>
<?php
echo ys_checklist( $ys_rooms['list'] ); // phpcs:ignore
echo ys_tip( 'rooms' ); // phpcs:ignore
echo ys_split( '<div data-zoom-group>' . ys_polaroid( 'nomer', 'Номер на двоих', 'yellow', 'l' ) . '</div>', ob_get_clean(), false, 'nomera' ); // phpcs:ignore

ob_start();
echo ys_title( 'В столовой', array( 'mark' => 'столовой' ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_food['lead'] ); ?></p>
<?php
echo ys_checklist( $ys_food['list'] ); // phpcs:ignore
echo ys_tip( 'food', 'r' ); // phpcs:ignore
echo ys_split( '<div data-zoom-group>' . ys_polaroid( 'stolovaya', 'Наша столовая', 'green', 'r' ) . '</div>', ob_get_clean(), true, 'pitanie' ); // phpcs:ignore

echo ys_gallery_block( 'Номера и столовая', array( 'nomer', 'nomer-2', 'nomer-3', 'stolovaya', 'stolovaya-2' ) ); // phpcs:ignore
echo ys_cta_block(); // phpcs:ignore
get_footer();
