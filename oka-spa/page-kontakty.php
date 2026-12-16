<?php
/**
 * Контакты, дорога, реквизиты.
 */
get_header();
?>
<section class="head">
	<div class="wrap">
		<h1>Контакты</h1>
		<div class="cont">
			<div><p class="cont__l">Бронирование</p><a class="cont__big" href="<?php echo esc_attr( ok_phone_href() ); ?>"><?php echo esc_html( ok_phone() ); ?></a><?php if ( ok_mod( 'ok_hours' ) ) : ?><p><?php echo esc_html( ok_mod( 'ok_hours' ) ); ?></p><?php endif; ?><div class="msgs msgs--row"><?php echo ok_messenger_links( 26 ); // phpcs:ignore ?></div></div>
			<div><p class="cont__l">Почта</p><a class="cont__big" href="mailto:<?php echo esc_attr( ok_email() ); ?>"><?php echo esc_html( ok_email() ); ?></a></div>
			<div><p class="cont__l">Адрес</p><p class="cont__adr"><?php echo esc_html( ok_mod( 'ok_address' ) ); ?></p></div>
		</div>
	</div>
</section>
<section class="wrap road" id="doroga">
	<div class="road__txt">
		<h2>Как добраться</h2>
		<p>В&nbsp;навигаторе укажите «село Телебукино, 7Е» или «санаторий Касимовские Зори». Из&nbsp;Москвы около 6&nbsp;часов на&nbsp;машине. У&nbsp;корпуса №&nbsp;2 своя автостоянка.</p>
		<a class="btn btn--terra btn--big" href="<?php echo esc_url( ok_map_link() ); ?>" target="_blank" rel="noopener">Построить маршрут</a>
		<h3>Автобусом до Касимова</h3>
		<ul class="bus"><?php foreach ( ok_routes() as $x ) : ?><li><b><?php ok_e( $x[0] ); ?></b><span><?php echo esc_html( $x[1] ); ?></span><a href="<?php echo esc_attr( ok_phone_href( $x[2] ) ); ?>"><?php echo esc_html( $x[2] ); ?></a></li><?php endforeach; ?></ul>
		<p>Как доехать от&nbsp;автовокзала Касимова до&nbsp;корпуса, подскажем по&nbsp;телефону.</p>
	</div>
	<div class="road__map">
		<div class="map" data-map="https://yandex.ru/map-widget/v1/?ol=biz&amp;oid=29901253222">
			<?php echo ok_photo( ok_has_photo( 'fasad' ) ? 'fasad' : 'terr-rotonda', '(max-width:900px) 92vw, 700px' ); // phpcs:ignore ?>
			<button type="button" class="btn btn--sand btn--big">Показать карту</button>
		</div>
	</div>
</section>
<section class="wrap book" id="vopros">
	<div class="book__form">
		<h2>Задать вопрос</h2>
		<?php echo ok_form( array( 'anchor' => 'vopros-forma', 'topic' => 'Вопрос со страницы «Контакты»', 'button' => 'Отправить вопрос' ) ); // phpcs:ignore ?>
	</div>
	<div class="book__call">
		<h2>Реквизиты</h2>
		<dl class="facts">
			<div><dt>Юрлицо</dt><dd><?php echo esc_html( ok_mod( 'ok_company' ) ); ?></dd></div>
			<?php foreach ( array( 'ИНН' => 'ok_inn', 'КПП' => 'ok_kpp', 'ОГРН' => 'ok_ogrn', 'Адрес' => 'ok_jaddress' ) as $l => $k ) : if ( ok_mod( $k ) ) : ?><div><dt><?php echo esc_html( $l ); ?></dt><dd><?php echo esc_html( ok_mod( $k ) ); ?></dd></div><?php endif; endforeach; ?>
		</dl>
	</div>
</section>
<?php
get_footer();
