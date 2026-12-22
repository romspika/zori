<?php
/**
 * Заявки с сайта: форма, письмо на почту, список «Заявки» в админке, защита от спама.
 * Устроено так же, как на san-zori.ru.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'ok_lead', array(
		'labels'          => array( 'name' => 'Заявки', 'singular_name' => 'Заявка', 'menu_name' => 'Заявки', 'all_items' => 'Все заявки', 'edit_item' => 'Заявка', 'add_new' => 'Добавить заявку', 'add_new_item' => 'Новая заявка', 'search_items' => 'Найти заявку', 'not_found' => 'Заявок пока нет' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_position'   => 3,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'map_meta_cap'    => true,
		'show_in_rest'    => false,
	) );
	register_post_status( 'ok_spam', array(
		'label'                     => 'Спам',
		'public'                    => false,
		'protected'                 => true,
		'exclude_from_search'       => true,
		'show_in_admin_all_list'    => false,
		'show_in_admin_status_list' => true,
		/* translators: %s: число заявок */
		'label_count'               => _n_noop( 'Спам <span class="count">(%s)</span>', 'Спам <span class="count">(%s)</span>' ),
	) );
	if ( ! wp_next_scheduled( 'ok_spam_cleanup' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ok_spam_cleanup' );
	}
} );

/** Форма заявки. $a: anchor, topic, fields (name, phone, dates, room, guests, comment), button, room. */
function ok_form( $a = array() ) {
	$a    = wp_parse_args( $a, array( 'anchor' => 'zayavka', 'topic' => 'Заявка с сайта', 'fields' => array( 'name', 'phone', 'comment' ), 'button' => 'Отправить заявку', 'room' => 0 ) );
	$mine = isset( $_GET['f'] ) && $a['anchor'] === $_GET['f']; // phpcs:ignore WordPress.Security.NonceVerification
	list( $from, $to, $adults ) = ok_book_request();
	$today = wp_date( 'Y-m-d' );
	$hours = ok_mod( 'ok_hours' );
	ob_start();
	if ( $mine && isset( $_GET['sent'] ) ) { // phpcs:ignore
		echo '<p class="notice" role="status" data-sent>Заявка отправлена. Менеджер перезвонит, чтобы подтвердить даты и цену.' . ( $hours ? ' Отдел бронирования работает ' . esc_html( mb_strtolower( $hours ) ) . '.' : '' ) . '</p>';
	} elseif ( $mine && isset( $_GET['err'] ) ) { // phpcs:ignore
		echo '<p class="notice notice--err" role="alert">Заявка не отправлена: проверьте номер телефона и отметьте согласие на обработку данных.</p>';
	}
	?>
	<form class="form" id="<?php echo esc_attr( $a['anchor'] ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-lead>
		<input type="hidden" name="action" value="ok_lead">
		<input type="hidden" name="topic" value="<?php echo esc_attr( $a['topic'] ); ?>">
		<input type="hidden" name="anchor" value="<?php echo esc_attr( $a['anchor'] ); ?>">
		<input type="hidden" name="ok_t" value="<?php echo esc_attr( ok_form_token() ); ?>">
		<input type="hidden" name="ok_js" value="">
		<?php foreach ( ok_mark_keys() as $k ) : ?><input type="hidden" name="<?php echo esc_attr( $k ); ?>" value="" data-mark="<?php echo esc_attr( $k ); ?>"><?php endforeach; ?>
		<?php wp_referer_field(); ?>
		<div class="hp" aria-hidden="true"><label>Сайт <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
		<div class="form__grid">
			<?php foreach ( $a['fields'] as $f ) : ?>
				<?php if ( 'name' === $f ) : ?>
					<label class="field">Имя<input type="text" name="name" autocomplete="name"></label>
				<?php elseif ( 'phone' === $f ) : ?>
					<label class="field">Телефон<input type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="+7"></label>
				<?php elseif ( 'dates' === $f ) : ?>
					<label class="field">Заезд<input type="date" name="checkin" min="<?php echo esc_attr( $today ); ?>" value="<?php echo esc_attr( $from ); ?>"></label>
					<label class="field">Выезд<input type="date" name="checkout" min="<?php echo esc_attr( $today ); ?>" value="<?php echo esc_attr( $to ); ?>"></label>
				<?php elseif ( 'guests' === $f ) : ?>
					<label class="field">Гости<select name="guests"><?php foreach ( array( 1 => '1 гость', 2 => '2 гостя', 3 => '3 гостя', 4 => '4 гостя', 6 => 'Больше 4' ) as $v => $t ) : ?><option<?php selected( $adults ? $adults : 2, $v ); ?>><?php echo esc_html( $t ); ?></option><?php endforeach; ?></select></label>
				<?php elseif ( 'room' === $f ) : ?>
					<label class="field">Номер<select name="room"><option>Любой подходящий</option><?php foreach ( ok_rooms() as $n => $r ) : ?><option<?php selected( (int) $a['room'], $n ); ?>><?php echo esc_html( $n . ' — ' . mb_strtolower( $r['cat'] ) . ', ' . $r['area'] . ' м²' ); ?></option><?php endforeach; ?></select></label>
				<?php elseif ( 'comment' === $f ) : ?>
					<label class="field field--wide">Комментарий<textarea name="comment" rows="3"></textarea></label>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<label class="consent"><input type="checkbox" name="consent" value="1" required><span>Даю <a href="<?php echo esc_url( home_url( '/soglasie/' ) ); ?>" target="_blank">согласие на обработку персональных данных</a> в соответствии с <a href="<?php echo esc_url( home_url( '/politika/' ) ); ?>" target="_blank">политикой</a></span></label>
		<button type="submit" class="btn btn--terra btn--big"><?php echo esc_html( $a['button'] ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}

/** Метки перехода: UTM и сайт, с которого пришёл посетитель. Заполняет main.js. */
function ok_mark_keys() {
	return array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'ok_ref' );
}

/** +7XXXXXXXXXX для российских номеров: по телефону amoCRM ищет дубли. Остальные номера — как ввели. */
function ok_phone_e164( $phone ) {
	$d = preg_replace( '/\D/', '', $phone );
	if ( 10 === strlen( $d ) && '+' !== substr( trim( $phone ), 0, 1 ) ) {
		$d = '7' . $d;
	}
	return 11 === strlen( $d ) && preg_match( '/^[78]/', $d ) ? '+7' . substr( $d, 1 ) : $phone;
}

/**
 * Письмо для amoCRM. Набор и порядок строк всегда один и тот же: по ним в «Автообработке писем» размечены поля.
 * Меняете строки — заново разметьте письмо в amoCRM. Что писать вместо пустого значения, задаёт настройка ok_amo_empty:
 * прочерк в поле даты amoCRM превращает в 01.01.1970, поэтому по умолчанию после двоеточия ничего нет.
 */
function ok_amo_body( $id, $rows, $marks, $page ) {
	$out = array(
		'Номер заявки'    => (string) $id,
		'Источник'        => 'Форма на сайте',
		'Сайт'            => (string) wp_parse_url( home_url(), PHP_URL_HOST ),
		'Тема'            => $rows['Тема'],
		'Имя'             => $rows['Имя'] ? $rows['Имя'] : 'Без имени',
		'Телефон'         => ok_phone_e164( $rows['Телефон'] ),
		'Заезд'           => $rows['Заезд'],
		'Выезд'           => $rows['Выезд'],
		'Гости'           => $rows['Гости'],
		'Номер в корпусе' => $rows['Номер'],
		'Комментарий'     => $rows['Комментарий'],
		'Страница'        => preg_replace( '/[?#].*$/', '', $page ),
		'Откуда пришёл'   => ok_lead_from( $marks ),
	);
	foreach ( ok_mark_keys() as $k ) {
		if ( 'ok_ref' !== $k ) {
			$out[ $k ] = $marks[ $k ];
		}
	}
	return ok_amo_lines( $out );
}
/** «Откуда пришёл»: реклама по utm_source, сайт перехода или прямой заход. */
function ok_lead_from( $marks ) {
	if ( $marks['utm_source'] ) {
		return 'реклама: ' . $marks['utm_source'];
	}
	return $marks['ok_ref'] ? $marks['ok_ref'] : 'прямой заход или не определено';
}
/** Строки «Подпись: значение» для письма в amoCRM. */
function ok_amo_lines( $out ) {
	$lines = array();
	$empty = ok_mod( 'ok_amo_empty' );
	foreach ( $out as $k => $v ) {
		$v = trim( preg_replace( '/\s+/u', ' ', (string) $v ) );
		if ( '' === $v && 'skip' === $empty ) {
			continue;
		}
		$lines[] = $k . ': ' . ( '' === $v && 'dash' === $empty ? '—' : $v );
	}
	return implode( "\n", $lines );
}

/**
 * Отправка заявки: в amoCRM и копия людям. Возвращает пометку для списка «Заявки».
 * $chat — заявка из чата: у неё свой источник в amoCRM, а копию людям присылает сам Venyoo.
 */
function ok_send_lead( $id, $body, $amo_body, $phone, $chat = false ) {
	$head = array( 'Content-Type: text/plain; charset=UTF-8' );
	$host = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( $host && strtolower( substr( (string) strrchr( ok_email(), '@' ), 1 ) ) === $host ) {
		$head[] = 'From: Ока SPA <' . ok_email() . '>';
	}
	$note = array();
	$to   = $chat ? array() : ok_lead_emails();
	$amo  = $chat ? ok_amo_chat_email() : ok_amo_email();
	if ( $chat && ! $amo ) {
		return 'адрес amoCRM для чата не заполнен, письмо не отправлялось';
	}
	if ( $amo ) {
		$ok     = wp_mail( $amo, $chat ? 'Сообщение из чата Ока SPA' : 'Заявка с сайта Ока SPA', $amo_body, $head );
		$note[] = $ok ? 'amoCRM: отправлено' : 'amoCRM: НЕ отправлено';
		if ( ! $ok && ! $to ) {
			$to = array( ok_email() );
		}
	}
	if ( $to ) {
		$note[] = wp_mail( $to, ( $chat ? 'Чат на сайте Ока SPA: ' : 'Заявка с сайта Ока SPA: ' ) . $phone, $body, $head ) ? 'письмо отправлено' : 'письмо НЕ отправлено';
	}
	update_post_meta( $id, '_ok_sent', time() );
	return implode( '; ', $note );
}

add_action( 'admin_post_nopriv_ok_lead', 'ok_handle_lead' );
add_action( 'admin_post_ok_lead', 'ok_handle_lead' );
function ok_handle_lead() {
	// phpcs:disable WordPress.Security.NonceVerification
	$get = function ( $k ) {
		return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	};
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	if ( 0 === strpos( $back, '/' ) ) {
		$u    = wp_parse_url( home_url() );
		$back = $u['scheme'] . '://' . $u['host'] . ( isset( $u['port'] ) ? ':' . $u['port'] : '' ) . $back;
	}
	$back   = remove_query_arg( array( 'sent', 'err', 'f' ), preg_replace( '/#.*$/', '', $back ) );
	$anchor = sanitize_key( $get( 'anchor' ) ? $get( 'anchor' ) : 'zayavka' );
	$ok_url = add_query_arg( array( 'sent' => '1', 'f' => $anchor ), $back ) . '#' . $anchor;

	// Явный робот: заполнено скрытое поле или форма отправлена быстрее 3 секунд. Не сохраняем, но отвечаем «спасибо».
	$tok = ok_form_token_check( $get( 'ok_t' ) );
	if ( $get( 'website' ) || ( $tok && $tok['age'] < 3 ) ) {
		wp_safe_redirect( $ok_url );
		exit;
	}
	$phone = $get( 'phone' );
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 10 || empty( $_POST['consent'] ) ) {
		wp_safe_redirect( add_query_arg( array( 'err' => '1', 'f' => $anchor ), $back ) . '#' . $anchor );
		exit;
	}
	$date = function ( $v ) {
		return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? wp_date( 'd.m.Y', strtotime( $v . ' 12:00' ) ) : '';
	};
	$rows = array(
		'Тема'        => $get( 'topic' ),
		'Имя'         => $get( 'name' ),
		'Телефон'     => $phone,
		'Заезд'       => $date( $get( 'checkin' ) ),
		'Выезд'       => $date( $get( 'checkout' ) ),
		'Гости'       => $get( 'guests' ),
		'Номер'       => $get( 'room' ),
		'Комментарий' => isset( $_POST['comment'] ) ? sanitize_textarea_field( wp_unslash( $_POST['comment'] ) ) : '',
		'Согласие'    => 'дано ' . wp_date( 'd.m.Y H:i' ),
		'Страница'    => esc_url_raw( $back ),
	);
	$marks = array();
	foreach ( ok_mark_keys() as $k ) {
		$marks[ $k ] = mb_substr( $get( $k ), 0, 200 );
	}
	// phpcs:enable
	// Та же заявка второй раз за 10 минут (двойное нажатие, «Назад» и снова «Отправить»): вторую не создаём.
	$dup = 'ok_dup_' . md5( preg_replace( '/\D/', '', ok_phone_e164( $phone ) ) . '|' . implode( '|', array( $rows['Тема'], $rows['Заезд'], $rows['Выезд'], $rows['Гости'], $rows['Номер'], $rows['Комментарий'] ) ) );
	if ( get_transient( $dup ) ) {
		wp_safe_redirect( $ok_url );
		exit;
	}
	set_transient( $dup, 1, 10 * MINUTE_IN_SECONDS );
	$lines = array();
	foreach ( array_filter( $rows ) as $k => $v ) {
		$lines[] = $k . ': ' . $v;
	}
	$body    = implode( "\n", $lines );
	$reasons = ok_spam_reasons( $tok, $get( 'ok_js' ), $rows['Имя'] . ' ' . $rows['Комментарий'], $rows['Комментарий'], $phone );
	$id      = wp_insert_post( array(
		'post_type'    => 'ok_lead',
		'post_status'  => $reasons ? 'ok_spam' : 'private',
		'post_title'   => ( $rows['Имя'] ? $rows['Имя'] : 'Без имени' ) . ', ' . $phone,
		'post_content' => $body,
	) );
	$id       = is_wp_error( $id ) ? 0 : (int) $id;
	$amo_body = ok_amo_body( $id, $rows, $marks, $back );
	if ( $id ) {
		update_post_meta( $id, '_ok_amo_body', wp_slash( $amo_body ) );
	}
	if ( $reasons ) {
		$note = 'спам: ' . implode( '; ', $reasons ) . '. Никуда не отправлялось';
	} else {
		$note = ok_send_lead( $id, $body, $amo_body, $phone );
	}
	if ( $id ) {
		update_post_meta( $id, '_ok_mail', $note );
	}
	wp_safe_redirect( $ok_url );
	exit;
}

/* ---------- Защита от спама ---------- */
function ok_form_sig( $t ) {
	return substr( hash_hmac( 'sha256', 'ok-form|' . (int) $t, wp_salt( 'nonce' ) ), 0, 20 );
}
function ok_form_token() {
	$t = time();
	return $t . '.' . ok_form_sig( $t );
}
function ok_form_token_check( $tok ) {
	if ( ! preg_match( '/^(\d{9,11})\.([a-f0-9]{20})$/', (string) $tok, $m ) || ! hash_equals( ok_form_sig( (int) $m[1] ), $m[2] ) ) {
		return null;
	}
	return array( 'age' => time() - (int) $m[1], 'sig' => $m[2] );
}
function ok_spam_reasons( $tok, $js, $text, $comment, $phone ) {
	$r = array();
	if ( ! $tok ) {
		$r[] = 'нет метки формы';
	} elseif ( strrev( $tok['sig'] ) !== $js ) {
		$r[] = 'форма заполнена не в браузере';
	}
	$clean = preg_replace( '/[^\s@]+@[^\s@]+\.[a-z]{2,}/iu', ' ', $text );
	if ( preg_match( '~https?://|www\.|\b[a-z0-9][a-z0-9-]*\.(?:com|net|org|pro|info|biz|io|co|xyz|online|site|top|club|shop|store|app|link|click|ru|su|me|us|uk|de|in)\b~iu', $clean ) ) {
		$r[] = 'адрес сайта в тексте';
	}
	if ( ! preg_match( '/\p{Cyrillic}/u', $comment ) && preg_match_all( '/[a-z]{3,}/i', $comment ) >= 3 ) {
		$r[] = 'комментарий без русских букв';
	}
	if ( 0 === strpos( ltrim( $phone ), '+1' ) && 11 === strlen( preg_replace( '/\D/', '', $phone ) ) ) {
		$r[] = 'номер США или Канады';
	}
	return $r;
}
add_action( 'ok_spam_cleanup', function () {
	foreach ( get_posts( array( 'post_type' => 'ok_lead', 'post_status' => 'ok_spam', 'fields' => 'ids', 'posts_per_page' => 200, 'no_found_rows' => true, 'date_query' => array( array( 'before' => '30 days ago' ) ) ) ) as $id ) {
		wp_delete_post( $id, true );
	}
} );

/* ---------- Список заявок в админке ---------- */
add_filter( 'manage_ok_lead_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Имя и телефон', 'ok_info' => 'Заявка', 'ok_mail' => 'Отправка', 'date' => 'Дата' );
} );
add_action( 'manage_ok_lead_posts_custom_column', function ( $col, $id ) {
	if ( 'ok_info' === $col ) {
		echo nl2br( esc_html( get_post_field( 'post_content', $id ) ) );
		$raw = (string) get_post_meta( $id, '_ok_raw', true );
		if ( $raw ) {
			echo '<details><summary>Всё, что прислал Venyoo</summary>' . nl2br( esc_html( $raw ) ) . '</details>';
		}
	} elseif ( 'ok_mail' === $col ) {
		echo esc_html( get_post_meta( $id, '_ok_mail', true ) );
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $act, $post ) {
	if ( 'ok_lead' === $post->post_type && current_user_can( 'edit_post', $post->ID ) ) {
		$to = 'ok_spam' === $post->post_status ? 'private' : 'ok_spam';
		unset( $act['inline hide-if-no-js'] );
		$act['ok_spam'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ok_lead_status&post=' . $post->ID . '&to=' . $to ), 'ok_lead_' . $post->ID ) ) . '">' . ( 'private' === $to ? 'Не спам' : 'В спам' ) . '</a>';
	}
	return $act;
}, 10, 2 );
add_action( 'admin_post_ok_lead_status', function () {
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	check_admin_referer( 'ok_lead_' . $id );
	if ( 'ok_lead' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_die( 'Нет доступа к заявке.' );
	}
	$good = isset( $_GET['to'] ) && 'private' === $_GET['to'];
	wp_update_post( array( 'ID' => $id, 'post_status' => $good ? 'private' : 'ok_spam' ) );
	// «Не спам»: заявка ещё не уходила ни в amoCRM, ни на почту — отправляем сейчас, один раз.
	$amo_body = (string) get_post_meta( $id, '_ok_amo_body', true );
	if ( $good && $amo_body && ! get_post_meta( $id, '_ok_sent', true ) ) {
		$body  = (string) get_post_field( 'post_content', $id, 'raw' );
		$phone = preg_match( '/^Телефон: (.+)$/mu', $body, $m ) ? trim( $m[1] ) : '';
		update_post_meta( $id, '_ok_mail', 'не спам; ' . ok_send_lead( $id, $body, $amo_body, $phone ) );
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=ok_lead' ) );
	exit;
} );
