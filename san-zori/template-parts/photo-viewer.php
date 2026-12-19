<?php
/** Общий лайтбокс галерей номеров, коттеджей и зимних видов. */
$title = $args['title'];
$total = $args['total'];
?>
<dialog class="room-viewer" aria-label="<?php echo esc_attr( 'Фотографии — ' . $title ); ?>">
	<div class="room-viewer__head">
		<span class="room-viewer__title"><?php echo esc_html( $title ); ?></span>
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
