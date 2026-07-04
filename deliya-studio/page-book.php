<?php
/**
 * Template Name: Book a Session
 */
get_header();
deliya_page_header( 'Let\'s Get Started', 'Book a Session', 'Fill out the form below and our team will contact you to confirm your session.' );
?>

<section class="section booking-section">
	<div class="container booking-grid">
		<div class="booking-info reveal-up">
			<h3>What Happens Next?</h3>
			<ol class="booking-steps">
				<li>Submit your booking request with your preferred details.</li>
				<li>Our team reviews availability and reaches out within 24 hours.</li>
				<li>We confirm the date, package, and any final details.</li>
				<li>Shoot day — we capture your moment!</li>
			</ol>
			<div class="booking-contact-alt">
				<p>Prefer to talk directly?</p>
				<a href="<?php echo esc_url( deliya_whatsapp_url() ); ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', deliya_phone() ) ); ?>" class="btn btn-ghost"><?php echo esc_html( deliya_phone() ); ?></a>
			</div>
		</div>

		<div class="booking-form-wrap reveal-up">
			<noscript><style>.wizard-progress{display:none}</style></noscript>

			<ol class="wizard-progress">
				<li class="is-active">Service</li>
				<li>Date</li>
				<li>Details</li>
				<li>Review</li>
			</ol>

			<form class="booking-form" id="deliya-booking-form">

				<fieldset class="wizard-step" data-step="0">
					<div class="form-row">
						<label for="booking-service">Service *</label>
						<select id="booking-service" name="service" required>
							<option value="">Select a service</option>
							<option value="Graduation Photography">Graduation Photography</option>
							<option value="University Batch Photos">University Batch Photos</option>
							<option value="Event Photography">Event Photography (EDM / Concerts)</option>
							<option value="Weddings & Engagements">Weddings & Engagements</option>
							<option value="Portraits & Family">Portraits & Family</option>
							<option value="Commercial & Product">Commercial & Product</option>
							<option value="Other">Other</option>
						</select>
					</div>
					<div class="wizard-nav">
						<span></span>
						<button type="button" class="btn btn-primary wizard-next">Next &rarr;</button>
					</div>
				</fieldset>

				<fieldset class="wizard-step" data-step="1">
					<div class="form-row form-row-split">
						<div>
							<label for="booking-org">University / Company</label>
							<input type="text" id="booking-org" name="organization">
						</div>
						<div>
							<label for="booking-date">Preferred Date</label>
							<input type="date" id="booking-date" name="preferred_date">
						</div>
					</div>
					<div class="wizard-nav">
						<button type="button" class="btn btn-ghost wizard-back">&larr; Back</button>
						<button type="button" class="btn btn-primary wizard-next">Next &rarr;</button>
					</div>
				</fieldset>

				<fieldset class="wizard-step" data-step="2">
					<div class="form-row">
						<label for="booking-name">Full Name *</label>
						<input type="text" id="booking-name" name="name" required>
					</div>
					<div class="form-row form-row-split">
						<div>
							<label for="booking-phone">Phone Number *</label>
							<input type="tel" id="booking-phone" name="phone" required>
						</div>
						<div>
							<label for="booking-email">Email</label>
							<input type="email" id="booking-email" name="email">
						</div>
					</div>
					<div class="form-row">
						<label for="booking-message">Tell us more about your event</label>
						<textarea id="booking-message" name="message" rows="4"></textarea>
					</div>
					<div class="wizard-nav">
						<button type="button" class="btn btn-ghost wizard-back">&larr; Back</button>
						<button type="button" class="btn btn-primary wizard-next">Next &rarr;</button>
					</div>
				</fieldset>

				<fieldset class="wizard-step" data-step="3">
					<div class="wizard-review" id="wizard-review"></div>
					<input type="text" name="website" class="honeypot-field" tabindex="-1" autocomplete="off">
					<div class="wizard-nav">
						<button type="button" class="btn btn-ghost wizard-back">&larr; Back</button>
						<button type="submit" class="btn btn-primary btn-lg">Submit Booking Request</button>
					</div>
					<p class="form-feedback" id="booking-form-feedback" hidden></p>
				</fieldset>

			</form>
		</div>
	</div>
</section>

<?php get_footer(); ?>
