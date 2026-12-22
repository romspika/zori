<?php
/**
 * Тема «Ока SPA» для oka-spa-zori.ru — корпус № 2 санатория «Касимовские Зори».
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OK_VER', '1.0.15' );

require_once get_theme_file_path( 'inc/rooms-data.php' );
require_once get_theme_file_path( 'inc/stay-data.php' );
require_once get_theme_file_path( 'inc/photos.php' );
require_once get_theme_file_path( 'inc/settings.php' );
require_once get_theme_file_path( 'inc/booking.php' );
require_once get_theme_file_path( 'inc/leads.php' );
require_once get_theme_file_path( 'inc/chat.php' );
require_once get_theme_file_path( 'inc/legal.php' );

/* ---------- Основа ---------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ok-style', get_stylesheet_uri(), array(), filemtime( get_theme_file_path( 'style.css' ) ) );
	wp_enqueue_script( 'ok-main', get_theme_file_uri( 'assets/js/main.js' ), array(), filemtime( get_theme_file_path( 'assets/js/main.js' ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script( 'ok-main', 'OKA', array( 'metrika' => ok_metrika_id(), 'chat' => is_customize_preview() ? '' : ok_chat_src() ) );
	// Блога на сайте нет — блочные стили WordPress не нужны.
	foreach ( array( 'wp-block-library', 'classic-theme-styles', 'global-styles' ) as $h ) {
		wp_dequeue_style( $h );
	}
}, 20 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

/* ---------- Страницы ---------- */
/** Слаг => [название, описание для поисковиков]. */
function ok_pages() {
	$tel = ok_phone();
	return array(
		'nomera'       => array( 'Номера', '18 номеров корпуса № 2 на берегу Оки: «Комфорт плюс» и «Комфорт» 39 м², «Стандарт» 22–31 м², с балконами и видом на реку. От 4 500 ₽ за человека в сутки с питанием и SPA. Бронирование: ' . $tel . '.' ),
		'o-korpuse'    => array( 'О корпусе', 'Корпус № 2 санатория «Касимовские Зори» на берегу Оки: холл с фонтаном и зоной отдыха, стеклянный лифт, SPA на цокольном этаже, своя автостоянка.' ),
		'spa'          => array( 'SPA в корпусе', 'SPA-зона Ока SPA: бассейн 4 × 10 м, сауна, хамам, джакузи, соляная комната и бильярд. Входит в стоимость проживания.' ),
		'territoriya'  => array( 'На территории санатория', 'Баня на воде, боулинг, спортивный комплекс, яблоневый сад и ротонда над Окой — всё рядом с корпусом № 2 санатория «Касимовские Зори».' ),
		'ceny'         => array( 'Цены', 'Цены Ока SPA на 2027 год: «Стандарт», «Комфорт» и «Комфорт плюс», за человека в сутки с трёхразовым питанием и SPA. Дополнительное место, скидки для детей.' ),
		'bronirovanie' => array( 'Бронирование', 'Забронировать номер в Ока SPA: оставьте даты и телефон или позвоните ' . $tel . '. Питание и SPA входят в стоимость.' ),
		'kontakty'     => array( 'Контакты и дорога', 'Ока SPA, корпус № 2: Рязанская область, Касимовский округ, село Телебукино, 7Е. Как доехать на машине и автобусом. Телефон ' . $tel . '.' ),
		'politika'     => array( 'Политика обработки персональных данных', '' ),
		'soglasie'     => array( 'Согласие на обработку персональных данных', '' ),
	);
}

/** Создаёт недостающие страницы. Срабатывает при включении темы и после её обновления. */
function ok_ensure_pages() {
	foreach ( ok_pages() as $slug => $p ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p[0], 'post_content' => '' ) );
		}
	}
	$parent = get_page_by_path( 'nomera' );
	foreach ( ok_rooms() as $n => $r ) {
		if ( $parent && ! get_page_by_path( 'nomera/nomer-' . $n ) ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $parent->ID, 'post_name' => 'nomer-' . $n, 'post_title' => 'Номер ' . $n, 'post_content' => '', 'menu_order' => $n ) );
		}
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
	update_option( 'ok_pages_ver', OK_VER );
}
add_action( 'after_switch_theme', function () {
	update_option( 'blogname', 'Ока SPA' );
	update_option( 'blogdescription', 'Корпус № 2 санатория «Касимовские Зори»' );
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
	ok_ensure_pages();
} );
add_action( 'init', function () {
	if ( get_option( 'ok_pages_ver' ) !== OK_VER ) {
		ok_ensure_pages();
	}
}, 30 );

// Страницы номеров (/nomera/nomer-302/) выводит один шаблон.
add_filter( 'template_include', function ( $tpl ) {
	return ok_current_room() ? get_theme_file_path( 'page-nomer.php' ) : $tpl;
} );

/* ---------- Заголовки и описания ---------- */
add_filter( 'document_title_parts', function ( $p ) {
	$n = ok_current_room();
	if ( is_front_page() ) {
		$p = array( 'title' => 'Ока SPA — отель с бассейном и сауной на берегу Оки' );
	} elseif ( is_404() ) {
		$p['title'] = 'Страница не найдена';
	} elseif ( $n ) {
		$r          = ok_room( $n );
		$p['title'] = 'Номер ' . $n . ': ' . mb_strtolower( $r['cat'] ) . ', ' . $r['area'] . ' м²';
	}
	return $p;
} );
add_action( 'wp_head', function () {
	$desc  = '';
	$n     = ok_current_room();
	$pages = ok_pages();
	if ( is_front_page() ) {
		$desc = 'Ока SPA — корпус № 2 санатория «Касимовские Зори» на берегу Оки: 18 номеров, свой бассейн, сауна и хамам, трёхразовое питание. Телефон ' . ok_phone() . '.';
	} elseif ( $n ) {
		$r    = ok_room( $n );
		$desc = ok_room_lead( $r ) . ' ' . ok_bed_label( $r['bed'] ) . ', ' . mb_strtolower( ok_view_label( $r['view'] ) ) . ', ' . $r['area'] . ' м².';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$desc = isset( $pages[ $slug ] ) ? $pages[ $slug ][1] : '';
	}
	$img = ok_photo_url( $n ? 'room-' . $n . '-1' : 'hero', true );
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	echo '<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU">' . "\n";
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#301a1c">' . "\n";
	echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/fonts/golos-text-cyrillic-400-normal.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ) . '" type="image/svg+xml">' . "\n";
	}
}, 1 );

/** Разметка отеля для поисковиков — на главной и в контактах. */
add_action( 'wp_head', function () {
	if ( ! is_front_page() && ! is_page( 'kontakty' ) ) {
		return;
	}
	$ld = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'Hotel',
		'name'          => 'Ока SPA',
		'url'           => home_url( '/' ),
		'telephone'     => ok_phone(),
		'email'         => ok_email(),
		'numberOfRooms' => count( ok_rooms() ),
		'checkinTime'   => '13:00',
		'checkoutTime'  => '11:00',
		'image'         => ok_photo_url( 'hero', true ),
		'address'       => array( '@type' => 'PostalAddress', 'postalCode' => '391333', 'addressRegion' => 'Рязанская область', 'addressLocality' => 'село Телебукино', 'streetAddress' => '7Е', 'addressCountry' => 'RU' ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $ld ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n"; // phpcs:ignore
}, 6 );

/* ---------- Мелкие помощники ---------- */
/** Неразрывные пробелы после коротких слов и в «№ 302», «39 м²». */
function ok_nb( $s ) {
	$s = preg_replace( '/(?<=^|[\s(«])(в|во|на|с|со|к|и|а|о|об|от|до|из|за|по|у|не|для|без)\s+/iu', "$1\u{00A0}", $s );
	$s = preg_replace( '/№\s+/u', "№\u{00A0}", $s );
	return preg_replace( '/(\d)\s+(м²|м|₽|час|часа|гостя|этаж|этаже)(?=\W|$)/u', "$1\u{00A0}$2", $s );
}
function ok_e( $s ) {
	echo esc_html( ok_nb( $s ) );
}
function ok_icon( $name ) {
	$p = array(
		'cal'   => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 9.8h17M8 2.8v4M16 2.8v4"/>',
		'guest' => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c.6-4 3.6-6 7.500-6s6.900 2 7.500 6"/>',
		'down'  => '<path d="M6 9.500l6 6 6-6"/>',
		'prev'  => '<path d="M14.500 5.500L8 12l6.500 6.500"/>',
		'next'  => '<path d="M9.500 5.500L16 12l-6.500 6.500"/>',
		'out'   => '<path d="M6 18L18 6M9 6h9v9"/>',
		'go'    => '<path d="M4 12h15.500M13.500 6l6 6-6 6"/>',
		'close' => '<path d="M5.500 5.500l13 13M18.500 5.500l-13 13"/>',
		'play'  => '<path d="M8 5.500l11 6.500-11 6.500z"/>',
	);
	return '<svg class="ic" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">' . $p[ $name ] . '</svg>';
}
