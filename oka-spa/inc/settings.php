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
		'ok_email'    => array( 'Почта на сайте и для заявок', 'oka-spa-zori@bk.ru', 'email' ),
		'ok_hours'    => array( 'Часы работы отдела бронирования, пусто — не показывать', 'Ежедневно с 9:00 до 21:00', 'text' ),
		'ok_max'      => array( 'MAX: ссылка на профиль (https://max.ru/u/…), пусто — без MAX', 'https://max.ru/u/f9LHodD0cOLQ0iyLe1uCsH8jj5ft_8vFl9f4Cz6z2IL9Ttn-ICZ_dBJOr1g', 'text' ),
		'ok_wa'       => array( 'WhatsApp: номер, пусто — без WhatsApp', '+7 977 815-80-79', 'text' ),
		'ok_wa_text'  => array( 'WhatsApp: готовый текст сообщения', 'Здравствуйте. У меня вопрос по Ока SPA, корпус № 2.', 'text' ),
		'ok_address'  => array( 'Адрес', '391333, Рязанская область, Касимовский муниципальный округ, село Телебукино, 7Е', 'textarea' ),
		'ok_bnovo'    => array( 'Bnovo: UID модуля бронирования (Bnovo → Каналы продаж → Модуль онлайн-бронирования). Пусто — вместо модуля работает форма заявки', '', 'text' ),
		'ok_bnovo_code' => array( 'Bnovo: готовый код модуля целиком, как на «Жемчужине». Если заполнено, страница «Бронирование» выводит его вместо стандартного', '', 'code' ),
		'ok_metrika'  => array( 'Номер счётчика Яндекс Метрики, пусто — без счётчика', '', 'text' ),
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

add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'ok_main', array( 'title' => 'Ока SPA: контакты, Bnovo, реквизиты', 'priority' => 25 ) );
	foreach ( ok_fields() as $id => $f ) {
		$san = array( 'textarea' => 'sanitize_textarea_field', 'code' => 'ok_sanitize_code' );
		$c->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => $san[ $f[2] ] ?? 'sanitize_text_field' ) );
		$c->add_control( $id, array( 'label' => $f[0], 'section' => 'ok_main', 'type' => 'code' === $f[2] ? 'textarea' : $f[2] ) );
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
function ok_metrika_id() {
	return (int) preg_replace( '/\D/', '', ok_mod( 'ok_metrika' ) );
}
function ok_map_link() {
	return 'https://yandex.ru/maps/?text=' . rawurlencode( 'санаторий Касимовские Зори, село Телебукино, 7Е' );
}
