<?php
/**
 * Повторяющиеся блоки: иконки, фото, заголовки, полароиды, подсказки мальчика, таблица смен,
 * вопросы, «Как добраться», призыв «Едете группой?».
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Иконки (линейные, как в макете) ---------- */
function ys_icon( $name, $size = 20 ) {
	$p = array(
		'tree'   => '<path d="M12 21v-7.5"/><path d="M12 15.5l-3-2.5M12 17l3-2.5"/><path d="M8.2 17.5H6.5a4 4 0 0 1-1.3-7.8A5 5 0 0 1 12 4a5 5 0 0 1 6.8 5.7 4 4 0 0 1-1.3 7.8h-1.7"/>',
		'food'   => '<circle cx="13.5" cy="12" r="6.3"/><circle cx="13.5" cy="12" r="3.6"/><path d="M3 3.5v4.2a1.6 1.6 0 0 0 3.2 0V3.5M4.6 3.5v17M21.3 3.5c-1.6.8-2 3-2 5.2 0 1.5.8 2.3 2 2.3v9.5"/>',
		'wave'   => '<path d="M2.5 7.5c1.6 0 1.6-1.5 3.2-1.5s1.6 1.5 3.2 1.5 1.6-1.5 3.1-1.5 1.6 1.5 3.2 1.5 1.6-1.5 3.2-1.5 1.6 1.5 3.1 1.5"/><path d="M2.5 12.5c1.6 0 1.6-1.5 3.2-1.5s1.6 1.5 3.2 1.5 1.6-1.5 3.1-1.5 1.6 1.5 3.2 1.5 1.6-1.5 3.2-1.5 1.6 1.5 3.1 1.5"/><path d="M2.5 17.5c1.6 0 1.6-1.5 3.2-1.5s1.6 1.5 3.2 1.5 1.6-1.5 3.1-1.5 1.6 1.5 3.2 1.5 1.6-1.5 3.2-1.5 1.6 1.5 3.1 1.5"/>',
		'shield' => '<path d="M12 2.8l7.5 3v5.6c0 4.6-3.1 8.4-7.5 9.8-4.4-1.4-7.5-5.2-7.5-9.8V5.8z"/><path d="M8.6 12.1l2.4 2.4 4.6-4.8"/>',
		'people' => '<circle cx="9" cy="8" r="3.2"/><path d="M3.2 19.5c.5-3.6 2.8-5.6 5.8-5.6s5.3 2 5.8 5.6"/><circle cx="17" cy="9.3" r="2.5"/><path d="M15.6 14.2c2.6-.3 4.6 1.4 5.2 4.6"/>',
		'bed'    => '<path d="M3 19.5V6M3 15.5h18v4M21 15.5v-3.5a3 3 0 0 0-3-3h-6.5v6.5"/><circle cx="7.2" cy="11.6" r="2.1"/>',
		'med'    => '<rect x="3" y="7" width="18" height="13" rx="2.5"/><path d="M9 7V5.2A1.7 1.7 0 0 1 10.7 3.5h2.6A1.7 1.7 0 0 1 15 5.2V7M12 10.5v6M9 13.5h6"/>',
		'sun'    => '<circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.3M12 19.2v2.3M2.5 12h2.3M19.2 12h2.3M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6"/>',
		'pin'    => '<path d="M12 21.2s-6.8-6.1-6.8-11.4a6.8 6.8 0 0 1 13.6 0c0 5.3-6.8 11.4-6.8 11.4z"/><circle cx="12" cy="9.8" r="2.4"/>',
		'phone'  => '<path d="M6.6 3.5h2.6l1.4 4.3-2 1.4a12 12 0 0 0 6.2 6.2l1.4-2 4.3 1.4v2.6a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.6 5.7a2 2 0 0 1 2-2.2z"/>',
		'mail'   => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3.8 6.5L12 13l8.2-6.5"/>',
		'check'  => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'go'     => '<path d="M4 12h15.5M13.5 6l6 6-6 6"/>',
		'out'    => '<path d="M6.5 17.5L17.5 6.5M8.5 6.5h9v9"/>',
		'prev'   => '<path d="M19.5 12H4.5M10.5 6l-6 6 6 6"/>',
		'next'   => '<path d="M4.5 12h15M13.5 6l6 6-6 6"/>',
		'down'   => '<path d="M6 9.5l6 6 6-6"/>',
		'up'     => '<path d="M5 15l7-7 7 7"/>',
		'plus'   => '<path d="M12 6v12M6 12h12"/>',
		'close'  => '<path d="M5.5 5.5l13 13M18.5 5.5l-13 13"/>',
		'leaf'   => '<path d="M5 19C5 10 10 5 20 4c-.5 9.5-5.5 15-15 15z"/><path d="M5 19l8.5-8.5"/>',
		'bus'    => '<rect x="4" y="3.5" width="16" height="14" rx="3"/><path d="M4 11h16M7.5 17.5v2.5M16.5 17.5v2.5"/><circle cx="8" cy="14.3" r=".6"/><circle cx="16" cy="14.3" r=".6"/>',
		'cal'    => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 9.8h17M8 2.8v4M16 2.8v4"/>',
		'house'  => '<path d="M3.5 11L12 3.8l8.5 7.2"/><path d="M5.5 9.5v11h13v-11"/><path d="M10 20.5v-5.5h4v5.5"/><path d="M9 11.5h1.6M13.4 11.5H15"/>',
		'heart'  => '<path d="M12 20s-7.5-4.4-7.5-10A4.3 4.3 0 0 1 12 7.3 4.3 4.3 0 0 1 19.5 10c0 5.6-7.5 10-7.5 10z"/>',
	);
	return '<svg class="ic ic--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="' . (int) $size . '" height="' . (int) $size . '" aria-hidden="true" focusable="false">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

/* ---------- Фото ---------- */
/**
 * Таблица фото — inc/photos.csv (слот, источник, подпись). Файлы кладёт build_yasenok.py в assets/img/:
 * «слот.webp» (до 960 px) и «слот-l.webp» (до 1600 px). Нет файла — фото просто не показывается.
 */
function ys_photo_alts() {
	static $a = null;
	if ( null === $a ) {
		$a = array();
		$f = fopen( get_theme_file_path( 'inc/photos.csv' ), 'r' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		while ( $f && false !== ( $row = fgetcsv( $f, 0, ',', '"', '' ) ) ) {
			if ( 'slot' !== $row[0] && isset( $row[2] ) ) {
				$a[ $row[0] ] = $row[2];
			}
		}
		if ( $f ) {
			fclose( $f ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
	}
	return $a;
}
function ys_has_photo( $slot ) {
	return '' !== (string) $slot && file_exists( get_theme_file_path( 'assets/img/' . $slot . '.webp' ) );
}
/** Подпись слота из таблицы. */
function ys_alt( $slot ) {
	$a = ys_photo_alts();
	return $a[ $slot ] ?? '';
}
/** Первый слот из списка, для которого есть файл: ys_pick( 'perehod', 'korpus' ). */
function ys_pick( ...$slots ) {
	foreach ( $slots as $s ) {
		if ( ys_has_photo( $s ) ) {
			return $s;
		}
	}
	return '';
}
/** Только слоты с файлами, порядок сохраняется. */
function ys_existing( $slots ) {
	return array_values( array_filter( $slots, 'ys_has_photo' ) );
}
/** Адрес файла с меткой версии или пустая строка. $large — копия до 1600 px. */
function ys_img_url( $slot, $large = false ) {
	$rel = 'assets/img/' . $slot . ( $large ? '-l' : '' ) . '.webp';
	$p   = get_theme_file_path( $rel );
	if ( $large && ! file_exists( $p ) ) {
		return ys_img_url( $slot );
	}
	return file_exists( $p ) ? get_theme_file_uri( $rel ) . '?v=' . filemtime( $p ) : '';
}
/** <img> с двумя размерами. $sizes — подсказка браузеру, какой ширины будет фото. */
function ys_img( $slot, $alt = null, $sizes = '(max-width: 760px) 100vw, 50vw', $eager = false ) {
	if ( ! ys_has_photo( $slot ) ) {
		return '';
	}
	$s   = getimagesize( get_theme_file_path( 'assets/img/' . $slot . '.webp' ) );
	$lp  = get_theme_file_path( 'assets/img/' . $slot . '-l.webp' );
	$l   = file_exists( $lp ) ? getimagesize( $lp ) : null;
	$set = ys_img_url( $slot ) . ' ' . $s[0] . 'w' . ( $l && $l[0] > $s[0] ? ', ' . ys_img_url( $slot, true ) . ' ' . $l[0] . 'w' : '' );
	return '<img src="' . esc_url( ys_img_url( $slot ) ) . '" srcset="' . esc_attr( $set ) . '" sizes="' . esc_attr( $sizes ) . '" width="' . (int) $s[0] . '" height="' . (int) $s[1] . '" alt="' . esc_attr( null !== $alt ? $alt : ys_alt( $slot ) ) . '"' . ( $eager ? ' fetchpriority="high"' : ' loading="lazy"' ) . ' decoding="async">';
}
/** Фото «полароидом»: белая рамка, скотч, подпись от руки. Нажатие открывает крупно. Нет фото — пусто. */
function ys_polaroid( $slot, $caption = null, $tape = 'yellow', $tilt = 'l' ) {
	if ( ! ys_has_photo( $slot ) ) {
		return '';
	}
	$caption = null !== $caption ? $caption : ys_alt( $slot );
	return '<figure class="pola pola--' . esc_attr( $tilt ) . '"><span class="pola__tape pola__tape--' . esc_attr( $tape ) . '" aria-hidden="true"></span>'
		. '<a class="pola__pic" href="' . esc_url( ys_img_url( $slot, true ) ) . '" data-zoom="' . esc_attr( $caption ) . '">' . ys_img( $slot, $caption, '(max-width: 760px) 92vw, 46vw' ) . '</a>'
		. '<figcaption>' . esc_html( ys_nb( $caption ) ) . '</figcaption></figure>';
}

/* ---------- Заголовки ---------- */
/**
 * Заголовок раздела. $o: tag (h2), mark (слово, которое подчёркивает оранжевый мазок),
 * leaf (листик слева), rays (лучики справа), center.
 */
function ys_title( $text, $o = array() ) {
	$o    = wp_parse_args( $o, array( 'tag' => 'h2', 'mark' => '', 'leaf' => false, 'rays' => false, 'class' => '' ) );
	$html = esc_html( ys_nb( $text ) );
	if ( $o['mark'] ) {
		$m    = esc_html( ys_nb( $o['mark'] ) );
		$html = str_replace( $m, '<span class="swoosh">' . $m . ys_swoosh() . '</span>', $html );
	}
	$tag = in_array( $o['tag'], array( 'h1', 'h2', 'h3' ), true ) ? $o['tag'] : 'h2';
	return '<' . $tag . ' class="ttl' . ( $o['leaf'] ? ' ttl--leaf' : '' ) . ( $o['class'] ? ' ' . esc_attr( $o['class'] ) : '' ) . '">'
		. ( $o['leaf'] ? ys_leaves() : '' ) . '<span class="ttl__t">' . ( $o['rays'] ? ys_glue_rays( $html ) : $html ) . '</span></' . $tag . '>';
}
function ys_swoosh() {
	return '<svg class="swoosh__line" viewBox="0 0 220 16" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M4 12C60 4 150 2 216 7"/></svg>';
}
/** Лучики не отрываются от последнего слова при переносе строки. */
function ys_glue_rays( $html ) {
	$pos = strrpos( $html, ' ' );
	if ( false === $pos || false !== strpos( substr( $html, $pos ), '<' ) ) {
		return $html . ys_rays();
	}
	return substr( $html, 0, $pos + 1 ) . '<span class="nw">' . substr( $html, $pos + 1 ) . ys_rays() . '</span>';
}
function ys_rays() {
	return '<svg class="rays" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M8 14L4 3M17 11l2-10M24 19l11-6M24 28l12 1"/></svg>';
}
/** Два зелёных листика, как в макете. */
function ys_leaves() {
	return '<svg class="leaves" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path class="leaves__a" d="M22 44C9 41 4 29 9 14c11 4 17 14 13 30z"/><path class="leaves__b" d="M24 44c-1-15 6-27 21-31 3 15-5 27-21 31z"/><path class="leaves__v" d="M22 43C17 33 13 25 10 16M25 43c4-10 10-19 19-28"/></svg>';
}

/* ---------- Списки, цифры ---------- */
function ys_checklist( $items, $class = '' ) {
	$h = '<ul class="checks' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	foreach ( $items as $i ) {
		$h .= '<li>' . ys_icon( 'check', 14 ) . '<span>' . esc_html( ys_nb( $i ) ) . '</span></li>';
	}
	return $h . '</ul>';
}
/** Полоса с цифрами под первым экраном: [иконка, цифра, подпись]. */
function ys_stats_band( $items ) {
	$h = '<div class="band"><svg class="band__wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 34C160 4 330 2 520 22s380 34 560 14S1330 4 1440 18V60H0z"/></svg><div class="band__in"><ul class="wrap stats stats--' . count( $items ) . '">';
	foreach ( $items as $s ) {
		$h .= '<li class="stat">' . ys_icon( $s[0], 52 ) . '<p><b>' . esc_html( ys_nb( $s[1] ) ) . '</b><span>' . esc_html( ys_nb( $s[2] ) ) . '</span></p></li>';
	}
	return $h . '</ul></div><svg class="band__wave band__wave--bottom" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 0H1440V30C1250 54 1050 56 860 40S470 6 280 18 70 48 0 36z"/></svg></div>';
}

/* ---------- Мальчик-подсказчик ---------- */
/** Подсказка мальчика из логотипа. Выключается в «Настроить». $side — с какой стороны стоит мальчик. */
function ys_tip( $key, $side = 'l' ) {
	$text = ys_tip_text( $key );
	if ( ! $text || ! ys_tips_on() ) {
		return '';
	}
	return '<aside class="tip tip--' . esc_attr( $side ) . '" aria-label="Подсказка" data-tip><img class="tip__boy" src="' . esc_url( get_theme_file_uri( 'assets/brand/yasenok-boy.webp' ) ) . '" width="157" height="320" alt="" loading="lazy" decoding="async"><p class="tip__say">' . esc_html( ys_nb( $text ) ) . '</p></aside>';
}

/* ---------- Смены и цены ---------- */
function ys_shift_table() {
	$open = ys_shifts_open();
	if ( ! $open ) {
		return '<p class="lead">Смены следующего сезона появятся здесь, как только будут утверждены. Даты и стоимость для вашей группы подскажем по телефону <a href="' . esc_attr( ys_phone_href() ) . '">' . esc_html( ys_phone() ) . '</a>.</p>';
	}
	$h = '<div class="shifts" role="table" aria-label="Смены лета 2027"><div class="shifts__row shifts__row--head" role="row"><span role="columnheader">Смена</span><span role="columnheader">Даты</span><span role="columnheader">Дней</span><span role="columnheader">Цена за ребёнка</span><span role="columnheader"><span class="sr">Заявка</span></span></div>';
	foreach ( $open as $n => $s ) {
		$h .= '<div class="shifts__row" role="row">'
			. '<span class="shifts__n" role="cell"><b>' . (int) $n . ' смена</b>' . ( $s[4] ? '<em class="tag' . ( $s[2] < 14 ? ' tag--sun' : '' ) . '">' . esc_html( $s[4] ) . '</em>' : '' ) . '</span>'
			. '<span class="shifts__d" role="cell">' . esc_html( ys_range( $s[0], $s[1] ) ) . '</span>'
			. '<span class="shifts__len" role="cell">' . esc_html( ys_days( $s[2] ) ) . '</span>'
			. '<span class="shifts__p" role="cell">' . esc_html( ys_rub( $s[3] ) ) . '</span>'
			. '<span class="shifts__go" role="cell"><a class="btn btn--line" href="' . esc_url( ys_form_url( $n ) ) . '" aria-label="Выбрать ' . (int) $n . ' смену">Выбрать ' . ys_icon( 'out', 16 ) . '</a></span>'
			. '</div>';
	}
	return $h . '</div>';
}
function ys_included_block() {
	$h = '<ul class="incl">';
	foreach ( ys_included() as $i ) {
		$h .= '<li><span class="incl__ic">' . ys_icon( 'check', 18 ) . '</span>' . esc_html( ys_nb( $i ) ) . '</li>';
	}
	return $h . '</ul>';
}

/* ---------- Вопросы ---------- */
function ys_faq_block() {
	$h = '<div class="faq">';
	foreach ( ys_faq() as $i => $q ) {
		$h .= '<details class="faq__q"' . ( $i < 2 ? ' open' : '' ) . '><summary><span>' . esc_html( ys_nb( $q[0] ) ) . '</span><i aria-hidden="true"></i></summary><p>' . esc_html( ys_nb( $q[1] ) ) . '</p></details>';
	}
	return $h . '</div>';
}

/* ---------- Как добраться ---------- */
/** Карта-схема (рисунок, а не карта Яндекса: ничего не грузит со сторонних серверов). */
function ys_scheme() {
	ob_start();
	?>
	<svg class="scheme" viewBox="0 0 520 320" role="img" aria-label="Карта-схема: село Ясенок между Кораблино, Сапожком, Ряжском и Ухоловом">
		<rect width="520" height="320" rx="22" class="scheme__bg"/>
		<path class="scheme__patch" d="M40 30c60-20 120 0 140 40s-30 70-90 60S-10 60 40 30z"/>
		<path class="scheme__patch" d="M330 200c50-30 140-20 160 30s-60 80-120 70-90-70-40-100z"/>
		<path class="scheme__patch" d="M380 20c40 0 90 10 100 40s-50 40-90 30-50-70-10-70z"/>
		<path class="scheme__patch" d="M90 200c40-10 90 10 90 50s-50 60-90 50-40-90 0-100z"/>
		<g class="scheme__road">
			<path d="M-10 52C80 70 150 60 220 64"/>
			<path d="M120 -10C118 60 118 120 125 190S120 290 118 330"/>
			<path d="M220 64C300 66 360 80 420 76S500 50 530 44"/>
			<path d="M420 76C400 140 360 180 330 214"/>
			<path d="M118 248C200 230 260 218 330 214S460 230 530 232"/>
			<path d="M262 150C280 180 300 200 330 214"/>
		</g>
		<g class="scheme__town">
			<circle cx="120" cy="62" r="5"/><text x="92" y="44">Кораблино</text>
			<circle cx="420" cy="76" r="5"/><text x="390" y="58">Сапожок</text>
			<circle cx="121" cy="248" r="5"/><text x="88" y="232">Ряжск</text>
			<circle cx="330" cy="214" r="5"/><text x="314" y="242">Ухолово</text>
		</g>
		<g class="scheme__pin">
			<rect x="196" y="74" width="132" height="34" rx="17"/><text x="262" y="97" text-anchor="middle">Ясенок</text>
			<path d="M262 160s-19-18-19-32a19 19 0 0 1 38 0c0 14-19 32-19 32z"/><circle cx="262" cy="127" r="7" class="scheme__dot"/>
		</g>
		<text x="500" y="304" text-anchor="end" class="scheme__note">Карта-схема</text>
	</svg>
	<?php
	return ob_get_clean();
}
function ys_route_block( $title = 'Как добраться' ) {
	return '<section class="route wrap" id="doroga"><div class="route__card"><div class="route__text">' . ys_title( $title )
		. '<p class="route__addr">' . esc_html( ys_nb( ys_mod( 'ys_address' ) ) ) . '</p>'
		. '<p class="route__note">' . esc_html( ys_nb( '120 км от Рязани и 350 км от Москвы, 8 км к северо-западу от Ухолова.' ) ) . '</p>'
		. '<a class="btn btn--orange" href="' . esc_url( ys_map_link() ) . '" target="_blank" rel="noopener">Построить маршрут ' . ys_icon( 'out', 18 ) . '</a></div>'
		. '<div class="route__map">' . ys_scheme() . '</div></div></section>';
}

/* ---------- Призыв «Едете группой?» ---------- */
function ys_cta_block( $title = 'Едете группой?', $text = '' ) {
	$text = $text ? $text : 'Количество мест в каждой смене ограничено. Позвоните или напишите нам — подберём смену, рассчитаем стоимость для вашей группы и ответим на все вопросы.';
	ob_start();
	?>
	<section class="cta wrap">
		<div class="cta__card">
			<div class="cta__text">
				<h2 class="cta__t"><?php ys_e( $title ); ?></h2>
				<p><?php ys_e( $text ); ?></p>
				<div class="cta__btns">
					<a class="btn btn--orange btn--big" href="<?php echo esc_url( ys_form_url() ); ?>">Обсудить поездку <?php echo ys_icon( 'out', 20 ); // phpcs:ignore ?></a>
					<a class="cta__tel" href="<?php echo esc_attr( ys_phone_href() ); ?>"><?php echo ys_icon( 'phone', 20 ); // phpcs:ignore ?><?php echo esc_html( ys_phone() ); ?></a>
				</div>
			</div>
			<div class="cta__pic" aria-hidden="true">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/brand/cta-boy.webp' ) ); ?>" width="760" height="593" alt="" loading="lazy" decoding="async">
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/* ---------- Внутренние страницы ---------- */
/** Хлебные крошки: Главная › (О лагере) › Страница. */
function ys_crumbs() {
	$slug  = ys_here();
	$pages = ys_pages();
	$h     = '<nav class="crumbs" aria-label="Вы здесь"><a href="' . esc_url( home_url( '/' ) ) . '">Главная</a>';
	if ( isset( $pages[ $slug ] ) && $pages[ $slug ][2] ) {
		$par = $pages[ $slug ][2];
		$h  .= ys_icon( 'next', 14 ) . '<a href="' . esc_url( ys_url( $par ) ) . '">' . esc_html( $pages[ $par ][0] ) . '</a>';
	}
	return $h . ys_icon( 'next', 14 ) . '<span aria-current="page">' . esc_html( get_the_title() ) . '</span></nav>';
}
/**
 * Первый экран внутренней страницы: крошки, заголовок с мазком, вводный текст, фото с волной и солнышком.
 * $h1 — текст заголовка, $mark — подчёркнутое слово, $lead — вводный текст, $img — фото.
 */
function ys_page_hero( $h1, $mark, $lead, $img, $alt ) {
	ob_start();
	?>
	<section class="phero">
		<div class="wrap phero__in">
			<div class="phero__text">
				<?php echo ys_crumbs(); // phpcs:ignore ?>
				<?php echo ys_title( $h1, array( 'tag' => 'h1', 'mark' => $mark, 'class' => 'phero__t' ) ); // phpcs:ignore ?>
				<p class="phero__lead"><?php ys_e( $lead ); ?></p>
			</div>
			<div class="phero__pic">
				<?php echo ys_img( $img, $alt, '(max-width: 760px) 100vw, 55vw', true ); // phpcs:ignore ?>
				<svg class="phero__sun" viewBox="0 0 120 120" aria-hidden="true" focusable="false"><g class="sun__rays"><path d="M60 6v16M60 98v16M6 60h16M98 60h16M22 22l11 11M87 87l11 11M22 98l11-11M87 33l11-11"/></g><circle cx="60" cy="60" r="27" class="sun__disc"/><path class="sun__face" d="M50 55v3M70 55v3M49 66c6 6 16 6 22 0"/></svg>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
/** Блок «фото + текст». $flip — фото справа. */
function ys_split( $pola, $body, $flip = false, $id = '' ) {
	return '<section class="split wrap' . ( $flip ? ' split--flip' : '' ) . '"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '><div class="split__pic">' . $pola . '</div><div class="split__body">' . $body . '</div></section>';
}
/** Карточки-фото с подписью и стрелкой («Жизнь в лагере»). $items: [фото, подпись, ссылка]. */
function ys_cards( $items, $label = 'Фото лагеря' ) {
	$h = '<div class="cards" data-slider><div class="cards__track" data-track tabindex="0" role="region" aria-label="' . esc_attr( $label ) . '">';
	foreach ( $items as $c ) {
		if ( ! ys_has_photo( $c[0] ) ) {
			continue;
		}
		$h .= '<a class="card" href="' . esc_url( $c[2] ) . '">' . ys_img( $c[0], $c[1], '(max-width: 760px) 80vw, 31vw' ) . '<span class="card__cap">' . esc_html( ys_nb( $c[1] ) ) . '<i>' . ys_icon( 'next', 18 ) . '</i></span></a>';
	}
	return $h . '</div></div>';
}
/** Стрелки слайдера (ставятся рядом с заголовком). */
function ys_arrows() {
	return '<div class="arrows" data-arrows hidden><button type="button" data-step="-1" aria-label="Назад">' . ys_icon( 'prev', 22 ) . '</button><button type="button" data-step="1" aria-label="Вперёд">' . ys_icon( 'next', 22 ) . '</button></div>';
}
/** Фотогалерея: фото открываются крупно. $slots — слоты (подписи из таблицы) или пары [слот, подпись]. */
function ys_gallery( $slots, $label = 'Фотогалерея лагеря' ) {
	$h = '';
	foreach ( $slots as $c ) {
		list( $slot, $cap ) = is_array( $c ) ? $c : array( $c, ys_alt( $c ) );
		if ( ys_has_photo( $slot ) ) {
			$h .= '<a class="gal__item" href="' . esc_url( ys_img_url( $slot, true ) ) . '" data-zoom="' . esc_attr( $cap ) . '">' . ys_img( $slot, $cap, '(max-width: 760px) 80vw, 40vw' ) . '</a>';
		}
	}
	return $h ? '<div class="gal" data-slider><div class="gal__track" data-track tabindex="0" role="region" aria-label="' . esc_attr( $label ) . '" data-zoom-group>' . $h . '</div></div>' : '';
}
/** Галерея с заголовком и стрелками; если фото нет ни одного — ничего. */
function ys_gallery_block( $title, $slots, $id = 'foto' ) {
	$g = ys_gallery( $slots, $title );
	return $g ? '<section class="gallery wrap" id="' . esc_attr( $id ) . '"><div class="head-row">' . ys_title( $title, array( 'rays' => true ) ) . ys_arrows() . '</div>' . $g . '</section>' : '';
}
/** Окно просмотра фото крупно. */
function ys_viewer() {
	return '<dialog class="viewer" data-viewer aria-label="Фото крупно"><div class="viewer__stage"></div><div class="viewer__bar"><button type="button" data-vstep="-1" aria-label="Предыдущее фото">' . ys_icon( 'prev', 22 ) . '</button><p></p><button type="button" data-vstep="1" aria-label="Следующее фото">' . ys_icon( 'next', 22 ) . '</button><button type="button" data-close aria-label="Закрыть">' . ys_icon( 'close', 22 ) . '</button></div></dialog>';
}
/** Полоса «Безопасность и медицинская помощь» (зелёный фон с волнами). */
function ys_safety_block( $title = 'Безопасность и медицинская помощь', $lead = '' ) {
	ob_start();
	?>
	<section class="safe">
		<svg class="safe__wave" viewBox="0 0 1440 50" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 30C200 0 420 0 640 18s470 30 800 6V50H0z"/></svg>
		<div class="safe__in">
			<div class="wrap">
				<?php echo ys_title( $title, array( 'rays' => true ) ); // phpcs:ignore ?>
				<?php if ( $lead ) : ?><p class="lead"><?php ys_e( $lead ); ?></p><?php endif; ?>
				<div class="safe__grid">
					<div class="safe__item"><?php echo ys_icon( 'shield', 44 ); // phpcs:ignore ?><div><h3>Охрана 24/7</h3><p><?php ys_e( 'Территория лагеря огорожена. Охрана дежурит круглосуточно, работает видеонаблюдение.' ); ?></p></div></div>
					<div class="safe__item"><?php echo ys_icon( 'med', 44 ); // phpcs:ignore ?><div><h3>Медпост 24/7</h3><p><?php ys_e( 'В лагере есть медкабинет и круглосуточный медицинский пост. Из жилого корпуса в лечебный ведёт тёплый переход.' ); ?></p></div></div>
				</div>
			</div>
		</div>
		<svg class="safe__wave safe__wave--bottom" viewBox="0 0 1440 50" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 0H1440V20C1200 50 980 48 760 32S300 10 0 30z"/></svg>
	</section>
	<?php
	return ob_get_clean();
}

/** «Почему выбирают «Ясенок»» — восемь карточек из КП. */
function ys_why_block( $title = 'Почему выбирают «Ясенок»' ) {
	$h = '<section class="why wrap" id="pochemu">' . ys_title( $title, array( 'mark' => '«Ясенок»' ) ) . '<ul class="why__grid">';
	foreach ( ys_why() as $w ) {
		$h .= '<li class="why__item"><span class="why__ic">' . ys_icon( $w[0], 30 ) . '</span><h3><a href="' . esc_url( ys_url( $w[3] ) ) . '">' . esc_html( ys_nb( $w[1] ) ) . '</a></h3><p>' . esc_html( ys_nb( $w[2] ) ) . '</p>'
			. '<span class="why__more" aria-hidden="true">' . ys_icon( 'go', 18 ) . '</span></li>';
	}
	return $h . '</ul></section>';
}
/** Шапка простой страницы (политика, согласие, 404): крошки и заголовок. */
function ys_page_head( $title ) {
	return '<section class="phead wrap">' . ys_crumbs() . ys_title( $title, array( 'tag' => 'h1' ) ) . '</section>';
}
/** Шаги «как забронировать». */
function ys_steps( $items ) {
	$h = '<ol class="steps-ys">';
	foreach ( $items as $i => $t ) {
		$h .= '<li><b>' . ( $i + 1 ) . '</b><h3>' . esc_html( ys_nb( $t[0] ) ) . '</h3><p>' . esc_html( ys_nb( $t[1] ) ) . '</p></li>';
	}
	return $h . '</ol>';
}
