<?php
/**
 * Тема «Касимовские Зори» для san-zori.ru.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SZ_VER', '1.6.19' );

/* ---------- Настройки темы ---------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$css = get_theme_file_path( 'style.css' );
	$js  = get_theme_file_path( 'assets/js/main.js' );
	wp_enqueue_style( 'sz-style', get_stylesheet_uri(), array(), file_exists( $css ) ? filemtime( $css ) : SZ_VER );
	wp_enqueue_script( 'sz-main', get_theme_file_uri( 'assets/js/main.js' ), array(), file_exists( $js ) ? filemtime( $js ) : SZ_VER, true );
	wp_localize_script( 'sz-main', 'SZ', array(
		'metrika' => sz_metrika_id(),
		'sent'    => ( isset( $_GET['sent'] ) && '1' === $_GET['sent'] ) ? 1 : 0, // phpcs:ignore WordPress.Security.NonceVerification
	) );
	// На сайте нет блога — блочные стили WordPress не нужны.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 20 );

// Без эмодзи-скриптов и лишнего в <head>.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

/* ---------- Фавикон ---------- */
// Если в «Настроить → Свойства сайта» задан значок сайта, WordPress выводит его сам.
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	echo '<link rel="icon" href="' . esc_url( sz_brand_url( 'favicon.ico' ) ) . '" sizes="48x48">' . "\n";
	echo '<link rel="icon" type="image/png" href="' . esc_url( sz_brand_url( 'favicon-32.png' ) ) . '" sizes="32x32">' . "\n";
	echo '<link rel="icon" type="image/png" href="' . esc_url( sz_brand_url( 'icon-192.png' ) ) . '" sizes="192x192">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( sz_brand_url( 'apple-touch-icon.png' ) ) . '">' . "\n";
}, 2 );
// Запрос /favicon.ico без значка сайта WordPress по умолчанию отдаёт своё лого. Отдаём наше.
add_action( 'init', function () {
	remove_action( 'do_faviconico', 'do_favicon' );
	add_action( 'do_faviconico', function () {
		wp_redirect( has_site_icon() ? get_site_icon_url( 32 ) : sz_brand_url( 'favicon.ico' ) ); // phpcs:ignore WordPress.Security.SafeRedirect
		exit;
	} );
}, 1 );

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/fonts/golos-text-cyrillic-400-normal.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<meta name="theme-color" content="#0E4E7A">' . "\n";
	if ( is_front_page() ) {
		echo '<meta name="description" content="Санаторий «Касимовские Зори» на берегу Оки в Рязанской области: лечение позвоночника и суставов, торфяная грязь с собственного участка, 12 лечебных программ, три плавательных бассейна, коттеджи. Бронирование: ' . esc_attr( sz_phone() ) . '">' . "\n";
	} elseif ( is_page( 'lechenie' ) ) {
		echo '<meta name="description" content="Лечение в санатории «Касимовские Зори»: 12 лечебных программ, Сапожковская торфяная грязь, своя диагностика, каталог процедур, соляная пещера.">' . "\n";
	} elseif ( is_page( 'spa' ) ) {
		echo '<meta name="description" content="СПА в санатории «Касимовские Зори» на Оке: три плавательных бассейна с саунами и хамамами, русская баня на воде с купелью, хамам и финская сауна с бассейном для компании до 6 человек, соляная пещера, СПА-капсула. Запись по телефону ' . esc_attr( sz_phone() ) . '.">' . "\n";
	} elseif ( is_page( 'semya' ) ) {
		echo '<meta name="description" content="Отдых с детьми в санатории «Касимовские Зори» на Оке: лечебная программа для детей 3–14 лет, дети до 3 лет без платы за проживание, коттеджи до 14 гостей, бассейн, боулинг, детская комната и площадка. Бронирование: ' . esc_attr( sz_phone() ) . '">' . "\n";
	} elseif ( is_page( 'ceny' ) ) {
		echo '<meta name="description" content="Цены на путёвку «Лайт», лечебные программы, проживание с завтраком, отдых в корпусе № 3 и аренду коттеджей в санатории «Касимовские Зори».">' . "\n";
	} elseif ( is_page( 'prozhivanie' ) ) {
		echo '<meta name="description" content="Проживание в санатории «Касимовские Зори» на Оке: номера пяти категорий в корпусе № 1 (санаторий), корпус № 2 повышенной комфортности, 11 коттеджей на 4–14 гостей. Бронирование: ' . esc_attr( sz_phone() ) . '">' . "\n";
	} elseif ( is_page( 'chem-zanyatsya' ) ) {
		echo '<meta name="description" content="Чем заняться в санатории «Касимовские Зори»: баня на воде, хамам, сауна с бассейном, боулинг, бильярд, лыжи и коньки, прокат. Что посетить рядом: Тропа Кудеяра и достопримечательности Касимова.">' . "\n";
	} elseif ( is_page( 'voprosy' ) ) {
		echo '<meta name="description" content="Вопросы и ответы санатория «Касимовские Зори»: как забронировать и оплатить путёвку, какие документы нужны для лечения, условия возврата, заезд и выезд, питание, дети и животные. Телефон ' . esc_attr( sz_phone() ) . '.">' . "\n";
	} elseif ( is_page( 'meropriyatiya' ) ) {
		echo '<meta name="description" content="Мероприятия в санатории «Касимовские Зори»: еженедельная афиша, экскурсии в Касимов и монастырь, запись на ресепшн, свадьбы, юбилеи и конференции. Залы и зона барбекю. Телефон ' . esc_attr( sz_phone() ) . '.">' . "\n";
	} elseif ( is_page( 'territoriya' ) ) {
		echo '<meta name="description" content="Территория санатория «Касимовские Зори»: 10 гектаров в лесу на берегу Оки. Корпуса и коттеджи, спортивный комплекс, ресторан, баня на воде, пляж с лодками, яблоневый сад, детская площадка. Телефон ' . esc_attr( sz_phone() ) . '.">' . "\n";
	} elseif ( is_page( 'kak-dobratsya' ) ) {
		echo '<meta name="description" content="Как добраться до санатория «Касимовские Зори»: село Телебукино, 7Е, Касимовский округ Рязанской области. Из Москвы около 6 часов на машине, автобусом до Касимова из Москвы, Рязани, Мурома и Нижнего Новгорода.">' . "\n";
	} elseif ( is_page( 'kontakty' ) ) {
		echo '<meta name="description" content="Контакты санатория «Касимовские Зори»: телефон ' . esc_attr( sz_phone() ) . ', почта ' . esc_attr( sz_email() ) . ', адрес — село Телебукино, 7Е. Отдел бронирования ежедневно с 9:00 до 21:00.">' . "\n";
	} elseif ( is_page( 'novyj-god' ) ) {
		echo '<meta name="description" content="Новый год 2027 в санатории «Касимовские Зори» на Оке: путёвка «Лайт», коттеджи для компании, лечебные программы. 31 декабря — 10 января.">' . "\n";
	}
}, 1 );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$parts['title'] = 'Санаторий «Касимовские Зори» на Оке — лечение и отдых';
		unset( $parts['tagline'] );
	}
	return $parts;
} );

/* ---------- Значения из «Настроить» ---------- */
function sz_mod( $key, $default = '' ) {
	$v = get_theme_mod( $key, $default );
	return is_string( $v ) ? trim( $v ) : $default;
}
function sz_phone() {
	return sz_mod( 'sz_phone', '+7 (495) 085-98-30' );
}
function sz_phone_href() {
	$d = preg_replace( '/[^0-9+]/', '', sz_phone() );
	return 'tel:' . $d;
}
function sz_email() {
	return sz_mod( 'sz_email', 'san-zori@bk.ru' );
}
function sz_hours() {
	return sz_mod( 'sz_hours', 'Ежедневно с 9:00 до 21:00' );
}
function sz_address() {
	return sz_mod( 'sz_address', '391333, Рязанская область, Касимовский муниципальный округ, село Телебукино, 7Е' );
}
function sz_metrika_id() {
	return preg_replace( '/\D/', '', sz_mod( 'sz_metrika', '' ) );
}
/** Галочка в «Настроить»: '1' или пусто. */
function sz_sanitize_checkbox( $v ) {
	return $v ? '1' : '';
}
/**
 * Показывать ли цены дополнительных услуг (бани, прокат, спорт, залы, питание отдельно, прочее) и отдельных процедур.
 * По умолчанию нет (решение санатория, 30.11.2026): цены меняются, на сайте — только прайсы проживания и путёвок.
 * Данные цен остаются в inc/leisure-data.php и inc/treatment-data.php; включается галочкой в «Настроить».
 */
function sz_show_extra_prices() {
	return '1' === get_theme_mod( 'sz_extra_prices', '' );
}
/**
 * Программа новогодних каникул (PDF): путь от корня сайта или полный адрес.
 * Меняется в «Настроить → Контакты, юрлицо и счётчик»; пусто — кнопки «Программа (PDF)» нет.
 */
function sz_ny_pdf() {
	$u = sz_mod( 'sz_ny_pdf', '/wp-content/uploads/2026/11/new-year-2027.pdf' );
	if ( '' === $u ) {
		return '';
	}
	return 0 === strpos( $u, '/' ) ? site_url( $u ) : $u;
}
/**
 * Мессенджеры: WhatsApp (по номеру, ссылка wa.me) и MAX (ссылка на профиль из приложения, вида https://max.ru/u/…).
 * Сообщения приходят на номер, подключённый к amoCRM, — на сайте нужны только ссылки.
 * Меняется в «Настроить → Контакты, юрлицо и счётчик»; пустое поле — этого мессенджера на сайте нет.
 */
function sz_messengers() {
	$out = array();
	$wa  = preg_replace( '/\D/', '', sz_mod( 'sz_wa', '+7 977 815-80-79' ) );
	if ( 11 === strlen( $wa ) && '8' === $wa[0] ) {
		$wa = '7' . substr( $wa, 1 );
	}
	if ( $wa ) {
		$out['wa'] = array(
			'name' => 'WhatsApp',
			'url'  => 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'Здравствуйте. У меня вопрос, ответьте, пожалуйста.' ),
			'icon' => 'whatsapp.svg',
			'goal' => 'whatsapp',
		);
	}
	$max = sz_mod( 'sz_max', '' );
	if ( $max && 0 === strpos( $max, 'https://' ) ) {
		$out['max'] = array(
			'name' => 'MAX',
			'url'  => $max,
			'icon' => 'max.svg',
			'goal' => 'max',
		);
	}
	return $out;
}
/** Номер для мессенджеров — как введён в «Настроить». */
function sz_messenger_phone() {
	return sz_mod( 'sz_wa', '+7 977 815-80-79' );
}
/**
 * Ссылки на мессенджеры: иконка и подпись (подпись можно скрыть стилями).
 * $size — размер иконки в пикселях.
 */
function sz_messenger_links( $size = 32 ) {
	$html = '';
	foreach ( sz_messengers() as $k => $m ) {
		$html .= '<a class="msg msg--' . esc_attr( $k ) . '" href="' . esc_url( $m['url'] ) . '" target="_blank" rel="noopener nofollow" data-goal="' . esc_attr( $m['goal'] ) . '" aria-label="Написать в ' . esc_attr( $m['name'] ) . '">'
			. '<img src="' . esc_url( get_theme_file_uri( 'assets/icons/' . $m['icon'] ) ) . '" width="' . (int) $size . '" height="' . (int) $size . '" alt="" loading="lazy">'
			. '<span>' . esc_html( $m['name'] ) . '</span></a>';
	}
	return $html;
}
/** Номер виджета онлайн-чата Venyoo (из кода вида ...wnew.js?wc=venyoo/default/science&widget_id=НОМЕР). Пусто — чат выключен. */
function sz_venyoo_id() {
	return preg_replace( '/\D/', '', sz_mod( 'sz_venyoo', '6459940496605194181' ) );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'sz_contacts', array(
		'title'    => 'Контакты, юрлицо и счётчик',
		'priority' => 25,
	) );
	$fields = array(
		'sz_phone'     => array( 'Телефон', '+7 (495) 085-98-30', 'text' ),
		'sz_email'     => array( 'Почта для заявок', 'san-zori@bk.ru', 'email' ),
		'sz_hours'     => array( 'Часы работы', 'Ежедневно с 9:00 до 21:00', 'text' ),
		'sz_address'   => array( 'Адрес', '391333, Рязанская область, Касимовский муниципальный округ, село Телебукино, 7Е', 'textarea' ),
		'sz_map_oid'   => array( 'Яндекс Карты: номер организации (oid), пусто — без карты', '29901253222', 'text' ),
		'sz_metrika'   => array( 'Номер счётчика Яндекс Метрики', '', 'text' ),
		'sz_wa'        => array( 'WhatsApp: номер, пусто — без WhatsApp', '+7 977 815-80-79', 'text' ),
		'sz_max'       => array( 'MAX: ссылка на профиль (https://max.ru/u/…), пусто — без MAX', '', 'text' ),
		'sz_msg_float' => array( 'Плавающие кнопки мессенджеров в углу экрана', '1', 'checkbox' ),
		'sz_venyoo'    => array( 'Онлайн-чат Venyoo: номер виджета (widget_id), пусто — без чата', '6459940496605194181', 'text' ),
		'sz_extra_prices' => array( 'Показывать цены отдельных процедур и цены доп. услуг на других страницах (на странице «Цены» прайс доп. услуг виден всегда)', '', 'checkbox' ),
		'sz_ny_pdf'    => array( 'Новый год: программа PDF (путь из «Медиафайлов» или адрес), пусто — без кнопки', '/wp-content/uploads/2026/11/new-year-2027.pdf', 'text' ),
		'sz_company'   => array( 'Кто оказывает услуги (для подвала)', 'ООО «Касимовские Зори»', 'text' ),
		'sz_company_id' => array( 'ИНН / ОГРН (для подвала)', '', 'text' ),
		'sz_license'   => array( 'Лицензия: номер и дата', '', 'text' ),
		'sz_operator'  => array( 'Оператор персональных данных (название)', 'ООО «Касимовские Зори»', 'text' ),
		'sz_operator_id' => array( 'Оператор: ИНН / ОГРН', '', 'text' ),
		'sz_operator_addr' => array( 'Оператор: адрес', '391333, Рязанская область, Касимовский муниципальный округ, село Телебукино, 7Е', 'textarea' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $f[1],
			'sanitize_callback' => 'checkbox' === $f[2] ? 'sz_sanitize_checkbox' : ( 'textarea' === $f[2] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $f[0],
			'section' => 'sz_contacts',
			'type'    => $f[2],
		) );
	}
} );

/* ---------- Яндекс Метрика ---------- */
add_action( 'wp_head', function () {
	$id = sz_metrika_id();
	if ( ! $id || is_user_logged_in() ) {
		return;
	}
	?>
<script>(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();for(var j=0;j<document.scripts.length;j++){if(document.scripts[j].src===r){return;}}k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,'script','https://mc.yandex.ru/metrika/tag.js','ym');ym(<?php echo (int) $id; ?>,'init',{clickmap:true,trackLinks:true,accurateTrackBounce:true,webvisor:true});</script>
<noscript><div><img src="https://mc.yandex.ru/watch/<?php echo (int) $id; ?>" style="position:absolute;left:-9999px" alt=""></div></noscript>
	<?php
}, 5 );

/* ---------- Онлайн-чат Venyoo ---------- */
add_action( 'wp_footer', function () {
	$id = sz_venyoo_id();
	if ( ! $id || is_customize_preview() ) {
		return;
	}
	echo '<script src="//api.venyoo.ru/wnew.js?wc=venyoo/default/science&amp;widget_id=' . esc_attr( $id ) . '" async></script>' . "\n"; // phpcs:ignore WordPress.WP.EnqueuedResources
}, 20 );

/* ---------- Картинки ---------- */
/**
 * Фото из assets/img/<slot>.jpg. Если файла нет — пустая строка,
 * а блок показывает свой цветной фон (сайт не ломается без фото).
 */
function sz_img( $slot, $alt = '', $eager = false, $large_rel = '' ) {
	foreach ( array( 'webp', 'jpg', 'jpeg', 'png' ) as $ext ) {
		$rel  = 'assets/img/' . $slot . '.' . $ext;
		$path = get_theme_file_path( $rel );
		if ( file_exists( $path ) ) {
			$size = @getimagesize( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			$wh   = $size ? ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '';
			$load = $eager ? ' fetchpriority="high"' : ' loading="lazy"';
			$large = '';
			if ( $large_rel && file_exists( get_theme_file_path( $large_rel ) ) ) {
				$large = ' data-full="' . esc_url( get_theme_file_uri( $large_rel ) . '?v=' . filemtime( get_theme_file_path( $large_rel ) ) ) . '"';
			}
			return '<img src="' . esc_url( get_theme_file_uri( $rel ) ) . '?v=' . filemtime( $path ) . '" alt="' . esc_attr( $alt ) . '"' . $wh . $load . $large . ' decoding="async">';
		}
	}
	return '';
}

function sz_has_img( $slot ) {
	foreach ( array( 'webp', 'jpg', 'jpeg', 'png' ) as $ext ) {
		if ( file_exists( get_theme_file_path( 'assets/img/' . $slot . '.' . $ext ) ) ) {
			return true;
		}
	}
	return false;
}

/* ---------- Значки разделов ---------- */
function sz_icon( $name ) {
	$p = array(
		'lechenie'     => '<path d="M9 3.5h6v5.5h5.5v6H15v5.5H9V15H3.5V9H9z"/>',
		'kosmetologiya'=> '<path d="M12 3.5c3.2 4.2 6 7.6 6 11a6 6 0 0 1-12 0c0-3.4 2.8-6.8 6-11z"/>',
		'spa'          => '<path d="M4 20h16"/><path d="M8 16c-1.5-1.5 1.5-3 0-4.5s1.5-3 0-4.5"/><path d="M12 16c-1.5-1.5 1.5-3 0-4.5s1.5-3 0-4.5"/><path d="M16 16c-1.5-1.5 1.5-3 0-4.5s1.5-3 0-4.5"/>',
		'varianty'     => '<circle cx="8" cy="7" r="2.5"/><circle cx="16.5" cy="9" r="2"/><path d="M3.5 20v-3a4.5 4.5 0 0 1 9 0v3"/><path d="M13.5 20v-2.5a3 3 0 0 1 6 0V20"/>',
		'sport'        => '<circle cx="12" cy="12" r="8.5"/><path d="M12 3.5v17"/><path d="M3.5 12h17"/><path d="M6.5 5.5c2.8 3 2.8 10 0 13"/><path d="M17.5 5.5c-2.8 3-2.8 10 0 13"/>',
		'prozhivanie'  => '<path d="M4 11l8-6.5 8 6.5V20H4z"/><path d="M10 20v-5h4v5"/>',
		'meropriyatiya'=> '<path d="M12 3.5l1.8 5.2 5.2 1.8-5.2 1.8L12 17.5l-1.8-5.2-5.2-1.8 5.2-1.8z"/><path d="M18.5 15.5l.7 1.8 1.8.7-1.8.7-.7 1.8-.7-1.8-1.8-.7 1.8-.7z"/>',
	);
	return '<svg viewBox="0 0 24 24" aria-hidden="true">' . ( isset( $p[ $name ] ) ? $p[ $name ] : '' ) . '</svg>';
}

/** Ссылка на форму заявки: на своей странице — якорь, на остальных — главная. */
function sz_form_link() {
	return ( is_front_page() || is_page( array( 'novyj-god', 'ceny', 'lechenie', 'spa', 'semya', 'prozhivanie', 'chem-zanyatsya', 'voprosy', 'meropriyatiya', 'territoriya', 'kak-dobratsya', 'kontakty' ) ) ) ? '#zayavka' : home_url( '/#zayavka' );
}

/** Адрес раздела: «Лечение» и «Проживание» — отдельные страницы, остальные — блоки главной. */
function sz_section_url( $id ) {
	if ( 'prozhivanie' === $id ) {
		return home_url( '/prozhivanie/' );
	}
	if ( 'lechenie' === $id ) {
		return home_url( '/lechenie/' );
	}
	if ( 'spa' === $id ) {
		return home_url( '/spa/' );
	}
	if ( 'meropriyatiya' === $id ) {
		return home_url( '/meropriyatiya/' );
	}
	return home_url( '/#' . $id );
}

/** Разделы сайта. $short — короткие подписи для меню в шапке (иначе не помещается). */
function sz_sections( $short = false ) {
	return array(
		'lechenie'      => 'Лечение',
		'spa'           => $short ? 'СПА: бассейны и бани' : 'СПА: бассейны, хаммамы и бани',
		'kosmetologiya' => 'Косметология',
		'varianty'      => 'Варианты отдыха',
		'sport'         => 'Спорт',
		'prozhivanie'   => 'Проживание',
		'meropriyatiya' => 'Мероприятия',
	);
}

/** Логотип: PNG из assets/brand (лежит вне assets/img, чтобы сборка фото его не трогала). */
function sz_brand_url( $file ) {
	return get_theme_file_uri( 'assets/brand/' . $file );
}

function sz_logo_img( $plate = false ) {
	return '<img class="logo__img' . ( $plate ? ' logo__img--plate' : '' ) . '" src="' . esc_url( sz_brand_url( 'logo-144.png' ) ) . '" width="46" height="46" alt="" decoding="async">';
}

/* ---------- Заявки ---------- */
add_action( 'init', function () {
	register_post_type( 'sz_lead', array(
		'labels'          => array(
			'name'          => 'Заявки',
			'singular_name' => 'Заявка',
			'menu_name'     => 'Заявки',
			'all_items'     => 'Все заявки',
			'edit_item'     => 'Заявка',
			'add_new'       => 'Добавить заявку',
			'add_new_item'  => 'Новая заявка',
			'search_items'  => 'Найти заявку',
			'not_found'     => 'Заявок пока нет',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 3,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'map_meta_cap'    => true,
		'show_in_rest'    => false,
	) );
} );

/**
 * Форма заявки. $a: anchor (id блока), topic (тема для письма), fields (набор полей), button.
 */
function sz_form( $a ) {
	$a = wp_parse_args( $a, array(
		'anchor' => 'zayavka',
		'topic'  => 'Заявка с сайта',
		'fields' => array( 'name', 'phone' ),
		'button' => 'Отправить',
		'class'  => '',
	) );
	$sent = isset( $_GET['sent'] ) && '1' === $_GET['sent'] && isset( $_GET['f'] ) && $a['anchor'] === $_GET['f']; // phpcs:ignore
	$err  = isset( $_GET['err'] ) && isset( $_GET['f'] ) && $a['anchor'] === $_GET['f']; // phpcs:ignore
	ob_start();
	if ( $sent ) {
		echo '<p class="notice" role="status">Спасибо! Заявка принята — менеджер перезвонит в ближайшее время. ' . esc_html( sz_hours() ) . '.</p>';
	} elseif ( $err ) {
		echo '<p class="notice notice--err" role="alert">Проверьте номер телефона и отметьте согласие на обработку данных.</p>';
	}
	$uid = 'f-' . sanitize_key( $a['anchor'] );
	?>
	<form class="sz-form <?php echo esc_attr( $a['class'] ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="sz_lead">
		<input type="hidden" name="topic" value="<?php echo esc_attr( $a['topic'] ); ?>">
		<input type="hidden" name="anchor" value="<?php echo esc_attr( $a['anchor'] ); ?>">
		<input type="hidden" name="sz_t" value="<?php echo esc_attr( sz_form_token() ); ?>">
		<input type="hidden" name="sz_js" value="">
		<?php wp_referer_field(); ?>
		<div class="hp" aria-hidden="true"><label>Сайт <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
		<div class="form-row">
			<?php foreach ( $a['fields'] as $f ) : ?>
				<?php if ( 'name' === $f ) : ?>
					<label class="field">Имя<input type="text" name="name" autocomplete="name"></label>
				<?php elseif ( 'phone' === $f ) : ?>
					<label class="field">Телефон<input type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="+7"></label>
				<?php elseif ( 'checkin' === $f ) : ?>
					<label class="field">Заезд<input type="date" name="checkin"></label>
				<?php elseif ( 'checkout' === $f ) : ?>
					<label class="field">Выезд<input type="date" name="checkout"></label>
				<?php elseif ( 'guests' === $f ) : ?>
					<label class="field">Гости<select name="guests"><option>2 взрослых</option><option>1 взрослый</option><option>2 взрослых и ребёнок</option><option>2 взрослых и 2 детей</option><option>Компания, больше 4 человек</option></select></label>
				<?php elseif ( 'ny_offer' === $f ) : ?>
					<label class="field">Что интересует<select name="offer"><option>Путёвка «Лайт» с питанием</option><option>Лечебная программа</option><option>Коттедж</option><option>Пока не знаю, нужна консультация</option></select></label>
				<?php elseif ( 'interest' === $f ) : ?>
					<label class="field">Тема<select name="offer"><option>Бронирование и цены</option><option>Новый год</option><option>Лечебные программы</option><option>Проживание с завтраком</option><option>Корпус №3</option><option>Коттеджи</option><option>Мероприятие или праздник</option><option>Другое</option></select></label>
				<?php elseif ( 'spa' === $f ) : ?>
					<label class="field">Что интересует<select name="offer"><option>Бассейн</option><option>Русская баня на воде</option><option>Хамам с бассейном</option><option>Финская сауна с бассейном</option><option>Соляная пещера</option><option>СПА-капсула</option><option>Другое</option></select></label>
				<?php elseif ( 'family' === $f ) : ?>
					<label class="field">Состав семьи<select name="guests"><option>2 взрослых и ребёнок</option><option>2 взрослых и 2 детей</option><option>1 взрослый и ребёнок</option><option>Большая семья или компания</option><option>Ребёнок до 3 лет</option></select></label>
				<?php elseif ( 'treatment' === $f ) : ?>
					<label class="field">Что интересует<select name="offer"><option>Лечебная программа</option><option>Консультация врача и обследование</option><?php if ( sz_treatment_open_list() ) : ?><option>Платные процедуры без лечебной программы</option><?php endif; ?><option>Санаторно-курортная карта</option><option>Другое</option></select></label>
				<?php elseif ( 'comment' === $f ) : ?>
					<label class="field field--wide">Комментарий<textarea name="comment" rows="3"></textarea></label>
				<?php elseif ( 'submit' === $f ) : ?>
					<button type="submit" class="btn btn--green"><?php echo esc_html( $a['button'] ); ?></button>
				<?php endif; ?>
			<?php endforeach; ?>
			<?php if ( ! in_array( 'submit', $a['fields'], true ) ) : ?>
				<button type="submit" class="btn btn--green"><?php echo esc_html( $a['button'] ); ?></button>
			<?php endif; ?>
		</div>
		<label class="consent" for="<?php echo esc_attr( $uid ); ?>-c"><input type="checkbox" name="consent" value="1" id="<?php echo esc_attr( $uid ); ?>-c" required><span>Даю <a href="<?php echo esc_url( home_url( '/soglasie/' ) ); ?>" target="_blank">согласие на обработку персональных данных</a> в соответствии с <a href="<?php echo esc_url( home_url( '/politika/' ) ); ?>" target="_blank">политикой</a></span></label>
	</form>
	<?php
	return ob_get_clean();
}

add_action( 'admin_post_nopriv_sz_lead', 'sz_handle_lead' );
add_action( 'admin_post_sz_lead', 'sz_handle_lead' );
function sz_handle_lead() {
	// phpcs:disable WordPress.Security.NonceVerification
	$back   = wp_get_referer();
	$back   = $back ? $back : home_url( '/' );
	if ( 0 === strpos( $back, '/' ) ) {
		// Относительный адрес страницы — дописываем домен, чтобы в письме была рабочая ссылка.
		$back = ( is_ssl() ? 'https://' : 'http://' ) . sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ?? '' ) ) . $back; // phpcs:ignore
	}
	$back   = preg_replace( '/#.*$/', '', $back );
	$back   = remove_query_arg( array( 'sent', 'err', 'f' ), $back );
	$anchor = sanitize_key( isset( $_POST['anchor'] ) ? wp_unslash( $_POST['anchor'] ) : 'zayavka' );
	$ok_url = add_query_arg( array( 'sent' => '1', 'f' => $anchor ), $back ) . '#' . $anchor;

	// Явный робот: заполнено скрытое поле или форма отправлена быстрее чем за 3 секунды после открытия страницы.
	// Такие заявки не сохраняем, но отвечаем «спасибо», чтобы робот не подбирал обход.
	$tok = sz_form_token_check( isset( $_POST['sz_t'] ) ? sanitize_text_field( wp_unslash( $_POST['sz_t'] ) ) : '' );
	if ( ! empty( $_POST['website'] ) || ( $tok && $tok['age'] < 3 ) ) {
		wp_safe_redirect( $ok_url );
		exit;
	}

	$get = function ( $k ) {
		return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	};
	$phone   = $get( 'phone' );
	$digits  = preg_replace( '/\D/', '', $phone );
	$consent = ! empty( $_POST['consent'] );

	if ( strlen( $digits ) < 10 || ! $consent ) {
		wp_safe_redirect( add_query_arg( array( 'err' => '1', 'f' => $anchor ), $back ) . '#' . $anchor );
		exit;
	}

	$rows = array(
		'Тема'        => $get( 'topic' ),
		'Имя'         => $get( 'name' ),
		'Телефон'     => $phone,
		'Интересует'  => $get( 'offer' ),
		'Заезд'       => $get( 'checkin' ),
		'Выезд'       => $get( 'checkout' ),
		'Гости'       => $get( 'guests' ),
		'Комментарий' => isset( $_POST['comment'] ) ? sanitize_textarea_field( wp_unslash( $_POST['comment'] ) ) : '',
		'Страница'    => esc_url_raw( $back ),
		'Время'       => wp_date( 'd.m.Y H:i' ),
	);
	// phpcs:enable
	$lines = array();
	foreach ( $rows as $k => $v ) {
		if ( '' !== $v ) {
			$lines[] = $k . ': ' . $v;
		}
	}
	$body  = implode( "\n", $lines );
	$title = ( $rows['Имя'] ? $rows['Имя'] : 'Без имени' ) . ' — ' . $phone;

	// Похоже на спам: сохраняем в «Заявки → Спам» без письма, чтобы менеджер мог проверить и вернуть.
	$js      = isset( $_POST['sz_js'] ) ? sanitize_text_field( wp_unslash( $_POST['sz_js'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$reasons = sz_lead_spam_reasons( $tok, $js, $rows['Имя'], $rows['Комментарий'], $phone );
	if ( $reasons ) {
		$post_id = wp_insert_post( array(
			'post_type'    => 'sz_lead',
			'post_status'  => 'sz_spam',
			'post_title'   => $title,
			'post_content' => $body,
		) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_sz_mail', 'спам: ' . implode( '; ', $reasons ) . ' — письмо не отправлялось' );
		}
		wp_safe_redirect( $ok_url );
		exit;
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'sz_lead',
		'post_status'  => 'private',
		'post_title'   => $title,
		'post_content' => $body,
	) );

	$subject = 'Заявка с сайта ' . wp_parse_url( home_url(), PHP_URL_HOST ) . ': ' . $rows['Тема'];
	$mailed  = wp_mail( sz_email(), $subject, $body, array( 'Content-Type: text/plain; charset=UTF-8' ) );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_sz_mail', $mailed ? 'письмо отправлено' : 'письмо НЕ отправлено' );
	}

	wp_safe_redirect( $ok_url );
	exit;
}

// Колонки в списке заявок.
add_filter( 'manage_sz_lead_posts_columns', function ( $cols ) {
	return array(
		'cb'      => $cols['cb'],
		'title'   => 'Имя и телефон',
		'sz_info' => 'Заявка',
		'sz_mail' => 'Почта',
		'date'    => 'Дата',
	);
} );
add_action( 'manage_sz_lead_posts_custom_column', function ( $col, $id ) {
	if ( 'sz_info' === $col ) {
		echo nl2br( esc_html( wp_trim_words( get_post_field( 'post_content', $id ), 40 ) ) );
	} elseif ( 'sz_mail' === $col ) {
		echo esc_html( get_post_meta( $id, '_sz_mail', true ) );
	}
}, 10, 2 );

/* ---------- Защита заявок от спама ---------- */
/**
 * Метка формы: время открытия страницы и подпись (подделать без ключей сайта нельзя).
 * Браузер человека, начавшего заполнять форму, дописывает в поле sz_js перевёрнутую подпись (assets/js/main.js).
 */
function sz_form_token() {
	$t = time();
	return $t . '.' . sz_form_sig( $t );
}
function sz_form_sig( $t ) {
	return substr( hash_hmac( 'sha256', 'sz-form|' . (int) $t, wp_salt( 'nonce' ) ), 0, 20 );
}
/** Метка верна — array( 'age' => секунд с открытия страницы, 'sig' => подпись ), иначе null. */
function sz_form_token_check( $tok ) {
	if ( ! preg_match( '/^(\d{9,11})\.([a-f0-9]{20})$/', (string) $tok, $m ) ) {
		return null;
	}
	if ( ! hash_equals( sz_form_sig( (int) $m[1] ), $m[2] ) ) {
		return null;
	}
	return array( 'age' => time() - (int) $m[1], 'sig' => $m[2] );
}
/** Почему заявка похожа на спам: список причин, пустой — заявка обычная. */
function sz_lead_spam_reasons( $tok, $js, $name, $comment, $phone ) {
	$r = array();
	if ( ! $tok ) {
		$r[] = 'нет метки формы — отправлено не со страницы сайта';
	} elseif ( strrev( $tok['sig'] ) !== $js ) {
		$r[] = 'форма заполнена не в браузере';
	}
	if ( sz_text_has_link( $name . ' ' . $comment ) ) {
		$r[] = 'адрес сайта в тексте';
	}
	if ( sz_text_is_foreign( $comment ) ) {
		$r[] = 'комментарий без русских букв';
	}
	if ( 0 === strpos( ltrim( $phone ), '+1' ) && 11 === strlen( preg_replace( '/\D/', '', $phone ) ) ) {
		$r[] = 'номер США или Канады';
	}
	return $r;
}
/** Ссылка или адрес сайта в тексте (адрес почты ссылкой не считается). */
function sz_text_has_link( $text ) {
	$text = preg_replace( '/[^\s@]+@[^\s@]+\.[a-z]{2,}/iu', ' ', (string) $text );
	return (bool) preg_match( '~https?://|www\.|\b[a-z0-9][a-z0-9-]*\.(?:com|net|org|pro|info|biz|io|co|xyz|online|site|top|club|shop|store|app|link|click|ru|su|me|us|uk|de|in)\b~iu', $text );
}
/** Текст без русских букв, но с иностранными словами (от трёх слов). */
function sz_text_is_foreign( $text ) {
	return ! preg_match( '/\p{Cyrillic}/u', (string) $text ) && preg_match_all( '/[a-z]{3,}/i', (string) $text ) >= 3;
}

// Статус «Спам» для заявок: в общий список не попадает, своя вкладка «Спам (N)».
add_action( 'init', function () {
	register_post_status( 'sz_spam', array(
		'label'                     => 'Спам',
		'public'                    => false,
		'internal'                  => false,
		'protected'                 => true,
		'exclude_from_search'       => true,
		'show_in_admin_all_list'    => false,
		'show_in_admin_status_list' => true,
		/* translators: %s: число заявок */
		'label_count'               => _n_noop( 'Спам <span class="count">(%s)</span>', 'Спам <span class="count">(%s)</span>' ),
	) );
} );

// Ссылка «В спам» / «Не спам» под заявкой в списке.
add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'sz_lead' !== $post->post_type || ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}
	$to  = 'sz_spam' === $post->post_status ? 'private' : 'sz_spam';
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=sz_lead_status&post=' . $post->ID . '&to=' . $to ), 'sz_lead_status_' . $post->ID );
	$actions['sz_spam'] = '<a href="' . esc_url( $url ) . '">' . ( 'private' === $to ? 'Не спам' : 'В спам' ) . '</a>';
	unset( $actions['inline hide-if-no-js'] ); // «Свойства» сбросили бы статус «Спам».
	return $actions;
}, 10, 2 );

add_action( 'admin_post_sz_lead_status', function () {
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$to = ( isset( $_GET['to'] ) && 'private' === $_GET['to'] ) ? 'private' : 'sz_spam'; // phpcs:ignore WordPress.Security.NonceVerification
	check_admin_referer( 'sz_lead_status_' . $id );
	if ( ! $id || 'sz_lead' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_die( 'Нет доступа к заявке.' );
	}
	wp_update_post( array( 'ID' => $id, 'post_status' => $to ) );
	if ( 'private' === $to ) {
		update_post_meta( $id, '_sz_mail', 'возвращена из спама — письмо не отправлялось' );
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=sz_lead' . ( 'private' === $to ? '&post_status=sz_spam' : '' ) ) );
	exit;
} );

// Спам старше 30 дней удаляется сам, раз в сутки.
add_action( 'sz_spam_cleanup', function () {
	$ids = get_posts( array(
		'post_type'      => 'sz_lead',
		'post_status'    => 'sz_spam',
		'fields'         => 'ids',
		'posts_per_page' => 200,
		'no_found_rows'  => true,
		'date_query'     => array( array( 'before' => '30 days ago' ) ),
	) );
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'sz_spam_cleanup' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'sz_spam_cleanup' );
	}
} );

/* ---------- Страницы темы ---------- */
/** Создаёт недостающие страницы темы. Срабатывает при активации и после обновления темы. */
function sz_ensure_pages() {
	$pages = array(
		'novyj-god' => 'Новый год 2027 в санатории «Касимовские Зори»',
		'ceny'      => 'Цены',
		'lechenie'  => 'Лечение',
		'spa'       => 'СПА: бассейны, хаммамы и бани',
		'semya'     => 'Отдых всей семьёй',
		'prozhivanie' => 'Проживание',
		'chem-zanyatsya' => 'Чем заняться',
		'voprosy'   => 'Вопросы и ответы',
		'meropriyatiya' => 'Мероприятия',
		'territoriya' => 'Территория',
		'kak-dobratsya' => 'Как добраться',
		'kontakty'  => 'Контакты',
		'politika'  => 'Политика обработки персональных данных',
		'soglasie'  => 'Согласие на обработку персональных данных',
	);
	foreach ( $pages as $slug => $title ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => '',
			) );
		}
	}
	// Переименованные страницы: старое название меняем, только если его не правили вручную.
	$renamed = array(
		'spa' => array( array( 'СПА и бани', 'СПА: бассейн и бани' ), 'СПА: бассейны, хаммамы и бани' ),
	);
	foreach ( $renamed as $slug => $names ) {
		$p = get_page_by_path( $slug );
		if ( $p && in_array( $p->post_title, $names[0], true ) ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_title' => $names[1] ) );
		}
	}
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'sz_pages_ver', SZ_VER );
}

add_action( 'after_switch_theme', function () {
	if ( ! get_option( 'timezone_string' ) ) {
		update_option( 'timezone_string', 'Europe/Moscow' );
	}
	update_option( 'blogname', 'Санаторий «Касимовские Зори»' );
	update_option( 'blogdescription', 'Лечение и отдых на берегу Оки' );
	sz_ensure_pages();
} );

add_action( 'init', function () {
	if ( get_option( 'sz_pages_ver' ) !== SZ_VER ) {
		sz_ensure_pages();
	}
}, 30 );

// Страницу политики WordPress тоже считает «политикой конфиденциальности».
add_action( 'init', function () {
	$p = get_page_by_path( 'politika' );
	if ( $p && (int) get_option( 'wp_page_for_privacy_policy' ) !== (int) $p->ID ) {
		update_option( 'wp_page_for_privacy_policy', $p->ID );
	}
}, 20 );

require_once get_theme_file_path( 'inc/legal.php' );
require_once get_theme_file_path( 'inc/treatment-data.php' );
require_once get_theme_file_path( 'inc/spa-data.php' );
require_once get_theme_file_path( 'inc/family-data.php' );
require_once get_theme_file_path( 'inc/faq-data.php' );
require_once get_theme_file_path( 'inc/events-data.php' );
require_once get_theme_file_path( 'inc/territory-data.php' );
require_once get_theme_file_path( 'inc/trail-map.php' );
require_once get_theme_file_path( 'inc/stay-data.php' );
require_once get_theme_file_path( 'inc/price-data.php' );
require_once get_theme_file_path( 'inc/leisure-data.php' );
require_once get_theme_file_path( 'inc/contacts.php' );

/* ---------- Таблицы цен ---------- */
function sz_fmt( $n ) {
	if ( is_string( $n ) && ! is_numeric( $n ) ) {
		return $n;
	}
	return $n ? number_format( (int) $n, 0, ',', ' ' ) : '—';
}

/** Таблица номеров: строки [категория, 1 гость, 2 гостя, 3 гостя, ребёнок осн. место, ребёнок доп. место]. */
function sz_room_table( $rows ) {
	ob_start();
	?>
	<div class="table-wrap"><table class="prices">
		<thead><tr><th>Категория номера</th><th class="num">1 гость</th><th class="num">2 гостя</th><th class="num">3 гостя</th><th class="num">Ребёнок 3–14 лет, основное место</th><th class="num">Ребёнок 3–14 лет, доп. место</th></tr></thead>
		<tbody>
		<?php foreach ( $rows as $r ) : ?>
			<tr><td><?php echo esc_html( $r[0] ); ?></td><?php for ( $i = 1; $i <= 5; $i++ ) : ?><td class="num"><?php echo esc_html( sz_fmt( $r[ $i ] ) ); ?></td><?php endfor; ?></tr>
		<?php endforeach; ?>
		</tbody>
	</table></div>
	<?php
	return ob_get_clean();
}

/** Простая таблица: $head — заголовки, $rows — строки; колонки после первой выравниваются по правому краю. */
function sz_simple_table( $head, $rows ) {
	ob_start();
	?>
	<div class="table-wrap"><table class="prices">
		<thead><tr><?php foreach ( $head as $i => $h ) : ?><th<?php echo $i ? ' class="num"' : ''; ?>><?php echo esc_html( $h ); ?></th><?php endforeach; ?></tr></thead>
		<tbody>
		<?php foreach ( $rows as $r ) : ?>
			<tr><?php foreach ( $r as $i => $c ) : ?><td<?php echo $i ? ' class="num"' : ''; ?>><?php echo esc_html( $i ? sz_fmt( $c ) : $c ); ?></td><?php endforeach; ?></tr>
		<?php endforeach; ?>
		</tbody>
	</table></div>
	<?php
	return ob_get_clean();
}
