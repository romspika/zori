<?php
/**
 * На территории санатория.
 */
get_header();
?>
<div data-zoom-group>
<section class="pichead">
	<div class="pichead__pic"><?php echo ok_zoom( 'terr-rotonda', '100vw', true ); // phpcs:ignore ?></div>
	<div class="wrap pichead__box"><h1>На территории санатория</h1><p>Корпус №&nbsp;2 стоит у&nbsp;реки. Рядом ротонда, пляж, зона барбекю и&nbsp;баня на&nbsp;воде, в&nbsp;центре территории яблоневый сад.</p></div>
</section>
<div class="wrap places">
	<?php foreach ( ok_places() as $p ) : ?>
		<section class="place<?php echo $p[1] && ok_has_photo( $p[1] ) ? '' : ' place--text'; ?>" id="<?php echo esc_attr( $p[0] ); ?>">
			<?php if ( $p[1] && ok_has_photo( $p[1] ) ) : ?><div class="place__pic"><?php echo ok_zoom( $p[1], '(max-width:900px) 92vw, 760px' ); // phpcs:ignore ?></div><?php endif; ?>
			<div class="place__txt">
				<h2><?php ok_e( $p[2] ); ?></h2>
				<p><?php ok_e( $p[3] ); ?></p>
				<?php if ( isset( $p[5] ) ) : ?><a class="more" href="<?php echo esc_url( home_url( $p[4] ) ); ?>"><?php ok_e( $p[5] ); echo ok_icon( 'out' ); // phpcs:ignore ?></a>
				<?php else : ?><a class="more" href="<?php echo esc_url( $p[4] ); ?>" target="_blank" rel="noopener">Подробнее на&nbsp;сайте санатория<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a><?php endif; ?>
			</div>
		</section>
	<?php endforeach; ?>
</div>
</div>
<section class="incl"><div class="wrap">
	<h2>Лечение и&nbsp;прокат</h2>
	<div class="incl__grid incl__grid--3">
		<div><h3>Лечение</h3><p>Программы и&nbsp;процедуры санатория доступны гостям корпуса №&nbsp;2.</p><a class="more" href="https://san-zori.ru/lechenie/" target="_blank" rel="noopener">Программы лечения<?php echo ok_icon( 'out' ); // phpcs:ignore ?></a></div>
		<div><h3>Зимой</h3><p>Напрокат: лыжи с&nbsp;ботинками, коньки, ватрушки и&nbsp;санки.</p></div>
		<div><h3>Летом</h3><p>Напрокат: велосипеды, ролики, самокаты, гребные лодки и&nbsp;снасти для рыбалки.</p></div>
	</div>
</div></section>
<?php
get_footer();
