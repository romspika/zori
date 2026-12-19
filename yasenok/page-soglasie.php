<?php
get_header();
echo ys_page_head( 'Согласие на обработку персональных данных' ); // phpcs:ignore
echo '<section class="wrap doc">' . ys_consent_html() . '</section>'; // phpcs:ignore
get_footer();
