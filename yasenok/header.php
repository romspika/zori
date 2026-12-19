<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js')</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">К содержанию</a>
<?php
$ys_here  = ys_here();
$ys_sub   = array( 'prozhivanie-i-pitanie', 'bassejn', 'territoriya', 'bezopasnost' );
$ys_menu  = array( 'programma' => 'Программа', 'smeny-i-ceny' => 'Смены и цены', 'dlya-grupp' => 'Для групп', 'kontakty' => 'Контакты' );
$ys_pages = ys_pages();
$ys_about = 'o-lagere' === $ys_here || in_array( $ys_here, $ys_sub, true );
?>
<header class="top" id="top" tabindex="-1">
	<div class="wrap top__in">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/brand/logo.webp' ) ); ?>" width="306" height="66" alt="Ясенок — детский лагерь, на главную"></a>
		<nav class="menu" id="menu" aria-label="Разделы сайта">
			<div class="menu__drop">
				<a class="menu__parent" href="<?php echo esc_url( ys_url( 'o-lagere' ) ); ?>"<?php echo $ys_about ? ' aria-current="page"' : ''; ?>>О лагере</a>
				<button class="menu__tog" type="button" aria-expanded="false" aria-controls="menu-sub" aria-label="Разделы «О лагере»"><?php echo ys_icon( 'down', 16 ); // phpcs:ignore ?></button>
				<div class="menu__sub" id="menu-sub">
					<?php foreach ( $ys_sub as $slug ) : ?>
						<a href="<?php echo esc_url( ys_url( $slug ) ); ?>"<?php echo $slug === $ys_here ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $ys_pages[ $slug ][0] ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
			<?php foreach ( $ys_menu as $slug => $label ) : ?>
				<a href="<?php echo esc_url( ys_url( $slug ) ); ?>"<?php echo $slug === $ys_here ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
			<a class="menu__tel" href="<?php echo esc_attr( ys_phone_href() ); ?>"><?php echo ys_icon( 'phone', 18 ); // phpcs:ignore ?><?php echo esc_html( ys_phone() ); ?></a>
		</nav>
		<div class="top__right">
			<?php if ( ys_messengers() ) : ?><div class="msgs top__msg"><?php echo ys_messenger_links( 26, false ); // phpcs:ignore ?></div><?php endif; ?>
			<a class="top__tel" href="<?php echo esc_attr( ys_phone_href() ); ?>"><?php echo esc_html( ys_phone() ); ?></a>
			<a class="btn btn--green top__cta" href="<?php echo esc_url( ys_form_url() ); ?>">Оставить заявку <?php echo ys_icon( 'out', 16 ); // phpcs:ignore ?></a>
			<button class="burger" type="button" aria-expanded="false" aria-controls="menu"><span></span><span></span><em class="sr">Меню</em></button>
		</div>
	</div>
</header>
<main id="main">
