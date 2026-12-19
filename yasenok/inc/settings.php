<?php
/**
 * Настройки: «Внешний вид → Настроить → Ясенок: контакты, мессенджеры, Метрика, чат, реквизиты».
 * Устроено как на oka-spa-zori.ru.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ys_fields() {
	return array(
		'ys_phone'    => array( 'Телефон', '+7 919 102-81-33', 'text' ),
		'ys_email'    => array( 'Почта на сайте и для заявок', 'ag-hotel@mail.ru', 'email' ),
		'ys_hours'    => array( 'Когда отвечаете на звонки, пусто — не показывать', '', 'text' ),
		'ys_max'      => array( 'MAX: ссылка на профиль (https://max.ru/u/…), пусто — без MAX', '', 'text' ),
		'ys_wa'       => array( 'WhatsApp: номер, пусто — без WhatsApp', '+7 919 102-81-33', 'text' ),
		'ys_wa_text'  => array( 'WhatsApp: готовый текст сообщения', 'Здравствуйте. Хотим поехать группой в детский лагерь «Ясенок».', 'text' ),
		'ys_address'  => array( 'Адрес лагеря', 'Рязанская область, Ухоловский район, село Ясенок, улица Однодворцы, 38', 'textarea' ),
		'ys_metrika'  => array( 'Яндекс Метрика: номер счётчика (можно вставить код целиком — номер найдём сами), пусто — без счётчика. Включается после согласия посетителя на cookie', '', 'metrika' ),
		'ys_venyoo'   => array( 'Онлайн-чат Venyoo: номер виджета (widget_id) или код целиком, пусто — без чата. Работает у всех посетителей сразу', '', 'venyoo' ),
		'ys_tips'     => array( 'Мальчик из логотипа подсказывает на страницах', '1', 'checkbox' ),
		'ys_company'  => array( 'Юрлицо', 'ООО «АРТ-ГРУПП»', 'text' ),
		'ys_inn'      => array( 'ИНН', '5040193573', 'text' ),
		'ys_kpp'      => array( 'КПП', '504001001', 'text' ),
		'ys_ogrn'     => array( 'ОГРН', '1245000128746', 'text' ),
		'ys_jaddress' => array( 'Юридический адрес', '140150, Московская обл., Раменский р-н, пгт Быково, ул. Октябрьская, 20а/1', 'textarea' ),
		'ys_reestr'   => array( 'Реестр организаций отдыха детей и их оздоровления: номер или ссылка, пусто — не показывать', '', 'text' ),
		'ys_site'     => array( 'Сайт компании в подвале, пусто — не показывать', 'https://ag-hotel.ru/', 'url' ),
	);
}

/** Достаёт номер из вставленного кода (по шаблону) или оставляет только цифры, если вставили сам номер. */
function ys_pick_id( $v, $re ) {
	$v = (string) $v;
	return preg_match( $re, $v, $m ) ? $m[1] : preg_replace( '/\D/', '', $v );
}
function ys_sanitize_metrika( $v ) {
	return ys_pick_id( $v, '/(?:ym\(\s*|mc\.yandex\.ru\/watch\/|metrika\/tag\.js\?id=)(\d{5,})/' );
}
function ys_sanitize_venyoo( $v ) {
	return ys_pick_id( $v, '/widget_id=(\d+)/' );
}
function ys_sanitize_check( $v ) {
	return $v ? '1' : '';
}

add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'ys_main', array( 'title' => 'Ясенок: контакты, мессенджеры, Метрика, чат, реквизиты', 'priority' => 25 ) );
	$san = array( 'textarea' => 'sanitize_textarea_field', 'metrika' => 'ys_sanitize_metrika', 'venyoo' => 'ys_sanitize_venyoo', 'checkbox' => 'ys_sanitize_check', 'url' => 'esc_url_raw', 'email' => 'sanitize_email' );
	$ctl = array( 'metrika' => 'text', 'venyoo' => 'text' );
	foreach ( ys_fields() as $id => $f ) {
		$c->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => $san[ $f[2] ] ?? 'sanitize_text_field' ) );
		$c->add_control( $id, array( 'label' => $f[0], 'section' => 'ys_main', 'type' => $ctl[ $f[2] ] ?? $f[2] ) );
	}
} );

function ys_mod( $k ) {
	$f = ys_fields();
	$v = get_theme_mod( $k, $f[ $k ][1] );
	return is_string( $v ) ? trim( $v ) : ( $v ? '1' : '' );
}
function ys_phone() {
	return ys_mod( 'ys_phone' );
}
function ys_phone_href( $p = '' ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $p ? $p : ys_phone() );
}
function ys_email() {
	return ys_mod( 'ys_email' );
}
function ys_tips_on() {
	return '1' === ys_mod( 'ys_tips' );
}
/** Мессенджеры — как на san-zori.ru и oka-spa-zori.ru: ключ => [название, адрес]. Ключ — и файл иконки, и цель Метрики. */
function ys_messengers() {
	$out = array();
	if ( 0 === strpos( ys_mod( 'ys_max' ), 'https://' ) ) {
		$out['max'] = array( 'MAX', ys_mod( 'ys_max' ) );
	}
	$wa = preg_replace( '/^8(?=\d{10}$)/', '7', preg_replace( '/\D/', '', ys_mod( 'ys_wa' ) ) );
	if ( $wa ) {
		$out['whatsapp'] = array( 'WhatsApp', 'https://wa.me/' . $wa . ( ys_mod( 'ys_wa_text' ) ? '?text=' . rawurlencode( ys_mod( 'ys_wa_text' ) ) : '' ) );
	}
	return $out;
}
function ys_messenger_links( $size, $label = true ) {
	$html = '';
	foreach ( ys_messengers() as $k => $m ) {
		$html .= '<a class="msg" href="' . esc_url( $m[1] ) . '" target="_blank" rel="noopener nofollow" data-goal="' . esc_attr( $k ) . '" aria-label="Написать в ' . esc_attr( $m[0] ) . '"><img src="' . esc_url( get_theme_file_uri( 'assets/icons/' . $k . '.svg' ) ) . '" width="' . (int) $size . '" height="' . (int) $size . '" alt="">' . ( $label ? '<span>' . esc_html( $m[0] ) . '</span>' : '' ) . '</a>';
	}
	return $html;
}
function ys_metrika_id() {
	return (int) ys_sanitize_metrika( ys_mod( 'ys_metrika' ) );
}
/** Номер виджета Venyoo (строкой: он длиннее, чем помещается в int на 32-битном PHP). */
function ys_venyoo_id() {
	return ys_sanitize_venyoo( ys_mod( 'ys_venyoo' ) );
}
/** Адрес скрипта чата. Подключается сразу, у всех посетителей (startChat в main.js), согласие на cookie не нужно. */
function ys_chat_src() {
	return ys_venyoo_id() ? 'https://api.venyoo.ru/wnew.js?wc=venyoo/default/science&widget_id=' . ys_venyoo_id() : '';
}
/** Нужна ли плашка cookie: есть Метрика (спрашиваем согласие) или чат (только сообщаем). */
function ys_cookie_on() {
	return (bool) ( ys_metrika_id() || ys_venyoo_id() );
}
/** Режим плашки: ask — Метрика включится после согласия; info — только сообщаем про чат. */
function ys_cookie_mode() {
	return ys_metrika_id() ? 'ask' : ( ys_venyoo_id() ? 'info' : '' );
}
/** Текст плашки: называет только то, что на сайте реально подключено. */
function ys_cookie_text() {
	if ( ys_metrika_id() ) {
		return 'С вашего согласия подключим Яндекс Метрику (она показывает, какие страницы полезны посетителям). Без неё сайт тоже работает.'
			. ( ys_venyoo_id() ? ' Онлайн-чат Venyoo работает всегда и тоже может использовать cookie.' : '' );
	}
	return 'На сайте работает онлайн-чат Venyoo: в нём можно задать вопрос прямо на сайте. Сервис может использовать cookie.';
}
/** Координаты санатория (со старого сайта лагеря): широта, долгота. */
function ys_geo() {
	return array( 53.820763, 40.378032 );
}
/** Яндекс Карты: маршрут до санатория (откуда — посетитель выберет сам или возьмётся его местоположение). */
function ys_map_link() {
	list( $lat, $lon ) = ys_geo();
	return 'https://yandex.ru/maps/?rtext=~' . $lat . '%2C' . $lon . '&rtt=auto';
}
