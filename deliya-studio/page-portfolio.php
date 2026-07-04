<?php
/**
 * Template Name: Portfolio
 */
get_header();
deliya_page_header( 'Showcase', 'Portfolio', 'Selected projects that capture our range — from graduation days to commercial campaigns.' );
?>

<section class="section portfolio-section">
	<div class="container">
		<div class="portfolio-showcase-grid">
			<?php
			$portfolio_query = new WP_Query( array(
				'post_type'      => 'deliya_portfolio',
				'posts_per_page' => -1,
			) );

			if ( $portfolio_query->have_posts() ) :
				$i = 0;
				while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post();
					$i++;
					$after_image = get_post_meta( get_the_ID(), '_deliya_after_image', true );
					?>
					<a href="<?php the_permalink(); ?>" class="portfolio-showcase-item tilt-card reveal-up <?php echo ( 0 === $i % 5 ) ? 'is-large' : ''; ?>" style="--delay: <?php echo esc_attr( ( $i % 6 ) * 0.06 ); ?>s">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'deliya-portfolio-cover' ); ?>
						<?php else : ?>
							<div class="img-placeholder"></div>
						<?php endif; ?>
						<span class="img-glare"></span>
						<?php if ( $after_image ) : ?>
							<span class="portfolio-ba-badge">Before / After</span>
						<?php endif; ?>
						<div class="portfolio-showcase-overlay">
							<span class="portfolio-showcase-client"><?php echo esc_html( get_post_meta( get_the_ID(), '_deliya_client', true ) ); ?></span>
							<h3><?php the_title(); ?></h3>
						</div>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$samples = array(
					array( 'title' => 'University of Colombo — Batch 2025', 'client' => 'Faculty of Arts' ),
					array( 'title' => 'NSBM Convocation Day', 'client' => 'NSBM Green University' ),
					array( 'title' => 'SLIIT Campus Fest', 'client' => 'SLIIT Student Union' ),
					array( 'title' => 'Sunset Wedding — Kandy', 'client' => 'Private Client' ),
					array( 'title' => 'Brand Campaign — Ceylon Roast', 'client' => 'Ceylon Roast Co.' ),
					array( 'title' => 'EDM Night — Warehouse Live', 'client' => 'Warehouse Events' ),
				);
				foreach ( $samples as $i => $s ) :
					?>
					<div class="portfolio-showcase-item tilt-card reveal-up <?php echo ( 0 === ( $i + 1 ) % 5 ) ? 'is-large' : ''; ?>" style="--delay: <?php echo esc_attr( ( $i % 6 ) * 0.06 ); ?>s">
						<div class="img-placeholder"></div>
						<span class="img-glare"></span>
						<div class="portfolio-showcase-overlay">
							<span class="portfolio-showcase-client"><?php echo esc_html( $s['client'] ); ?></span>
							<h3><?php echo esc_html( $s['title'] ); ?></h3>
						</div>
					</div>
				<?php endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
