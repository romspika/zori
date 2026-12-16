<?php
/**
 * Фото. Таблица — inc/photos.csv (слот, источник, подпись), файлы кладёт build_oka.py в assets/img/.
 * Если файла нет, блок с фото просто не показывается.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Слот => подпись, в порядке таблицы. */
function ok_photo_alts() {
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

function ok_has_photo( $slot ) {
	return file_exists( get_theme_file_path( 'assets/img/' . $slot . '.webp' ) );
}

/** Адрес файла с меткой версии или пустая строка. */
function ok_photo_url( $slot, $large = false ) {
	$rel = 'assets/img/' . $slot . ( $large ? '-l' : '' ) . '.webp';
	$p   = get_theme_file_path( $rel );
	return file_exists( $p ) ? get_theme_file_uri( $rel ) . '?v=' . filemtime( $p ) : '';
}

/** Тег <img> с двумя размерами. $sizes — ширина картинки на экране для браузера. */
function ok_photo( $slot, $sizes = '100vw', $eager = false, $alt = null ) {
	if ( ! ok_has_photo( $slot ) ) {
		return '';
	}
	$alts = ok_photo_alts();
	$s    = getimagesize( get_theme_file_path( 'assets/img/' . $slot . '.webp' ) );
	$lp   = get_theme_file_path( 'assets/img/' . $slot . '-l.webp' );
	$l    = file_exists( $lp ) ? getimagesize( $lp ) : null;
	$set  = ok_photo_url( $slot ) . ' ' . $s[0] . 'w' . ( $l && $l[0] > $s[0] ? ', ' . ok_photo_url( $slot, true ) . ' ' . $l[0] . 'w' : '' );
	return '<img src="' . esc_url( ok_photo_url( $slot ) ) . '" srcset="' . esc_attr( $set ) . '" sizes="' . esc_attr( $sizes ) . '" width="' . (int) $s[0] . '" height="' . (int) $s[1] . '" alt="' . esc_attr( null !== $alt ? $alt : ( $alts[ $slot ] ?? '' ) ) . '"' . ( $eager ? ' fetchpriority="high"' : ' loading="lazy"' ) . ' decoding="async">';
}

/** Первый экран: широкая картинка (слот hero) и вертикальная для телефона (слот hero-m). */
function ok_hero() {
	$src = '';
	if ( ok_has_photo( 'hero-m' ) ) {
		$s   = getimagesize( get_theme_file_path( 'assets/img/hero-m.webp' ) );
		$l   = getimagesize( get_theme_file_path( 'assets/img/hero-m-l.webp' ) );
		$src = '<source media="(max-width:480px)" sizes="100vw" srcset="' . esc_attr( ok_photo_url( 'hero-m' ) . ' ' . $s[0] . 'w, ' . ok_photo_url( 'hero-m', true ) . ' ' . $l[0] . 'w' ) . '" width="' . (int) $l[0] . '" height="' . (int) $l[1] . '">';
	}
	return '<picture>' . $src . ok_photo( 'hero', '100vw', true, '' ) . '</picture>';
}

/** Слоты с таким началом, для которых есть файлы, в порядке таблицы: ok_slots( 'eda-' ). */
function ok_slots( $prefix ) {
	$out = array();
	foreach ( ok_photo_alts() as $slot => $alt ) {
		if ( 0 === strpos( $slot, $prefix ) && ok_has_photo( $slot ) ) {
			$out[] = $slot;
		}
	}
	return $out;
}
function ok_room_photos( $n ) {
	return ok_slots( 'room-' . $n . '-' );
}

/** Фото, которое по нажатию открывается крупно. Листаются все такие фото внутри одного блока data-zoom-group. */
function ok_zoom( $slot, $sizes = '100vw', $eager = false ) {
	if ( ! ok_has_photo( $slot ) ) {
		return '';
	}
	$GLOBALS['ok_viewer'] = true;
	$alts = ok_photo_alts();
	$full = ok_photo_url( $slot, true );
	return '<a class="zoom" href="' . esc_url( $full ? $full : ok_photo_url( $slot ) ) . '" data-zoom="' . esc_attr( $alts[ $slot ] ?? '' ) . '">' . ok_photo( $slot, $sizes, $eager ) . '</a>';
}

/** Плитка фото: первое крупное, остальные рядом. $mod — раскладка: food (1 + 9), hall (1 + 4, 8, 12…), three (1 + 2). */
function ok_mosaic( $slots, $mod ) {
	$slots = array_values( array_filter( $slots, 'ok_has_photo' ) );
	if ( ! $slots ) {
		return '';
	}
	$small = array( 'food' => '(max-width:900px) 31vw, 230px', 'hall' => '(max-width:900px) 46vw, 340px', 'three' => '(max-width:900px) 46vw, 460px' );
	$big   = 'three' === $mod ? '(max-width:900px) 92vw, 930px' : '(max-width:900px) 92vw, 700px';
	$html  = '';
	foreach ( $slots as $i => $s ) {
		$html .= ok_zoom( $s, $i ? $small[ $mod ] : $big );
	}
	return '<div class="mos mos--' . esc_attr( $mod ) . '" data-zoom-group>' . $html . '</div>';
}

/**
 * Видео из «Медиафайлов». Сайт находит их по названию файла, ничего настраивать не нужно:
 *   302.mp4                          — страница номера 302, кнопка «Видео номера»;
 *   301_балкон.mp4                   — ещё одно видео номера 301, кнопка «Видео: балкон»;
 *   Холл с бассейном, бильярдом.mp4  — страница SPA (название начинается со слова «Холл»);
 *   Лифт, этаж.mp4                   — страница «О корпусе» (начинается со слова «Лифт»).
 */
function ok_videos() {
	static $v = null;
	if ( null === $v ) {
		$v = array();
		foreach ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'video', 'posts_per_page' => 100, 'orderby' => 'ID', 'order' => 'DESC', 'no_found_rows' => true ) ) as $p ) {
			$t = trim( $p->post_title );
			if ( ! isset( $v[ $t ] ) ) {            // файл загрузили повторно — берём последний
				$v[ $t ] = wp_get_attachment_url( $p->ID );
			}
		}
		uksort( $v, 'strcmp' );
	}
	return $v;
}

/** Видео номера: подпись кнопки => адрес. */
function ok_room_videos( $n ) {
	$found = array();
	foreach ( ok_videos() as $t => $url ) {
		if ( preg_match( '/^' . (int) $n . '(?!\d)[\s_\-.,]*(.*)$/u', $t, $m ) ) {
			$found[] = array( trim( str_replace( '_', ' ', $m[1] ) ), $url );
		}
	}
	$out = array();
	foreach ( $found as $f ) {
		// Единственное видео — просто «Видео номера», уточнение нужно, когда их несколько.
		$label         = '' === $f[0] || 1 === count( $found ) ? 'Видео номера' : 'Видео: ' . mb_strtolower( $f[0] );
		$out[ $label ] = $f[1];
	}
	return $out;
}

/** Адрес видео, название которого начинается с этого слова, или пустая строка. */
function ok_video_by_word( $word ) {
	foreach ( ok_videos() as $t => $url ) {
		if ( 0 === mb_stripos( $t, $word ) ) {
			return $url;
		}
	}
	return '';
}

/** Кнопка, которая открывает видео поверх страницы. */
function ok_video_btn( $url, $label ) {
	$GLOBALS['ok_viewer'] = true;
	return '<button type="button" class="btn btn--line vbtn" data-video="' . esc_url( $url ) . '">' . ok_icon( 'play' ) . esc_html( $label ) . '</button>';
}

/** Окно просмотра фото и видео: выводится в подвале, если на странице есть что смотреть. */
function ok_viewer() {
	if ( empty( $GLOBALS['ok_viewer'] ) ) {
		return '';
	}
	return '<dialog class="viewer" data-viewer aria-label="Просмотр">'
		. '<button type="button" class="viewer__x" data-close aria-label="Закрыть">' . ok_icon( 'close' ) . '</button>'
		. '<div class="viewer__stage"></div>'
		. '<div class="viewer__bar"><button type="button" data-vstep="-1" aria-label="Предыдущее фото">' . ok_icon( 'prev' ) . '</button><p></p><button type="button" data-vstep="1" aria-label="Следующее фото">' . ok_icon( 'next' ) . '</button></div>'
		. '</dialog>';
}
