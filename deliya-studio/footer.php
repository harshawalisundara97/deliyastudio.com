<?php
/**
 * Site footer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main><!-- .site-main -->

	<footer class="site-footer">
		<div class="container footer-inner">
			<div class="footer-col footer-brand">
				<span class="logo-text">Deliya<span class="logo-accent">Studio</span></span>
				<p>Capturing graduation ceremonies, university batch photos, and life's biggest milestones — with cinematic style.</p>
				<div class="footer-socials">
					<?php deliya_social_links(); ?>
				</div>
			</div>

			<div class="footer-col">
				<h4 class="footer-widget-title">Explore</h4>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>">Gallery</a></li>
					<li><a href="<?php echo esc_url( home_url( '/portfolio' ) ); ?>">Portfolio</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h4 class="footer-widget-title">Get in Touch</h4>
				<ul class="footer-contact">
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', deliya_phone() ) ); ?>"><?php echo esc_html( deliya_phone() ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( deliya_email_address() ); ?>"><?php echo esc_html( deliya_email_address() ); ?></a></li>
					<li><?php echo esc_html( get_theme_mod( 'deliya_address', 'Colombo, Sri Lanka' ) ); ?></li>
				</ul>
			</div>

			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<h4 class="footer-widget-title">Ready to book?</h4>
					<a href="<?php echo esc_url( home_url( '/book-a-session' ) ); ?>" class="btn btn-primary">Book a Session</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="footer-bottom">
			<div class="container footer-bottom-inner">
				<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Deliya Studio. All rights reserved.</p>
				<a href="<?php echo esc_url( deliya_whatsapp_url() ); ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">WhatsApp</a>
			</div>
		</div>
	</footer>

</div><!-- .site-wrapper -->

<div class="cursor-dot" id="cursor-dot"></div>
<div class="cursor-ring" id="cursor-ring"></div>

<button type="button" class="theme-toggle" id="theme-toggle" aria-label="Toggle light/dark theme">
	<svg class="icon-moon" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"></path></svg>
	<svg class="icon-sun" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
