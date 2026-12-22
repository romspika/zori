<?php
/**
 * Чат Venyoo → amoCRM. Venyoo вызывает наш адрес (Webhook) при каждой заявке из чата, сайт записывает её в «Заявки»
 * и отправляет письмо постоянного вида на второй источник «Автообработка писем».
 * Напрямую письмо Venyoo не подходит: в нём нет подписей у строк, и amoCRM не отличит имя от города.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Секретная часть адреса. В репозиторий не попадает: считается из ключей wp-config.php. */
function ok_chat_key() {
	return substr( hash_hmac( 'sha256', 'ok-venyoo', wp_salt( 'auth' ) ), 0, 32 );
}
function ok_chat_hook_url() {
	return rest_url( 'oka-spa/v1/venyoo/' . ok_chat_key() );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'oka-spa/v1', '/venyoo/(?P<key>[a-f0-9]{32})', array(
		'methods'             => array( 'GET', 'POST' ),
		'callback'            => 'ok_chat_hook',
		'permission_callback' => function ( $r ) {
			return hash_equals( ok_chat_key(), (string) $r['key'] );
		},
		'show_in_index'       => false,
	) );
} );

function ok_chat_hook( WP_REST_Request $r ) {
	if ( 'GET' === $r->get_method() ) {
		return array( 'ok' => true, 'message' => 'Адрес работает. Вставьте его в Venyoo: Интеграции → Webhook.' );
	}
	$p = (array) $r->get_body_params();
	$p = $p ? $p : (array) $r->get_json_params();
	if ( isset( $p['lead'] ) ) {
		$lead = is_string( $p['lead'] ) ? json_decode( $p['lead'], true ) : $p['lead'];
		$p    = is_array( $lead ) ? $lead + $p : $p;
	}
	$get = function ( $k, $len = 300 ) use ( $p ) {
		$v = isset( $p[ $k ] ) && is_scalar( $p[ $k ] ) ? (string) $p[ $k ] : '';
		$v = mb_check_encoding( $v, 'UTF-8' ) ? $v : mb_convert_encoding( $v, 'UTF-8', 'Windows-1251' );
		return trim( mb_substr( sanitize_textarea_field( $v ), 0, $len ) );
	};
	$name  = $get( 'first_last_name' );
	$phone = ok_phone_e164( $get( 'phone' ) );
	$email = sanitize_email( $get( 'email' ) );
	$text  = $get( 'question', 5000 );
	if ( '' === $phone . $email . $text ) {
		return array( 'ok' => true, 'message' => 'Пустая заявка, пропущена.' );
	}

	// Venyoo может вызвать адрес повторно: одну и ту же заявку записываем один раз.
	$vid = preg_replace( '/\D/', '', $get( 'id' ) );
	$vid = $vid ? $vid : 'h' . md5( $phone . '|' . $email . '|' . $text . '|' . $get( 'created_at' ) );
	if ( get_posts( array( 'post_type' => 'ok_lead', 'post_status' => array( 'private', 'publish', 'draft', 'trash', 'ok_spam' ), 'meta_key' => '_ok_venyoo_id', 'meta_value' => $vid, 'fields' => 'ids', 'posts_per_page' => 1 ) ) ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		return array( 'ok' => true, 'message' => 'Эта заявка уже записана.' );
	}

	// Страница чата — та из двух ссылок, которая ведёт на наш сайт; чужой адрес — откуда пришёл посетитель.
	$own  = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$page = '';
	$ref  = '';
	foreach ( array( $get( 'ref_host', 1000 ), $get( 'form_page', 1000 ) ) as $u ) {
		if ( '' === $u ) {
			continue;
		}
		$full = preg_match( '~^https?://~i', $u ) ? $u : 'https://' . ltrim( $u, '/' );
		$host = preg_replace( '/^www\./', '', (string) wp_parse_url( $full, PHP_URL_HOST ) );
		if ( $host === $own ) {
			$page = strlen( $full ) > strlen( $page ) ? $full : $page;
		} elseif ( $host ) {
			$ref = $host;
		}
	}
	$query = array();
	wp_parse_str( (string) wp_parse_url( $page, PHP_URL_QUERY ), $query );
	$marks = array( 'ok_ref' => $ref );
	foreach ( ok_mark_keys() as $k ) {
		if ( 'ok_ref' !== $k ) {
			$v           = $get( $k, 200 );
			$marks[ $k ] = '' === $v && isset( $query[ $k ] ) && is_string( $query[ $k ] ) ? mb_substr( sanitize_text_field( $query[ $k ] ), 0, 200 ) : $v;
		}
	}

	$rows = array(
		'Источник' => 'Чат Venyoo',
		'Сайт'     => (string) wp_parse_url( home_url(), PHP_URL_HOST ),
		'Имя'      => $name ? $name : 'Без имени',
		'Телефон'  => $phone,
		'E-mail'   => $email,
		'Вопрос'   => $text,
		// region — город, который гость сам написал в чате; geo_city — город по IP, он часто неточный.
		'Город'    => $get( 'region' ) ? $get( 'region' ) : $get( 'geo_city' ),
		'Страница' => preg_replace( '/[?#].*$/', '', $page ),
	);
	$body = array();
	foreach ( array_filter( $rows ) as $k => $v ) {
		$body[] = $k . ': ' . $v;
	}
	$body = implode( "\n", $body );
	$id   = wp_insert_post( wp_slash( array(
		'post_type'    => 'ok_lead',
		'post_status'  => 'private',
		'post_title'   => 'Чат: ' . $rows['Имя'] . ( $phone ? ', ' . $phone : '' ),
		'post_content' => $body,
	) ) );
	$id   = is_wp_error( $id ) ? 0 : (int) $id;

	$rows['Откуда пришёл'] = ok_lead_from( $marks );
	unset( $marks['ok_ref'] );
	$amo_body = ok_amo_lines( array( 'Номер заявки' => (string) $id ) + $rows + $marks );
	if ( $id ) {
		update_post_meta( $id, '_ok_venyoo_id', $vid );
		update_post_meta( $id, '_ok_amo_body', wp_slash( $amo_body ) );
		$raw = array();
		foreach ( $p as $k => $v ) {
			if ( is_scalar( $v ) && '' !== (string) $v && ! in_array( $k, array( 'client_ip', 'owner_user_id', 'lead' ), true ) ) {
				$raw[] = sanitize_text_field( (string) $k ) . ': ' . $get( $k, 1000 );
			}
		}
		update_post_meta( $id, '_ok_raw', wp_slash( implode( "\n", $raw ) ) );
	}
	$note = ok_send_lead( $id, $body, $amo_body, $phone, true );
	if ( $id ) {
		update_post_meta( $id, '_ok_mail', $note );
	}
	return array( 'ok' => true, 'id' => $id );
}
