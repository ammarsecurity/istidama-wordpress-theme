<?php
/**
 * Front page template — يجمع كل أقسام الصفحة الرئيسية.
 *
 * @package Istidama
 */

get_header();
?>

<main class="front-page-main">

	<?php
	if ( istidama_get_option( 'hero_enable' ) ) {
		get_template_part( 'template-parts/section', 'hero' );
	}
	if ( istidama_get_option( 'about_enable' ) ) {
		get_template_part( 'template-parts/section', 'about' );
	}
	if ( istidama_get_option( 'stats_enable' ) ) {
		get_template_part( 'template-parts/section', 'stats' );
	}
	if ( istidama_get_option( 'goals_enable' ) ) {
		get_template_part( 'template-parts/section', 'goals' );
	}
	if ( istidama_get_option( 'projects_enable' ) ) {
		get_template_part( 'template-parts/section', 'projects' );
	}
	if ( istidama_get_option( 'blog_enable' ) ) {
		get_template_part( 'template-parts/section', 'blog' );
	}
	if ( istidama_get_option( 'contact_enable' ) ) {
		get_template_part( 'template-parts/section', 'contact' );
	}
	?>

</main>

<?php
get_footer();
