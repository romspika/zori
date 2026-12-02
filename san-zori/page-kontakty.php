<?php
/**
 * Страница «Контакты»: телефон, почта, адрес, часы работы, карта, форма, реквизиты.
 */
get_header();

$company = sz_mod( 'sz_company', 'ООО «Касимовские Зори»' );
$cid     = sz_mod( 'sz_company_id', '' );
$lic     = sz_mod( 'sz_license', '' );

$ld = array(
	'@context'  => 'https://schema.org',
	'@type'     => 'Organization',
	'name'      => 'Санаторий «Касимовские Зори»',
	'url'       => home_url( '/' ),
	'logo'      => sz_brand_url( 'logo.png' ),
	'telephone' => sz_phone(),
	'email'     => sz_email(),
	'address'   => array(
		'@type'           => 'PostalAddress',
		'postalCode'      => '391333',
		'addressRegion'   => 'Рязанская область',
		'addressLocality' => 'село Телебукино',
		'streetAddress'   => '7Е',
		'addressCountry'  => 'RU',
	),
);
?>
<script type="application/ld+json"><?php echo wp_json_encode( $ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore ?></script>

<section class="page-head">
	<div class="wrap">
		<h1>Контакты</h1>
		<p>Отдел бронирования принимает звонки и заявки каждый день с 9:00 до 21:00, без перерыва и выходных.</p>
		<div class="cta-row">
			<a class="btn btn--green" href="#zayavka">Оставить заявку</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/kak-dobratsya/' ) ); ?>">Как добраться</a>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="info-grid">
			<div class="panel">
				<p class="muted small">Отдел бронирования</p>
				<a class="big-link" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
				<p class="muted"><?php echo esc_html( sz_hours() ); ?></p>
			</div>
			<?php if ( sz_messengers() ) : ?>
			<div class="panel">
				<p class="muted small">Мессенджеры</p>
				<p class="big-link"><?php echo esc_html( sz_messenger_phone() ); ?></p>
				<div class="msg-row"><?php echo sz_messenger_links( 36 ); // phpcs:ignore ?></div>
			</div>
			<?php endif; ?>
			<div class="panel">
				<p class="muted small">Почта для заявок</p>
				<a class="big-link" href="mailto:<?php echo esc_attr( sz_email() ); ?>"><?php echo esc_html( sz_email() ); ?></a>
				<p class="muted">Ответим в рабочие часы отдела бронирования.</p>
			</div>
			<div class="panel">
				<p class="muted small">Адрес</p>
				<p class="addr-addr"><?php echo esc_html( sz_address() ); ?></p>
				<a href="<?php echo esc_url( sz_map_link() ); ?>" target="_blank" rel="noopener">Открыть в Яндекс Картах</a>
			</div>
		</div>
		<div style="margin-top:28px"><?php echo sz_map_embed( 460 ); // phpcs:ignore ?></div>
	</div>
</section>

<section class="sec sec--white" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Вам перезвонить?</h2>
			<p class="muted">Поможем выбрать программу, даты и номер. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Обратный звонок (контакты)',
				'fields' => array( 'name', 'phone', 'interest', 'comment' ),
				'button' => 'Перезвоните мне',
			) );
			?>
		</div>
		<div class="contact__info" style="align-self:flex-start">
			<p class="label-sun">Как добраться</p>
			<p>Село Телебукино, 7Е, Касимовский округ Рязанской области. От Москвы около 6 часов на машине.</p>
			<a href="<?php echo esc_url( home_url( '/kak-dobratsya/' ) ); ?>">Маршрут, автобусы и карта →</a>
		</div>
	</div>
	<?php if ( $company || $lic ) : ?>
	<div class="wrap">
		<div class="legal-box">
			<?php if ( $company ) : ?><p><?php echo esc_html( $company ); ?><?php echo $cid ? ', ' . esc_html( $cid ) : ''; ?></p><?php endif; ?>
			<?php if ( $lic ) : ?><p>Лицензия на медицинскую деятельность <?php echo esc_html( $lic ); ?></p><?php endif; ?>
		</div>
	</div>
	<?php endif; ?>
</section>

<?php
get_footer();
