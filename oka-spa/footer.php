</main>
<footer class="foot">
	<div class="wrap foot__main">
		<a class="foot__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ока SPA</a>
		<p class="foot__who">Корпус №&nbsp;2 · Касимовские Зори</p>
		<div class="foot__btns">
			<a class="btn btn--line" href="<?php echo esc_url( home_url( '/kontakty/#doroga' ) ); ?>">Как добраться</a>
			<a class="btn btn--terra" href="<?php echo esc_url( ok_book_url() ); ?>"><?php echo esc_html( ok_book_label() ); ?></a>
		</div>
	</div>
	<div class="wrap foot__more">
		<div class="foot__col">
			<a class="foot__tel" href="<?php echo esc_attr( ok_phone_href() ); ?>"><?php echo esc_html( ok_phone() ); ?></a>
			<?php if ( ok_mod( 'ok_hours' ) ) : ?><p><?php echo esc_html( ok_mod( 'ok_hours' ) ); ?></p><?php endif; ?>
			<p><a href="mailto:<?php echo esc_attr( ok_email() ); ?>"><?php echo esc_html( ok_email() ); ?></a></p>
			<div class="msgs msgs--row"><?php echo ok_messenger_links( 24 ); // phpcs:ignore ?></div>
		</div>
		<div class="foot__col">
			<p><?php echo esc_html( ok_mod( 'ok_address' ) ); ?></p>
			<p><a href="https://san-zori.ru/" target="_blank" rel="noopener">Сайт санатория</a></p>
		</div>
		<div class="foot__col">
			<p><?php echo esc_html( ok_company_line() ); ?></p>
			<?php if ( ok_mod( 'ok_reestr' ) ) : ?><p>Реестр средств размещения: <?php echo esc_html( ok_mod( 'ok_reestr' ) ); ?></p><?php endif; ?>
			<p><a href="<?php echo esc_url( home_url( '/politika/' ) ); ?>">Политика обработки персональных данных</a></p>
			<p><a href="<?php echo esc_url( home_url( '/soglasie/' ) ); ?>">Согласие на обработку данных</a></p>
			<?php if ( ok_metrika_id() ) : ?><p><button type="button" class="linkbtn" data-cookie-open>Настройки cookie</button></p><?php endif; ?>
		</div>
	</div>
	<p class="wrap foot__warn">Сведения на сайте справочные и не являются публичной офертой. Имеются противопоказания, необходима консультация специалиста.</p>
</footer>
<?php if ( ok_messengers() ) : ?><div class="msgs msgfloat"><?php echo ok_messenger_links( 42 ); // phpcs:ignore ?></div><?php endif; ?>
<div class="mbar">
	<a class="btn btn--sand" href="<?php echo esc_attr( ok_phone_href() ); ?>">Позвонить</a>
	<a class="btn btn--terra" href="<?php echo esc_url( ok_book_url( ok_current_room() ) ); ?>">Забронировать</a>
</div>
<?php if ( ok_metrika_id() ) : ?>
<div class="cookie" id="cookie" hidden role="region" aria-label="Файлы cookie">
	<p>С вашего согласия мы подключим Яндекс Метрику, чтобы понимать, какие страницы полезны гостям. Без неё сайт тоже работает. <a href="<?php echo esc_url( home_url( '/politika/' ) ); ?>">Подробнее</a></p>
	<div><button type="button" class="btn btn--terra" data-cookie="yes">Согласиться</button><button type="button" class="btn btn--line" data-cookie="no">Только необходимые</button></div>
</div>
<?php endif; ?>
<?php echo ok_viewer(); // phpcs:ignore ?>
<?php wp_footer(); ?>
</body>
</html>
