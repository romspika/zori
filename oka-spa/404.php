<?php
get_header();
?>
<section class="head"><div class="wrap">
	<h1>Такой страницы нет</h1>
	<p class="head__lead">Возможно, адрес изменился. Посмотрите номера или начните с&nbsp;главной.</p>
	<p class="row"><a class="btn btn--terra btn--big" href="<?php echo esc_url( home_url( '/nomera/' ) ); ?>">Номера</a> <a class="btn btn--line btn--big" href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a></p>
</div></section>
<?php
get_footer();
