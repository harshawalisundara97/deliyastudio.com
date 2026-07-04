<?php
/**
 * Default single post template.
 */
get_header();
while ( have_posts() ) : the_post();
	?>
	<section class="section generic-page">
		<div class="container" style="max-width:800px;">
			<header class="page-header reveal-up">
				<h1><?php the_title(); ?></h1>
				<p class="page-subtitle"><?php echo esc_html( get_the_date() ); ?></p>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="page-featured-image reveal-up"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="page-content reveal-up"><?php the_content(); ?></div>
			<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
