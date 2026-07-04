<?php
/**
 * Template Name: Gallery
 */
get_header();
deliya_page_header( 'Previous Work', 'Gallery', 'A look back at the moments we\'ve had the honour of capturing.' );

$terms = get_terms( array( 'taxonomy' => 'deliya_category', 'hide_empty' => false ) );
?>

<section class="section gallery-section">
	<div class="container">
		<div class="gallery-filters reveal-up">
			<button class="filter-btn is-active" data-filter="all">All</button>
			<?php foreach ( $terms as $term ) : ?>
				<button class="filter-btn" data-filter="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
			<?php endforeach; ?>
		</div>

		<div class="gallery-grid masonry-grid" id="gallery-grid">
			<?php
			$gallery_query = new WP_Query( array(
				'post_type'      => 'deliya_gallery',
				'posts_per_page' => -1,
			) );

			if ( $gallery_query->have_posts() ) :
				$i = 0;
				while ( $gallery_query->have_posts() ) : $gallery_query->the_post();
					$i++;
					$terms_list = get_the_terms( get_the_ID(), 'deliya_category' );
					$slugs      = array();
					if ( $terms_list && ! is_wp_error( $terms_list ) ) {
						foreach ( $terms_list as $t ) {
							$slugs[] = $t->slug;
						}
					}
					$full_url = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';
					?>
					<div class="gallery-item tilt-card reveal-up" style="--delay: <?php echo esc_attr( ( $i % 12 ) * 0.05 ); ?>s" data-categories="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
						<a href="<?php echo esc_url( $full_url ); ?>" class="gallery-lightbox-trigger" data-caption="<?php echo esc_attr( get_the_title() ); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'deliya-gallery-thumb' ); ?>
							<?php else : ?>
								<div class="img-placeholder"></div>
							<?php endif; ?>
							<span class="img-glare"></span>
							<div class="gallery-item-overlay">
								<span><?php the_title(); ?></span>
							</div>
						</a>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$sample_cats = array( 'graduation', 'batch-photos', 'events', 'weddings', 'portraits', 'commercial' );
				foreach ( range( 1, 9 ) as $n ) :
					?>
					<div class="gallery-item tilt-card reveal-up" style="--delay: <?php echo esc_attr( ( $n % 12 ) * 0.05 ); ?>s" data-categories="<?php echo esc_attr( $sample_cats[ $n % count( $sample_cats ) ] ); ?>">
						<div class="img-placeholder"></div>
						<span class="img-glare"></span>
						<div class="gallery-item-overlay"><span>Sample Photo <?php echo esc_html( $n ); ?></span></div>
					</div>
				<?php endforeach;
			endif;
			?>
		</div>

		<p class="gallery-empty-msg" id="gallery-empty-msg" hidden>No photos in this category yet.</p>
	</div>
</section>

<div class="lightbox" id="lightbox">
	<button class="lightbox-close" id="lightbox-close" aria-label="Close">&times;</button>
	<img src="" alt="" id="lightbox-img">
	<p class="lightbox-caption" id="lightbox-caption"></p>
</div>

<?php get_footer(); ?>
