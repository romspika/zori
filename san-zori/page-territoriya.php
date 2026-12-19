<?php
/**
 * Страница «Территория»: схема, что где находится, по сезонам, порядок на территории, что рядом.
 * Данные — inc/territory-data.php.
 */
get_header();

$places  = sz_territory_places();
$more    = sz_territory_more();
$map     = sz_territory_map_url();
$seasons = sz_territory_seasons();
$rules   = sz_territory_rules();
$tones   = array( 'tone-green', 'tone-blue', 'tone-forest', 'tone-sky', 'tone-navy' );
?>

<section class="page-head">
	<div class="wrap">
		<h1>Территория</h1>
		<p>Санаторий стоит в лесу на берегу Оки: 10 гектаров с корпусами и коттеджами, спортивным комплексом, рестораном, пляжем и яблоневым садом.</p>
		<ul class="tags" style="margin-top:20px">
			<li>10 га благоустроенной территории</li>
			<li>450 мест для размещения</li>
			<li>берег Оки</li>
		</ul>
		<nav class="jump" aria-label="Разделы страницы">
			<?php if ( $map ) : ?><a href="#skhema">Схема</a><?php endif; ?>
			<a href="#chto-gde">Что где находится</a>
			<a href="#sezony">Зима и лето</a>
			<a href="#poryadok">Порядок на территории</a>
			<a href="#ryadom">Рядом</a>
			<a class="hot" href="#zayavka">Задать вопрос</a>
		</nav>
	</div>
</section>

<section class="sec" id="foto">
	<div class="wrap">
		<div class="flex">
			<div class="ph" style="flex:2 1 420px;min-height:340px"><?php echo sz_img( 'terr-1', 'Территория санатория и Ока', true ); // phpcs:ignore ?></div>
			<div class="ph ph--sky" style="flex:1 1 260px;min-height:340px"><?php echo sz_img( 'terr-2', 'Корпус санатория' ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>

<section class="sec sec--white" id="chto-gde">
	<div class="wrap">
		<div class="sec__head">
			<h2>Что где находится</h2>
			<p>Всё, что есть на территории: где жить, где поесть, чем заняться и куда выйти на прогулку.</p>
		</div>
		<?php if ( $map ) : ?>
			<div class="terrmap" id="skhema">
				<figure class="terrmap__fig">
					<a href="<?php echo esc_url( $map ); ?>" target="_blank" rel="noopener" title="Открыть схему крупно">
						<img src="<?php echo esc_url( $map ); ?>" width="1086" height="1448" loading="lazy" decoding="async" alt="Схема территории санатория «Касимовские Зори»: въезд, охрана и парковка, администрация с фонтаном, коттеджи 1–11, яблоневый сад, ресторан со спорткомплексом, корпус № 1 (санаторий), корпуса № 2 и № 3, ротонда, пляж, зона барбекю, баня на воде и дебаркадер на Оке">
					</a>
					<figcaption>Схема без масштаба. Нажмите, чтобы открыть крупно.</figcaption>
				</figure>
				<div class="terrmap__side">
					<h3>Схема территории</h3>
					<ul class="terrmap__legend">
						<?php foreach ( sz_territory_map_legend() as $l ) : ?>
							<li><b><?php echo esc_html( $l[0] ); ?></b><span><?php echo esc_html( $l[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $map ); ?>" target="_blank" rel="noopener">Открыть схему крупно</a>
				</div>
			</div>
		<?php endif; ?>
		<div class="sight-grid">
			<?php foreach ( $places as $i => $pl ) : ?>
				<article class="sight">
					<?php if ( $pl[0] && sz_has_img( $pl[0] ) ) : ?><div class="sight__top <?php echo esc_attr( $tones[ $i % count( $tones ) ] ); ?>"><?php echo sz_img( $pl[0], $pl[2] ); // phpcs:ignore ?></div><?php endif; ?>
					<div class="sight__body">
						<span class="sight__tag"><?php echo esc_html( $pl[1] ); ?></span>
						<h3><?php echo esc_html( $pl[2] ); ?></h3>
						<p><?php echo esc_html( $pl[3] ); ?></p>
						<?php if ( $pl[4] ) : ?>
							<p class="sight__more"><a href="<?php echo esc_url( home_url( $pl[4] ) ); ?>">Подробнее</a></p>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php if ( $more ) : ?>
			<h3 class="sight-more__title">Ещё на территории</h3>
			<div class="sight-more">
				<?php foreach ( $more as $m ) : ?>
					<div class="sight-more__item">
						<h4><?php echo esc_html( $m[0] ); ?></h4>
						<p><?php echo esc_html( $m[1] ); ?></p>
						<?php if ( $m[2] ) : ?><a href="<?php echo esc_url( home_url( $m[2] ) ); ?>">Подробнее</a><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="sec" id="sezony">
	<div class="wrap">
		<div class="sec__head">
			<h2>Зимой и летом</h2>
			<p>Инвентарь напрокат меняется по сезону. Цены за час, если не указано иное.</p>
		</div>
		<div class="fam-grid">
			<?php foreach ( $seasons as $s ) : ?>
				<article class="fam">
					<h3><?php echo esc_html( $s[0] ); ?></h3>
					<p><?php echo esc_html( $s[1] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="cta-row"><a class="btn btn--green" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#sport' ) ); ?>">Весь прокат и цены</a></div>
		<?php get_template_part( 'template-parts/winter-gallery', null, array( 'collection' => 'park' ) ); ?>
	</div>
</section>

<section class="sec sec--white" id="poryadok">
	<div class="wrap">
		<div class="sec__head">
			<h2>Порядок на территории</h2>
			<p>Коротко о том, что нужно знать до приезда.</p>
		</div>
		<div class="fam-grid">
			<?php foreach ( $rules as $r ) : ?>
				<article class="fam">
					<h3><?php echo esc_html( $r[0] ); ?></h3>
					<p><?php echo esc_html( $r[1] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="note">Полные правила проживания вам выдадут при заселении. Как добраться: <a href="<?php echo esc_url( home_url( '/kak-dobratsya/' ) ); ?>">схема проезда и автобусы</a>.</p>
	</div>
</section>

<section class="sec" id="ryadom">
	<div class="wrap">
		<div class="band band--mint">
			<div style="flex:1 1 420px;display:flex;flex-direction:column;gap:10px">
				<h2 style="font-size:clamp(28px,3vw,38px)">От беседки — Тропа Кудеяра</h2>
				<p style="color:var(--green-dd);max-width:60ch">Пеший маршрут вдоль Оки начинается у санатория и проходит мимо Синь-камня, усадьбы Олениных и Красной горы. Дорога занимает около двух часов.</p>
			</div>
			<div class="cta-row" style="margin:0">
				<a class="btn btn--green" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#tropa' ) ); ?>">Схема тропы</a>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#kasimov' ) ); ?>">Что посмотреть в Касимове</a>
			</div>
		</div>
	</div>
</section>

<!-- Заявка -->
<section class="sec sec--white" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Вопрос о санатории</h2>
			<p class="muted">Подскажем, как добраться, где что находится и что подойдёт вам. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Вопрос (страница «Территория»)',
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

<?php
get_footer();
