<?php
get_header();
echo ys_page_head( 'Политика обработки персональных данных' ); // phpcs:ignore
echo '<section class="wrap doc">' . ys_policy_html() . '</section>'; // phpcs:ignore
get_footer();
