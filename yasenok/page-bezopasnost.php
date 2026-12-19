<?php
/** «Безопасность и медицина». */
get_header();
echo ys_page_hero( 'Безопасность и медицина', 'медицина', 'Территория огорожена, охрана и видеонаблюдение работают круглосуточно. В лагере есть медкабинет и медицинский пост 24/7.', ys_pick( 'perehod', 'korpus' ), 'Корпуса лагеря «Ясенок» соединены тёплым переходом' ); // phpcs:ignore
echo ys_stats_band( array( array( 'shield', '24/7', 'охрана и видеонаблюдение' ), array( 'med', '24/7', 'медицинский пост' ), array( 'tree', '3 га', 'огороженная территория' ) ) ); // phpcs:ignore
?>
<section class="wrap text-block">
	<?php echo ys_title( 'Для спокойствия родителей', array( 'leaf' => true ) ); // phpcs:ignore ?>
	<p class="lead"><?php ys_e( 'Дети живут в трёхэтажном спальном корпусе, который соединён с лечебным корпусом тёплым переходом. Медкабинет и круглосуточный медицинский пост, круглосуточная охрана и видеонаблюдение территории.' ); ?></p>
	<?php echo ys_tip( 'safe' ); // phpcs:ignore ?>
</section>
<?php
echo ys_safety_block(); // phpcs:ignore
?>
<section class="faq-wrap wrap">
	<?php echo ys_title( 'Частые вопросы', array( 'rays' => true ) ); // phpcs:ignore ?>
	<?php echo ys_faq_block(); // phpcs:ignore ?>
</section>
<?php
echo ys_cta_block(); // phpcs:ignore
get_footer();
