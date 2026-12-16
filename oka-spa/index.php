<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
<section class="head"><div class="wrap"><h1 class="h1--long"><?php the_title(); ?></h1></div></section>
<div class="wrap prose"><?php the_content(); ?></div>
	<?php
endwhile;
get_footer();
