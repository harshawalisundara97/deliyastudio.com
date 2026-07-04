<?php
/**
 * Single Portfolio project — editorial layout.
 */
get_header();
while ( have_posts() ) : the_post();
	$client      = get_post_meta( get_the_ID(), '_deliya_client', true );
	$date        = get_post_meta( get_the_ID(), '_deliya_project_date', true );
	$after_image = get_post_meta( get_the_ID(), '_deliya_after_image', true );
	?>
	<article class="single-portfolio">
		<div class="single-portfolio-hero reveal-up">
			<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'full' ); endif; ?>
			<div class="single-portfolio-hero-overlay">
				<div class="container">
					<a href="<?php echo esc_url( home_url( '/portfolio' ) ); ?>" class="back-link">&larr; Back to Portfolio</a>
					<h1><?php the_title(); ?></h1>
					<div class="single-portfolio-meta">
						<?php if ( $client ) : ?><span><?php echo esc_html( $client ); ?></span><?php endif; ?>
						<?php if ( $date ) : ?><span><?php echo esc_html( $date ); ?></span><?php endif; ?>
					</div>
					<?php deliya_category_badges( get_the_ID() ); ?>
				</div>
			</div>
		</div>

		<div class="container single-portfolio-content reveal-up">
			<?php the_content(); ?>
		</div>

		<?php if ( $after_image && has_post_thumbnail() ) : ?>
			<div class="container single-portfolio-ba">
				<div class="section-heading centered reveal-up">
					<span class="eyebrow">Editing Showcase</span>
					<h2>Before &amp; After</h2>
				</div>
				<?php
				get_template_part( 'template-parts/before-after', null, array(
					'before_url' => get_the_post_thumbnail_url( get_the_ID(), 'full' ),
					'after_url'  => $after_image,
					'label'      => get_the_title() . ' — Before and After',
				) );
				?>
			</div>
		<?php endif; ?>

		<div class="container single-portfolio-cta reveal-up">
			<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn btn-primary">Book a Similar Session</a>
		</div>
	</article>
	<?php
endwhile;
get_footer();
