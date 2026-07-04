<?php
/**
 * Template Name: About
 */
get_header();
deliya_page_header( 'Our Story', 'About Deliya Studio', 'A team of photographers dedicated to capturing life\'s biggest milestones with a cinematic eye.' );
?>

<section class="section about-story">
	<div class="container about-story-grid">
		<div class="about-story-image reveal-up">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about-story.jpg' ); ?>" alt="Deliya Studio photographers at work" loading="lazy">
		</div>
		<div class="about-story-text reveal-up">
			<span class="eyebrow">Since Day One</span>
			<h2>Photography That Feels Like a Memory, Not a Photo</h2>
			<p>Deliya Studio was founded with a simple mission: to give graduates, universities, and clients across Sri Lanka photography that truly captures the emotion of their milestone moments. From convocation stages to batch group shoots, weddings, and events, our team blends technical precision with a cinematic, story-driven style.</p>
			<p>We've had the privilege of working with universities, event organisers, and businesses across the island — and every shoot is treated with the same level of care, whether it's a single portrait or a 500-person batch photo.</p>
		</div>
	</div>
</section>

<section class="section about-stats">
	<div class="container stats-grid">
		<?php
		$stats = array(
			array( 'value' => 500, 'suffix' => '+', 'label' => 'Shoots Completed' ),
			array( 'value' => 40, 'suffix' => '+', 'label' => 'Universities & Companies' ),
			array( 'value' => 8, 'suffix' => '', 'label' => 'Years of Experience' ),
			array( 'value' => 100, 'suffix' => '%', 'label' => 'Client Satisfaction' ),
		);
		foreach ( $stats as $stat ) :
			?>
			<div class="stat-item reveal-up">
				<span class="stat-number" data-count="<?php echo esc_attr( $stat['value'] ); ?>">0</span><span class="stat-suffix"><?php echo esc_html( $stat['suffix'] ); ?></span>
				<span class="stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="section team-section">
	<div class="container">
		<div class="section-heading reveal-up centered">
			<span class="eyebrow">Meet the Studio</span>
			<h2>The People Behind the Lens</h2>
		</div>

		<div class="team-grid">
			<?php
			$team_query = new WP_Query( array(
				'post_type'      => 'deliya_team',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			) );

			if ( $team_query->have_posts() ) :
				$i = 0;
				while ( $team_query->have_posts() ) : $team_query->the_post();
					$i++;
					?>
					<div class="team-card tilt-card reveal-up" style="--delay: <?php echo esc_attr( $i * 0.07 ); ?>s">
						<div class="team-photo">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium' ); else : ?>
								<div class="img-placeholder"></div>
							<?php endif; ?>
						</div>
						<span class="team-name"><?php the_title(); ?></span>
						<span class="team-role"><?php echo esc_html( get_post_meta( get_the_ID(), '_deliya_role', true ) ); ?></span>
						<?php if ( get_the_excerpt() ) : ?><p class="team-bio"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$sample_team = array(
					array( 'name' => 'Ravindu Perera', 'role' => 'Founder & Lead Photographer' ),
					array( 'name' => 'Ishara Fernando', 'role' => 'Lead Editor' ),
					array( 'name' => 'Dulan Jayasuriya', 'role' => 'Event Coordinator' ),
				);
				foreach ( $sample_team as $i => $member ) :
					?>
					<div class="team-card tilt-card reveal-up" style="--delay: <?php echo esc_attr( $i * 0.07 ); ?>s">
						<div class="team-photo"><div class="img-placeholder"></div></div>
						<span class="team-name"><?php echo esc_html( $member['name'] ); ?></span>
						<span class="team-role"><?php echo esc_html( $member['role'] ); ?></span>
					</div>
				<?php endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<section class="section partner-marquee-section">
	<div class="container">
		<div class="section-heading reveal-up centered">
			<span class="eyebrow">Our Partners</span>
			<h2>Universities &amp; Companies We've Worked With</h2>
		</div>
	</div>
	<div class="marquee-wrapper reveal-up">
		<?php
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
		?>
	</div>
</section>

<section class="section cta-banner">
	<div class="container cta-banner-inner reveal-up">
		<h2>Let's Work Together</h2>
		<p>Get in touch and let's start planning your shoot.</p>
		<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn btn-primary btn-lg">Book a Session</a>
	</div>
</section>

<?php get_footer(); ?>
