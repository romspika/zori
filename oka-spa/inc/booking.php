<?php
/**
 * Бронирование. Пока UID Bnovo не указан, даты из строки на главной попадают в форму заявки.
 * Когда UID (или готовый код) указан в «Настроить», на странице /bronirovanie/ открывается модуль Bnovo с этими датами.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ok_bnovo_uid() {
	$u = strtolower( ok_mod( 'ok_bnovo' ) );
	return preg_match( '/^[a-f0-9]{8}(-[a-f0-9]{4}){3}-[a-f0-9]{12}$/', $u ) ? $u : '';
}
function ok_bnovo_on() {
	return ok_bnovo_uid() || ok_mod( 'ok_bnovo_code' );
}
/** Есть ли на сайте цены: подключён Bnovo или цены вписаны в inc/rooms-data.php. От этого зависят подписи кнопок. */
function ok_has_prices() {
	return ok_bnovo_on() || array_filter( wp_list_pluck( ok_rooms(), 'price' ) );
}
function ok_book_label() {
	return 'Бронирование';   // цены — отдельная страница /ceny/
}
/** Номера списком ссылок: «201 и 301»; больше трёх — «15 номеров» со ссылкой на все номера. */
function ok_room_links( $nums ) {
	if ( count( $nums ) > 3 ) {
		return '<a href="' . esc_url( home_url( '/nomera/' ) ) . '">' . count( $nums ) . ' номеров</a>';
	}
	$a = array_map( function ( $n ) { return '<a href="' . esc_url( ok_room_url( $n ) ) . '">' . (int) $n . '</a>'; }, $nums );
	return ( count( $a ) > 1 ? 'Номера ' : 'Номер ' ) . ( count( $a ) > 1 ? implode( ', ', array_slice( $a, 0, -1 ) ) . ' и ' . end( $a ) : $a[0] );
}
function ok_book_url( $room = 0 ) {
	return home_url( '/bronirovanie/' ) . ( $room ? '?nomer=' . (int) $room : '' );
}

/** Даты и гости из адреса страницы: [заезд, выезд, гости], даты в виде ГГГГ-ММ-ДД или пусто. */
function ok_book_request() {
	// phpcs:disable WordPress.Security.NonceVerification
	$d = array();
	foreach ( array( 'dfrom', 'dto' ) as $k ) {
		$v       = isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : '';
		$t       = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? date_create( $v ) : ( preg_match( '/^\d{2}-\d{2}-\d{4}$/', $v ) ? date_create_from_format( '!d-m-Y', $v ) : null );
		$d[ $k ] = $t ? $t->format( 'Y-m-d' ) : '';
	}
	$a = isset( $_GET['adults'] ) ? (int) $_GET['adults'] : 0;
	// phpcs:enable
	return array( $d['dfrom'], $d['dto'], $a >= 1 && $a <= 9 ? $a : 0 );
}

// Bnovo ждёт даты в виде ДД-ММ-ГГГГ, а поля браузера отдают ГГГГ-ММ-ДД — переписываем адрес.
add_action( 'template_redirect', function () {
	if ( ! is_page( 'bronirovanie' ) || ! ok_bnovo_on() || empty( $_GET['dfrom'] ) || ! preg_match( '/^\d{4}-/', sanitize_text_field( wp_unslash( $_GET['dfrom'] ) ) ) ) { // phpcs:ignore
		return;
	}
	list( $from, $to, $adults ) = ok_book_request();
	if ( $from ) {
		wp_safe_redirect( ok_book_url() . '?' . http_build_query( array_filter( array(
			'dfrom'  => gmdate( 'd-m-Y', strtotime( $from ) ),
			'dto'    => gmdate( 'd-m-Y', strtotime( $to ? $to : $from . ' +1 day' ) ),
			'adults' => $adults ? $adults : 2,
		) ) ) );
		exit;
	}
} );

/** Прямая ссылка на модуль Bnovo с датами — запасной путь, если встроенный модуль не открылся. */
function ok_bnovo_link() {
	$uid = ok_bnovo_uid();
	if ( ! $uid ) {
		return '';
	}
	list( $from, $to, $adults ) = ok_book_request();
	$q = array( 'lang' => 'ru' );
	if ( $from && $to ) {
		$q += array( 'dfrom' => gmdate( 'd-m-Y', strtotime( $from ) ), 'dto' => gmdate( 'd-m-Y', strtotime( $to ) ), 'adults' => $adults ? $adults : 2 );
	}
	return 'https://reservationsteps.ru/rooms/index/' . $uid . '?' . http_build_query( $q );
}

/** Модуль Bnovo на странице «Бронирование». */
function ok_bnovo_module() {
	$code = ok_mod( 'ok_bnovo_code' );
	if ( $code ) {
		return '<div class="bnovo">' . $code . '</div>';
	}
	$uid = ok_bnovo_uid();
	if ( ! $uid ) {
		return '';
	}
	// На телефоне внизу закреплена панель «Позвонить / Забронировать» (.mbar, до 900 px): Bnovo ставит свою корзину над ней.
	$opt = array(
		'html_id' => 'booking_iframe', 'uid' => $uid, 'lang' => 'ru', 'width' => 'auto', 'height' => 'auto', 'rooms' => '', 'IsMobile' => '0', 'scroll_to_rooms' => '0',
		'fixed_mobile_header_width' => 900, 'fixed_mobile_footer_width' => 900, 'fixed_mobile_footer_selector' => '.mbar',
	);
	// Метки рекламы (utm), с которыми гость пришёл на сайт, тема хранит до закрытия вкладки (oka-src).
	// Модуль Bnovo берёт их из адреса страницы, поэтому перед запуском дописываем их в адрес.
	$utm = "try{var m=JSON.parse(sessionStorage.getItem('oka-src'))||{},u=new URL(location.href),c=0;"
		. "['utm_source','utm_medium','utm_campaign','utm_content','utm_term'].forEach(function(k){if(m[k]&&!u.searchParams.has(k)){u.searchParams.set(k,m[k]);c=1;}});"
		. "if(c)history.replaceState(history.state,'',u);}catch(e){}";
	return '<div class="bnovo"><div id="booking_iframe"></div></div>'
		. '<script src="https://widget.reservationsteps.ru/iframe/library/dist/booking_iframe.js"></script>' // phpcs:ignore WordPress.WP.EnqueuedResources
		. '<script>' . $utm . 'if(window.BookingIframe){(new BookingIframe(' . wp_json_encode( $opt ) . ')).init();}</script>'
		. '<p class="bnovo-alt">Модуль не открылся? <a href="' . esc_url( ok_bnovo_link() ) . '" target="_blank" rel="noopener">Откройте его в новой вкладке</a> или позвоните: <a href="' . esc_attr( ok_phone_href() ) . '">' . esc_html( ok_phone() ) . '</a>.</p>';
}

/** Строка «Заезд / Выезд / Гости / Проверить даты». */
function ok_datebar( $class = '', $room = 0 ) {
	list( $from, $to, $adults ) = ok_book_request();
	$today = wp_date( 'Y-m-d' );
	ob_start();
	?>
	<form class="datebar <?php echo esc_attr( $class ); ?>" action="<?php echo esc_url( home_url( '/bronirovanie/' ) ); ?>" method="get" data-datebar>
		<?php if ( $room ) : ?><input type="hidden" name="nomer" value="<?php echo (int) $room; ?>"><?php endif; ?>
		<label class="datebar__f"><?php echo ok_icon( 'cal' ); // phpcs:ignore ?><span class="datebar__l">Заезд</span><input type="date" name="dfrom" min="<?php echo esc_attr( $today ); ?>" value="<?php echo esc_attr( $from ); ?>" aria-label="Дата заезда"><?php echo ok_icon( 'down' ); // phpcs:ignore ?></label>
		<label class="datebar__f"><?php echo ok_icon( 'cal' ); // phpcs:ignore ?><span class="datebar__l">Выезд</span><input type="date" name="dto" min="<?php echo esc_attr( $today ); ?>" value="<?php echo esc_attr( $to ); ?>" aria-label="Дата выезда"><?php echo ok_icon( 'down' ); // phpcs:ignore ?></label>
		<label class="datebar__f"><?php echo ok_icon( 'guest' ); // phpcs:ignore ?><span class="datebar__l">Гости</span><select name="adults" aria-label="Сколько гостей">
			<option value="">Гости</option>
			<?php foreach ( array( 1 => '1 гость', 2 => '2 гостя', 3 => '3 гостя', 4 => '4 гостя', 6 => 'Больше 4' ) as $v => $t ) : ?><option value="<?php echo (int) $v; ?>"<?php selected( $adults, $v ); ?>><?php echo esc_html( $t ); ?></option><?php endforeach; ?>
		</select><?php echo ok_icon( 'down' ); // phpcs:ignore ?></label>
		<button class="btn btn--terra" type="submit">Проверить даты<?php echo ok_icon( 'go' ); // phpcs:ignore ?></button>
	</form>
	<?php
	return ob_get_clean();
}
