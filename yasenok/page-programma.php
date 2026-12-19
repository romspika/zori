<?php
/** «Программа и досуг». */
get_header();
$ys_fun = ys_leisure();
echo ys_page_hero( 'Программа и досуг', 'досуг', $ys_fun['lead'], 'master', 'Творческий мастер-класс в лагере «Ясенок»' ); // phpcs:ignore
echo ys_stats_band( array( array( 'people', 'Педагоги', 'и аниматоры всю смену' ), array( 'sun', 'Шоу', 'пенные вечеринки, бумажные шоу' ), array( 'heart', 'Мастер-классы', 'творческие и кулинарные' ) ) ); // phpcs:ignore
?>
<section class="wrap fun fun--page">
	<div class="fun__cols">
		<div>
			<?php echo ys_title( 'Чем заняты дети', array( 'rays' => true, 'tag' => 'h2' ) ); // phpcs:ignore ?>
			<?php echo ys_checklist( $ys_fun['events'] ); // phpcs:ignore ?>
		</div>
		<div>
			<?php echo ys_title( 'Где проходят занятия', array( 'leaf' => true, 'tag' => 'h2' ) ); // phpcs:ignore ?>
			<?php echo ys_checklist( $ys_fun['places'] ); // phpcs:ignore ?>
		</div>
	</div>
	<?php echo ys_tip( 'fun', 'r' ); // phpcs:ignore ?>
</section>
<section class="gallery wrap" id="foto">
	<div class="head-row">
		<?php echo ys_title( 'Фотогалерея', array( 'rays' => true ) ); // phpcs:ignore ?>
		<?php echo ys_arrows(); // phpcs:ignore ?>
	</div>
	<?php echo ys_gallery( array( array( 'pena', 'Пенная вечеринка' ), array( 'shou', 'Дискотека и шоу-программа' ), array( 'master', 'Творческий мастер-класс' ) ) ); // phpcs:ignore ?>
</section>
<?php
echo ys_cta_block(); // phpcs:ignore
get_footer();
