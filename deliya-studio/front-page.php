<?php
/**
 * Homepage template.
 */
get_header();

$hero_title    = get_theme_mod( 'deliya_hero_title', "Your Graduation.\nFrozen in Frame." );
$hero_lines    = explode( '\n', $hero_title );
$hero_subtitle = get_theme_mod( 'deliya_hero_subtitle' );
$hero_eyebrow  = get_theme_mod( 'deliya_hero_eyebrow', 'Deliya Studio' );
?>

<section class="hero" id="hero">
	<div class="hero-layers" id="hero-slideshow">
		<?php
		$hero_images = array();
		for ( $i = 1; $i <= 3; $i++ ) {
			$img = get_theme_mod( "deliya_hero_image_$i" );
			if ( $img ) {
				$hero_images[] = $img;
			}
		}
		?>
		<?php if ( $hero_images ) : ?>
			<?php foreach ( $hero_images as $i => $img ) : ?>
				<div class="hero-layer hero-slide <?php echo ( 0 === $i ) ? 'is-active' : ''; ?>" data-depth="0.12" style="background-image:url('<?php echo esc_url( $img ); ?>');"></div>
			<?php endforeach; ?>
		<?php else : ?>
			<div class="hero-layer hero-placeholder is-active" data-depth="0.12"></div>
		<?php endif; ?>
		<div class="hero-overlay"></div>
		<div class="hero-grain"></div>
	</div>

	<div class="container hero-content">
		<span class="eyebrow reveal-up">— <?php echo esc_html( $hero_eyebrow ); ?> —</span>
		<h1 class="hero-title">
			<?php foreach ( $hero_lines as $i => $line ) : ?>
				<span class="hero-line" style="--delay: <?php echo esc_attr( $i * 0.15 ); ?>s"><?php echo esc_html( $line ); ?></span>
			<?php endforeach; ?>
		</h1>
		<p class="hero-subtitle reveal-up" style="--delay:.5s"><?php echo esc_html( $hero_subtitle ); ?></p>
		<div class="hero-actions reveal-up" style="--delay:.65s">
			<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn btn-primary">Book a Session</a>
			<a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>" class="btn btn-ghost">View Gallery</a>
		</div>
	</div>

	<div class="hero-scroll-cue reveal-up" style="--delay:.9s">
		<span></span>Scroll
	</div>
</section>

<section class="section services-preview">
	<div class="container">
		<div class="section-heading reveal-up">
			<span class="eyebrow">What We Do</span>
			<h2>Every Milestone, <em>Beautifully Captured</em></h2>
		</div>

		<div class="services-grid">
			<?php
			$services = array(
				array( 'title' => 'Graduation Photography', 'desc' => 'Convocation-day coverage that captures the pride of the moment.', 'icon' => '🎓' ),
				array( 'title' => 'University Batch Photos', 'desc' => 'Coordinated group shoots for entire faculties and batches.', 'icon' => '👥' ),
				array( 'title' => 'Event Photography', 'desc' => 'Concerts, EDM nights and campus events, shot with energy.', 'icon' => '🎶' ),
				array( 'title' => 'Weddings & Engagements', 'desc' => 'Cinematic storytelling for your most important day.', 'icon' => '💍' ),
				array( 'title' => 'Portraits & Family', 'desc' => 'Studio and outdoor portrait sessions for individuals and families.', 'icon' => '📷' ),
				array( 'title' => 'Commercial & Product', 'desc' => 'Brand, product and business photography that sells.', 'icon' => '🏢' ),
			);
			foreach ( $services as $i => $s ) :
				?>
				<div class="service-card tilt-card reveal-up" style="--delay: <?php echo esc_attr( $i * 0.08 ); ?>s">
					<span class="service-icon"><?php echo esc_html( $s['icon'] ); ?></span>
					<h3><?php echo esc_html( $s['title'] ); ?></h3>
					<p><?php echo esc_html( $s['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="section-cta reveal-up">
			<a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="btn btn-outline">View All Services</a>
		</div>
	</div>
</section>

<section class="section portfolio-strip">
	<div class="container">
		<div class="section-heading reveal-up">
			<span class="eyebrow">Featured Work</span>
			<h2>Recent <em>Portfolio</em></h2>
		</div>
	</div>

	<div class="portfolio-strip-track">
		<?php
		$featured = new WP_Query( array(
			'post_type'      => 'deliya_portfolio',
			'posts_per_page' => 6,
		) );
		if ( $featured->have_posts() ) :
			while ( $featured->have_posts() ) : $featured->the_post();
				?>
				<a href="<?php the_permalink(); ?>" class="portfolio-strip-item reveal-up">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'deliya-portfolio-cover' ); ?>
					<?php else : ?>
						<div class="img-placeholder"></div>
					<?php endif; ?>
					<span class="portfolio-strip-title"><?php the_title(); ?></span>
				</a>
				<?php
			endwhile;
			wp_reset_postdata();
		else :
			foreach ( range( 1, 6 ) as $n ) :
				?>
				<div class="portfolio-strip-item reveal-up">
					<div class="img-placeholder"></div>
					<span class="portfolio-strip-title">Sample Project <?php echo esc_html( $n ); ?></span>
				</div>
			<?php endforeach;
		endif;
		?>
	</div>

	<div class="container">
		<div class="section-cta reveal-up">
			<a href="<?php echo esc_url( home_url( '/portfolio' ) ); ?>" class="btn btn-outline">View Full Portfolio</a>
		</div>
	</div>
</section>

<section class="section partner-marquee-section">
	<div class="container">
		<div class="section-heading reveal-up centered">
			<span class="eyebrow">Trusted By</span>
			<h2>Universities &amp; Companies We've Worked With</h2>
		</div>
	</div>
	<div class="marquee-wrapper reveal-up">
		<?php
		if ( function_exists( 'deliya_partner_marquee' ) ) {
			ob_start();
			deliya_partner_marquee();
			$marquee_html = ob_get_clean();
			if ( trim( $marquee_html ) ) {
				echo $marquee_html;
			} else {
				echo '<div class="marquee-track">';
				foreach ( range( 1, 10 ) as $n ) {
					echo '<div class="marquee-item marquee-text">Partner Logo</div>';
				}
				echo '</div>';
			}
		}
		?>
	</div>
</section>

<section class="section testimonials-section">
	<div class="container">
		<div class="section-heading reveal-up centered">
			<span class="eyebrow">Kind Words</span>
			<h2>What Our Clients Say</h2>
		</div>

		<div class="testimonials-grid">
			<?php
			$testimonials = new WP_Query( array(
				'post_type'      => 'deliya_testimonial',
				'posts_per_page' => 3,
			) );
			if ( $testimonials->have_posts() ) :
				while ( $testimonials->have_posts() ) : $testimonials->the_post();
					?>
					<div class="testimonial-card reveal-up">
						<p class="testimonial-quote">&ldquo;<?php echo esc_html( get_the_excerpt() ); ?>&rdquo;</p>
						<span class="testimonial-author"><?php the_title(); ?></span>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$sample = array(
					array( 'quote' => "Deliya Studio made our graduation day unforgettable — the photos are stunning.", 'author' => 'University of Colombo, Batch of 2025' ),
					array( 'quote' => "Professional, punctual, and the results speak for themselves.", 'author' => 'NSBM Green University' ),
					array( 'quote' => "Best batch photo experience we've had. Highly recommended.", 'author' => 'SLIIT Faculty of Computing' ),
				);
				foreach ( $sample as $t ) :
					?>
					<div class="testimonial-card reveal-up">
						<p class="testimonial-quote">&ldquo;<?php echo esc_html( $t['quote'] ); ?>&rdquo;</p>
						<span class="testimonial-author"><?php echo esc_html( $t['author'] ); ?></span>
					</div>
				<?php endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<section class="section cta-banner">
	<div class="container cta-banner-inner reveal-up">
		<h2>Ready to Capture Your Moment?</h2>
		<p>Let's plan your graduation shoot, batch photo session, or event coverage.</p>
		<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn btn-primary btn-lg">Book a Session</a>
	</div>
</section>

<?php get_footer(); ?>
