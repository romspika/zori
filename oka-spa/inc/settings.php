<?php
/**
 * Настройки: «Внешний вид → Настроить → Ока SPA: контакты, Bnovo, реквизиты».
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ok_fields() {
	return array(
		'ok_phone'    => array( 'Телефон', '+7 (495) 085-98-30', 'text' ),
		'ok_email'    => array( 'Почта, которую видят посетители (подвал, «Контакты», политика)', 'oka-spa-zori@bk.ru', 'email' ),
		'ok_amo_email' => array( 'amoCRM: адрес источника «Автообработка писем» для заявок с форм сайта. Пусто — заявки в amoCRM не отправляются', '', 'text' ),
		'ok_amo_chat_email' => array( 'amoCRM: адрес второго источника «Автообработка писем» — для чата Venyoo. Пусто — чат в amoCRM не отправляется', '', 'text' ),
		'ok_amo_empty' => array( 'amoCRM: что писать в письме, если поле не заполнено', 'blank', 'select', array(
			'blank' => 'Оставить строку пустой',
			'skip'  => 'Убрать строку из письма',
			'dash'  => 'Поставить прочерк (даты в amoCRM станут 01.01.1970)',
		) ),
		'ok_lead_email' => array( 'Копия заявок с форм людям: адрес или несколько через запятую. Не указывайте ящик, подключённый к amoCRM, — будут двойные сделки. Пусто — копия не отправляется, а пока не заполнен адрес amoCRM, заявки идут на почту выше', '', 'text' ),
		'ok_hours'    => array( 'Часы работы отдела бронирования, пусто — не показывать', 'Ежедневно с 9:00 до 21:00', 'text' ),
		'ok_max'      => array( 'MAX: ссылка на профиль (https://max.ru/u/…), пусто — без MAX', 'https://max.ru/u/f9LHodD0cOLQ0iyLe1uCsH8jj5ft_8vFl9f4Cz6z2IL9Ttn-ICZ_dBJOr1g', 'text' ),
		'ok_wa'       => array( 'WhatsApp: номер, пусто — без WhatsApp', '+7 977 815-80-79', 'text' ),
		'ok_wa_text'  => array( 'WhatsApp: готовый текст сообщения', 'Здравствуйте. У меня вопрос по Ока SPA, корпус № 2.', 'text' ),
		'ok_address'  => array( 'Адрес', '391333, Рязанская область, Касимовский муниципальный округ, село Телебукино, 7Е', 'textarea' ),
		'ok_bnovo'    => array( 'Bnovo: UID модуля бронирования (Bnovo → Каналы продаж → Модуль онлайн-бронирования). Пусто — вместо модуля работает форма заявки', '', 'text' ),
		'ok_bnovo_code' => array( 'Bnovo: готовый код модуля целиком, как на «Жемчужине». Если заполнено, страница «Бронирование» выводит его вместо стандартного', '', 'code' ),
		'ok_metrika'  => array( 'Яндекс Метрика: номер счётчика (можно вставить код целиком — номер найдём сами), пусто — без счётчика. Включается после согласия посетителя на cookie', '', 'metrika' ),
		'ok_venyoo'   => array( 'Онлайн-чат Venyoo: номер виджета (widget_id) или код целиком, пусто — без чата. Работает у всех посетителей сразу', '6459940496605194288', 'venyoo' ),
		'ok_company'  => array( 'Юрлицо', 'ООО «АРТ-ГРУПП»', 'text' ),
		'ok_inn'      => array( 'ИНН', '5040193573', 'text' ),
		'ok_kpp'      => array( 'КПП', '504001001', 'text' ),
		'ok_ogrn'     => array( 'ОГРН', '1245000128746', 'text' ),
		'ok_jaddress' => array( 'Юридический адрес', '140150, Московская обл., Раменский р-н, пгт Быково, ул. Октябрьская, 20а/1', 'textarea' ),
		'ok_reestr'   => array( 'Номер в реестре средств размещения, пусто — не показывать', '', 'text' ),
	);
}

/** Код модуля Bnovo содержит <script>: сохраняем его только от администратора, которому WordPress это разрешает. */
function ok_sanitize_code( $v ) {
	return current_user_can( 'unfiltered_html' ) ? trim( (string) $v ) : get_theme_mod( 'ok_bnovo_code', '' );
}

/** Достаёт номер из вставленного кода (по шаблону) или оставляет только цифры, если вставили сам номер. */
function ok_pick_id( $v, $re ) {
	$v = (string) $v;
	return preg_match( $re, $v, $m ) ? $m[1] : preg_replace( '/\D/', '', $v );
}
function ok_sanitize_metrika( $v ) {
	return ok_pick_id( $v, '/(?:ym\(\s*|mc\.yandex\.ru\/watch\/|metrika\/tag\.js\?id=)(\d{5,})/' );
}
function ok_sanitize_venyoo( $v ) {
	return ok_pick_id( $v, '/widget_id=(\d+)/' );
}

add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'ok_main', array( 'title' => 'Ока SPA: контакты, Bnovo, Метрика, чат, реквизиты', 'priority' => 25 ) );
	$san = array( 'textarea' => 'sanitize_textarea_field', 'code' => 'ok_sanitize_code', 'metrika' => 'ok_sanitize_metrika', 'venyoo' => 'ok_sanitize_venyoo' );
	$ctl = array( 'code' => 'textarea', 'metrika' => 'text', 'venyoo' => 'text' );
	foreach ( ok_fields() as $id => $f ) {
		$c->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => $san[ $f[2] ] ?? 'sanitize_text_field' ) );
		$c->add_control( $id, array( 'label' => $f[0], 'section' => 'ok_main', 'type' => $ctl[ $f[2] ] ?? $f[2], 'choices' => $f[3] ?? array(), 'description' => 'ok_amo_chat_email' === $id ? 'Адрес для Venyoo (Интеграции → Webhook → Адрес скрипта), никому его не показывайте:<br><code style="display:block;margin-top:6px;word-break:break-all;user-select:all">' . esc_html( ok_chat_hook_url() ) . '</code>' : '' ) );
	}
} );

function ok_mod( $k ) {
	$f = ok_fields();
	$v = get_theme_mod( $k, $f[ $k ][1] );
	return is_string( $v ) ? trim( $v ) : '';
}
function ok_phone() {
	return ok_mod( 'ok_phone' );
}
function ok_phone_href( $p = '' ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $p ? $p : ok_phone() );
}
/** Мессенджеры — те же, что на san-zori.ru: ключ => [название, адрес]. Ключ — и файл иконки, и цель Метрики. */
function ok_messengers() {
	$out = array();
	if ( 0 === strpos( ok_mod( 'ok_max' ), 'https://' ) ) {
		$out['max'] = array( 'MAX', ok_mod( 'ok_max' ) );
	}
	$wa = preg_replace( '/^8(?=\d{10}$)/', '7', preg_replace( '/\D/', '', ok_mod( 'ok_wa' ) ) );
	if ( $wa ) {
		$out['whatsapp'] = array( 'WhatsApp', 'https://wa.me/' . $wa . ( ok_mod( 'ok_wa_text' ) ? '?text=' . rawurlencode( ok_mod( 'ok_wa_text' ) ) : '' ) );
	}
	return $out;
}
function ok_messenger_links( $size ) {
	$html = '';
	foreach ( ok_messengers() as $k => $m ) {
		$html .= '<a class="msg" href="' . esc_url( $m[1] ) . '" target="_blank" rel="noopener nofollow" data-goal="' . esc_attr( $k ) . '" aria-label="Написать в ' . esc_attr( $m[0] ) . '"><img src="' . esc_url( get_theme_file_uri( 'assets/icons/' . $k . '.svg' ) ) . '" width="' . (int) $size . '" height="' . (int) $size . '" alt=""><span>' . esc_html( $m[0] ) . '</span></a>';
	}
	return $html;
}
function ok_email() {
	return ok_mod( 'ok_email' );
}
/** Адрес парсера amoCRM («Автообработка писем») или пустая строка. */
function ok_amo_email() {
	return (string) sanitize_email( ok_mod( 'ok_amo_email' ) );
}
/** Адрес парсера amoCRM для чата или пустая строка. */
function ok_amo_chat_email() {
	return (string) sanitize_email( ok_mod( 'ok_amo_chat_email' ) );
}
/** Кому, кроме amoCRM, отправлять заявку. Без amoCRM и без отдельного адреса — на почту сайта. */
function ok_lead_emails() {
	$list = array_filter( array_map( 'sanitize_email', preg_split( '/[\s,;]+/', ok_mod( 'ok_lead_email' ) ) ) );
	$list = array_values( array_diff( array_unique( $list ), array( ok_amo_email(), ok_amo_chat_email() ) ) );
	return $list || ok_amo_email() ? $list : array( ok_email() );
}
function ok_metrika_id() {
	return (int) ok_sanitize_metrika( ok_mod( 'ok_metrika' ) );
}
/** Номер виджета Venyoo (строкой: он длиннее, чем помещается в int на 32-битном PHP). */
function ok_venyoo_id() {
	return ok_sanitize_venyoo( ok_mod( 'ok_venyoo' ) );
}
/** Адрес скрипта чата. Он подключается сразу, у всех посетителей (startChat в main.js), согласие на cookie не нужно. */
function ok_chat_src() {
	return ok_venyoo_id() ? 'https://api.venyoo.ru/wnew.js?wc=venyoo/default/science&widget_id=' . ok_venyoo_id() : '';
}
/** Нужна ли плашка cookie: есть Метрика (спрашиваем согласие) или чат (только сообщаем). */
function ok_cookie_on() {
	return (bool) ( ok_metrika_id() || ok_venyoo_id() );
}
/** Режим плашки: ask — Метрика включится после согласия; info — только сообщаем про чат, выбирать нечего. */
function ok_cookie_mode() {
	return ok_metrika_id() ? 'ask' : ( ok_venyoo_id() ? 'info' : '' );
}
/** Текст плашки: называет только то, что на сайте реально подключено. */
function ok_cookie_text() {
	if ( ok_metrika_id() ) {
		return 'С вашего согласия подключим Яндекс Метрику (она показывает, какие страницы полезны гостям). Без неё сайт тоже работает.'
			. ( ok_venyoo_id() ? ' Онлайн-чат Venyoo работает всегда и тоже может использовать cookie.' : '' );
	}
	return 'На сайте работает онлайн-чат Venyoo: в нём можно задать вопрос прямо на сайте. Сервис может использовать cookie.';
}
function ok_map_link() {
	return 'https://yandex.ru/maps/?text=' . rawurlencode( 'санаторий Касимовские Зори, село Телебукино, 7Е' );
}
