<?php
/**
 * Template Name: Pricing
 */
get_header();
deliya_page_header( 'Packages', 'Pricing', 'Transparent packages for graduation, batch, and event photography. Need something custom? Just ask.' );

$packages = array(
	array(
		'name'     => 'Essentials',
		'price'    => 'Rs. 12,500',
		'unit'     => 'per session',
		'features' => array(
			'Up to 1 hour of coverage',
			'1 photographer',
			'50+ edited digital photos',
			'Online gallery delivery',
			'5-7 day turnaround',
		),
		'featured' => false,
	),
	array(
		'name'     => 'Graduation Signature',
		'price'    => 'Rs. 22,000',
		'unit'     => 'per session',
		'features' => array(
			'Up to 3 hours of coverage',
			'2 photographers',
			'150+ edited digital photos',
			'Convocation stage + family portraits',
			'Online gallery + printed set of 10',
			'3-5 day turnaround',
		),
		'featured' => true,
	),
	array(
		'name'     => 'Batch & Faculty',
		'price'    => 'Custom Quote',
		'unit'     => 'based on group size',
		'features' => array(
			'Full-day availability',
			'Multiple photographers on request',
			'Individual + group formations',
			'Tiered pricing for large batches',
			'Dedicated coordinator on shoot day',
		),
		'featured' => false,
	),
);
?>

<section class="section pricing-section">
	<div class="container">
		<div class="pricing-grid">
			<?php foreach ( $packages as $i => $p ) : ?>
				<div class="pricing-card tilt-card reveal-up <?php echo $p['featured'] ? 'is-featured' : ''; ?>" style="--delay: <?php echo esc_attr( $i * 0.08 ); ?>s">
					<?php if ( $p['featured'] ) : ?><span class="pricing-badge">Most Popular</span><?php endif; ?>
					<h3><?php echo esc_html( $p['name'] ); ?></h3>
					<div class="pricing-price"><?php echo esc_html( $p['price'] ); ?><span><?php echo esc_html( $p['unit'] ); ?></span></div>
					<ul class="pricing-features">
						<?php foreach ( $p['features'] as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn <?php echo $p['featured'] ? 'btn-primary' : 'btn-outline'; ?>">Book This Package</a>
				</div>
			<?php endforeach; ?>
		</div>

		<p class="pricing-note reveal-up">All packages can be customized. Contact us for weddings, commercial, or multi-day event pricing.</p>
	</div>
</section>

<?php get_footer(); ?>
