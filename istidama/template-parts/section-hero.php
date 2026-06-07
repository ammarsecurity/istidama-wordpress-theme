<?php
/**
 * قسم الهيرو.
 *
 * @package Istidama
 */

$hero_image = istidama_get_option( 'hero_image_id' ) ? wp_get_attachment_image_url( istidama_get_option( 'hero_image_id' ), 'full' ) : '';
$style      = $hero_image ? ' style="background-image:linear-gradient(rgba(8,40,30,.72),rgba(8,40,30,.78)),url(' . esc_url( $hero_image ) . ');"' : '';
?>
<section class="hero-section"<?php echo $style; ?> id="home">
	<div class="hero-shapes">
		<span class="shape shape-1"></span>
		<span class="shape shape-2"></span>
		<span class="shape shape-3"></span>
	</div>
	<div class="container hero-content">
		<span class="hero-badge"><?php echo istidama_icon( 'leaf', 18 ); ?> <?php echo esc_html( istidama_get_option( 'site_tagline' ) ); ?></span>
		<h1 class="hero-title"><?php echo esc_html( istidama_get_option( 'hero_title' ) ); ?></h1>
		<p class="hero-subtitle"><?php echo esc_html( istidama_get_option( 'hero_subtitle' ) ); ?></p>
		<div class="hero-buttons">
			<?php
			echo istidama_button( istidama_get_option( 'hero_btn1_text' ), istidama_get_option( 'hero_btn1_url' ), 'accent' );
			echo istidama_button( istidama_get_option( 'hero_btn2_text' ), istidama_get_option( 'hero_btn2_url' ), 'outline' );
			?>
		</div>
	</div>
	<div class="hero-wave">
		<svg viewBox="0 0 1440 120" preserveAspectRatio="none"><path d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L0,120Z"></path></svg>
	</div>
</section>
