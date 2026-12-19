<?php
/** Галерея зимних видов на страницах «Новый год» и «Территория». */
$photos = sz_winter_photos( $args['collection'] );
if ( ! $photos ) {
	return;
}
$park  = 'park' === $args['collection'];
$title = $park ? 'Зимние вечера' : 'Вечер в «Касимовских Зорях»';
$total = count( $photos );
?>
<div class="winter-gallery<?php echo $park ? ' winter-gallery--park' : ''; ?>" id="zimnie-vechera" role="group" aria-labelledby="winter-title">
	<div class="winter-gallery__head">
		<?php if ( $park ) : ?>
			<h3 class="h3" id="winter-title"><?php echo esc_html( $title ); ?></h3>
		<?php else : ?>
			<h2 id="winter-title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( $total > 1 ) : ?>
			<button class="winter-gallery__all" type="button" aria-haspopup="dialog" hidden>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
				Все <?php echo (int) $total; ?> фото
			</button>
		<?php endif; ?>
	</div>
	<div class="winter-gallery__grid">
		<?php foreach ( $photos as $slot => $alt ) : ?>
			<?php
			$large = 'assets/img/large/' . $slot . '.jpg';
			$file  = file_exists( get_theme_file_path( $large ) ) ? $large : 'assets/img/' . $slot . '.jpg';
			?>
			<a href="<?php echo esc_url( get_theme_file_uri( $file ) ); ?>" class="winter-gallery__photo">
				<?php echo sz_img( $slot, $alt, false, $large ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php get_template_part( 'template-parts/photo-viewer', null, array( 'title' => $title, 'total' => $total ) ); ?>
</div>
