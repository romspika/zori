<?php
/** «Смены и цены 2027»: коммерческие цены из КП. */
get_header();
$ys_short = ys_short_shift();
echo ys_page_hero( 'Смены и цены 2027', 'цены', 'Лето 2027: 7 смен с 31 мая по 29 августа. Заезд — по понедельникам, выезд — по воскресеньям.', ys_pick( 'territoriya', 'dvorik' ), 'Территория лагеря «Ясенок»' ); // phpcs:ignore
$ys_st = array( array( 'cal', '7 смен', 'с 31 мая по 29 августа' ), array( 'sun', 'от ' . ys_rub( ys_price_from() ), 'путёвка на 14 дней' ) );
if ( $ys_short ) {
	$ys_st[] = array( 'heart', ys_rub( $ys_short[1][3] ), 'короткая смена на 7 дней' );
}
echo ys_stats_band( $ys_st ); // phpcs:ignore
?>
<section class="prices wrap" id="smeny">
	<div class="head-row">
		<?php echo ys_title( 'Смены и стоимость', array( 'leaf' => true ) ); // phpcs:ignore ?>
		<span class="pill">Лето 2027</span>
	</div>
	<p class="prices__note"><?php echo ys_icon( 'cal', 20 ); // phpcs:ignore ?><?php ys_e( 'Заезд — по понедельникам, выезд — по воскресеньям.' ); ?></p>
	<?php echo ys_shift_table(); // phpcs:ignore ?>
	<div class="prices__foot"><p>Стоимость указана в рублях за одного ребёнка за смену.</p></div>
	<?php echo ys_tip( 'price' ); // phpcs:ignore ?>
</section>
<section class="included wrap" id="vklyucheno">
	<?php echo ys_title( 'В стоимость включено', array( 'rays' => true ) ); // phpcs:ignore ?>
	<?php echo ys_included_block(); // phpcs:ignore ?>
</section>
<section class="faq-wrap wrap" id="voprosy">
	<?php echo ys_title( 'Частые вопросы', array( 'rays' => true ) ); // phpcs:ignore ?>
	<?php echo ys_faq_block(); // phpcs:ignore ?>
</section>
<?php
echo ys_cta_block( 'Едете группой?', 'Забронируйте смену для своей группы: количество мест в каждой смене ограничено. Позвоните или напишите нам — подберём смену и рассчитаем стоимость.' ); // phpcs:ignore
get_footer();
