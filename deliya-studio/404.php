<?php
/**
 * 404 template.
 */
get_header();
?>
<section class="section error-404-section">
	<div class="container reveal-up" style="text-align:center;">
		<span class="eyebrow">404</span>
		<h1>Page Not Found</h1>
		<p class="page-subtitle">The page you're looking for doesn't exist or has moved.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">Back to Home</a>
	</div>
</section>
<?php get_footer(); ?>
