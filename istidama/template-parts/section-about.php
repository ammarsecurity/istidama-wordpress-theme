<?php
/**
 * قسم من نحن.
 *
 * @package Istidama
 */

$about_image = istidama_get_option( 'about_image_id' ) ? wp_get_attachment_image_url( istidama_get_option( 'about_image_id' ), 'large' ) : '';
$features    = array(
	'about_feature_1' => 'leaf',
	'about_feature_2' => 'heart',
	'about_feature_3' => 'sun',
	'about_feature_4' => 'recycle',
);
?>
<section class="about-section section" id="about">
	<div class="container about-grid">
		<div class="about-media">
			<?php if ( $about_image ) : ?>
				<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php echo esc_attr( istidama_get_option( 'about_title' ) ); ?>" />
			<?php else : ?>
				<div class="about-placeholder"><?php echo istidama_icon( 'globe', 90 ); ?></div>
			<?php endif; ?>
			<div class="about-badge">
				<span class="num"><?php echo esc_html( istidama_get_option( 'stat4_number' ) ); ?>+</span>
				<span class="txt"><?php echo esc_html( istidama_get_option( 'stat4_label' ) ); ?></span>
			</div>
		</div>
		<div class="about-text">
			<span class="section-eyebrow"><?php esc_html_e( 'تعرّف علينا', 'istidama' ); ?></span>
			<h2 class="section-title"><?php echo esc_html( istidama_get_option( 'about_title' ) ); ?></h2>
			<p class="section-lead"><?php echo esc_html( istidama_get_option( 'about_text' ) ); ?></p>
			<ul class="about-features">
				<?php foreach ( $features as $key => $icon ) : ?>
					<?php if ( istidama_get_option( $key ) ) : ?>
						<li><span class="feat-icon"><?php echo istidama_icon( $icon, 22 ); ?></span><?php echo esc_html( istidama_get_option( $key ) ); ?></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
			<?php echo istidama_button( __( 'اقرأ المزيد', 'istidama' ), '#contact', 'primary' ); ?>
		</div>
	</div>
</section>
