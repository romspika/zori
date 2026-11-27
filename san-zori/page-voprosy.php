<?php
/**
 * Страница «Вопросы и ответы»: бронирование и оплата, лечение и документы, проживание, питание и дети.
 * Данные — inc/faq-data.php (часть ответов берётся из общих файлов inc/*.php, чтобы не расходиться с другими страницами).
 */
get_header();

$groups = sz_faq_groups();
$ld     = array();
foreach ( $groups as $g ) {
	foreach ( $g[3] as $qa ) {
		$ld[] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => sz_faq_plain( $qa[1] ) ),
		);
	}
}
?>

<section class="page-head">
	<div class="wrap">
		<h1>Вопросы и ответы</h1>
		<p>Ответы на то, что гости спрашивают чаще всего: как бронировать и платить, какие документы нужны для лечения, что с детьми и животными. Если не нашли своё, задайте вопрос внизу страницы или позвоните.</p>
		<nav class="jump" aria-label="Разделы страницы">
			<?php foreach ( $groups as $g ) : ?>
				<a href="#<?php echo esc_attr( $g[0] ); ?>"><?php echo esc_html( $g[1] ); ?></a>
			<?php endforeach; ?>
			<a class="hot" href="#zayavka">Задать вопрос</a>
		</nav>
	</div>
</section>

<?php foreach ( $groups as $gi => $g ) : ?>
<section class="sec<?php echo $gi % 2 ? ' sec--white' : ''; ?>" id="<?php echo esc_attr( $g[0] ); ?>">
	<div class="wrap">
		<div class="sec__head">
			<h2><?php echo esc_html( $g[1] ); ?></h2>
			<p><?php echo esc_html( $g[2] ); ?></p>
		</div>
		<div class="faq faq--page">
			<?php foreach ( $g[3] as $qi => $qa ) : ?>
				<details id="q-<?php echo esc_attr( $g[0] . '-' . ( $qi + 1 ) ); ?>"<?php echo ( 0 === $gi && 0 === $qi ) ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $qa[0] ); ?></summary>
					<div class="faq__a"><?php sz_faq_render( $qa[1] ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endforeach; ?>

<!-- Заявка -->
<section class="sec<?php echo count( $groups ) % 2 ? ' sec--white' : ''; ?>" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Не нашли ответ?</h2>
			<p class="muted">Напишите вопрос, администратор перезвонит. <?php echo esc_html( sz_hours() ); ?>. Если вопрос про здоровье, опишите коротко диагноз: мы соединим вас с врачом.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Вопрос (страница «Вопросы и ответы»)',
				'fields' => array( 'name', 'phone', 'comment' ),
				'button' => 'Отправить вопрос',
			) );
			?>
		</div>
		<div class="contact__info">
			<p class="label-sun">Отдел бронирования</p>
			<a class="big" href="<?php echo esc_attr( sz_phone_href() ); ?>"><?php echo esc_html( sz_phone() ); ?></a>
			<p><?php echo esc_html( sz_hours() ); ?></p>
			<a href="mailto:<?php echo esc_attr( sz_email() ); ?>"><?php echo esc_html( sz_email() ); ?></a>
			<p><?php echo esc_html( sz_address() ); ?></p>
		</div>
	</div>
</section>

<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore ?></script>
<script>
(function(){
	function openHash(){
		var h=location.hash;
		if(h.indexOf('#q-')!==0){return;}
		var d=document.getElementById(h.slice(1));
		if(d&&d.tagName==='DETAILS'){d.open=true;d.scrollIntoView();}
	}
	openHash();
	window.addEventListener('hashchange',openHash);
})();
</script>

<?php
get_footer();
