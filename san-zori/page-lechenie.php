<?php
/**
 * Страница «Лечение»: программы, грязь, диагностика, каталог процедур (пока — только прайс по лечебной путёвке,
 * см. sz_treatment_open_list), оборудование, соляная пещера, санаторно-курортная карта, противопоказания.
 * Данные — inc/treatment-data.php. Цены процедур — только с галочкой «Показывать цены доп. услуг…» в «Настроить»;
 * цены программ — на странице «Цены» (inc/price-data.php).
 */
get_header();

$programs  = sz_treatment_programs();
$groups    = sz_treatment_groups();
$mud       = sz_treatment_mud();
$diag      = sz_treatment_diag();
$cave      = sz_treatment_cave();
$card      = sz_treatment_card();
$contra    = sz_treatment_contra();
$devices   = sz_treatment_devices();
$url_ceny  = esc_url( home_url( '/ceny/' ) );
$url_ny    = esc_url( home_url( '/novyj-god/' ) );

// Позиции, которых нет в одном из прейскурантов: показываем как есть.
$only_open    = array();
$only_voucher = array();
foreach ( $groups as $g ) {
	foreach ( $g['items'] as $it ) {
		$short = explode( ' — ', $it[0] );
		if ( null === $it[1] ) {
			$only_open[] = $short[0];
		} elseif ( null === $it[2] ) {
			$only_voucher[] = $short[0];
		}
	}
}

/** Названия позиций через «;» для пояснений. */
$join = function ( $list ) {
	$out = array();
	foreach ( $list as $name ) {
		// Со строчной буквы, кроме аббревиатур (УЗИ, ЭКГ): «лечебное плавание», «УЗИ органов…».
		if ( ! preg_match( '/^\p{Lu}{2}/u', $name ) ) {
			$name = mb_strtolower( mb_substr( $name, 0, 1 ) ) . mb_substr( $name, 1 );
		}
		$out[] = esc_html( $name );
	}
	return implode( '; ', $out );
};

$px   = sz_show_extra_prices();
$open = sz_treatment_open_list(); // прейскурант «без лечебной программы» — пока не публикуется

// Цена позиции: по лечебной путёвке (при двух прайсах — одна или две цены).
$both_price = 'sz_treatment_price';
$price_note = $open ? 'Цена одинакова в обоих прейскурантах.' : 'Цены — для проживающих по лечебным путёвкам.';

$pant      = sz_treatment_pant();
$pant_rows = array_values( array_filter( array(
	sz_treatment_find( 'Пантовая ванна' ),
	sz_treatment_find( 'Пантовая мини-сауна' ),
	sz_treatment_find( 'Пантовый гидромассаж' ),
) ) );
$mud_one = sz_treatment_find( 'Грязевые аппликации — 1 зона' );
$mud_all = sz_treatment_find( 'Грязевые аппликации на все зоны' );
$cave_a  = sz_treatment_find( 'Большая «Соляная пещера» — взрослые' );
$cave_c  = sz_treatment_find( 'Большая «Соляная пещера» — дети' );

// Мини-таблица диагностики: консультация, обследование для курорта, ЭКГ (ЭКГ — только во втором прайсе).
$diag_rows = array_values( array_filter( array(
	sz_treatment_find( 'Консультация врача' ),
	sz_treatment_find( 'Обследование для санаторно-курортного' ),
	sz_treatment_find( 'Электрокардиограмма' ),
) ) );
$us_min = 0;
foreach ( $groups as $g ) {
	foreach ( $g['items'] as $it ) {
		if ( 0 === strpos( $it[0], 'УЗИ' ) ) {
			foreach ( $open ? array( $it[1], $it[2] ) : array( $it[1] ) as $p ) {
				if ( is_int( $p ) && ( ! $us_min || $p < $us_min ) ) {
					$us_min = $p;
				}
			}
		}
	}
}
?>

<section class="hero hero--page" aria-label="Лечение в санатории «Касимовские Зори»">
	<div class="hero__img"><?php echo sz_img( 'lechenie-hero', 'Лечение в санатории «Касимовские Зори»', true ); // phpcs:ignore ?></div>
	<div class="wrap hero__in">
		<p class="hero__kicker">Санаторий «Касимовские Зори», берег Оки</p>
		<h1>Лечение</h1>
		<p class="hero__lead">Главное направление — позвоночник, суставы и последствия травм. Лечебная грязь с собственного участка, своя диагностика и <?php echo (int) count( $programs ); ?> лечебных программ.</p>
		<div class="hero__facts"><span><?php echo (int) count( $programs ); ?> лечебных программ</span><span>Сапожковская торфяная грязь</span><span><?php echo (int) sz_treatment_count(); ?> позиций в прейскуранте</span></div>
		<div class="hero__btns">
			<a class="btn btn--sun" href="#katalog"><?php echo $px ? 'Все процедуры и цены' : 'Все процедуры'; ?></a>
			<a class="btn btn--ghost-light" href="#programmy">Подобрать программу</a>
		</div>
	</div>
</section>

<section class="page-head" style="padding-top:32px">
	<div class="wrap">
		<nav class="jump" style="margin-top:0" aria-label="Разделы страницы">
			<a href="#programmy">Программы</a>
			<a href="#gryaz">Лечебная грязь</a>
			<a href="#diagnostika">Диагностика</a>
			<a href="#pantovye">Пантовые ванны</a>
			<a class="hot" href="#katalog"><?php echo $px ? 'Процедуры и цены' : 'Процедуры'; ?></a>
			<a href="#oborudovanie">Оборудование</a>
			<a href="#peshchera">Соляная пещера</a>
			<a href="#karta">Санаторно-курортная карта</a>
			<a href="#protivopokazaniya">Противопоказания</a>
			<a href="#zayavka">Заявка</a>
		</nav>
	</div>
</section>

<!-- Программы -->
<section class="sec" id="programmy">
	<div class="wrap">
		<div class="sec__head">
			<h2>Лечебные программы</h2>
			<p>В каждой программе лечат основное заболевание и укрепляют организм в целом. Объём процедур определяет лечащий врач с учётом показаний и противопоказаний.</p>
		</div>
		<div class="prog-grid">
			<?php foreach ( $programs as $p ) : ?>
				<?php
				$kids    = 'kids' === $p['audience'];
				$details = ! empty( $p['indications'] ) || ! empty( $p['methods'] ) || ! empty( $p['kinds'] ) || ! empty( $p['extra'] ) || ! empty( $p['days'] );
				?>
				<article class="prog" id="programma-<?php echo esc_attr( $p['slug'] ); ?>">
					<p class="prog__tag"><?php
					$tag = array();
					if ( $kids ) {
						$tag[] = 'Для детей 3–14 лет';
					}
					if ( $p['course'] ) {
						$tag[] = ( $kids ? 'курс ' : 'Курс: ' ) . $p['course'];
					}
					echo esc_html( implode( ' · ', $tag ) );
					?></p>
					<h3><?php echo esc_html( $p['name'] ); ?></h3>
					<p class="prog__lead"><?php echo esc_html( $p['lead'] ); ?></p>
					<?php if ( $details ) : ?>
						<details class="prog__more">
							<summary>Показания и процедуры</summary>
							<?php if ( ! empty( $p['indications'] ) ) : ?>
								<p class="prog__h">Показания</p>
								<ul class="bul"><?php foreach ( $p['indications'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
							<?php endif; ?>
							<?php if ( ! empty( $p['methods'] ) ) : ?>
								<p class="prog__h">Методики</p>
								<ul class="bul"><?php foreach ( $p['methods'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
							<?php endif; ?>
							<?php if ( ! empty( $p['days'] ) ) : ?>
								<?php foreach ( $p['days'] as $day => $list ) : ?>
									<p class="prog__h"><?php echo esc_html( $day ); ?></p>
									<ul class="bul"><?php foreach ( $list as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
								<?php endforeach; ?>
							<?php endif; ?>
							<?php if ( ! empty( $p['kinds'] ) ) : ?>
								<p class="prog__h">Виды лечения</p>
								<p><?php echo esc_html( implode( ', ', $p['kinds'] ) ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $p['extra'] ) ) : ?>
								<p class="prog__h">Дополнительно к общему набору</p>
								<ul class="bul"><?php foreach ( $p['extra'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
							<?php endif; ?>
							<?php if ( empty( $p['days'] ) ) : ?>
								<p class="small muted">Объём процедур определяет лечащий врач.</p>
							<?php endif; ?>
						</details>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="note">Лечебные программы — в корпусе №1 (санаторий), с проживанием и трёхразовым питанием «шведский стол». Для них нужна санаторно-курортная карта. Цены всех программ по категориям номеров — на странице <a href="<?php echo $url_ceny; // phpcs:ignore ?>#programmy">«Цены»</a>.</p>
		<div class="cta-row">
			<a class="btn btn--green" href="#zayavka">Подобрать программу</a>
			<a class="btn btn--ghost" href="<?php echo $url_ceny; // phpcs:ignore ?>#programmy">Цены всех программ</a>
			<a class="btn btn--ghost" href="<?php echo $url_ny; // phpcs:ignore ?>">Программы на новогодние каникулы</a>
		</div>
	</div>
</section>

<!-- Грязь -->
<section class="sec sec--white" id="gryaz">
	<div class="wrap">
		<div class="panel-dark mud mud--page">
			<div class="mud__txt">
				<p class="label-sun">Своя лечебная грязь</p>
				<h2>Сапожковская торфяная грязь</h2>
				<p><?php echo esc_html( $mud['lead'] ); ?></p>
				<p><?php echo esc_html( $mud['text'] ); ?></p>
				<p><?php echo esc_html( $mud['how'] ); ?></p>
				<p class="prog__h">Показания</p>
				<ul class="bul"><?php foreach ( $mud['indications'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
				<?php if ( ! $px ) : ?>
					<p class="small">Озокеритотерапия и другие процедуры теплолечения — в <a href="#grp-teplolechenie">каталоге</a>.</p>
				<?php elseif ( $mud_one && $mud_all ) : ?>
					<ul class="lines lines--price lines--dark">
						<li><span>Грязевые аппликации, 1 зона</span><b><?php echo $both_price( $mud_one ); // phpcs:ignore ?></b></li>
						<li><span>Грязевые аппликации на все зоны</span><b><?php echo $both_price( $mud_all ); // phpcs:ignore ?></b></li>
					</ul>
					<p class="small"><?php echo esc_html( $price_note ); ?> Озокеритотерапия и другие процедуры теплолечения — в <a href="#grp-teplolechenie">каталоге</a>.</p>
				<?php endif; ?>
			</div>
			<?php if ( sz_has_img( 'lechenie-gryaz' ) ) : ?><div class="ph"><?php echo sz_img( 'lechenie-gryaz', 'Процедура грязелечения' ); // phpcs:ignore ?></div><?php endif; ?>
		</div>
	</div>
</section>

<!-- Диагностика -->
<section class="sec" id="diagnostika">
	<div class="wrap">
		<div class="sec__head">
			<h2>Своя диагностика</h2>
			<p><?php echo esc_html( $diag['lead'] ); ?></p>
		</div>
		<div class="flex">
			<div class="panel diag" style="align-self:flex-start">
				<h3 class="h3">Что есть в санатории</h3>
				<ul class="lines">
					<?php foreach ( $diag['items'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?>
				</ul>
				<?php if ( sz_has_img( 'lechenie-diagnostika' ) ) : ?><div class="ph" style="aspect-ratio:16/9"><?php echo sz_img( 'lechenie-diagnostika', 'Диагностический кабинет' ); // phpcs:ignore ?></div><?php endif; ?>
			</div>
			<div class="panel" style="flex:1.4 1 420px">
				<h3 class="h3"><?php echo $px ? 'Обследования и цены' : 'Обследования'; ?></h3>
				<?php echo sz_treatment_table( $diag_rows ); // phpcs:ignore ?>
				<?php if ( $us_min && $px ) : ?><p class="small muted">УЗИ — от <?php echo esc_html( sz_fmt( $us_min ) ); ?> ₽ в зависимости от органов. Бесплатно: измерение давления, веса и роста, пульсоксиметрия.</p><?php else : ?><p class="small muted">Бесплатно: измерение давления, веса и роста, пульсоксиметрия.</p><?php endif; ?>
				<a class="btn btn--ghost btn--sm" style="align-self:flex-start" href="#grp-diagnostika">Все обследования и УЗИ</a>
			</div>
		</div>
	</div>
</section>

<!-- Пантовые ванны -->
<section class="sec" id="pantovye" style="padding-top:0">
	<div class="wrap">
		<div class="sec__head">
			<h2>Пантовые ванны</h2>
			<p><?php echo esc_html( $pant['lead'] ); ?></p>
		</div>
		<div class="flex">
			<div class="panel" style="flex:1 1 400px;align-self:flex-start">
				<p class="label-blue">«Дары Арктики»</p>
				<h3 class="h3">Состав</h3>
				<ul class="lines lines--price">
					<?php foreach ( $pant['composition'] as $c ) : ?><li><span><?php echo esc_html( $c[0] ); ?></span><b><?php echo esc_html( $c[1] ); ?></b></li><?php endforeach; ?>
				</ul>
				<?php if ( $pant_rows && $px ) : ?>
					<h3 class="h3" style="margin-top:14px">Цены</h3>
					<ul class="lines lines--price">
						<?php foreach ( $pant_rows as $r ) : ?><li><span><?php echo esc_html( $r[0] ); ?></span><b><?php echo $both_price( $r ); // phpcs:ignore ?></b></li><?php endforeach; ?>
					</ul>
					<p class="small muted"><?php echo $open ? 'Первая цена — по лечебной путёвке, вторая — без лечебной программы.' : 'Цены — для проживающих по лечебным путёвкам.'; ?></p>
				<?php endif; ?>
			</div>
			<div class="panel" style="flex:1.3 1 420px;align-self:flex-start">
				<h3 class="h3">Показания</h3>
				<ul class="bul"><?php foreach ( $pant['indications'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
				<p class="prog__h">Также, по данным производителя, при</p>
				<ul class="bul"><?php foreach ( $pant['also'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
				<p class="small muted">Процедуры назначает врач санатория. Противопоказания — <a href="#protivopokazaniya">в разделе ниже</a>.</p>
				<a class="btn btn--ghost btn--sm" style="align-self:flex-start" href="<?php echo esc_url( home_url( '/lechenie/?q=' . rawurlencode( 'пант' ) ) ); ?>#katalog">Пантовые процедуры в каталоге</a>
			</div>
		</div>
	</div>
</section>

<!-- Каталог процедур -->
<section class="sec sec--white" id="katalog">
	<div class="wrap">
		<div class="sec__head">
			<h2><?php echo $px ? 'Процедуры и цены' : 'Процедуры'; ?></h2>
			<?php if ( $px ) : ?>
				<p>Прейскурант <?php echo $open ? '' : 'для проживающих по лечебным путёвкам '; ?>с 1 февраля 2026 года. Цена — за одну процедуру, в рублях. Курс и число процедур назначает врач санатория.</p>
			<?php elseif ( $open ) : ?>
				<p>Курс и число процедур назначает врач санатория. Процедуры оплачиваются по одному из двух прейскурантов — в таблицах отмечено, в каком из них есть процедура. Стоимость подскажет администратор.</p>
			<?php else : ?>
				<p>Процедуры для проживающих по лечебным путёвкам. Курс и число процедур назначает врач санатория, стоимость подскажет администратор.</p>
			<?php endif; ?>
		</div>

		<?php if ( $open ) : ?>
		<div class="kinds">
			<div class="kind">
				<p class="kind__lbl">Прайс 1</p>
				<h3>По лечебной путёвке</h3>
				<p>Прейскурант для проживающих по лечебным путёвкам.</p>
				<?php if ( $only_voucher ) : ?><p class="small muted">Есть только в этом прайсе: <?php echo $join( $only_voucher ); // phpcs:ignore ?>.</p><?php endif; ?>
				<?php if ( $only_open ) : ?><p class="small muted">Нет в этом прайсе: <?php echo $join( $only_open ); // phpcs:ignore ?>.</p><?php endif; ?>
			</div>
			<div class="kind">
				<p class="kind__lbl">Прайс 2</p>
				<h3>Без лечебной программы</h3>
				<p>Прейскурант для гостей без лечебной программы, которые хотят получить платные процедуры. Документы для этого — в разделе <a href="#karta">«Санаторно-курортная карта»</a>.</p>
				<?php if ( $only_open ) : ?><p class="small muted">Есть только в этом прайсе: <?php echo $join( $only_open ); // phpcs:ignore ?>.</p><?php endif; ?>
				<?php if ( $only_voucher ) : ?><p class="small muted">Нет в этом прайсе: <?php echo $join( $only_voucher ); // phpcs:ignore ?>.</p><?php endif; ?>
			</div>
			<div class="kind kind--help">
				<h3>Не знаете, какой прайс ваш?</h3>
				<p>Администратор подскажет, по какому прейскуранту оплачиваются процедуры в вашем случае.</p>
				<a class="btn btn--green btn--sm" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
			</div>
		</div>
		<?php endif; ?>

		<div class="tr-tools" id="tr-tools" hidden>
			<label class="tr-search" for="tr-q"><span class="sr-only">Найти процедуру по названию</span>
				<input type="search" id="tr-q" placeholder="Найти процедуру, например: ванна" autocomplete="off">
			</label>
			<?php if ( $open ) : ?><div class="tr-view" id="tr-view" role="group" aria-label="<?php echo $px ? 'Какие цены показывать' : 'Какой прейскурант показывать'; ?>">
				<button type="button" class="is-on" aria-pressed="true" data-view="all"><?php echo $px ? 'Обе цены' : 'Оба прейскуранта'; ?></button>
				<button type="button" aria-pressed="false" data-view="voucher">По путёвке</button>
				<button type="button" aria-pressed="false" data-view="open">Без программы</button>
			</div><?php endif; ?>
			<p class="tr-count" id="tr-count" aria-live="polite"></p>
		</div>

		<nav class="jump tr-nav" id="tr-nav" aria-label="Группы процедур">
			<?php foreach ( $groups as $g ) : ?>
				<a href="#grp-<?php echo esc_attr( $g['slug'] ); ?>" data-group="<?php echo esc_attr( $g['slug'] ); ?>"><?php echo esc_html( $g['short'] ); ?> <span><?php echo (int) count( $g['items'] ); ?></span></a>
			<?php endforeach; ?>
		</nav>

		<div class="tr-catalog" id="tr-catalog" data-view="all">
			<?php foreach ( $groups as $g ) : ?>
				<section class="tr-group" id="grp-<?php echo esc_attr( $g['slug'] ); ?>" data-group="<?php echo esc_attr( $g['slug'] ); ?>">
					<h3 class="table-title"><?php echo esc_html( $g['title'] ); ?></h3>
					<?php if ( $g['intro'] ) : ?><p class="table-sub"><?php echo esc_html( $g['intro'] ); ?></p><?php endif; ?>
					<?php if ( 'vodolechenie' === $g['slug'] && sz_has_img( 'lechenie-bochka' ) ) : ?>
						<figure class="tr-photo"><?php echo sz_img( 'lechenie-bochka', 'Кедровая бочка' ); // phpcs:ignore ?><figcaption>Кедровая бочка</figcaption></figure>
					<?php endif; ?>
					<?php echo sz_treatment_table( $g['items'], true ); // phpcs:ignore ?>
				</section>
			<?php endforeach; ?>
			<p class="tr-empty" id="tr-empty" hidden>Ничего не нашлось. Попробуйте другое слово или <button type="button" class="linkbtn" id="tr-reset">покажите все процедуры</button>.</p>
		</div>
		<?php if ( $open && $px ) : ?>
			<p class="note">«Нет в прейскуранте» — этой позиции нет в соответствующем прейскуранте санатория, цену для неё мы не указываем. Уточнить можно у администратора. Цены на сайте справочные.</p>
		<?php elseif ( $open ) : ?>
			<p class="note">«—» — процедуры нет в соответствующем прейскуранте. Стоимость процедур подскажет администратор.</p>
		<?php elseif ( $px ) : ?>
			<p class="note">Цены — для проживающих по лечебным путёвкам, справочные. Уточнить можно у администратора.</p>
		<?php endif; ?>
		<div class="cta-row"><a class="btn btn--green" href="#zayavka">Задать вопрос врачу</a><a class="btn btn--ghost" href="<?php echo $url_ceny; // phpcs:ignore ?>">Все цены санатория</a></div>
	</div>
</section>

<!-- Оборудование -->
<section class="sec" id="oborudovanie">
	<div class="wrap">
		<div class="sec__head">
			<h2>Оборудование</h2>
			<p>Восемь аппаратов, о которых гости спрашивают чаще всего. Назначает процедуры на аппаратах лечащий врач.</p>
		</div>
		<div class="dev-grid">
			<?php foreach ( $devices as $d ) : ?>
				<article class="dev">
					<?php if ( sz_has_img( $d[3] ) ) : ?><div class="ph"><?php echo sz_img( $d[3], $d[1] . ' «' . $d[0] . '»' ); // phpcs:ignore ?></div><?php endif; ?>
					<div class="dev__body">
						<p class="dev__type"><?php echo esc_html( $d[1] ); ?></p>
						<h3>«<?php echo esc_html( $d[0] ); ?>»</h3>
						<p><?php echo esc_html( $d[2] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="note"><?php echo $px ? 'Цены на процедуры' : 'Все процедуры'; ?> — в <a href="#katalog">каталоге</a>.</p>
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
					<p class="small muted"><?php echo esc_html( $price_note ); ?> Соляная пещера входит в путёвку выходного дня и в экспресс-отдых.</p>
				<?php else : ?>
					<p class="small muted">Соляная пещера — в корпусе №1 (санаторий). Входит в путёвку выходного дня и в экспресс-отдых.</p>
				<?php endif; ?>
			</div>
			<?php if ( sz_has_img( 'lechenie-peshchera' ) ) : ?><div class="ph cave__ph"><?php echo sz_img( 'lechenie-peshchera', 'Соляная пещера' ); // phpcs:ignore ?></div><?php endif; ?>
		</div>
	</div>
</section>

<!-- Санаторно-курортная карта -->
<section class="sec" id="karta">
	<div class="wrap">
		<div class="sec__head">
			<h2>Как получить санаторно-курортную карту</h2>
			<p>Для лечебных программ карта обязательна. Оформленную заранее карту приветствуют, но её можно оформить и в санатории.</p>
		</div>
		<ol class="tsteps">
			<li>
				<h3>Убедитесь, что нет противопоказаний</h3>
				<p>Лечение не назначают при состояниях из <a href="#protivopokazaniya">списка ниже</a> (приказ Минздрава РФ от 28.09.2020 № 1029н). Сомневаетесь — спросите администратора.</p>
			</li>
			<li>
				<h3>Соберите документы</h3>
				<ul class="bul"><?php foreach ( $card['docs'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
			</li>
			<li>
				<h3>Сдайте анализы</h3>
				<ul class="bul"><?php foreach ( $card['labs'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
				<p><?php echo esc_html( $card['labs_time'] ); ?></p>
			</li>
			<li>
				<h3>Пройдите осмотр терапевта</h3>
				<p>В санатории вас осмотрит терапевт. Врач назначит обследования, виды лечения и число процедур с учётом диагноза и данных карты.</p>
				<p>Приём врача и процедуры в день заезда — до 16:30.</p>
			</li>
		</ol>
		<div class="flex" style="margin-top:36px">
			<?php $exam = sz_treatment_find( 'Обследование для санаторно-курортного' ); ?>
			<?php if ( $exam ) : ?>
				<div class="panel" style="flex:1 1 320px">
					<h3 class="h3">Обследование в санатории</h3>
					<p><?php echo esc_html( $exam[0] ); ?>.</p>
					<?php if ( $px ) : ?>
						<p class="price"><b><?php echo sz_treatment_cell( $exam[1] ); // phpcs:ignore ?></b></p>
						<p class="small muted"><?php echo $open ? 'Эта позиция есть в прейскуранте для проживающих по лечебным путёвкам. В прейскуранте без лечебной программы её нет.' : 'Для проживающих по лечебным путёвкам.'; ?></p>
					<?php else : ?>
						<p class="small muted"><?php echo $open ? 'Есть только для проживающих по лечебным путёвкам.' : 'Для проживающих по лечебным путёвкам.'; ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $open ) : ?>
			<div class="panel" style="flex:1 1 320px">
				<h3 class="h3">Путёвка без лечения, но нужны процедуры</h3>
				<p>Платные процедуры можно получить и без лечебной программы. Понадобятся:</p>
				<ul class="bul"><?php foreach ( $card['paid_docs'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
			</div>
			<?php endif; ?>
			<div class="panel" style="flex:1 1 320px">
				<h3 class="h3">Без лечения</h3>
				<p>Для проживания без лечения и для путёвки «Лайт» санаторно-курортная карта не нужна: достаточно <?php echo esc_html( $card['no_card'][0] ); ?>.</p>
			</div>
		</div>
	</div>
</section>

<!-- Противопоказания -->
<section class="sec sec--white" id="protivopokazaniya">
	<div class="wrap">
		<div class="sec__head">
			<h2>Противопоказания</h2>
			<p>Желающие получить санаторно-курортное лечение не должны иметь противопоказаний по приказу Минздрава РФ от 28.09.2020 № 1029н. Решение принимает врач санатория.</p>
		</div>
		<div class="contra">
			<div class="panel">
				<h3 class="h3">Лечение не назначают при</h3>
				<ul class="bul"><?php foreach ( $contra['main'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
			</div>
			<div class="panel">
				<h3 class="h3">Также</h3>
				<ul class="bul"><?php foreach ( $contra['notes'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
			</div>
			<div class="panel">
				<h3 class="h3">Озонотерапия не проводится при</h3>
				<ul class="bul"><?php foreach ( $contra['ozone'] as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
			</div>
		</div>
		<p class="note">Имеются противопоказания. Необходима консультация специалиста.</p>
	</div>
</section>

<!-- Заявка -->
<section class="sec" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Вопрос о лечении</h2>
			<p class="muted">Поможем выбрать программу, расскажем про документы и процедуры. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Лечение (страница «Лечение»)',
				'fields' => array( 'name', 'phone', 'treatment', 'comment' ),
				'button' => 'Отправить вопрос',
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

<?php
get_footer();
