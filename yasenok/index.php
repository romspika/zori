<?php
/** Запасной шаблон: блога на сайте нет. */
get_header();
echo ys_page_head( 'Детский лагерь «Ясенок»' ); // phpcs:ignore
echo '<section class="wrap doc"><p><a href="' . esc_url( home_url( '/' ) ) . '">Перейти на главную</a></p></section>';
get_footer();
