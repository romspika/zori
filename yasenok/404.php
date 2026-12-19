<?php
get_header();
?>
<section class="phead wrap nf">
	<?php echo ys_title( 'Такой страницы нет', array( 'tag' => 'h1' ) ); // phpcs:ignore ?>
	<p class="lead">Возможно, адрес изменился. Загляните на главную или в раздел «Смены и цены».</p>
	<p class="nf__btns"><a class="btn btn--orange" href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a> <a class="btn btn--line" href="<?php echo esc_url( ys_url( 'smeny-i-ceny' ) ); ?>">Смены и цены</a></p>
	<img class="nf__boy" src="<?php echo esc_url( get_theme_file_uri( 'assets/brand/yasenok-boy.webp' ) ); ?>" width="157" height="320" alt="">
</section>
<?php
get_footer();
