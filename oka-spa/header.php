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
$ok_menu = array( 'nomera' => 'Номера', 'o-korpuse' => 'О корпусе', 'spa' => 'SPA', 'territoriya' => 'На территории', 'ceny' => 'Цены', 'kontakty' => 'Контакты' );
$ok_here = ok_current_room() ? 'nomera' : ( is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '' );
?>
<header class="top<?php echo is_front_page() ? ' top--over' : ''; ?>" id="top" tabindex="-1">
	<div class="wrap top__in">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Ока SPA, на главную"><span>Ока</span><span>SPA</span></a>
		<nav class="menu" id="menu" aria-label="Разделы сайта">
			<?php foreach ( $ok_menu as $slug => $label ) : ?>
				<a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"<?php echo $slug === $ok_here ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="msgs top__msg"><?php echo ok_messenger_links( 26 ); // phpcs:ignore ?></div>
		<a class="top__tel" href="<?php echo esc_attr( ok_phone_href() ); ?>"><?php echo esc_html( ok_phone() ); ?></a>
		<a class="btn btn--sand top__cta" href="<?php echo esc_url( ok_book_url() ); ?>"><?php echo esc_html( ok_book_label() ); ?></a>
		<button class="burger" type="button" aria-expanded="false" aria-controls="menu"><span></span><span></span><em class="sr">Меню</em></button>
	</div>
</header>
<main id="main">
