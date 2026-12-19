<?php
/**
 * Главная страница.
 */
get_header();
$ny = esc_url( home_url( '/novyj-god/' ) );
?>

<section class="hero" aria-label="Санаторий «Касимовские Зори»">
	<div class="hero__img"><?php echo sz_img( 'hero', 'Санаторий «Касимовские Зори» зимой на берегу Оки', true ); // phpcs:ignore ?></div>
	<div class="wrap hero__in">
		<p class="hero__kicker">Санаторий на берегу Оки, Рязанская область</p>
		<h1>Касимовские Зори</h1>
		<p class="hero__lead">Лечение позвоночника и суставов на собственной Сапожковской торфяной грязи. Своя диагностика, 12 лечебных программ и 10 гектаров леса у реки.</p>
		<div class="hero__btns">
			<a class="btn btn--sun" href="<?php echo $ny; // phpcs:ignore ?>">Новогодние предложения</a>
			<a class="btn btn--ghost-light" href="#programmy">Подобрать программу</a>
		</div>
	</div>
</section>

<div class="wrap book" id="podbor">
	<div class="book__box">
		<p class="book__title">Узнайте цену на ваши даты</p>
		<?php
		echo sz_form( array( // phpcs:ignore
			'anchor' => 'podbor',
			'topic'  => 'Подбор номера (главная)',
			'fields' => array( 'checkin', 'checkout', 'guests', 'phone' ),
			'button' => 'Узнать цену',
		) );
		?>
	</div>
</div>

<section class="ny" aria-label="Новый год 2027">
	<div class="wrap">
		<div class="ny__box ny__box--poster">
			<div class="ny__txt">
				<p class="ny__label">Новый год 2027</p>
				<h2>Новогодние каникулы на&nbsp;Оке</h2>
				<p class="ny__dates">31&nbsp;декабря 2026&nbsp;— 10&nbsp;января&nbsp;2027</p>
				<ul class="ny__list">
					<li><span>Путёвка «Лайт» с питанием и бассейном</span></li>
					<li><span>Коттедж для семьи или компании</span></li>
					<li><span>Лечебные программы с 3 января</span></li>
				</ul>
				<div class="btn-row">
					<a class="btn btn--sun" href="<?php echo $ny; // phpcs:ignore ?>">Подробнее</a>
					<?php if ( sz_ny_pdf() ) : ?><a class="btn btn--ghost-light" href="<?php echo esc_url( sz_ny_pdf() ); ?>" target="_blank" rel="noopener">Новогодняя программа</a><?php endif; ?>
				</div>
				<?php if ( sz_winter_photos( 'newyear' ) ) : ?>
					<a class="ny__photos" href="<?php echo esc_url( home_url( '/novyj-god/#zimnie-vechera' ) ); ?>">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="2"/><path d="m3 17 4-4 4 4 5-6 5 5"/></svg>
						Посмотреть фотографии
					</a>
				<?php endif; ?>
			</div>
			<a class="ny__media ny__media--poster" href="<?php echo $ny; // phpcs:ignore ?>" aria-label="Новогодние предложения — подробнее"><?php echo sz_img( 'ny-poster', 'Афиша «Новогодние приключения в Касимовских Зорях»: развлекательная программа шоу-дуэта ФМ+1' ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<section class="tiles-sec" aria-label="Разделы санатория">
	<div class="wrap">
		<div class="tiles">
			<?php
			$alts = array(
				'lechenie'      => 'Кабинет водолечения',
				'kosmetologiya' => 'СПА-капсула',
				'spa'           => 'Бассейн спортивного комплекса',
				'varianty'      => 'Территория санатория летом',
				'sport'         => 'Бильярд',
				'prozhivanie'   => 'Номер санатория',
				'meropriyatiya' => 'Беседка на берегу Оки',
			);
			foreach ( sz_sections() as $id => $label ) :
				?>
				<a class="tile" href="#<?php echo esc_attr( $id ); ?>">
					<span class="tile__img">
						<?php echo sz_img( 'tile-' . $id, $alts[ $id ] ); // phpcs:ignore ?>
						<span class="tile__label"><?php echo esc_html( 'meropriyatiya' === $id ? 'Праздники и мероприятия' : str_replace( 'Косметология', "Космето\u{00AD}логия", $label ) ); ?></span>
						<span class="tile__arrow" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0A7246" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span>
					</span>
					<span class="tile__btn">Подробнее</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="stats" aria-label="Санаторий в цифрах">
	<div class="wrap">
		<div class="stats__row">
			<svg class="stats__sun" width="72" height="36" viewBox="0 0 72 36" aria-hidden="true"><path d="M0 36a36 36 0 0 1 72 0z" fill="#FFC21A"/></svg>
			<div class="stat"><b><?php echo (int) count( sz_treatment_programs() ); ?></b><span>лечебных программ</span></div>
			<div class="stat"><b>70</b><span>видов лечебных процедур</span></div>
			<a class="stat stat--link" href="#spa"><b>3</b><span>плавательных бассейна</span></a>
			<div class="stat"><b>10 га</b><span>благоустроенной территории</span></div>
			<div class="stat"><b>450</b><span>мест для размещения</span></div>
		</div>
	</div>
</section>

<!-- Лечение -->
<section class="sec sec--white" id="lechenie">
	<div class="wrap">
		<div class="sec__head">
			<h2>Лечение</h2>
			<p>Санаторий многопрофильный, но главное направление — позвоночник, суставы и последствия травм. В каждой программе лечат основное заболевание и укрепляют организм в целом.</p>
		</div>
		<div class="flex">
			<div class="panel-dark mud">
				<div class="mud__txt">
					<p class="label-sun">Своя лечебная грязь</p>
					<h3>Сапожковская торфяная грязь</h3>
					<p>Санаторий добывает лечебную грязь на собственном участке. Сапожковскую торфяную грязь применяют в России больше 50 лет — в виде аппликаций и вместе с электрофорезом.</p>
					<p>Грязелечение назначают при болезнях суставов и позвоночника, после травм и операций на костях и суставах.</p>
					<a class="btn btn--ghost-light btn--sm" href="<?php echo esc_url( home_url( '/lechenie/#gryaz' ) ); ?>">О грязелечении</a>
				</div>
				<div class="ph"><?php echo sz_img( 'mud', 'Процедура грязелечения' ); // phpcs:ignore ?></div>
			</div>
			<div class="panel diag">
				<h3 class="h3">Своя диагностическая база</h3>
				<p class="muted">Анализы и обследования делают на месте, без поездок в город.</p>
				<ul class="lines">
					<li>Клинико-биохимическая лаборатория</li>
					<li>Функциональная диагностика</li>
					<li>Ультразвуковая диагностика</li>
				</ul>
				<a class="btn btn--ghost btn--sm" style="align-self:flex-start" href="<?php echo esc_url( home_url( '/lechenie/#diagnostika' ) ); ?>">О диагностике</a>
			</div>
		</div>

		<h3 class="h3 sub">Основные процедуры</h3>
		<ul class="grid-list">
			<li>Грязелечение</li><li>Водолечение</li><li>Теплолечение</li><li>Пенно-солодковые ванны</li>
			<li>Озонотерапия</li><li>Лазерное облучение крови (ВЛОК)</li><li>Вибро-механотерапия</li><li>Механотерапия «Ормед»</li>
			<li>Аппаратная физиотерапия</li><li>Лечебная гимнастика</li><li>Массаж</li><li>Соляная пещера</li>
		</ul>
		<p class="note">Всего более 70 видов процедур. Курс назначает врач санатория с учётом диагноза и санаторно-курортной карты.</p>

		<h3 class="h3 sub">Оборудование</h3>
		<ul class="grid-list">
			<li>Аппарат интерференцтерапии «Радиус-01 Интер»</li>
			<li>Аппарат магнитотерапии «Полюс-2М»</li>
			<li>Аппарат электролечения «Амплиимпульс-7»</li>
			<li>Гальваническая ванна «Истра-4К»</li>
			<li>Кинезотерапевтический аппарат «Ормед-кинезо»</li>
			<li>Аппарат для реабилитации ног «Ормед-Флекс»</li>
			<li>Свинг-машина «Такасима»</li>
			<li>Пароуглекислая ванна «Оккервиль-Комби»</li>
		</ul>
		<p class="note"><a href="<?php echo esc_url( home_url( '/lechenie/#oborudovanie' ) ); ?>">Что умеют аппараты</a> · <a href="<?php echo esc_url( home_url( '/lechenie/#pantovye' ) ); ?>">Пантовые ванны «Дары Арктики»</a></p>

		<div id="programmy">
			<h3 class="h3 sub">Программы лечения</h3>
			<div class="flex">
				<?php foreach ( array( 'gibkij-pozvonochnik', 'zdorovoe-serdce', 'bazovaya', 'vyhodnogo-dnya' ) as $slug ) : ?>
					<?php $tp = sz_treatment_program( $slug ); ?>
					<?php if ( $tp ) : ?>
						<div class="card">
							<h3><?php echo esc_html( $tp['name'] ); ?></h3>
							<p><?php echo esc_html( $tp['lead'] ); ?></p>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<p class="note">Всего 12 программ, в том числе для детей с 3 лет, для участников СВО и их семей. Цены — на странице <a href="<?php echo esc_url( home_url( '/ceny/#programmy' ) ); ?>">«Цены»</a>.</p>
			<div class="cta-row">
				<a class="btn btn--green" href="<?php echo esc_url( home_url( '/lechenie/#programmy' ) ); ?>">Все программы лечения</a>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/lechenie/#katalog' ) ); ?>"><?php echo sz_show_extra_prices() ? 'Все процедуры и цены' : 'Все процедуры'; ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/ceny/#programmy' ) ); ?>">Цены всех программ</a>
				<a class="btn btn--ghost" href="<?php echo $ny; // phpcs:ignore ?>">Программы на новогодние каникулы</a>
			</div>
		</div>
	</div>
</section>

<!-- СПА: бассейны, хаммамы и бани -->
<?php
// Цены бань — из inc/leisure-data.php и только с галочкой «Показывать цены доп. услуг…» в «Настроить».
$bani      = array_column( sz_leisure_bani(), null, 0 );
$bani_line = function ( $k ) use ( $bani ) {
	if ( ! sz_show_extra_prices() ) {
		return ' Для компании до 6 человек.';
	}
	return isset( $bani[ $k ] ) ? ' До 6 человек, ' . $bani[ $k ][2] . "\u{00A0}— " . str_replace( ' ', "\u{00A0}", sz_fmt( $bani[ $k ][3] ) ) . "\u{00A0}₽." : '';
};
?>
<section class="sec" id="spa">
	<div class="wrap">
		<div class="sec__head">
			<h2>СПА: бассейны, хаммамы и бани</h2>
			<p>Три плавательных бассейна с саунами и хамамами, плавучая русская баня на Оке, соляная пещера — чтобы восстановиться после процедур или просто отдохнуть.</p>
		</div>
		<?php echo sz_pools_band(); // phpcs:ignore ?>
		<div class="flex spa-grid">
			<div class="spa-main">
				<div class="ph ph--sky"><?php echo sz_img( 'fun-basseyn', 'Большой бассейн в корпусе № 1' ); // phpcs:ignore ?></div>
				<h3 class="h3">Большой бассейн в корпусе № 1</h3>
				<p class="muted">Самый большой из трёх бассейнов санатория. При нём, как и при двух других, — финская сауна и хамам.</p>
			</div>
			<div class="spa-side">
				<?php
				$spa_rows = array(
					array( 'spa-main', 'Хамам с бассейном', 'Турецкая парная с мягким влажным паром и бассейн.' . $bani_line( 'hamam' ), 'ph--sky' ),
					array( 'spa-sauna', 'Финская сауна с бассейном', 'Сухой жар и прохладный бассейн.' . $bani_line( 'sauna' ), '' ),
					array( 'spa-banya', 'Русская дровяная баня на воде', 'Плавучая баня с купелью прямо на Оке.' . $bani_line( 'banya' ), 'ph--cream' ),
					array( 'spa-salt', 'Соляная пещера', 'Сеанс климатотерапии: воздух без пыли, насыщенный ионами соли. Полезна при бронхитах, аллергии и частых простудах.', 'ph--sky' ),
				);
				foreach ( $spa_rows as $r ) :
					?>
					<div class="spa-row">
						<?php if ( sz_has_img( $r[0] ) ) : ?><div class="ph <?php echo esc_attr( $r[3] ); ?>"><?php echo sz_img( $r[0], $r[1] ); // phpcs:ignore ?></div><?php endif; ?>
						<div><h3><?php echo esc_html( $r[1] ); ?></h3><p><?php echo esc_html( $r[2] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<p class="note">Простыню и полотенце выдают.<?php echo sz_show_extra_prices() ? ' Каждый следующий гость — 500–600 ₽, каждый следующий час — 1 500 ₽.' : ''; ?></p>
		<div class="cta-row">
			<a class="btn btn--green" href="<?php echo esc_url( home_url( '/spa/' ) ); ?>">Всё о бассейнах, банях и СПА</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/spa/#peshchera' ) ); ?>">Соляная пещера</a>
		</div>
	</div>
</section>

<!-- Косметология -->
<section class="sec sec--white" id="kosmetologiya">
	<div class="wrap">
		<div class="band band--sky">
			<div style="flex:1 1 420px;display:flex;flex-direction:column;gap:14px">
				<h2 style="font-size:clamp(32px,3.6vw,46px)">Косметология</h2>
				<p style="color:var(--blue-ink);max-width:52ch">СПА-капсула объединяет несколько процедур в одной: душ Виши, вибромассаж, ароматерапию, хромотерапию и паровую баню или инфракрасную сауну. В расширенных программах — обёртывание, скрабирование и маски для лица и тела.</p>
				<ul class="lines" style="max-width:520px">
					<li style="display:flex;justify-content:space-between;gap:16px"><span>СПА-капсула</span><?php if ( sz_show_extra_prices() ) : ?><b>2 100 ₽</b><?php endif; ?></li>
					<li style="display:flex;justify-content:space-between;gap:16px"><span>СПА-капсула «Детокс»</span><?php if ( sz_show_extra_prices() ) : ?><b>2 300 ₽</b><?php endif; ?></li>
					<li style="display:flex;justify-content:space-between;gap:16px"><span>«Детокс» с масками для лица и тела</span><?php if ( sz_show_extra_prices() ) : ?><b>2 600 ₽</b><?php endif; ?></li>
					<li style="display:flex;justify-content:space-between;gap:16px"><span>С обёртыванием и масками</span><?php if ( sz_show_extra_prices() ) : ?><b>3 100 ₽</b><?php endif; ?></li>
				</ul>
				<div class="cta-row">
					<a class="btn btn--green" href="#zayavka">Записаться</a>
					<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/spa/#kapsula' ) ); ?>">О СПА-капсуле</a>
				</div>
			</div>
			<div class="ph ph--sky" style="flex:1 1 320px;min-height:300px;background:#BFE0F7"><?php echo sz_img( 'kosmetologiya', 'СПА-капсула' ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>

<!-- Варианты отдыха -->
<section class="sec" id="varianty">
	<div class="wrap">
		<div class="sec__head">
			<h2>Варианты отдыха</h2>
			<p>Программы, номера и услуги под вашу поездку.</p>
		</div>
		<div class="flex" style="gap:40px 24px">
			<a class="media-card" href="#lechenie" style="text-decoration:none;color:inherit">
				<div class="ph"><?php echo sz_img( 'var-health', 'Ванна для водолечения' ); // phpcs:ignore ?></div>
				<h3>Для здоровья</h3>
				<p>Лечебные программы с консультацией врача, диагностикой и ежедневными процедурами.</p>
				<span style="font-weight:600;color:var(--green)">Подробнее</span>
			</a>
			<a class="media-card" href="<?php echo esc_url( home_url( '/semya/' ) ); ?>" style="text-decoration:none;color:inherit">
				<div class="ph ph--sky"><?php echo sz_img( 'var-family', 'Яблоневый сад у реки' ); // phpcs:ignore ?></div>
				<h3>Семьям с детьми</h3>
				<p>Детская лечебная программа с 3 лет, бассейн и боулинг, зимой — лыжи, коньки и ватрушки.</p>
				<span style="font-weight:600;color:var(--green)">Подробнее</span>
			</a>
			<a class="media-card" href="#meropriyatiya" style="text-decoration:none;color:inherit">
				<div class="ph ph--cream"><?php echo sz_img( 'var-corp', 'Корпус санатория' ); // phpcs:ignore ?></div>
				<h3>Корпоративным клиентам</h3>
				<p>Конференц-зал до 100 человек, проживание и питание для группы, баня и спортзал.</p>
				<span style="font-weight:600;color:var(--green)">Подробнее</span>
			</a>
			<a class="media-card" href="#meropriyatiya" style="text-decoration:none;color:inherit">
				<div class="ph"><?php echo sz_img( 'var-celebr', 'Беседка на берегу Оки' ); // phpcs:ignore ?></div>
				<h3>Для торжеств</h3>
				<p>Свадьбы, юбилеи и дни рождения: банкетный зал, выездная регистрация, проживание гостей.</p>
				<span style="font-weight:600;color:var(--green)">Подробнее</span>
			</a>
		</div>
	</div>
</section>

<!-- Спорт -->
<section class="sec sec--white" id="sport">
	<div class="wrap">
		<div class="sec__head">
			<h2>Спорт</h2>
			<p>Большой спортивный зал, бассейн и тренажёрный зал — для отдыха и для командных мероприятий.</p>
		</div>
		<div class="hall">
			<?php if ( sz_has_img( 'sport-hall' ) ) : ?><div class="ph"><?php echo sz_img( 'sport-hall', 'Спортивный зал' ); // phpcs:ignore ?></div><?php endif; ?>
			<div class="hall__txt">
				<h3>Большой спортивный зал</h3>
				<div class="chips"><span>Мини-футбол</span><span>Баскетбол</span><span>Волейбол</span><span>Большой теннис</span></div>
				<?php if ( sz_show_extra_prices() ) : ?><p class="price" style="color:#CDEBDC">Аренда — <b>2 500</b> ₽ в час</p><?php else : ?><p style="color:#CDEBDC">Можно арендовать для команды или турнира.</p><?php endif; ?>
				<a class="btn btn--ghost-light" style="align-self:flex-start;border-color:#FFC21A" href="#zayavka">Забронировать зал</a>
			</div>
		</div>
		<div class="flex" style="gap:32px 24px;margin-top:48px">
			<div class="media-card">
				<div class="ph ph--sky"><?php echo sz_img( 'sport-pool', 'Бассейн' ); // phpcs:ignore ?></div>
				<h3>Бассейн и тренажёрный зал</h3>
				<p>В путёвку «Лайт» входит бассейн корпуса №1 (санаторий). Тренажёрный зал — с почасовой оплатой.</p>
			</div>
			<div class="media-card">
				<div class="ph ph--cream"><?php echo sz_img( 'sport-bowling', 'Бильярд' ); // phpcs:ignore ?></div>
				<h3>Боулинг и бильярд</h3>
				<p>Боулинг на 2 дорожки, бильярд и настольный теннис — с почасовой оплатой.</p>
			</div>
			<div class="media-card">
				<div class="ph ph--sky"><?php echo sz_img( 'sport-winter', 'Зимний лес у санатория' ); // phpcs:ignore ?></div>
				<h3>Зимой</h3>
				<p>Напрокат: лыжи с ботинками, коньки, ватрушки и санки. Ледянки бесплатно.</p>
			</div>
			<div class="media-card">
				<div class="ph"><?php echo sz_img( 'sport-summer', 'Берег Оки летом' ); // phpcs:ignore ?></div>
				<h3>Летом</h3>
				<p>Напрокат: велосипеды, ролики, самокаты, гребные лодки и снасти для рыбалки.</p>
			</div>
		</div>
		<div class="band band--mint" style="margin-top:56px">
			<div style="flex:1 1 420px;display:flex;flex-direction:column;gap:10px">
				<h3>Спортивные мероприятия для групп</h3>
				<p style="color:var(--green-dd);max-width:56ch">Турниры, корпоративные спартакиады и сборы команд с проживанием и питанием на территории санатория.</p>
			</div>
			<a class="btn btn--green" href="#zayavka">Получить консультацию</a>
		</div>
	</div>
</section>

<!-- Проживание -->
<section class="sec" id="prozhivanie">
	<div class="wrap">
		<div class="sec__head">
			<h2>Проживание</h2>
			<p>Выберите номер в одном из трёх корпусов, номер с завтраком в административном здании или один из 11 коттеджей. Из многих номеров видна Ока.</p>
		</div>
		<div class="flex">
			<div class="stay">
				<div class="ph"><?php echo sz_img( 'stay-rooms', 'Номер в корпусе №1' ); // phpcs:ignore ?></div>
				<div class="stay__body">
					<h3>Номера в корпусе №1 (санаторий)</h3>
					<p>Одноместные, двухместные, трёхместные, полулюкс и люкс. В каждом — ванная с душевой кабиной, кондиционер, телевизор и холодильник.</p>
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/prozhivanie/#nomera' ) ); ?>">Подробнее</a>
				</div>
			</div>
			<div class="stay">
				<div class="ph ph--sky"><?php echo sz_img( 'stay-cottages', 'Коттедж на берегу Оки' ); // phpcs:ignore ?></div>
				<div class="stay__body">
					<h3>Коттеджи</h3>
					<p>11 домов на 4–14 гостей, от 120 до 420 м²: кухня, гостиная, спальни, Wi-Fi. В некоторых — камин, сауна или бильярд.</p>
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/prozhivanie/#kottedzhi' ) ); ?>">Подробнее</a>
				</div>
			</div>
			<div class="stay stay--dark">
				<div class="ph ph--green"><?php echo sz_img( 'stay-korpus2', 'Номер корпуса №2' ); // phpcs:ignore ?></div>
				<div class="stay__body">
					<p class="label-sun">Отдельный корпус</p>
					<h3>Корпус №2 повышенной комфортности</h3>
					<p>18 просторных номеров в отдельном корпусе со своим бассейном, сауной и хамамом. Гостям доступны все услуги и лечебные программы санатория.</p>
					<a class="btn btn--ghost-light btn--sm" style="border-color:#FFC21A" href="<?php echo esc_url( home_url( '/prozhivanie/#korpus-2' ) ); ?>">Подробнее</a>
				</div>
			</div>
		</div>
		<div class="band band--mint" style="margin-top:32px">
			<div style="flex:1 1 420px;display:flex;flex-direction:column;gap:8px">
				<h3>Питание</h3>
				<p style="color:var(--green-dd);max-width:60ch">В путёвку «Лайт» и лечебные программы корпуса №1 входит трёхразовое питание «шведский стол». В административном здании можно забронировать номер с завтраком. В коттеджах питание заказывают отдельно.</p>
			</div>
		</div>
		<div class="cta-row">
			<a class="btn btn--green" href="<?php echo esc_url( home_url( '/prozhivanie/' ) ); ?>">Все номера и коттеджи</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/ceny/' ) ); ?>">Цены</a>
		</div>
	</div>
</section>

<!-- Мероприятия -->
<section class="sec sec--white" id="meropriyatiya">
	<div class="wrap">
		<div class="sec__head">
			<h2>Праздники и мероприятия</h2>
			<p>Организуем событие и разместим гостей на территории санатория.</p>
		</div>
		<div class="events">
			<div class="event event--wide">
				<?php echo sz_img( 'ev-wedding', 'Беседка и розы на берегу Оки' ); // phpcs:ignore ?>
				<div class="event__card"><h3>Свадьбы</h3><p>Банкетный зал, выездная регистрация, проживание гостей.</p></div>
			</div>
			<div class="event" style="background:var(--sky)">
				<?php echo sz_img( 'ev-business', 'Корпус санатория' ); // phpcs:ignore ?>
				<div class="event__card"><h3>Бизнес-мероприятия</h3><p>Конференц-зал до 30, 60 или 100 человек, проектор, проживание и питание группы.</p></div>
			</div>
			<div class="event" style="background:var(--cream)">
				<?php echo sz_img( 'ev-birthday', 'Зона барбекю у реки' ); // phpcs:ignore ?>
				<div class="event__card"><h3>Дни рождения и юбилеи</h3><p>Банкетный зал, баня, зона барбекю и беседки.</p></div>
			</div>
			<div class="event event--wide">
				<?php echo sz_img( 'ev-kids', 'Зимняя территория санатория' ); // phpcs:ignore ?>
				<div class="event__card"><h3>Семейные праздники</h3><p>Банкет для взрослых, а для детей — зимние забавы, бассейн и боулинг.</p></div>
			</div>
		</div>
		<?php if ( sz_show_extra_prices() ) : ?><p class="note">Банкетный зал — 1 000 ₽ с человека, конференц-зал — от 4 000 ₽ в час, зона барбекю — 3 000 ₽ в час.</p><?php endif; ?>
		<div class="cta-row"><a class="btn btn--green" href="#zayavka">Обсудить мероприятие</a><a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/meropriyatiya/' ) ); ?>">Афиша и запись на экскурсии</a></div>
	</div>
</section>

<!-- Территория -->
<section class="sec" id="territoriya">
	<div class="wrap">
		<div class="sec__head">
			<h2>10 гектаров у Оки</h2>
			<p>Санаторий стоит в лесу на берегу Оки, в экологически чистом районе. На территории — пляж с прокатом лодок, беседка с фонтаном, детская площадка, яблоневый сад, спортивный комплекс и ресторан.</p>
		</div>
		<div class="flex">
			<div class="ph" style="flex:2 1 420px;min-height:340px"><?php echo sz_img( 'terr-1', 'Территория санатория и Ока' ); // phpcs:ignore ?></div>
			<div class="ph ph--sky" style="flex:1 1 260px;min-height:340px"><?php echo sz_img( 'terr-2', 'Корпус санатория' ); // phpcs:ignore ?></div>
			<div class="ph ph--cream" style="flex:1 1 260px;min-height:340px"><?php echo sz_img( 'terr-3', 'Яблоневый сад' ); // phpcs:ignore ?></div>
		</div>
		<div class="cta-row"><a class="btn btn--green" href="<?php echo esc_url( home_url( '/territoriya/' ) ); ?>">Что где находится на территории</a></div>
	</div>
</section>

<!-- Чем заняться -->
<section class="sec sec--white" id="dosug">
	<div class="wrap">
		<div class="sec__head">
			<h2>Чем заняться</h2>
			<p>Бани и бассейн, боулинг и бильярд, а зимой — лыжи, коньки и ватрушки.<?php echo sz_show_extra_prices() ? ' Цены указаны за час или за аренду.' : ''; ?></p>
		</div>
		<div class="fun-grid">
			<?php foreach ( sz_leisure_tiles() as $t ) : ?>
				<?php list( $slot, $icon, $title, $text, $price, $tag, $tone, $anchor, $wide ) = $t; ?>
				<a class="fun tone-<?php echo esc_attr( $tone ); ?><?php echo $wide ? ' fun--wide' : ''; ?>" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#' . $anchor ) ); ?>">
					<span class="fun__ic"><?php echo sz_leisure_icon( $icon ); // phpcs:ignore ?></span>
					<?php echo sz_img( $slot, $title ); // phpcs:ignore ?>
					<?php if ( $tag ) : ?><span class="fun__tag"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
					<div class="fun__body">
						<h3><?php echo esc_html( $title ); ?></h3>
						<span class="fun__txt"><?php echo esc_html( $text ); ?></span>
						<?php if ( $price && ( sz_show_extra_prices() || false === strpos( $price, '₽' ) ) ) : ?><span class="fun__price"><?php echo esc_html( $price ); ?></span><?php endif; ?>
					</div>
				</a>
			<?php endforeach; ?>
			<a class="fun fun--cta" href="<?php echo esc_url( home_url( '/chem-zanyatsya/' ) ); ?>">
				<span class="fun__ic"><?php echo sz_leisure_icon( 'basseyn' ); // phpcs:ignore ?></span>
				<div class="fun__body">
					<h3>Все услуги</h3>
					<span class="fun__txt">Все дополнительные услуги: бани, спорт, прокат, залы и питание.</span>
					<span class="fun__go"><?php echo sz_leisure_icon( 'strelka' ); // phpcs:ignore ?></span>
				</div>
			</a>
		</div>
	</div>
</section>

<!-- Что посетить -->
<?php $trail = sz_leisure_trail(); ?>
<section class="sec" id="posetit">
	<div class="wrap">
		<div class="sec__head">
			<h2>Что посетить</h2>
			<p>Пешая тропа начинается у порога санатория, а древний Касимов — рядом: мечеть XV века, музей самоваров, торговые ряды.</p>
		</div>
		<div class="fun-grid">
			<a class="fun fun--feature tone-forest" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#tropa' ) ); ?>">
				<span class="fun__ic"><?php echo sz_leisure_icon( 'trop' ); // phpcs:ignore ?></span>
				<?php echo sz_img( 'see-tropa', 'Вид на Оку с высокого берега' ); // phpcs:ignore ?>
				<span class="fun__tag">Начало — у санатория</span>
				<div class="fun__body">
					<h3><?php echo esc_html( $trail['title'] ); ?></h3>
					<span class="fun__facts">
						<?php foreach ( $trail['facts'] as $i => $f ) : if ( $i > 1 ) { break; } ?>
							<span><b><?php echo esc_html( $f[0] ); ?></b><small><?php echo esc_html( $f[1] ); ?></small></span>
						<?php endforeach; ?>
					</span>
					<span class="fun__txt">Маршрут вдоль Оки с легендами о разбойнике Кудеяре: засада в Кривце, дозор на Красной горе, Синь-камень и усадьба Олениных.</span>
					<span class="fun__chips"><?php foreach ( array_slice( $trail['chips'], 0, 6 ) as $c ) : ?><span><?php echo esc_html( $c ); ?></span><?php endforeach; ?></span>
					<span class="fun__more">О маршруте <?php echo sz_leisure_icon( 'strelka' ); // phpcs:ignore ?></span>
				</div>
			</a>
			<?php foreach ( array_slice( sz_leisure_sights(), 0, 4 ) as $v ) : ?>
				<?php list( $slot, $icon, $title, $tag, $text, $tone ) = $v; ?>
				<a class="fun fun--sight tone-<?php echo esc_attr( $tone ); ?>" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#kasimov' ) ); ?>">
					<span class="fun__ic"><?php echo sz_leisure_icon( $icon ); // phpcs:ignore ?></span>
					<?php echo sz_img( $slot, $title ); // phpcs:ignore ?>
					<span class="fun__tag"><?php echo esc_html( $tag ); ?></span>
					<div class="fun__body">
						<h3><?php echo esc_html( $title ); ?></h3>
						<span class="fun__txt"><?php echo esc_html( $text ); ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="cta-row dosug-cta">
			<a class="btn btn--green" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#tropa' ) ); ?>">Тропа Кудеяра: подробнее</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/chem-zanyatsya/#kasimov' ) ); ?>">Все места в Касимове</a>
		</div>
	</div>
</section>

<!-- Подготовка и дорога -->
<section class="sec sec--white" id="zaezd">
	<div class="wrap flex" style="gap:56px">
		<div style="flex:1 1 440px;display:flex;flex-direction:column;gap:20px">
			<h2 style="font-size:clamp(32px,3.4vw,44px)">Как подготовиться к заезду</h2>
			<div class="faq">
				<details open>
					<summary>Какие документы взять с собой?</summary>
					<p>Паспорт гражданина РФ, для детей — свидетельство о рождении. Для лечебных программ нужна ещё санаторно-курортная карта.</p>
				</details>
				<details>
					<summary>Что нужно для санаторно-курортной карты?</summary>
					<ul>
						<li>паспорт и СНИЛС;</li>
						<li>справка об эпидокружении за 14 дней до заезда;</li>
						<li>флюорография, рентген или КТ грудной клетки за последний год;</li>
						<li>общий анализ крови и мочи, глюкоза крови, ЭКГ;</li>
						<li>для женщин — заключение гинеколога, при инвалидности — справка МСЭ.</li>
					</ul>
				</details>
				<details>
					<summary>Можно ли оформить карту в санатории?</summary>
					<p>Да, если привезти документы из списка. Карта, оформленная заранее, ускорит заселение.</p>
				</details>
				<details>
					<summary>Когда сдают анализы?</summary>
					<p>Во вторник, среду и пятницу с 8:15 до 9:00. Если заезжаете в эти дни, приезжайте до 8:00.</p>
				</details>
				<details>
					<summary>Нужна ли карта для путёвки «Лайт» и проживания?</summary>
					<p>Нет. Санаторно-курортная карта нужна только для лечебных программ.</p>
				</details>
			</div>
		</div>
		<div id="doroga" style="flex:1 1 440px;display:flex;flex-direction:column;gap:20px">
			<h2 style="font-size:clamp(32px,3.4vw,44px)">Как добраться</h2>
			<p class="muted"><?php echo esc_html( sz_address() ); ?></p>
			<div>
				<div class="route"><b>На машине</b><span>Около 6 часов от Москвы. В навигаторе: село Телебукино, 7Е, Касимовский округ.</span></div>
				<div class="route"><b>Из Москвы</b><span>Автобус от автовокзала «Щёлковский» до Касимова, +7 (499) 748-80-29</span></div>
				<div class="route"><b>Из Рязани</b><span>Автобус от автовокзала «Приокский» до Касимова, +7 (4912) 28-17-19</span></div>
				<div class="route"><b>Из Мурома</b><span>Автобус от автовокзала Мурома до Касимова, +7 (49234) 3-24-65</span></div>
				<div class="route"><b>Из Нижнего Новгорода</b><span>Автобус от ТПУ «Канавинский» до Касимова, +7 (831) 211-31-93</span></div>
			</div>
			<p class="muted small">Как добраться от Касимова до санатория — подскажет администратор при бронировании.</p>
			<div class="cta-row"><a class="btn btn--ghost btn--sm" href="<?php echo esc_url( home_url( '/kak-dobratsya/' ) ); ?>">Все способы добраться и карта</a></div>
		</div>
	</div>
</section>

<!-- Заявка -->
<section class="sec" id="zayavka">
	<div class="wrap contact">
		<div class="contact__form">
			<h2>Вам перезвонить?</h2>
			<p class="muted">Поможем выбрать программу, даты и номер. <?php echo esc_html( sz_hours() ); ?>.</p>
			<?php
			echo sz_form( array( // phpcs:ignore
				'anchor' => 'zayavka',
				'topic'  => 'Обратный звонок (главная)',
				'fields' => array( 'name', 'phone', 'interest', 'comment' ),
				'button' => 'Перезвоните мне',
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
