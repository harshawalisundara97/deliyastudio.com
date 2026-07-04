<?php
/**
 * Fallback archive for Gallery CPT — redirects visually to the Gallery page template content.
 */
get_header();
deliya_page_header( 'Previous Work', 'Gallery' );
?>
<section class="section gallery-section">
	<div class="container">
		<div class="gallery-grid masonry-grid">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<div class="gallery-item reveal-up">
					<a href="<?php echo esc_url( has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '' ); ?>" class="gallery-lightbox-trigger" data-caption="<?php the_title_attribute(); ?>">
						<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'deliya-gallery-thumb' ); else : ?>
							<div class="img-placeholder"></div>
						<?php endif; ?>
						<div class="gallery-item-overlay"><span><?php the_title(); ?></span></div>
					</a>
				</div>
			<?php endwhile; else : ?>
				<p>No photos yet.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
<div class="lightbox" id="lightbox">
	<button class="lightbox-close" id="lightbox-close" aria-label="Close">&times;</button>
	<img src="" alt="" id="lightbox-img">
	<p class="lightbox-caption" id="lightbox-caption"></p>
</div>
<?php get_footer(); ?>
