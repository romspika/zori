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
	$image = sz_img( $slot, $alt, false, 'assets/img/large/' . $slot . '.jpg' );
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
	<button type="button" class="room-gallery__open" hidden aria-haspopup="dialog" aria-label="<?php echo esc_attr( 'Увеличить фото — ' . $room['name'] ); ?>"></button>
	<?php if ( $images ) : ?>
		<template><?php echo implode( '', $images ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></template>
		<div class="room-gallery__controls room-pager" hidden>
			<button type="button" class="room-gallery__prev" aria-label="Предыдущее фото"></button>
			<span class="room-gallery__count" aria-hidden="true">1 / <?php echo (int) $total; ?></span>
			<button type="button" class="room-gallery__next" aria-label="Следующее фото"></button>
			<span class="room-gallery__status sr-only" aria-live="polite" aria-atomic="true"></span>
		</div>
	<?php endif; ?>
	<dialog class="room-viewer" aria-label="<?php echo esc_attr( 'Фотографии — ' . $room['name'] ); ?>">
		<div class="room-viewer__head">
			<span class="room-viewer__title"><?php echo esc_html( $room['name'] ); ?></span>
			<button type="button" class="room-viewer__close" aria-label="Закрыть просмотр" autofocus>&times;</button>
		</div>
		<div class="room-viewer__stage"></div>
		<div class="room-viewer__foot">
			<p class="room-viewer__caption" aria-live="polite" aria-atomic="true"></p>
			<?php if ( $total > 1 ) : ?>
				<div class="room-pager">
					<button type="button" class="room-gallery__prev" aria-label="Предыдущее фото"></button>
					<span class="room-viewer__count"></span>
					<button type="button" class="room-gallery__next" aria-label="Следующее фото"></button>
				</div>
			<?php endif; ?>
		</div>
	</dialog>
</div>
