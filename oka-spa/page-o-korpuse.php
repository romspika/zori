<?php
/**
 * О корпусе № 2: здание, холлы, лифт. Фото — inc/photos.csv, слоты fasad, korpus-*, holl-*, etazh-*.
 */
get_header();
?>
<section class="head">
	<div class="wrap">
		<h1>О&nbsp;корпусе</h1>
		<p class="head__lead">Корпус №&nbsp;2 стоит на&nbsp;берегу Оки, на&nbsp;территории санатория «Касимовские Зори». 18&nbsp;номеров на&nbsp;втором, третьем и&nbsp;четвёртом этажах.</p>
	</div>
</section>
<div class="wrap korpus">
	<section class="korpus__main">
		<?php echo ok_mosaic( array_merge( array( 'fasad' ), ok_slots( 'korpus-' ) ), 'three' ); // phpcs:ignore ?>
		<ul class="plain korpus__list">
			<li>Холл с&nbsp;зоной отдыха на&nbsp;первом этаже, мягкая мебель в&nbsp;холлах на&nbsp;каждом этаже.</li>
			<li>Лифт и&nbsp;кулеры с&nbsp;питьевой водой на&nbsp;этажах.</li>
			<li>SPA-зона на&nbsp;цокольном этаже.</li>
			<li>Своя автостоянка и&nbsp;мангальная зона рядом с&nbsp;корпусом.</li>
		</ul>
	</section>
	<section>
		<h2>Холл первого этажа</h2>
		<?php echo ok_mosaic( ok_slots( 'holl-' ), 'hall' ); // phpcs:ignore ?>
	</section>
	<section>
		<h2>На&nbsp;этажах</h2>
		<?php echo ok_mosaic( ok_slots( 'etazh-' ), 'hall' ); // phpcs:ignore ?>
		<?php if ( ok_video_by_word( 'лифт' ) ) : ?><div class="vbtns"><?php echo ok_video_btn( ok_video_by_word( 'лифт' ), 'Видео: лифт и этаж' ); // phpcs:ignore ?></div><?php endif; ?>
	</section>
	<div class="row"><a class="btn btn--terra btn--big" href="<?php echo esc_url( home_url( '/nomera/' ) ); ?>">Выбрать номер</a><a class="btn btn--line btn--big" href="<?php echo esc_url( home_url( '/spa/' ) ); ?>">SPA в&nbsp;корпусе</a></div>
</div>
<?php
get_footer();
