<?php
/**
 * SPA-зона корпуса № 2.
 */
get_header();
?>
<section class="spa spa--page">
	<div class="wrap spa__in" data-zoom-group>
		<div class="spa__txt">
			<h1>SPA <br>в корпусе</h1>
			<p>На цокольном этаже, на&nbsp;улицу выходить не&nbsp;нужно. Входит в&nbsp;стоимость проживания.</p>
			<a class="btn btn--sand btn--big" href="<?php echo esc_url( ok_book_url() ); ?>">Выбрать даты</a>
		</div>
		<?php if ( ok_has_photo( 'spa-sauna' ) ) : ?><div class="spa__arch"><?php echo ok_zoom( 'spa-sauna', '(max-width:900px) 90vw, 600px', true ); // phpcs:ignore ?></div><?php endif; ?>
		<?php if ( ok_has_photo( 'spa-hamam' ) ) : ?><div class="spa__card"><?php echo ok_zoom( 'spa-hamam', '(max-width:900px) 60vw, 420px', true ); // phpcs:ignore ?></div><?php endif; ?>
	</div>
</section>
<?php
/** Плитка: фото, название, короткий факт. */
$ok_tile = function ( $z, $sizes ) {
	?>
	<figure class="tile" id="<?php echo esc_attr( $z[0] ); ?>">
		<?php echo ok_zoom( $z[1], $sizes ); // phpcs:ignore ?>
		<figcaption><b><?php ok_e( $z[2] ); ?></b><?php if ( $z[3] ) : ?><span><?php ok_e( $z[3] ); ?></span><?php endif; ?></figcaption>
	</figure>
	<?php
};
?>
<section class="wrap zones">
	<h2>Входит в&nbsp;стоимость</h2>
	<div class="tiles tiles--lead" data-zoom-group>
		<?php foreach ( ok_spa_zones() as $i => $z ) { $ok_tile( $z, $i ? '(max-width:640px) 92vw, (max-width:1000px) 46vw, 340px' : '(max-width:1000px) 92vw, 700px' ); } ?>
	</div>
</section>
<section class="wrap zones zones--also">
	<h2>Здесь&nbsp;же</h2>
	<div class="tiles tiles--two" data-zoom-group>
		<?php foreach ( ok_spa_also() as $z ) { $ok_tile( $z, '(max-width:640px) 92vw, (max-width:1400px) 46vw, 690px' ); } ?>
	</div>
</section>
<section class="wrap zones zones--also">
	<h2 id="bilyard">Бильярд и&nbsp;зона отдыха</h2>
	<?php echo ok_mosaic( ok_slots( 'bil-' ), 'hall' ); // phpcs:ignore ?>
	<?php if ( ok_video_by_word( 'холл' ) ) : ?><div class="vbtns"><?php echo ok_video_btn( ok_video_by_word( 'холл' ), 'Видео: холл, бассейн и бильярд' ); // phpcs:ignore ?></div><?php endif; ?>
</section>
<section class="wrap zones zones--also">
	<h2 id="foto">Фото SPA</h2>
	<?php echo ok_mosaic( ok_slots( 'spa-foto-' ), 'hall' ); // phpcs:ignore ?>
</section>
<section class="wrap note">
	<h2>Процедуры и&nbsp;лечение</h2>
	<p>Лечебные программы, грязелечение и&nbsp;другие процедуры проходят в&nbsp;корпусе №&nbsp;1 санатория. Перед посещением сауны, хамама и&nbsp;соляной комнаты посоветуйтесь с&nbsp;врачом: есть противопоказания.</p>
	<a class="more" href="https://san-zori.ru/lechenie/" target="_blank" rel="noopener">Программы лечения<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
</section>
<?php
get_footer();
