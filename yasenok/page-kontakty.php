<?php
/** «Контакты». */
get_header();
echo ys_page_head( 'Контакты' ); // phpcs:ignore
?>
<section class="wrap contacts">
	<a class="contact" href="<?php echo esc_attr( ys_phone_href() ); ?>"><span class="contact__ic"><?php echo ys_icon( 'phone', 26 ); // phpcs:ignore ?></span><span><small>Телефон</small><b><?php echo esc_html( ys_phone() ); ?></b><?php if ( ys_mod( 'ys_hours' ) ) : ?><small><?php echo esc_html( ys_mod( 'ys_hours' ) ); ?></small><?php endif; ?></span></a>
	<a class="contact" href="mailto:<?php echo esc_attr( ys_email() ); ?>"><span class="contact__ic"><?php echo ys_icon( 'mail', 26 ); // phpcs:ignore ?></span><span><small>Почта</small><b><?php echo esc_html( ys_email() ); ?></b></span></a>
	<?php if ( ys_messengers() ) : ?>
		<div class="contact contact--msg"><span class="contact__ic"><?php echo ys_icon( 'heart', 26 ); // phpcs:ignore ?></span><span><small>Мессенджеры</small><span class="msgs msgs--row"><?php echo ys_messenger_links( 30 ); // phpcs:ignore ?></span></span></div>
	<?php endif; ?>
</section>
<?php echo ys_route_block(); // phpcs:ignore ?>
<section class="wrap text-block">
	<h2 class="req__t">Общественным транспортом</h2>
	<p><?php ys_e( 'От Москвы до Рязани — электричкой или автобусом от станции метро «Выхино». Из Рязани — автобусами Рязань — Ухолово, Рязань — Сараи или Рязань — Максы до села Ясенок.' ); ?></p>
	<p><?php ys_e( 'Организованные группы приезжают на трансфере — он входит в стоимость путёвки.' ); ?></p>
</section>
<section class="wrap text-block req">
	<h2 class="req__t">Реквизиты</h2>
	<p><?php echo esc_html( ys_company_line( true ) ); ?></p>
</section>
<?php
echo ys_cta_block(); // phpcs:ignore
get_footer();
