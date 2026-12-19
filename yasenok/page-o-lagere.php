<?php
/** «О лагере»: общее описание и переходы в разделы. */
get_header();
echo ys_page_hero( 'О лагере «Ясенок»', '«Ясенок»', 'Отдых для организованных групп детей: проживание, 5-разовое питание, бассейн, медицинский пост и насыщенная программа досуга — всё на одной охраняемой территории.', ys_pick( 'korpus', 'dvorik' ), 'Спальный корпус лагеря «Ясенок» и фонтан' ); // phpcs:ignore
echo ys_stats_band( ys_stats() ); // phpcs:ignore
?>
<section class="wrap text-block">
	<?php echo ys_title( 'Принимаем группы круглый год', array( 'leaf' => true ) ); // phpcs:ignore ?>
	<p class="lead"><?php ys_e( 'Санаторий «Ясенок» расположен в экологически чистом районе Рязанской области — в селе Ясенок Ухоловского района. Санаторий оснащён собственной котельной, поэтому мы принимаем детские группы круглый год.' ); ?></p>
	<?php echo ys_tip( 'groups' ); // phpcs:ignore ?>
</section>
<section class="wrap sections">
	<div class="head-row">
		<?php echo ys_title( 'Разделы', array( 'rays' => true ) ); // phpcs:ignore ?>
		<?php echo ys_arrows(); // phpcs:ignore ?>
	</div>
	<?php echo ys_cards( array( array( 'nomer', 'Проживание и питание', ys_url( 'prozhivanie-i-pitanie' ) ), array( 'bassejn', 'Бассейн и хамам', ys_url( 'bassejn' ) ), array( ys_pick( 'sad', 'dvorik' ), 'Территория', ys_url( 'territoriya' ) ), array( ys_pick( 'perehod', 'korpus' ), 'Безопасность и медицина', ys_url( 'bezopasnost' ) ) ), 'Разделы о лагере' ); // phpcs:ignore ?>
</section>
<?php echo ys_why_block(); // phpcs:ignore ?>
<?php echo ys_gallery_block( 'Фотогалерея лагеря', array( 'pena', 'dvorik', 'shou', 'nomer', 'sad', 'bassejn', 'hamam', 'stolovaya', 'besedka', 'master', 'alleya', 'trenazher', 'korpus' ) ); // phpcs:ignore ?>
<?php
echo ys_cta_block(); // phpcs:ignore
get_footer();
