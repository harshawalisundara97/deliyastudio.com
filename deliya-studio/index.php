<?php
/**
 * Fallback template (blog listing / generic).
 */
get_header();
deliya_page_header( 'Journal', get_the_title( get_option( 'page_for_posts' ) ) ? get_the_title( get_option( 'page_for_posts' ) ) : 'Latest Posts' );
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="blog-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'blog-card reveal-up' ); ?>>
						<a href="<?php the_permalink(); ?>" class="blog-card-thumb">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large' ); else : ?>
								<div class="img-placeholder"></div>
							<?php endif; ?>
						</a>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php the_excerpt(); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>Nothing found.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
