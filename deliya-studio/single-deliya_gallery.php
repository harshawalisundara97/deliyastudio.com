<?php
/**
 * Single Gallery photo — redirects to the gallery archive with a lightbox-style single view.
 */
get_header();
while ( have_posts() ) : the_post();
	?>
	<section class="section single-media">
		<div class="container">
			<a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>" class="back-link">&larr; Back to Gallery</a>
			<h1 class="reveal-up"><?php the_title(); ?></h1>
			<?php deliya_category_badges( get_the_ID() ); ?>
			<div class="single-media-image reveal-up">
				<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'full' ); endif; ?>
			</div>
			<div class="single-media-content"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
