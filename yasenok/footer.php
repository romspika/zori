</main>
<footer class="foot">
	<div class="wrap foot__main">
		<a class="foot__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/brand/logo.webp' ) ); ?>" width="245" height="53" alt="Ясенок — детский лагерь" loading="lazy"></a>
		<a class="foot__link foot__tel" href="<?php echo esc_attr( ys_phone_href() ); ?>"><?php echo ys_icon( 'phone', 22 ); // phpcs:ignore ?><?php echo esc_html( ys_phone() ); ?></a>
		<a class="foot__link" href="mailto:<?php echo esc_attr( ys_email() ); ?>"><?php echo ys_icon( 'mail', 22 ); // phpcs:ignore ?><?php echo esc_html( ys_email() ); ?></a>
		<?php if ( ys_messengers() ) : ?><div class="msgs msgs--row"><?php echo ys_messenger_links( 26 ); // phpcs:ignore ?></div><?php endif; ?>
		<a class="foot__up" href="#top" data-up-link aria-label="Наверх"><?php echo ys_icon( 'up', 22 ); // phpcs:ignore ?></a>
	</div>
	<div class="wrap foot__more">
		<div class="foot__col">
			<p><?php echo esc_html( ys_mod( 'ys_address' ) ); ?></p>
			<?php if ( ys_mod( 'ys_hours' ) ) : ?><p><?php echo esc_html( ys_mod( 'ys_hours' ) ); ?></p><?php endif; ?>
			<nav class="foot__nav" aria-label="Разделы">
				<a href="<?php echo esc_url( ys_url( 'o-lagere' ) ); ?>">О лагере</a>
				<a href="<?php echo esc_url( ys_url( 'programma' ) ); ?>">Программа</a>
				<a href="<?php echo esc_url( ys_url( 'smeny-i-ceny' ) ); ?>">Смены и цены</a>
				<a href="<?php echo esc_url( ys_url( 'dlya-grupp' ) ); ?>">Для групп</a>
				<a href="<?php echo esc_url( ys_url( 'kontakty' ) ); ?>">Контакты</a>
			</nav>
		</div>
		<div class="foot__col">
			<p><?php echo esc_html( ys_company_line() ); ?></p>
			<?php if ( ys_mod( 'ys_reestr' ) ) : ?>
				<p>Реестр организаций отдыха детей и их оздоровления: <?php echo 0 === strpos( ys_mod( 'ys_reestr' ), 'http' ) ? '<a href="' . esc_url( ys_mod( 'ys_reestr' ) ) . '" target="_blank" rel="noopener">запись о лагере</a>' : esc_html( ys_mod( 'ys_reestr' ) ); ?></p>
			<?php endif; ?>
			<?php if ( ys_mod( 'ys_site' ) ) : ?><p><a href="<?php echo esc_url( ys_mod( 'ys_site' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( preg_replace( '~^https?://|/$~', '', ys_mod( 'ys_site' ) ) ); ?></a></p><?php endif; ?>
		</div>
		<div class="foot__col">
			<p><a href="<?php echo esc_url( ys_url( 'politika' ) ); ?>">Политика обработки персональных данных</a></p>
			<p><a href="<?php echo esc_url( ys_url( 'soglasie' ) ); ?>">Согласие на обработку данных</a></p>
			<?php if ( ys_metrika_id() ) : ?><p><button type="button" class="linkbtn" data-cookie-open>Настройки cookie</button></p><?php endif; ?>
		</div>
	</div>
	<p class="wrap foot__warn">Сведения на сайте справочные и не являются публичной офертой. Стоимость для вашей группы уточняйте по телефону.</p>
</footer>
<div class="floats">
	<a class="up" href="#top" data-up aria-label="Наверх"><?php echo ys_icon( 'up', 22 ); // phpcs:ignore ?></a>
	<?php if ( ys_messengers() ) : ?><div class="msgs msgfloat"><?php echo ys_messenger_links( 42, false ); // phpcs:ignore ?></div><?php endif; ?>
</div>
<div class="mbar">
	<a class="btn btn--line" href="<?php echo esc_attr( ys_phone_href() ); ?>"><?php echo ys_icon( 'phone', 18 ); // phpcs:ignore ?>Позвонить</a>
	<a class="btn btn--orange" href="<?php echo esc_url( ys_form_url() ); ?>">Оставить заявку</a>
</div>
<?php if ( ys_cookie_on() ) : ?>
<div class="cookie" id="cookie" hidden role="region" aria-label="Файлы cookie" data-mode="<?php echo esc_attr( ys_cookie_mode() ); ?>">
	<p><strong>Файлы cookie.</strong> <?php echo esc_html( ys_cookie_text() ); ?> <a href="<?php echo esc_url( ys_url( 'politika' ) ); ?>">Подробнее</a></p>
	<?php if ( 'ask' === ys_cookie_mode() ) : ?>
	<div><button type="button" class="btn btn--green" data-cookie="yes">Согласиться</button><button type="button" class="btn btn--line" data-cookie="no">Только необходимые</button></div>
	<?php else : ?>
	<div><button type="button" class="btn btn--green" data-cookie="seen">Понятно</button></div>
	<?php endif; ?>
</div>
<?php endif; ?>
<?php echo ys_viewer(); // phpcs:ignore ?>
<?php wp_footer(); ?>
</body>
</html>
