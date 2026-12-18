<?php
/**
 * Главная — по макету, утверждённому заказчиком.
 */
get_header();
$ok_floors = array();
foreach ( ok_rooms() as $n => $r ) {
	$ok_floors[ $r['floor'] ][] = $n;
}
$ok_more = ok_has_prices() ? 'Фото и цена' : 'Фото и описание';
?>
<section class="hero">
	<div class="hero__pic"><?php echo ok_hero(); // phpcs:ignore ?></div>
	<div class="wrap hero__in">
		<p class="hero__who">Ока SPA · Корпус №&nbsp;2</p>
		<h1>На берегу <i>Оки</i></h1>
		<p class="hero__where">на&nbsp;территории санатория <span>«Касимовские Зори»</span></p>
		<p class="hero__lead">18 просторных номеров,<br>собственный SPA и&nbsp;парковка.</p>
	</div>
	<div class="wrap hero__bar"><?php echo ok_datebar( 'datebar--hero' ); // phpcs:ignore ?></div>
</section>

<section class="stay" data-carousel>
	<div class="stay__side">
		<h2>Комфортное проживание</h2>
		<p class="stay__sum">18&nbsp;номеров на&nbsp;трёх этажах</p>
		<div class="picks" role="group" aria-label="Выбрать номер">
			<?php $ok_i = 0; foreach ( $ok_floors as $floor => $nums ) : ?>
				<div class="picks__row">
					<span><?php echo (int) $floor; ?>&nbsp;этаж</span>
					<?php foreach ( $nums as $n ) : ?><button type="button" data-go="<?php echo (int) $ok_i; ?>"<?php echo $ok_i ? '' : ' aria-current="true"'; ?> aria-label="Номер <?php echo (int) $n; ?>"><?php echo (int) $n; ?></button><?php ++$ok_i; endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="stay__foot">
			<div class="arrows">
				<button type="button" data-step="-1" aria-label="Предыдущий номер"><?php echo ok_icon( 'prev' ); // phpcs:ignore ?></button>
				<span><b data-now>1</b> из&nbsp;<?php echo (int) $ok_i; ?></span>
				<button type="button" data-step="1" aria-label="Следующий номер"><?php echo ok_icon( 'next' ); // phpcs:ignore ?></button>
			</div>
			<a class="more" href="<?php echo esc_url( home_url( '/nomera/' ) ); ?>">Все 18 номеров<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
		</div>
	</div>
	<div class="stay__track" data-track tabindex="0" aria-label="Номера">
		<?php foreach ( ok_rooms() as $r ) : ?>
			<a class="slide" href="<?php echo esc_url( ok_room_url( $r['num'] ) ); ?>">
				<span class="slide__pic"><?php echo ok_photo( 'room-' . $r['num'] . '-1', '(max-width:640px) 84vw, (max-width:1000px) 78vw, (max-width:1460px) 52vw, 760px' ); // phpcs:ignore ?></span>
				<span class="slide__cap"><b>Номер <?php echo (int) $r['num']; ?></b><span>· <?php echo (int) $r['floor']; ?>&nbsp;этаж, <?php echo (int) $r['area']; ?>&nbsp;м²<?php echo $r['price'] ? ', ' . esc_html( $r['price'] ) : ''; ?></span><em><?php echo esc_html( $ok_more ); ?><?php echo ok_icon( 'out' ); // phpcs:ignore ?></em></span>
			</a>
		<?php endforeach; ?>
	</div>
	<a class="more stay__all" href="<?php echo esc_url( home_url( '/nomera/' ) ); ?>">Все 18 номеров<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
</section>

<section class="spa">
	<div class="wrap spa__in" data-zoom-group>
		<div class="spa__txt">
			<h2>SPA <br>в корпусе</h2>
			<p>Бассейн, сауна и&nbsp;хамам, джакузи и&nbsp;соляная комната. Входят в&nbsp;стоимость проживания.</p>
			<a class="more more--light" href="<?php echo esc_url( home_url( '/spa/' ) ); ?>">Что есть в&nbsp;SPA<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
		</div>
		<?php if ( ok_has_photo( 'spa-sauna' ) ) : ?><div class="spa__arch"><?php echo ok_zoom( 'spa-sauna', '(max-width:900px) 90vw, 600px' ); // phpcs:ignore ?></div><?php endif; ?>
		<?php if ( ok_has_photo( 'spa-hamam' ) ) : ?><div class="spa__card"><?php echo ok_zoom( 'spa-hamam', '(max-width:900px) 60vw, 420px' ); // phpcs:ignore ?></div><?php endif; ?>
	</div>
	<svg class="waves" viewBox="0 0 560 130" fill="none" stroke="currentColor" aria-hidden="true"><?php for ( $i = 0; $i < 8; $i++ ) : $y = 14 + $i * 13; ?><path d="M-10 <?php echo $y + 6; ?>C70 <?php echo $y - 26 + $i * 2; ?> 130 <?php echo $y - 6; ?> 200 <?php echo $y + 20 - $i * 2; ?>S330 <?php echo $y + 40 - $i * 5; ?> 400 <?php echo $y + 18; ?>S500 <?php echo $y + 4; ?> 570 <?php echo $y + 34 - $i * 2; ?>"/><?php endfor; ?></svg>
</section>

<section class="terr" data-places>
	<div class="wrap terr__in">
		<div class="terr__pic">
			<h2><span>Отдых</span> <span>без забот</span></h2>
			<div class="terr__frame" data-zoom-group>
				<?php foreach ( ok_home_list() as $i => $p ) : if ( ok_has_photo( $p[1] ) ) : ?>
					<span data-place="<?php echo esc_attr( $p[0] ); ?>"<?php echo $i ? '' : ' class="is-on"'; ?>><?php echo ok_zoom( $p[1], '(max-width:900px) 92vw, 840px' ); // phpcs:ignore ?></span>
				<?php endif; endforeach; ?>
			</div>
		</div>
		<ul class="terr__list">
			<?php foreach ( ok_home_list() as $p ) : ?>
				<li><a href="<?php echo esc_url( home_url( $p[3] ) ); ?>" data-for="<?php echo esc_attr( $p[0] ); ?>"><?php echo esc_html( $p[2] ); ?><?php echo ok_icon( 'out' ); // phpcs:ignore ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php $ok_food = ok_mosaic( ok_slots( 'eda-' ), 'food' ); if ( $ok_food ) : ?>
<section class="wrap eat" id="eda">
	<div class="eat__top">
		<h2>Вкусная еда</h2>
		<div>
			<p>«Шведский стол» три раза в&nbsp;день, в&nbsp;зале с&nbsp;видом на&nbsp;Оку. Завтрак, обед и&nbsp;ужин входят в&nbsp;стоимость.</p>
			<a class="more" href="<?php echo esc_url( home_url( '/bronirovanie/#pitanie' ) ); ?>">Время завтрака, обеда и&nbsp;ужина<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
		</div>
	</div>
	<?php echo $ok_food; // phpcs:ignore ?>
</section>
<?php endif; ?>

<section class="healbox">
	<div class="wrap heal">
		<h2><i><span>Лечение</span> в&nbsp;санатории</i></h2>
		<span class="heal__line" aria-hidden="true"></span>
		<a class="more" href="https://san-zori.ru/lechenie/" target="_blank" rel="noopener">Программы лечения<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a>
	</div>
</section>
<?php
get_footer();
