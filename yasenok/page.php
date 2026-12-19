<?php
/** Любая другая страница, созданная в админке: заголовок и текст из редактора. */
get_header();
while ( have_posts() ) :
	the_post();
	echo ys_page_head( get_the_title() ); // phpcs:ignore
	echo '<section class="wrap doc">';
	the_content();
	echo '</section>';
endwhile;
get_footer();
