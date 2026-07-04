<?php
/**
 * Template Name: FAQ
 */
get_header();
deliya_page_header( 'Good to Know', 'Frequently Asked Questions', 'Answers to what clients usually ask before booking a session.' );

$faqs = array(
	array(
		'q' => 'How far in advance should we book?',
		'a' => 'We recommend booking at least 2–3 weeks ahead for graduation and batch photo sessions, especially during peak convocation season. Weddings and large events should be booked 1–2 months in advance where possible.',
	),
	array(
		'q' => 'Do you travel to universities and event venues outside Colombo?',
		'a' => 'Yes — we shoot island-wide. Travel fees may apply depending on distance and are always confirmed with you before the booking is finalized.',
	),
	array(
		'q' => 'How long does it take to receive our photos?',
		'a' => 'Standard delivery is 5–7 business days for edited galleries. Same-day highlight previews are available for events on request.',
	),
	array(
		'q' => 'Can we choose specific photos to have retouched further?',
		'a' => 'Absolutely. Every gallery includes standard color grading and retouching; you can request additional detailed retouching on select images at an additional cost.',
	),
	array(
		'q' => 'What happens if it rains on our scheduled shoot day?',
		'a' => 'For outdoor sessions we monitor the forecast and will offer to reschedule at no extra cost, or move to a covered/indoor location if one is available nearby.',
	),
	array(
		'q' => 'Do you offer group discounts for large batch photo sessions?',
		'a' => 'Yes — batch and faculty group bookings receive tiered pricing based on group size. Reach out via the booking form with your batch size for a custom quote.',
	),
	array(
		'q' => 'How do we pay, and is a deposit required?',
		'a' => 'A deposit is required to confirm your date, with the balance due on or before the shoot day. We accept bank transfer and major payment apps — details are shared once your booking is confirmed.',
	),
);
?>

<section class="section faq-section">
	<div class="container" style="max-width:800px;">
		<div class="faq-accordion">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="faq-item reveal-up" style="--delay: <?php echo esc_attr( $i * 0.05 ); ?>s">
					<summary class="faq-question"><?php echo esc_html( $faq['q'] ); ?></summary>
					<div class="faq-answer"><p><?php echo esc_html( $faq['a'] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section cta-banner">
	<div class="container cta-banner-inner reveal-up">
		<h2>Still Have Questions?</h2>
		<p>We're happy to walk you through anything before you book.</p>
		<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary btn-lg">Contact Us</a>
	</div>
</section>

<?php get_footer(); ?>
