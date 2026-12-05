<?php
/** Фотографии одной категории номеров корпуса №1. */
$cover = $args['cover'];
$room  = $args['room'];
$slots = array( $cover => $room['cover_alt'] );
foreach ( $room['photos'] as $suffix => $alt ) {
	$slots[ $cover . '-' . $suffix ] = $alt;
}
if ( 'room-lyuks' !== $cover ) {
	$slots['room-shared-bathroom'] = 'Душевая кабина, раковина и зеркало в санузле корпуса №1';
}
$slots['room-shared-tableware'] = 'Чайные чашки, стаканы и графин в номерах корпуса №1';

$images = array();
foreach ( $slots as $slot => $alt ) {
	$image = sz_img( $slot, $alt );
	if ( '' !== $image ) {
		$images[] = $image;
	}
}
if ( ! $images ) {
	return;
}
$total = count( $images );
?>
<div class="room-gallery ph" role="group" aria-label="<?php echo esc_attr( 'Фотографии — ' . $room['name'] ); ?>">
	<div class="room-gallery__frame"><?php echo array_shift( $images ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sz_img() экранирует атрибуты. ?></div>
	<?php if ( $images ) : ?>
		<template><?php echo implode( '', $images ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></template>
		<div class="room-gallery__controls" hidden>
			<button type="button" class="room-gallery__prev" aria-label="Предыдущее фото"></button>
			<button type="button" class="room-gallery__next" aria-label="Следующее фото"></button>
			<span class="room-gallery__count" aria-hidden="true">1 / <?php echo (int) $total; ?></span>
			<span class="room-gallery__status sr-only" aria-live="polite" aria-atomic="true"></span>
		</div>
	<?php endif; ?>
</div>
