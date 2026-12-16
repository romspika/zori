<?php
get_header();
?>
<section class="head"><div class="wrap"><h1 class="h1--long"><?php the_title(); ?></h1></div></section>
<div class="wrap prose"><?php echo ok_consent_html(); // phpcs:ignore ?></div>
<?php
get_footer();
