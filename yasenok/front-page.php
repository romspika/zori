<?php
/**
 * Главная. Блоки идут в том же порядке, что в коммерческом предложении 2027,
 * в конце — вопросы родителей, «Как добраться» и «Едете группой?» из одобренного макета.
 */
get_header();
$ys_short = ys_short_shift();
$ys_rooms = ys_rooms_text();
$ys_food  = ys_food_text();
$ys_terr  = ys_territory_text();
$ys_pool  = ys_pool_text();
$ys_fun   = ys_leisure();
?>
<section class="hero">
	<div class="hero__in">
		<div class="hero__text">
			<p class="hero__place"><?php echo ys_icon( 'pin', 22 ); // phpcs:ignore ?>Рязанская область</p>
			<svg class="hero__plane" viewBox="0 0 170 90" aria-hidden="true" focusable="false"><path class="hero__trail" d="M8 82c30 4 62-2 80-20 14-14 6-30-8-26-12 4-8 22 10 24 22 2 44-16 56-34"/><path class="hero__paper" d="M128 8l36-6-22 30-5-12zM137 20l-9-12 36-6"/></svg>
			<h1 class="hero__t">Лето в <span class="swoosh">Ясенке<?php echo ys_swoosh(); // phpcs:ignore ?></span></h1>
			<p class="hero__lead"><?php ys_e( 'Отдых для организованных групп детей: проживание, 5-разовое питание, бассейн, медпост и насыщенная программа досуга — всё на одной охраняемой территории.' ); ?></p>
			<div class="hero__btns">
				<a class="btn btn--orange btn--big" href="#smeny">Выбрать смену <?php echo ys_icon( 'go', 20 ); // phpcs:ignore ?></a>
				<a class="hero__more" href="<?php echo esc_url( ys_url( 'dlya-grupp' ) ); ?>">Группы принимаем круглый год</a>
			</div>
		</div>
		<div class="hero__pic">
			<?php echo ys_img( 'hero', 'Дети на территории лагеря «Ясенок» у фонтана', '(max-width: 760px) 100vw, 62vw', true ); // phpcs:ignore ?>
			<span class="badge" aria-hidden="true"><svg viewBox="0 0 120 120"><path class="badge__sun" d="M60 2l7 13 13-8 1 15 15-3-4 14 15 4-10 11 11 10-14 6 6 14-15 1 1 15-14-5-5 14-11-10-10 11-6-14-14 5 1-15-15-1 6-14-14-6 11-10-10-11 15-4-4-14 15 3 1-15 13 8z"/></svg><b>Лето<br>2027</b></span>
		</div>
	</div>
	<?php echo ys_stats_band( ys_stats() ); // phpcs:ignore ?>
</section>

<section class="intro wrap" id="o-lagere">
	<div class="intro__text">
		<?php echo ys_title( 'Приглашаем к сотрудничеству', array( 'leaf' => true ) ); // phpcs:ignore ?>
		<p class="lead"><?php ys_e( 'ООО «АРТ-ГРУПП» приглашает к сотрудничеству по организации отдыха организованных групп детей в 2027 году в детском лагере «Ясенок».' ); ?></p>
		<p><?php ys_e( 'Проживание, 5-разовое питание, бассейн, медицинский пост и насыщенная программа досуга — всё на одной охраняемой территории. Санаторий оснащён собственной котельной, поэтому мы принимаем детские группы круглый год.' ); ?></p>
		<a class="season" href="#smeny">
			<span class="season__ic"><?php echo ys_icon( 'sun', 34 ); // phpcs:ignore ?></span>
			<span><b><?php ys_e( 'Лето 2027: 7 смен с 31 мая по 29 августа' ); ?></b>
			<?php ys_e( 'Путёвка на 14 дней — от ' . ys_rub( ys_price_from() ) . ( $ys_short ? ', короткая смена на 7 дней — ' . ys_rub( $ys_short[1][3] ) : '' ) . '.' ); ?></span>
			<?php echo ys_icon( 'go', 22 ); // phpcs:ignore ?>
		</a>
	</div>
	<div class="intro__pics" data-zoom-group>
		<?php echo ys_polaroid( 'korpus', 'Наш корпус', 'yellow', 'l' ); // phpcs:ignore ?>
		<?php echo ys_polaroid( 'dvorik', 'Наш дворик', 'green', 'r' ); // phpcs:ignore ?>
	</div>
</section>

<?php echo ys_why_block(); // phpcs:ignore ?>

<section class="fun wrap" id="dosug">
	<div class="head-row">
		<?php echo ys_title( 'Досуг и развлечения', array( 'rays' => true ) ); // phpcs:ignore ?>
		<?php echo ys_arrows(); // phpcs:ignore ?>
	</div>
	<p class="lead"><?php ys_e( $ys_fun['lead'] ); ?></p>
	<div class="fun__lists">
		<?php echo ys_checklist( $ys_fun['events'] ); // phpcs:ignore ?>
		<?php echo ys_checklist( $ys_fun['places'] ); // phpcs:ignore ?>
	</div>
	<?php
	$ys_cards = array();
	foreach ( $ys_fun['photos'] as $p ) {
		$ys_cards[] = array( $p[0], $p[1], ys_url( 'programma' ) );
	}
	echo ys_cards( $ys_cards, 'Досуг и развлечения' ); // phpcs:ignore
	echo ys_tip( 'fun', 'r' ); // phpcs:ignore
	?>
</section>

<?php
ob_start();
echo ys_title( 'Бассейн и хамам', array( 'leaf' => true ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_pool['lead'] ); ?></p>
<p><?php ys_e( $ys_pool['more'] ); ?></p>
<p class="more"><a href="<?php echo esc_url( ys_url( 'bassejn' ) ); ?>">Подробнее о бассейне <?php echo ys_icon( 'go', 18 ); // phpcs:ignore ?></a></p>
<?php
echo ys_tip( 'pool' ); // phpcs:ignore
echo ys_split( '<div data-zoom-group>' . ys_polaroid( 'bassejn', 'Крытый бассейн 14 × 4 м', 'green', 'l' ) . '</div>', ob_get_clean(), false, 'bassejn' ); // phpcs:ignore

ob_start();
echo ys_title( 'Номера', array( 'mark' => 'Номера' ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_rooms['lead'] ); ?></p>
<p><?php ys_e( $ys_rooms['size'] ); ?></p>
<p class="list-t">Все номера оснащены:</p>
<?php echo ys_checklist( $ys_rooms['list'] ); // phpcs:ignore ?>
<p class="more"><a href="<?php echo esc_url( ys_url( 'prozhivanie-i-pitanie' ) ); ?>">Проживание и питание <?php echo ys_icon( 'go', 18 ); // phpcs:ignore ?></a></p>
<?php
echo ys_split( '<div data-zoom-group>' . ys_polaroid( 'nomer', 'Номер на двоих', 'yellow', 'r' ) . '</div>', ob_get_clean(), true, 'nomera' ); // phpcs:ignore

echo ys_safety_block( 'Для спокойствия родителей', 'Медкабинет и круглосуточный медицинский пост, круглосуточная охрана и видеонаблюдение территории.' ); // phpcs:ignore

?>
<section class="terr wrap" id="territoriya">
	<div class="terr__card">
		<div class="terr__text">
			<?php echo ys_title( 'Территория', array( 'leaf' => true ) ); // phpcs:ignore ?>
			<p class="lead"><?php ys_e( $ys_terr['lead'] ); ?></p>
			<p class="more"><a href="<?php echo esc_url( ys_url( 'territoriya' ) ); ?>">Подробнее о территории <?php echo ys_icon( 'go', 18 ); // phpcs:ignore ?></a></p>
		</div>
		<div class="terr__list">
			<?php echo ys_checklist( $ys_terr['list'] ); // phpcs:ignore ?>
			<?php echo ys_tip( 'park', 'r' ); // phpcs:ignore ?>
		</div>
	</div>
</section>
<?php
ob_start();
echo ys_title( 'Питание', array( 'mark' => 'Питание' ) ); // phpcs:ignore
?>
<p class="lead"><?php ys_e( $ys_food['lead'] ); ?></p>
<?php echo ys_checklist( $ys_food['list'] ); // phpcs:ignore ?>
<?php
echo ys_tip( 'food', 'r' ); // phpcs:ignore
echo ys_split( '<div data-zoom-group>' . ys_polaroid( 'stolovaya', 'Наша столовая', 'yellow', 'r' ) . '</div>', ob_get_clean(), true, 'pitanie' ); // phpcs:ignore
?>

<section class="prices wrap" id="smeny">
	<div class="head-row">
		<?php echo ys_title( 'Смены и стоимость на 2027 год', array( 'leaf' => true, 'mark' => '2027' ) ); // phpcs:ignore ?>
		<span class="pill">Лето 2027</span>
	</div>
	<p class="prices__note"><?php echo ys_icon( 'cal', 20 ); // phpcs:ignore ?><?php ys_e( 'Заезд — по понедельникам, выезд — по воскресеньям.' ); ?></p>
	<?php echo ys_shift_table(); // phpcs:ignore ?>
	<div class="prices__foot">
		<p>Стоимость указана в рублях за одного ребёнка за смену.</p>
		<a href="#vklyucheno">Что входит в стоимость? <?php echo ys_icon( 'out', 16 ); // phpcs:ignore ?></a>
	</div>
	<?php echo ys_tip( 'price' ); // phpcs:ignore ?>
</section>

<section class="included wrap" id="vklyucheno">
	<?php echo ys_title( 'В стоимость включено', array( 'rays' => true ) ); // phpcs:ignore ?>
	<?php echo ys_included_block(); // phpcs:ignore ?>
</section>

<?php echo ys_gallery_block( 'Фотогалерея лагеря', array( 'sad', 'besedka', 'alleya', 'fontan', 'cvety', 'territoriya', 'bassejn-2', 'trenazher', 'stolovaya-2', 'korpus-3' ) ); // phpcs:ignore ?>

<section class="faq-wrap wrap" id="voprosy">
	<?php echo ys_title( 'Частые вопросы', array( 'rays' => true ) ); // phpcs:ignore ?>
	<?php echo ys_faq_block(); // phpcs:ignore ?>
</section>

<?php echo ys_route_block(); // phpcs:ignore ?>
<?php echo ys_cta_block( 'Едете группой?', 'Забронируйте смену для своей группы: количество мест в каждой смене ограничено. Позвоните или напишите нам — подберём смену, рассчитаем стоимость для вашей группы и ответим на все вопросы.' ); // phpcs:ignore ?>
<?php
get_footer();
