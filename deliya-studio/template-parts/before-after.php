<?php
/**
 * Before/after comparison slider.
 *
 * Usage: get_template_part( 'template-parts/before-after', null, array(
 *     'before_url' => '...', 'after_url' => '...', 'label' => 'Before / After',
 * ) );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$before_url = isset( $args['before_url'] ) ? $args['before_url'] : '';
$after_url  = isset( $args['after_url'] ) ? $args['after_url'] : '';
$label      = isset( $args['label'] ) ? $args['label'] : 'Before / After';

if ( ! $before_url || ! $after_url ) {
	return;
}
?>
<div class="ba-slider reveal-up" aria-label="<?php echo esc_attr( $label ); ?>">
	<img src="<?php echo esc_url( $before_url ); ?>" alt="Before" class="ba-slider-before">
	<div class="ba-slider-after" style="clip-path: inset(0 50% 0 0);">
		<img src="<?php echo esc_url( $after_url ); ?>" alt="After">
	</div>
	<div class="ba-handle" style="left:50%;"></div>
	<label class="screen-reader-text" for="ba-range-<?php echo esc_attr( sanitize_title( $label ) ); ?>">Drag to compare before and after</label>
	<input type="range" class="ba-range" id="ba-range-<?php echo esc_attr( sanitize_title( $label ) ); ?>" min="0" max="100" value="50">
</div>
