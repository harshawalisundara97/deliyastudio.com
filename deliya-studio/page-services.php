<?php
/**
 * Template Name: Services
 */
get_header();
deliya_page_header( 'What We Offer', 'Our Services', 'From graduation ceremonies to commercial campaigns — every shoot is planned and delivered with cinematic care.' );

$services = array(
	array(
		'title' => 'Graduation Photography',
		'desc'  => 'Full convocation-day coverage — gowning, stage crossing, family portraits, and candid celebration shots delivered as a polished gallery.',
		'icon'  => '🎓',
	),
	array(
		'title' => 'University Batch Photos',
		'desc'  => 'Coordinated large-group and individual shoots for entire faculties and batches, scheduled around your university\'s timetable.',
		'icon'  => '👥',
	),
	array(
		'title' => 'Event Photography',
		'desc'  => 'High-energy coverage for concerts, EDM nights, campus fests and corporate events — fast turnaround for same-day highlights.',
		'icon'  => '🎶',
	),
	array(
		'title' => 'Weddings & Engagements',
		'desc'  => 'Cinematic, story-driven coverage of your engagement and wedding day, from getting-ready shots to the final dance.',
		'icon'  => '💍',
	),
	array(
		'title' => 'Portraits & Family',
		'desc'  => 'Studio or outdoor portrait sessions for individuals, couples and families — relaxed, natural, and beautifully lit.',
		'icon'  => '📷',
	),
	array(
		'title' => 'Commercial & Product',
		'desc'  => 'Product, branding and business photography built to elevate your marketing and social media presence.',
		'icon'  => '🏢',
	),
);
?>

<section class="section services-detail">
	<div class="container">
		<div class="services-grid services-grid-detail">
			<?php foreach ( $services as $i => $s ) : ?>
				<div class="service-card tilt-card service-card-lg reveal-up" style="--delay: <?php echo esc_attr( $i * 0.08 ); ?>s">
					<span class="service-icon"><?php echo esc_html( $s['icon'] ); ?></span>
					<h3><?php echo esc_html( $s['title'] ); ?></h3>
					<p><?php echo esc_html( $s['desc'] ); ?></p>
					<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="service-link">Book This Service &rarr;</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section cta-banner">
	<div class="container cta-banner-inner reveal-up">
		<h2>Not Sure Which Service Fits?</h2>
		<p>Tell us about your event and we'll recommend the right package.</p>
		<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary btn-lg">Get in Touch</a>
	</div>
</section>

<?php get_footer(); ?>
