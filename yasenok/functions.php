<?php
/**
 * Тема «Ясенок» — сайт детского лагеря «Ясенок» (Рязанская область, Ухоловский район).
 * Тексты и цены — по коммерческому предложению 2027, вид — по одобренному макету.
 * Устройство (настройки, заявки, cookie, чат, Метрика, мессенджеры) — как у oka-spa-zori.ru.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'YS_VER', '1.0.3' );

require_once get_theme_file_path( 'inc/settings.php' );
require_once get_theme_file_path( 'inc/data.php' );
require_once get_theme_file_path( 'inc/parts.php' );
require_once get_theme_file_path( 'inc/leads.php' );
require_once get_theme_file_path( 'inc/legal.php' );

/* ---------- Основа ---------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ys-style', get_stylesheet_uri(), array(), filemtime( get_theme_file_path( 'style.css' ) ) );
	wp_enqueue_script( 'ys-main', get_theme_file_uri( 'assets/js/main.js' ), array(), filemtime( get_theme_file_path( 'assets/js/main.js' ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script( 'ys-main', 'YSN', array( 'metrika' => ys_metrika_id(), 'chat' => is_customize_preview() ? '' : ys_chat_src() ) );
	// Блога на сайте нет — блочные стили WordPress не нужны.
	foreach ( array( 'wp-block-library', 'classic-theme-styles', 'global-styles' ) as $h ) {
		wp_dequeue_style( $h );
	}
}, 20 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

// Сайт русскоязычный, даже если WordPress стоит на английском: lang нужен для переносов и экранных дикторов.
add_filter( 'language_attributes', function ( $out ) {
	return preg_replace( '/lang="[^"]*"/', 'lang="ru-RU"', $out );
} );

/* ---------- Страницы ---------- */
/** Слаг => [название, описание для поисковиков, родитель]. */
function ys_pages() {
	$tel  = ys_phone();
	$from = ys_rub( ys_price_from() );
	return array(
		'o-lagere'              => array( 'О лагере', 'Детский лагерь «Ясенок» в Рязанской области: отдых для организованных групп детей круглый год. Проживание, 5-разовое питание, бассейн, медпост и программа досуга на одной охраняемой территории.', '' ),
		'prozhivanie-i-pitanie' => array( 'Проживание и питание', 'Номера на 2, 3, 4, 6 и 8 человек со всеми удобствами, кондиционером, телевизором и Wi‑Fi. Столовая на 200 мест в спальном корпусе, питание 5 раз в день.', 'o-lagere' ),
		'bassejn'               => array( 'Бассейн и хамам', 'Крытый бассейн 14 × 4 м и хамам в детском лагере «Ясенок» уже включены в стоимость путёвки. Есть тренажёрный зал.', 'o-lagere' ),
		'territoriya'           => array( 'Территория', 'Территория 3 га в селе Ясенок Ухоловского района Рязанской области: фонтан, парк, яблоневый сад, пруд, летняя веранда и беседки. Огорожена и охраняется круглосуточно.', 'o-lagere' ),
		'bezopasnost'           => array( 'Безопасность и медицина', 'Территория лагеря «Ясенок» огорожена, охрана и видеонаблюдение круглосуточно. Медкабинет и медицинский пост 24/7, тёплый переход в лечебный корпус.', 'o-lagere' ),
		'programma'             => array( 'Программа и досуг', 'Педагоги и аниматоры лагеря «Ясенок»: творческие и кулинарные мастер-классы, пенные вечеринки, бумажные шоу, фотосессии. Тренажёрный зал, летняя веранда, беседки.', '' ),
		'smeny-i-ceny'          => array( 'Смены и цены 2027', 'Лето 2027 в детском лагере «Ясенок»: 7 смен с 31 мая по 29 августа. Путёвка на 14 дней — от ' . $from . ', короткая смена на 7 дней. Что входит в стоимость.', '' ),
		'dlya-grupp'            => array( 'Для групп', 'Отдых для организованных групп детей в лагере «Ясенок» круглый год. Подберём смену и рассчитаем стоимость для вашей группы: ' . $tel . '.', '' ),
		'kontakty'              => array( 'Контакты', 'Детский лагерь «Ясенок»: Рязанская область, Ухоловский район, село Ясенок. Телефон ' . $tel . ', почта ' . ys_email() . '.', '' ),
		'politika'              => array( 'Политика обработки персональных данных', '', '' ),
		'soglasie'              => array( 'Согласие на обработку персональных данных', '', '' ),
	);
}
/** Адрес страницы по слагу (с учётом родителя). */
function ys_url( $slug, $hash = '' ) {
	if ( '' === $slug ) {
		return home_url( '/' ) . ( $hash ? '#' . $hash : '' );
	}
	$p   = ys_pages();
	$par = isset( $p[ $slug ] ) && $p[ $slug ][2] ? $p[ $slug ][2] . '/' : '';
	return home_url( '/' . $par . $slug . '/' ) . ( $hash ? '#' . $hash : '' );
}
function ys_form_url( $shift = 0 ) {
	return add_query_arg( $shift ? array( 'smena' => (int) $shift ) : array(), ys_url( 'dlya-grupp' ) ) . '#zayavka';
}

/** Создаёт недостающие страницы. Срабатывает при включении темы и после её обновления. */
function ys_ensure_pages() {
	foreach ( ys_pages() as $slug => $p ) {
		$path = ( $p[2] ? $p[2] . '/' : '' ) . $slug;
		if ( get_page_by_path( $path ) ) {
			continue;
		}
		$parent = $p[2] ? get_page_by_path( $p[2] ) : null;
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p[0], 'post_content' => '', 'post_parent' => $parent ? $parent->ID : 0 ) );
	}
	$pol = get_page_by_path( 'politika' );
	if ( $pol ) {
		update_option( 'wp_page_for_privacy_policy', $pol->ID );
	}
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$GLOBALS['wp_rewrite']->init();
	}
	flush_rewrite_rules();
	update_option( 'ys_pages_ver', YS_VER );
}
add_action( 'after_switch_theme', function () {
	update_option( 'blogname', 'Ясенок' );
	update_option( 'blogdescription', 'Детский лагерь для организованных групп' );
	if ( ! get_option( 'timezone_string' ) ) {
		update_option( 'timezone_string', 'Europe/Moscow' );
	}
	// Примеры из чистого WordPress не нужны: убираем в корзину, только если их не трогали.
	foreach ( array( array( 'sample-page', 'page' ), array( 'hello-world', 'post' ) ) as $x ) {
		$p = get_page_by_path( $x[0], OBJECT, $x[1] );
		if ( $p && $p->post_date === $p->post_modified ) {
			wp_trash_post( $p->ID );
		}
	}
	ys_ensure_pages();
} );
add_action( 'init', function () {
	if ( get_option( 'ys_pages_ver' ) !== YS_VER ) {
		ys_ensure_pages();
	}
}, 30 );

/** Слаг открытой страницы. */
function ys_here() {
	return is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
}

/* ---------- Заголовки и описания ---------- */
add_filter( 'document_title_parts', function ( $p ) {
	if ( is_front_page() ) {
		$p = array( 'title' => 'Детский лагерь «Ясенок» — отдых для организованных групп детей, лето 2027' );
	} elseif ( is_404() ) {
		$p['title'] = 'Страница не найдена';
	}
	return $p;
} );
add_action( 'wp_head', function () {
	$desc  = '';
	$pages = ys_pages();
	$slug  = ys_here();
	if ( is_front_page() ) {
		$desc = 'Детский лагерь «Ясенок» в Рязанской области: отдых для организованных групп детей. Лето 2027 — 7 смен, путёвка на 14 дней от ' . ys_rub( ys_price_from() ) . '. Бассейн, 5-разовое питание, охрана и медпост 24/7. Телефон ' . ys_phone() . '.';
	} elseif ( isset( $pages[ $slug ] ) ) {
		$desc = $pages[ $slug ][1];
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	echo '<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( ys_img_url( 'hero' ) ) . '">' . "\n";
	echo '<meta name="theme-color" content="#2d5016">' . "\n";
	foreach ( array( 'rubik-cyrillic-900-normal', 'nunito-cyrillic-400-normal' ) as $f ) {
		echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/fonts/' . $f . '.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( ys_brand( 'favicon.ico' ) ) . '" sizes="48x48">' . "\n";
		echo '<link rel="icon" href="' . esc_url( ys_brand( 'icon-32.png' ) ) . '" sizes="32x32" type="image/png">' . "\n";
		echo '<link rel="icon" href="' . esc_url( ys_brand( 'icon-192.png' ) ) . '" sizes="192x192" type="image/png">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( ys_brand( 'icon-180.png' ) ) . '">' . "\n";
	}
}, 1 );

/** Разметка лагеря для поисковиков — на главной и в контактах. */
add_action( 'wp_head', function () {
	if ( ! is_front_page() && ! is_page( 'kontakty' ) ) {
		return;
	}
	$ld = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'SummerCamp',
		'name'      => 'Детский лагерь «Ясенок»',
		'url'       => home_url( '/' ),
		'telephone' => ys_phone(),
		'email'     => ys_email(),
		'image'     => ys_img_url( 'hero' ),
		'logo'      => get_theme_file_uri( 'assets/brand/logo-full.jpg' ),
		'address'   => array( '@type' => 'PostalAddress', 'postalCode' => '391911', 'addressRegion' => 'Рязанская область', 'addressLocality' => 'село Ясенок', 'streetAddress' => 'улица Однодворцы, 38', 'addressCountry' => 'RU' ),
		'geo'       => array( '@type' => 'GeoCoordinates', 'latitude' => ys_geo()[0], 'longitude' => ys_geo()[1] ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n"; // phpcs:ignore
}, 6 );

/* ---------- Мелкие помощники ---------- */
/** Файл из assets/brand с меткой версии: после замены логотипа или иконки браузеры возьмут новый файл. */
function ys_brand( $file ) {
	$p = get_theme_file_path( 'assets/brand/' . $file );
	return get_theme_file_uri( 'assets/brand/' . $file ) . ( file_exists( $p ) ? '?v=' . filemtime( $p ) : '' );
}
/** Неразрывные пробелы после коротких слов и в «14 × 4 м», «53 200 ₽». */
function ys_nb( $s ) {
	$s = preg_replace( '/(?<=^|[\s(«—])(в|во|на|с|со|к|и|а|о|об|от|до|из|за|по|у|не|для|без|при|все|всё)\s+/iu', "$1\u{00A0}", $s );
	$s = preg_replace( '/(\d)\s+×\s+(\d)/u', "$1\u{00A0}×\u{00A0}$2", $s );
	return preg_replace( '/(\d)\s+(м²|м|га|₽|человек|дней|дня|мест|раз)(?=\W|$)/u', "$1\u{00A0}$2", $s );
}
function ys_e( $s ) {
	echo esc_html( ys_nb( $s ) );
}
