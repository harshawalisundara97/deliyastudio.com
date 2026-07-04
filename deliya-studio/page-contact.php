<?php
/**
 * Template Name: Contact
 */
get_header();
deliya_page_header( 'Reach Out', 'Contact Us', 'Have a question before booking? Send us a message and we\'ll get back to you shortly.' );
?>

<section class="section contact-section">
	<div class="container contact-grid">
		<div class="contact-info reveal-up">
			<h3>Contact Details</h3>
			<ul class="contact-detail-list">
				<li>
					<span class="contact-label">Phone</span>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', deliya_phone() ) ); ?>"><?php echo esc_html( deliya_phone() ); ?></a>
				</li>
				<li>
					<span class="contact-label">Email</span>
					<a href="mailto:<?php echo esc_attr( deliya_email_address() ); ?>"><?php echo esc_html( deliya_email_address() ); ?></a>
				</li>
				<li>
					<span class="contact-label">Studio</span>
					<span><?php echo esc_html( get_theme_mod( 'deliya_address', 'Colombo, Sri Lanka' ) ); ?></span>
				</li>
				<li>
					<span class="contact-label">WhatsApp</span>
					<a href="<?php echo esc_url( deliya_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">Chat with us</a>
				</li>
			</ul>
			<div class="contact-socials"><?php deliya_social_links(); ?></div>
		</div>

		<form class="contact-form reveal-up" id="deliya-contact-form">
			<div class="form-row">
				<label for="contact-name">Name</label>
				<input type="text" id="contact-name" name="name" required>
			</div>
			<div class="form-row">
				<label for="contact-email">Email</label>
				<input type="email" id="contact-email" name="email" required>
			</div>
			<div class="form-row">
				<label for="contact-message">Message</label>
				<textarea id="contact-message" name="message" rows="5" required></textarea>
			</div>
			<input type="text" name="website" class="honeypot-field" tabindex="-1" autocomplete="off">
			<button type="submit" class="btn btn-primary">Send Message</button>
			<p class="form-feedback" id="contact-form-feedback" hidden></p>
		</form>
	</div>

	<div class="contact-map reveal-up">
		<iframe title="Studio Location" src="https://maps.google.com/maps?q=Colombo,+Sri+Lanka&t=&z=13&ie=UTF8&iwloc=&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
	</div>
</section>

<?php get_footer(); ?>
