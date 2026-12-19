<?php
/**
 * Заявки с сайта: форма, письмо на почту, список «Заявки» в админке, защита от спама.
 * Устроено так же, как на san-zori.ru и oka-spa-zori.ru.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'ys_lead', array(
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
	register_post_status( 'ys_spam', array(
		'label'                     => 'Спам',
		'public'                    => false,
		'protected'                 => true,
		'exclude_from_search'       => true,
		'show_in_admin_all_list'    => false,
		'show_in_admin_status_list' => true,
		/* translators: %s: число заявок */
		'label_count'               => _n_noop( 'Спам <span class="count">(%s)</span>', 'Спам <span class="count">(%s)</span>' ),
	) );
	if ( ! wp_next_scheduled( 'ys_spam_cleanup' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ys_spam_cleanup' );
	}
} );

/** Форма заявки группы. $a: anchor, topic, button. Смену можно выбрать заранее: ?smena=3. */
function ys_form( $a = array() ) {
	$a     = wp_parse_args( $a, array( 'anchor' => 'zayavka', 'topic' => 'Заявка группы с сайта', 'button' => 'Отправить заявку' ) );
	$mine  = isset( $_GET['f'] ) && $a['anchor'] === $_GET['f']; // phpcs:ignore WordPress.Security.NonceVerification
	$pick  = isset( $_GET['smena'] ) ? (int) $_GET['smena'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$hours = ys_mod( 'ys_hours' );
	ob_start();
	if ( $mine && isset( $_GET['sent'] ) ) { // phpcs:ignore
		echo '<p class="notice" role="status" data-sent>Заявка отправлена. Мы перезвоним, подберём смену и рассчитаем стоимость для вашей группы.' . ( $hours ? ' Отвечаем ' . esc_html( mb_strtolower( $hours ) ) . '.' : '' ) . '</p>';
	} elseif ( $mine && isset( $_GET['err'] ) ) { // phpcs:ignore
		echo '<p class="notice notice--err" role="alert">Заявка не отправлена: проверьте номер телефона и отметьте согласие на обработку данных.</p>';
	}
	?>
	<form class="form" id="<?php echo esc_attr( $a['anchor'] ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-lead>
		<input type="hidden" name="action" value="ys_lead">
		<input type="hidden" name="topic" value="<?php echo esc_attr( $a['topic'] ); ?>">
		<input type="hidden" name="anchor" value="<?php echo esc_attr( $a['anchor'] ); ?>">
		<input type="hidden" name="ys_t" value="<?php echo esc_attr( ys_form_token() ); ?>">
		<input type="hidden" name="ys_js" value="">
		<?php wp_referer_field(); ?>
		<div class="hp" aria-hidden="true"><label>Сайт <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
		<div class="form__grid">
			<label class="field">Ваше имя<input type="text" name="name" autocomplete="name"></label>
			<label class="field">Телефон<input type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="+7"></label>
			<label class="field">Организация<input type="text" name="org" autocomplete="organization" placeholder="Школа, профсоюз, компания"></label>
			<label class="field">Смена<select name="shift">
				<option value=""<?php selected( $pick, 0 ); ?>>Пока не выбрали</option>
				<?php foreach ( ys_shifts_open() as $n => $sh ) : ?>
					<option value="<?php echo (int) $n; ?>"<?php selected( $pick, $n ); ?>><?php echo esc_html( $n . ' смена, ' . ys_range( $sh[0], $sh[1] ) ); ?></option>
				<?php endforeach; ?>
				<option value="0">Другие даты или учебный год</option>
			</select></label>
			<label class="field">Сколько детей<input type="number" name="kids" min="1" max="500" inputmode="numeric"></label>
			<label class="field">Сколько взрослых<input type="number" name="adults" min="0" max="100" inputmode="numeric"></label>
			<label class="field field--wide">Комментарий<textarea name="comment" rows="3" placeholder="Возраст детей, город отправления, вопросы"></textarea></label>
		</div>
		<label class="consent"><input type="checkbox" name="consent" value="1" required><span>Даю <a href="<?php echo esc_url( home_url( '/soglasie/' ) ); ?>" target="_blank">согласие на обработку персональных данных</a> в соответствии с <a href="<?php echo esc_url( home_url( '/politika/' ) ); ?>" target="_blank">политикой</a></span></label>
		<button type="submit" class="btn btn--orange btn--big"><?php echo esc_html( $a['button'] ); ?> <?php echo ys_icon( 'go' ); // phpcs:ignore ?></button>
	</form>
	<?php
	return ob_get_clean();
}

add_action( 'admin_post_nopriv_ys_lead', 'ys_handle_lead' );
add_action( 'admin_post_ys_lead', 'ys_handle_lead' );
function ys_handle_lead() {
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
	$done_url = add_query_arg( array( 'sent' => '1', 'f' => $anchor ), $back ) . '#' . $anchor;

	// Явный робот: заполнено скрытое поле или форма отправлена быстрее 3 секунд. Не сохраняем, но отвечаем «спасибо».
	$tok = ys_form_token_check( $get( 'ys_t' ) );
	if ( $get( 'website' ) || ( $tok && $tok['age'] < 3 ) ) {
		wp_safe_redirect( $done_url );
		exit;
	}
	$phone = $get( 'phone' );
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 10 || empty( $_POST['consent'] ) ) {
		wp_safe_redirect( add_query_arg( array( 'err' => '1', 'f' => $anchor ), $back ) . '#' . $anchor );
		exit;
	}
	$sraw  = $get( 'shift' );
	$shift = (int) $sraw;
	$all   = ys_shifts();
	$rows  = array(
		'Тема'        => $get( 'topic' ),
		'Имя'         => $get( 'name' ),
		'Телефон'     => $phone,
		'Организация' => $get( 'org' ),
		'Смена'       => isset( $all[ $shift ] ) ? $shift . ' смена, ' . ys_range( $all[ $shift ][0], $all[ $shift ][1] ) : ( '0' === $sraw ? 'другие даты или учебный год' : 'не выбрана' ),
		'Детей'       => (string) absint( $get( 'kids' ) ),
		'Взрослых'    => (string) absint( $get( 'adults' ) ),
		'Комментарий' => isset( $_POST['comment'] ) ? sanitize_textarea_field( wp_unslash( $_POST['comment'] ) ) : '',
		'Согласие'    => 'дано ' . wp_date( 'd.m.Y H:i' ),
		'Страница'    => esc_url_raw( $back ),
	);
	$rows  = array_filter( $rows, function ( $v ) {
		return '' !== $v && '0' !== $v;
	} );
	// phpcs:enable
	$lines = array();
	foreach ( $rows as $k => $v ) {
		$lines[] = $k . ': ' . $v;
	}
	$body    = implode( "\n", $lines );
	$comment = $rows['Комментарий'] ?? '';
	$reasons = ys_spam_reasons( $tok, $get( 'ys_js' ), ( $rows['Имя'] ?? '' ) . ' ' . ( $rows['Организация'] ?? '' ) . ' ' . $comment, $comment, $phone );
	$id      = wp_insert_post( array(
		'post_type'    => 'ys_lead',
		'post_status'  => $reasons ? 'ys_spam' : 'private',
		'post_title'   => ( $rows['Имя'] ?? 'Без имени' ) . ', ' . $phone,
		'post_content' => $body,
	) );
	if ( $reasons ) {
		$note = 'спам: ' . implode( '; ', $reasons ) . '. Письмо не отправлялось';
	} else {
		$sent = wp_mail( ys_email(), 'Заявка с сайта лагеря «Ясенок»: ' . $phone, $body, array( 'Content-Type: text/plain; charset=UTF-8' ) );
		$note = $sent ? 'письмо отправлено' : 'письмо НЕ отправлено';
	}
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_ys_mail', $note );
	}
	wp_safe_redirect( $done_url );
	exit;
}

/* ---------- Защита от спама ---------- */
function ys_form_sig( $t ) {
	return substr( hash_hmac( 'sha256', 'ys-form|' . (int) $t, wp_salt( 'nonce' ) ), 0, 20 );
}
function ys_form_token() {
	$t = time();
	return $t . '.' . ys_form_sig( $t );
}
function ys_form_token_check( $tok ) {
	if ( ! preg_match( '/^(\d{9,11})\.([a-f0-9]{20})$/', (string) $tok, $m ) || ! hash_equals( ys_form_sig( (int) $m[1] ), $m[2] ) ) {
		return null;
	}
	return array( 'age' => time() - (int) $m[1], 'sig' => $m[2] );
}
function ys_spam_reasons( $tok, $js, $text, $comment, $phone ) {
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
add_action( 'ys_spam_cleanup', function () {
	foreach ( get_posts( array( 'post_type' => 'ys_lead', 'post_status' => 'ys_spam', 'fields' => 'ids', 'posts_per_page' => 200, 'no_found_rows' => true, 'date_query' => array( array( 'before' => '30 days ago' ) ) ) ) as $id ) {
		wp_delete_post( $id, true );
	}
} );

/* ---------- Список заявок в админке ---------- */
add_filter( 'manage_ys_lead_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Имя и телефон', 'ys_info' => 'Заявка', 'ys_mail' => 'Почта', 'date' => 'Дата' );
} );
add_action( 'manage_ys_lead_posts_custom_column', function ( $col, $id ) {
	if ( 'ys_info' === $col ) {
		echo nl2br( esc_html( get_post_field( 'post_content', $id ) ) );
	} elseif ( 'ys_mail' === $col ) {
		echo esc_html( get_post_meta( $id, '_ys_mail', true ) );
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $act, $post ) {
	if ( 'ys_lead' === $post->post_type && current_user_can( 'edit_post', $post->ID ) ) {
		$to = 'ys_spam' === $post->post_status ? 'private' : 'ys_spam';
		unset( $act['inline hide-if-no-js'] );
		$act['ys_spam'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ys_lead_status&post=' . $post->ID . '&to=' . $to ), 'ys_lead_' . $post->ID ) ) . '">' . ( 'private' === $to ? 'Не спам' : 'В спам' ) . '</a>';
	}
	return $act;
}, 10, 2 );
add_action( 'admin_post_ys_lead_status', function () {
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	check_admin_referer( 'ys_lead_' . $id );
	if ( 'ys_lead' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_die( 'Нет доступа к заявке.' );
	}
	wp_update_post( array( 'ID' => $id, 'post_status' => isset( $_GET['to'] ) && 'private' === $_GET['to'] ? 'private' : 'ys_spam' ) );
	wp_safe_redirect( admin_url( 'edit.php?post_type=ys_lead' ) );
	exit;
} );
