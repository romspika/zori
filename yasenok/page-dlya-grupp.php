<?php
/** «Для групп»: как забронировать и форма заявки. */
get_header();
echo ys_page_hero( 'Отдых для групп', 'групп', 'Принимаем организованные группы детей круглый год. Подберём смену, рассчитаем стоимость для вашей группы и ответим на все вопросы.', ys_pick( 'korpus-2', 'korpus' ), 'Спальный корпус лагеря «Ясенок»' ); // phpcs:ignore
echo ys_stats_band( array( array( 'sun', 'Круглый год', 'у санатория своя котельная' ), array( 'bed', '2–8 мест', 'в номере: расселим группу любого состава' ), array( 'bus', 'Трансфер', 'входит в стоимость' ) ) ); // phpcs:ignore
?>
<section class="wrap text-block">
	<?php echo ys_title( 'Как забронировать смену', array( 'leaf' => true ) ); // phpcs:ignore ?>
	<?php
	echo ys_steps( array( // phpcs:ignore
		array( 'Позвоните или напишите', 'Телефон ' . ys_phone() . ', почта ' . ys_email() . ' или заявка ниже.' ),
		array( 'Подберём смену', 'Летом — одна из семи смен, в учебный год — даты, удобные вашей группе.' ),
		array( 'Рассчитаем стоимость', 'Посчитаем поездку для вашей группы и ответим на все вопросы.' ),
	) );
	?>
	<?php echo ys_tip( 'groups', 'r' ); // phpcs:ignore ?>
</section>
<section class="included wrap" id="vklyucheno">
	<?php echo ys_title( 'В стоимость включено', array( 'rays' => true ) ); // phpcs:ignore ?>
	<?php echo ys_included_block(); // phpcs:ignore ?>
	<p class="more"><a href="<?php echo esc_url( ys_url( 'smeny-i-ceny' ) ); ?>">Смены и цены лета 2027 <?php echo ys_icon( 'go', 18 ); // phpcs:ignore ?></a></p>
</section>
<section class="order wrap" id="zayavka-blok">
	<div class="order__card">
		<div class="order__info">
			<?php echo ys_title( 'Заявка на смену', array( 'mark' => 'смену' ) ); // phpcs:ignore ?>
			<p><?php ys_e( 'Количество мест в каждой смене ограничено. Оставьте телефон — перезвоним, подберём смену и рассчитаем стоимость.' ); ?></p>
			<a class="order__line" href="<?php echo esc_attr( ys_phone_href() ); ?>"><?php echo ys_icon( 'phone', 22 ); // phpcs:ignore ?><?php echo esc_html( ys_phone() ); ?></a>
			<a class="order__line" href="mailto:<?php echo esc_attr( ys_email() ); ?>"><?php echo ys_icon( 'mail', 22 ); // phpcs:ignore ?><?php echo esc_html( ys_email() ); ?></a>
			<?php if ( ys_messengers() ) : ?><div class="msgs msgs--row"><?php echo ys_messenger_links( 30 ); // phpcs:ignore ?></div><?php endif; ?>
		</div>
		<div class="order__form"><?php echo ys_form(); // phpcs:ignore ?></div>
	</div>
</section>
<?php
get_footer();
