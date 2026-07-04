<?php
/**
 * Default page template.
 */
get_header();
while ( have_posts() ) : the_post();
	?>
	<section class="section generic-page">
		<div class="container">
			<header class="page-header reveal-up">
				<h1><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="page-featured-image reveal-up"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="page-content reveal-up"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
