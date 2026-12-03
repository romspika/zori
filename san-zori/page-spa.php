<?php
/**
 * Страница «СПА: бассейны, хаммамы и бани»: три бассейна, баня на воде, хамам, сауна, соляная пещера, СПА-капсула.
 * Данные: inc/leisure-data.php (цены бань), inc/treatment-data.php (пещера, СПА-капсула), inc/spa-data.php (бассейны, подписи).
 */
get_header();

$bani   = sz_leisure_bani();
$info   = sz_spa_bath_info();
$cave   = sz_treatment_cave();
$cave_a = sz_treatment_find( 'Большая «Соляная пещера» — взрослые' );
$cave_c = sz_treatment_find( 'Большая «Соляная пещера» — дети' );
$swim   = sz_treatment_find( 'Лечебное плавание' );
$caps   = array();
foreach ( sz_treatment_groups() as $g ) {
	if ( 'kosmetologiya' === $g['slug'] ) {
		$caps = $g['items'];
	}
}
$min_bath = 0;
foreach ( $bani as $b ) {
	$min_bath = $min_bath ? min( $min_bath, $b[3] ) : $b[3];
}
$url_leis = esc_url( home_url( '/chem-zanyatsya/#bani' ) );
$px       = sz_show_extra_prices(); // цены бань и процедур — только с галочкой в «Настроить»
$cell     = $px ? 'sz_treatment_cell' : 'sz_treatment_mark';
$open     = sz_treatment_open_list(); // прейскурант «без лечебной программы» — пока не публикуется
$col_v    = $open || $px;
$url_lech = esc_url( home_url( '/lechenie/' ) );

// Цена позиции: по лечебной путёвке (при двух прайсах — одна или две цены).
$both_price = 'sz_treatment_price';
?>
<section class="hero hero--page" aria-label="СПА: бассейны, хаммамы и бани в санатории «Касимовские Зори»">
	<div class="hero__img"><?php echo sz_img( 'spa-hero', 'Баня на воде на берегу Оки', true ); // phpcs:ignore ?></div>
	<div class="wrap hero__in">
		<p class="hero__kicker">Санаторий «Касимовские Зори», берег Оки</p>
		<h1>СПА: бассейны, хаммамы и бани</h1>
		<p class="hero__lead">Три плавательных бассейна с саунами и хамамами, русская баня на воде, соляная пещера и СПА-капсула. Бани — для компании до 6 человек.</p>
		<div class="hero__facts"><span>3 плавательных бассейна</span><span>Баня на воде с купелью</span><span><?php echo $px ? 'Бани от ' . esc_html( sz_fmt( $min_bath ) ) . '&nbsp;₽ за компанию' : 'Бани для компании до 6 человек'; // phpcs:ignore ?></span></div>
		<div class="hero__btns">
			<a class="btn btn--sun" href="#bani"><?php echo $px ? 'Бани и цены' : 'Бани'; ?></a>
			<a class="btn btn--ghost-light" href="#zayavka">Записаться</a>
		</div>
	</div>
</section>

<section class="page-head" style="padding-top:32px">
	<div class="wrap">
		<nav class="jump" style="margin-top:0" aria-label="Разделы страницы">
			<a class="hot" href="#basseyn">Бассейны</a>
			<a href="#bani">Бани</a>
			<a href="#peshchera">Соляная пещера</a>
			<a href="#kapsula">СПА-капсула</a>
			<a href="#zayavka">Заявка</a>
		</nav>
	</div>
</section>

<!-- Бассейны -->
<section class="sec sec--white" id="basseyn">
	<div class="wrap">
		<div class="sec__head">
			<h2>Бассейны и что входит в путёвку</h2>
			<p>Три плавательных бассейна — в корпусах № 1 и № 2 и в спортивном комплексе. Бассейн и часть банных процедур входят в некоторые путёвки.</p>
		</div>
		<?php echo sz_pools_band( false ); // phpcs:ignore ?>
		<div class="bas">
			<?php if ( sz_has_img( 'fun-basseyn' ) ) : ?><div class="ph bas__ph"><?php echo sz_img( 'fun-basseyn', 'Большой бассейн в корпусе № 1' ); // phpcs:ignore ?></div><?php endif; ?>
			<div class="bas__txt">
				<ul class="inc">
					<?php foreach ( sz_spa_included() as $x ) : ?>
						<li><b><?php echo esc_html( $x[0] ); ?></b><span><?php echo esc_html( $x[1] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<?php if ( $open && $swim && null !== $swim[2] && $px ) : ?>
					<ul class="lines lines--price">
						<li><span>Лечебное плавание в бассейне, 1 час</span><b><?php echo esc_html( sz_fmt( $swim[2] ) ); ?>&nbsp;₽</b></li>
					</ul>
					<p class="small muted">Цена из прейскуранта «без лечебной программы». Справка о возможности посещать бассейн есть среди документов санаторно-курортной карты, подробности — в разделе «<a href="<?php echo $url_lech; // phpcs:ignore ?>#karta">Санаторно-курортная карта</a>».</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- Бани -->
<section class="sec" id="bani">
	<div class="wrap">
		<div class="sec__head">
			<h2>Бани и сауна</h2>
			<?php if ( $px ) : ?>
				<p>Цена — за всю компанию до 6 человек. Простыню и полотенце выдают. Прайс на дополнительные услуги действует <?php echo esc_html( sz_leisure_period() ); ?>.</p>
			<?php else : ?>
				<p>Для компании до 6 человек. Простыню и полотенце выдают. Цены — на странице <a href="<?php echo esc_url( home_url( '/ceny/#dop' ) ); ?>">«Цены»</a>, свободное время подскажет администратор.</p>
			<?php endif; ?>
		</div>
		<div class="bath-grid">
			<?php foreach ( $bani as $b ) :
				$i = isset( $info[ $b[0] ] ) ? $info[ $b[0] ] : array( 'photo' => '', 'kicker' => '', 'text' => $b[6], 'alt' => $b[1] );
				?>
				<article class="bath" id="<?php echo esc_attr( $b[0] ); ?>">
					<?php if ( $i['photo'] && sz_has_img( $i['photo'] ) ) : ?><div class="ph bath__ph"><?php echo sz_img( $i['photo'], $i['alt'] ); // phpcs:ignore ?></div><?php endif; ?>
					<div class="bath__body">
						<?php if ( $i['kicker'] ) : ?><p class="label-blue"><?php echo esc_html( $i['kicker'] ); ?></p><?php endif; ?>
						<h3><?php echo esc_html( $b[1] ); ?></h3>
						<p><?php echo esc_html( $i['text'] ); ?></p>
						<?php if ( $px ) : ?>
							<p class="bath__price"><b><?php echo esc_html( sz_fmt( $b[3] ) ); ?>&nbsp;₽</b><span><?php echo esc_html( $b[2] ); ?>, до 6 человек</span></p>
							<ul class="lines lines--price">
								<li><span>Каждый следующий гость</span><b><?php echo esc_html( sz_fmt( $b[4] ) ); ?>&nbsp;₽</b></li>
								<li><span>Каждый следующий час</span><b><?php echo esc_html( sz_fmt( $b[5] ) ); ?>&nbsp;₽</b></li>
							</ul>
						<?php else : ?>
							<p class="muted"><?php echo esc_html( $b[2] ); ?>, до 6 человек.</p>
						<?php endif; ?>
						<a class="btn btn--ghost" href="#zayavka">Записаться</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
		$gal = array();
		foreach ( $info as $k => $i ) {
			if ( ! empty( $i['photo2'] ) && sz_has_img( $i['photo2'] ) ) {
				$gal[] = array( $i['photo2'], $i['alt'] );
			}
		}
		if ( $gal ) :
			?>
			<div class="spa-gal">
				<?php foreach ( $gal as $g ) : ?><div class="ph"><?php echo sz_img( $g[0], $g[1] ); // phpcs:ignore ?></div><?php endforeach; ?>
			</div>
		<?php endif; ?>
		<p class="note">Баня на воде — 3 часа, хамам и сауна — 2 часа; дополнительный час оплачивается отдельно. Остальные услуги отдыха — на странице <a href="<?php echo $url_leis; // phpcs:ignore ?>">«Чем заняться»</a>.</p>
	</div>
</section>

<!-- Соляная пещера -->
<section class="sec sec--white" id="peshchera">
	<div class="wrap">
		<div class="band band--sky cave">
			<div class="cave__txt">
				<p class="label-blue">Климатотерапия</p>
				<h2>Большая «Соляная пещера»</h2>
				<p><?php echo esc_html( $cave['text'] ); ?></p>
				<p class="prog__h">Показания</p>
				<ul class="bul"><?php foreach ( $cave['indications'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
				<?php if ( $cave_a && $cave_c && $px ) : ?>
					<ul class="lines lines--price">
						<li><span>Взрослые</span><b><?php echo $both_price( $cave_a ); // phpcs:ignore ?></b></li>
						<li><span>Дети</span><b><?php echo $both_price( $cave_c ); // phpcs:ignore ?></b></li>
					</ul>
				<?php endif; ?>
				<p class="small muted">Соляная пещера — в корпусе №1 (санаторий), входит в путёвку выходного дня и в экспресс-отдых. Противопоказания — в разделе «<a href="<?php echo $url_lech; // phpcs:ignore ?>#protivopokazaniya">Лечение</a>»: перед сеансом лучше проконсультироваться с врачом.</p>
			</div>
			<?php if ( sz_has_img( 'lechenie-peshchera' ) ) : ?><div class="ph cave__ph"><?php echo sz_img( 'lechenie-peshchera', 'Соляная пещера' ); // phpcs:ignore ?></div><?php endif; ?>
		</div>
	</div>
</section>

<!-- СПА-капсула -->
<section class="sec" id="kapsula">
	<div class="wrap">
		<div class="sec__head">
			<h2>СПА-капсула</h2>
			<p>В одной капсуле сразу несколько процедур: душ Виши, вибромассаж, ароматерапия, хромотерапия, паровая баня или инфракрасная сауна. Варианты — с обёртыванием, скрабированием, масками и программа «Детокс».</p>
		</div>
		<div class="kap">
			<?php if ( sz_has_img( 'kosmetologiya' ) ) : ?><div class="ph kap__ph"><?php echo sz_img( 'kosmetologiya', 'СПА-капсула' ); // phpcs:ignore ?></div><?php endif; ?>
			<div class="kap__list">
				<?php if ( $caps ) : ?>
					<div class="table-wrap"><table class="prices tr-table<?php echo $col_v ? '' : ' tr-table--names'; ?>">
						<thead><tr><th>Вариант</th><?php if ( $col_v ) : ?><th class="num"><?php echo $open ? 'По лечебной путёвке' : 'Цена'; ?></th><?php endif; ?><?php if ( $open ) : ?><th class="num">Без лечебной программы</th><?php endif; ?></tr></thead>
						<tbody>
						<?php foreach ( $caps as $c ) :
							$parts = explode( ' — ', $c[0], 2 );
							?>
							<tr>
								<td class="tr-name"><b><?php echo esc_html( $parts[0] ); ?></b><?php if ( isset( $parts[1] ) ) : ?><span class="tr-sub"><?php echo esc_html( $parts[1] ); ?></span><?php endif; ?></td>
								<?php if ( $col_v ) : ?><td class="num" data-label="<?php echo $open ? 'По путёвке' : 'Цена'; ?>"><?php echo $cell( $c[1] ); // phpcs:ignore ?></td><?php endif; ?>
								<?php if ( $open ) : ?><td class="num" data-label="Без программы"><?php echo $cell( $c[2] ); // phpcs:ignore ?></td><?php endif; ?>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table></div>
				<?php endif; ?>
				<p class="small muted"><?php echo $open ? 'Две колонки — два прейскуранта санатория; полный' : ( $px ? 'Цены — для проживающих по лечебным путёвкам. Полный' : 'Для проживающих по лечебным путёвкам. Полный' ); ?> каталог процедур и пояснения — на странице <a href="<?php echo $url_lech; // phpcs:ignore ?>#katalog">«Лечение»</a>.</p>
				<a class="btn btn--green" href="#zayavka">Записаться на СПА-капсулу</a>
			</div>
		</div>
	</div>
</section>

<!-- Заявка -->
<section class="sec sec--white" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Записаться в баню или на процедуру</h2>
			<p class="muted">Укажите, что вас интересует и желаемую дату в комментарии — менеджер перезвонит и подтвердит время. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'СПА (страница «СПА: бассейны, хаммамы и бани»)',
				'fields' => array( 'name', 'phone', 'spa', 'comment' ),
				'button' => 'Отправить заявку',
			) );
			?>
		</div>
		<div class="contact__info">
			<p class="label-sun">Отдел бронирования</p>
			<a class="big" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
			<p><?php echo esc_html( sz_hours() ); ?></p>
			<a href="mailto:<?php echo esc_attr( sz_email() ); ?>"><?php echo esc_html( sz_email() ); ?></a>
			<p><?php echo esc_html( sz_address() ); ?></p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
